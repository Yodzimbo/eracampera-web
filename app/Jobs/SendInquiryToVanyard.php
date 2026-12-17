<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\InquiryStatus;
use App\Integrations\Vanyard\EnquiryPayload;
use App\Integrations\Vanyard\VanyardClient;
use App\Integrations\Vanyard\VanyardResult;
use App\Models\Inquiry;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Wysyła zapisane zapytanie do Vanyard. Przy chwilowej awarii ponawia, zawsze z tym samym numerem zgłoszenia.
 */
class SendInquiryToVanyard implements ShouldQueue
{
    use Queueable;

    /** Przerwy przed kolejnymi próbami, w sekundach. Razem około 21 godzin. */
    private const array DELAYS = [60, 300, 1_800, 7_200, 21_600, 43_200];

    public int $tries = 7;

    public int $timeout = 30;

    public function __construct(public Inquiry $inquiry) {}

    public function handle(VanyardClient $client): void
    {
        try {
            $body = $this->start();

            if ($body !== null) {
                $this->finish($client->send($body));
            }
        } catch (QueryException $exception) {
            // Treść błędu bazy zawiera dane klienta, a trafia do logu i do tabeli nieudanych zadań.
            throw new RuntimeException("Błąd bazy przy wysyłce zapytania {$this->inquiry->id} ({$exception->getCode()}).");
        }
    }

    /** @return list<int> */
    public function backoff(): array
    {
        return self::DELAYS;
    }

    /** Zadanie przerwane w trakcie (np. restart serwera) wyczerpało próby. */
    public function failed(): void
    {
        $updated = Inquiry::query()->whereKey($this->inquiry->id)
            ->whereIn('vanyard_status', [InquiryStatus::Pending, InquiryStatus::Retrying])
            ->update(['vanyard_status' => InquiryStatus::Failed, 'vanyard_message' => 'Wysyłka przerwana przez błąd strony. Szczegóły są w logu serwera.']);

        if ($updated === 1) {
            $this->logFailure(null);
        }
    }

    /**
     * Zapisuje treść wysyłki, zanim ją wyśle. Od tej chwili poprawka od klienta jest nowym zapytaniem.
     *
     * @return ?string null, gdy Vanyard ma już to zapytanie albo dane klienta są usunięte
     */
    private function start(): ?string
    {
        return DB::transaction(function (): ?string {
            $inquiry = Inquiry::query()->lockForUpdate()->findOrFail($this->inquiry->id);

            if ($inquiry->vanyard_status->isDelivered() || $inquiry->anonymized_at !== null) {
                return null;
            }

            $isTest = (bool) config('services.vanyard.test');
            $body = EnquiryPayload::json($inquiry, $isTest);

            $inquiry->update([
                'vanyard_payload' => $body,
                'vanyard_attempts' => $inquiry->vanyard_attempts + 1,
                'vanyard_attempted_at' => now(),
                'is_test' => $isTest,
            ]);

            return $body;
        });
    }

    private function finish(VanyardResult $result): void
    {
        $retries = $result->status === InquiryStatus::Retrying && $this->attempts() < $this->tries;
        $status = $result->status === InquiryStatus::Retrying && ! $retries ? InquiryStatus::Failed : $result->status;

        $saved = DB::transaction(function () use ($result, $status): bool {
            $inquiry = Inquiry::query()->lockForUpdate()->findOrFail($this->inquiry->id);

            // Równoległe zadanie mogło już dostarczyć zapytanie. Spóźniony błąd tego nie zmienia.
            if ($inquiry->vanyard_status->isDelivered()) {
                return false;
            }

            return $inquiry->update([
                'vanyard_status' => $status,
                'vanyard_code' => $result->code,
                // Komunikat może powtarzać dane klienta, a te mogły zniknąć w trakcie połączenia.
                'vanyard_message' => $inquiry->anonymized_at === null ? $result->message : null,
                'vanyard_id' => $result->id,
            ]);
        });

        if (! $saved) {
            return;
        }

        if ($retries) {
            $this->release(max(self::DELAYS[$this->attempts() - 1], $result->retryAfter));
        } elseif ($status === InquiryStatus::Failed) {
            $this->logFailure($result->code);
        }
    }

    private function logFailure(?int $code): void
    {
        Log::error('Zapytanie nie dotarło do Vanyard.', ['external_ref' => $this->inquiry->external_ref, 'code' => $code]);
    }
}
