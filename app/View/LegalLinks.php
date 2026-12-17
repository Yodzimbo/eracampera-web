<?php

declare(strict_types=1);

namespace App\View;

use App\Enums\LegalDocumentKey;
use App\Models\LegalDocument;

/**
 * Linki do dokumentów, które klient może otworzyć. Bez zatwierdzenia przez prawnika linku nie ma.
 */
readonly class LegalLinks
{
    /** @param  list<LegalDocumentKey>  $available */
    private function __construct(private array $available) {}

    public static function current(): self
    {
        $approved = LegalDocument::query()->approved()->get(['key'])->map(fn (LegalDocument $document): LegalDocumentKey => $document->key);

        return new self(array_values(array_filter(LegalDocumentKey::cases(), fn (LegalDocumentKey $key): bool => $approved->contains($key)
            // Wzór umowy jest na stronie warunków najmu, więc bez niej nie ma go gdzie pokazać (s14-4).
            && ($key !== LegalDocumentKey::RentalAgreement || $approved->contains(LegalDocumentKey::RentalTerms)))));
    }

    /** @return array<string, string> nazwa => adres, w kolejności ze stopki */
    public function all(): array
    {
        $links = [];

        foreach ($this->available as $key) {
            $links[$key->getLabel()] = $key->url();
        }

        return $links;
    }

    public function has(LegalDocumentKey $key): bool
    {
        return in_array($key, $this->available, strict: true);
    }

    public function url(LegalDocumentKey $key): ?string
    {
        return $this->has($key) ? $key->url() : null;
    }
}
