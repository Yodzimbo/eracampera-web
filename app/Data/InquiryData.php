<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\InquirySource;
use App\Models\Camper;

/**
 * Sprawdzone dane z formularza zapytania, gotowe do zapisu.
 */
readonly class InquiryData
{
    /**
     * @param  string  $pickupDate  „RRRR-MM-DD”, jak $returnDate
     * @param  ?Camper  $camper  null znaczy „Bez znaczenia”
     * @param  array<string, string>  $utm
     */
    public function __construct(
        public string $externalRef,
        public InquirySource $source,
        public ?Camper $camper,
        public string $pickupDate,
        public string $returnDate,
        public int $flexibleDays,
        public int $people,
        public string $name,
        public ?string $email,
        public ?string $phone,
        public ?string $message,
        public ?string $landingPage = null,
        public array $utm = [],
    ) {}

    /**
     * To, co wpisał klient, w kolumnach zapytania.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        return [
            'camper_name' => $this->camper?->name,
            'camper_class' => $this->camper?->class_key,
            'pickup_date' => $this->pickupDate,
            'return_date' => $this->returnDate,
            'flexible_days' => $this->flexibleDays,
            'people' => $this->people,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'message' => $this->message,
        ];
    }
}
