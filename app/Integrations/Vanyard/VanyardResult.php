<?php

declare(strict_types=1);

namespace App\Integrations\Vanyard;

use App\Enums\InquiryStatus;

/**
 * Wynik jednej próby wysyłki.
 */
readonly class VanyardResult
{
    /**
     * @param  ?int  $code  kod odpowiedzi, null gdy jej nie było
     * @param  ?string  $id  identyfikator zgłoszenia w Vanyard
     * @param  int  $retryAfter  o tyle sekund Vanyard prosi poczekać
     */
    public function __construct(
        public InquiryStatus $status,
        public ?int $code = null,
        public ?string $message = null,
        public ?string $id = null,
        public int $retryAfter = 0,
    ) {}
}
