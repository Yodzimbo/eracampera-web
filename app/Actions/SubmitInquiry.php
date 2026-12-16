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
        return Inquiry::query()->updateOrCreate(['external_ref' => $data->externalRef], [
            'source' => $data->source,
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
            'landing_page' => $data->landingPage,
            'utm' => $data->utm,
        ]);
    }
}
