<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\InquiryRecipient;
use App\Mail\InquiryConfirmation;
use App\Mail\InquiryCopy;
use App\Models\CompanySettings;
use App\Models\Inquiry;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use RuntimeException;
use Throwable;

/**
 * Wysyła jeden mail o zapytaniu: kopię do firmy albo potwierdzenie do klienta. Każdy ma własne zadanie,
 * więc błąd jednego nie wysyła drugiego jeszcze raz.
 */
class SendInquiryMail implements ShouldQueue
{
    use Queueable;

    public int $tries = 7;

    /** Gdy serwer poczty zamilknie, biblioteka czeka dwa razy po limicie z config/mail.php: na odpowiedź i na pożegnanie. */
    public int $timeout = 180;

    /** Najwięcej potwierdzeń na jeden adres e-mail w godzinę (#90). Zapytanie ponad limit idzie normalnie, tylko bez maila do klienta. */
    public const CONFIRMATIONS_PER_HOUR = 3;

    public function __construct(public Inquiry $inquiry, public InquiryRecipient $recipient) {}

    public function handle(): void
    {
        try {
            $inquiry = $this->start();

            if ($inquiry !== null) {
                $this->send($inquiry);
            }
        } catch (Throwable $exception) {
            // Błędy poczty i bazy zawierają dane klienta, a trafiają do logu i do tabeli nieudanych zadań.
            throw new RuntimeException("Błąd przy wysyłce maila o zapytaniu {$this->inquiry->id} (".$exception::class.", {$exception->getCode()}).");
        }
    }

    /** @return list<int> przerwy przed kolejnymi próbami w sekundach, razem około 21 godzin */
    public function backoff(): array
    {
        return [60, 300, 1_800, 7_200, 21_600, 43_200];
    }

    public function failed(): void
    {
        Log::error('Mail o zapytaniu nie wyszedł.', ['external_ref' => $this->inquiry->external_ref, 'recipient' => $this->recipient->value]);
    }

    /**
     * Zapisuje początek wysyłki. Od tej chwili poprawka od klienta jest nowym zapytaniem, z własnymi mailami.
     *
     * @return ?Inquiry null, gdy dane klienta są już usunięte
     */
    private function start(): ?Inquiry
    {
        return DB::transaction(function (): ?Inquiry {
            $inquiry = Inquiry::query()->lockForUpdate()->findOrFail($this->inquiry->id);

            if ($inquiry->anonymized_at !== null) {
                return null;
            }

            if ($inquiry->mails_started_at === null) {
                $inquiry->update(['mails_started_at' => now()]);
            }

            return $inquiry;
        });
    }

    private function send(Inquiry $inquiry): void
    {
        $company = CompanySettings::current();
        // Gdy mail czekał na kolejną próbę, klient mógł już poprawić dane, a maile o poprawce wyszły wcześniej.
        $correction = Inquiry::query()->where('corrected_ref', $inquiry->external_ref)->value('external_ref');

        if ($this->recipient === InquiryRecipient::Customer) {
            if ($inquiry->email !== null && $correction === null) {
                $this->sendConfirmation($inquiry, $inquiry->email, $company);
            }
        } elseif ($company->email === null) {
            $this->fail('W danych firmy w panelu nie ma adresu e-mail, więc kopia zapytania nie wyszła.');
        } else {
            Mail::to($company->email)->send(new InquiryCopy($inquiry, $correction));
        }
    }

    /**
     * Formularzem można podać cudzy adres, więc potwierdzeń na jeden adres jest najwyżej kilka na godzinę.
     * Liczy się tylko mail, który wyszedł: nieudana próba nie zużywa limitu przed ponowieniem.
     * Klucz to skrót adresu, bo tabela pamięci podręcznej nie może trzymać danych klienta.
     */
    private function sendConfirmation(Inquiry $inquiry, string $email, CompanySettings $company): void
    {
        $key = 'inquiry-confirmation:'.hash('sha256', mb_strtolower($email));

        if (RateLimiter::tooManyAttempts($key, self::CONFIRMATIONS_PER_HOUR)) {
            Log::info('Potwierdzenie zapytania pominięte: limit na adres e-mail.', ['external_ref' => $inquiry->external_ref]);

            return;
        }

        Mail::to($email)->send(new InquiryConfirmation($inquiry, $company));
        RateLimiter::hit($key, 3_600);
    }
}
