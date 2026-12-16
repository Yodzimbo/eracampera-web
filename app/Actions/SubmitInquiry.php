<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\InquiryData;
use App\Models\Inquiry;

/**
 * Zapisuje zapytanie w bazie. Ten sam numer zgłoszenia wysłany drugi raz zwraca zapytanie, które już jest.
 */
class SubmitInquiry
{
    public function handle(InquiryData $data): Inquiry
    {
        return Inquiry::query()->createOrFirst(['external_ref' => $data->externalRef], [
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
