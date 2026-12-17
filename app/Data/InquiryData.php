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
}
