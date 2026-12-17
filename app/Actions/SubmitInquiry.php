<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\InquiryData;
use App\Enums\InquiryRecipient;
use App\Enums\InquiryStatus;
use App\Jobs\SendInquiryMail;
use App\Jobs\SendInquiryToVanyard;
use App\Models\Inquiry;
use Illuminate\Support\Facades\DB;

/**
 * Zapisuje zapytanie w bazie i w tej samej transakcji dodaje do kolejki jego wysyłkę do Vanyard i maile.
 * Ponowna wysyłka z tym samym numerem zgłoszenia nie tworzy drugiego zapytania, ale klient, do którego nie dotarła
 * odpowiedź, mógł poprawić dane. Poprawka zmienia zapytanie, dopóki nie zaczęło ono iść do Vanyard albo mailem.
 */
class SubmitInquiry
{
    public function handle(InquiryData $data): Inquiry
    {
        return DB::transaction(fn (): Inquiry => $this->save($data->externalRef, $data));
    }

    private function save(string $externalRef, InquiryData $data, ?Inquiry $corrected = null): Inquiry
    {
        $details = [...$data->details(), 'consented_at' => now()];

        // Źródło zapytania zostaje z pierwszej wysyłki: do następnej sesja mogła już wygasnąć.
        $inquiry = Inquiry::query()->firstOrCreate(['external_ref' => $externalRef], [
            ...$details,
            'source' => $corrected->source ?? $data->source,
            'landing_page' => $corrected === null ? $data->landingPage : $corrected->landing_page,
            'utm' => $corrected->utm ?? $data->utm,
            'corrected_ref' => $corrected?->external_ref,
            'vanyard_status' => InquiryStatus::Pending,
        ]);

        if ($inquiry->wasRecentlyCreated) {
            SendInquiryToVanyard::dispatch($inquiry);
            // Bez sprawdzania e-maila: klient może go jeszcze dopisać, zanim zadanie ruszy.
            SendInquiryMail::dispatch($inquiry, InquiryRecipient::Company);
            SendInquiryMail::dispatch($inquiry, InquiryRecipient::Customer);

            return $inquiry;
        }

        $inquiry = Inquiry::query()->lockForUpdate()->findOrFail($inquiry->id);

        if ($inquiry->isClosedFor($data)) {
            return $this->save($inquiry->nextRef(), $data, $inquiry->confirmed_at === null ? $inquiry : null);
        }

        if (! $inquiry->isLocked()) {
            $inquiry->update($details);
        }

        return $inquiry;
    }
}
