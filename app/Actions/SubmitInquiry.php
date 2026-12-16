<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\InquiryData;
use App\Models\Inquiry;

/**
 * Zapisuje zapytanie w bazie. Ten sam numer zgłoszenia to zawsze jedno zapytanie, z danymi z ostatniej wysyłki:
 * klient, do którego nie dotarła odpowiedź, mógł je przed ponowną próbą poprawić.
 */
class SubmitInquiry
{
    public function handle(InquiryData $data): Inquiry
    {
        $details = [
            'camper_name' => $data->camper?->name,
            'camper_class' => $data->camper?->class_key,
            'pickup_date' => $data->pickupDate,
            'return_date' => $data->returnDate,
            'flexible_days' => $data->flexibleDays,
            'people' => $data->people,
            'name' => $data->name,
            'email' => $data->email,
            'phone' => $data->phone,
            'message' => $data->message,
            'consented_at' => now(),
        ];

        // Źródło zapytania zostaje z pierwszej wysyłki: do drugiej sesja mogła już wygasnąć.
        $inquiry = Inquiry::query()->createOrFirst(['external_ref' => $data->externalRef], [
            ...$details,
            'source' => $data->source,
            'landing_page' => $data->landingPage,
            'utm' => $data->utm,
        ]);

        if (! $inquiry->wasRecentlyCreated) {
            $inquiry->update($details);
        }

        return $inquiry;
    }
}
