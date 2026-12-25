<?php

declare(strict_types=1);

namespace App\View;

use App\Enums\LegalDocumentKey;
use App\Models\Camper;
use App\Models\LegalDocument;

/**
 * Strony dla wyszukiwarki: kolumna „W mapie witryny” w docs/design/mapa-witryny.md § 1.
 * Porównania, potwierdzenia, strony offline i PDF umowy tu nie ma, bo mają noindex albo nie są stroną.
 */
class SitemapPages
{
    private const array ROUTES = [
        'home', 'campers.index', 'pricing', 'how-it-works', 'rental-rules', 'faq', 'handbook.index', 'about', 'contact', 'inquiries.create',
    ];

    /**
     * Pełne adresy, w kolejności menu: najpierw stałe strony, potem kampery, na końcu zatwierdzone dokumenty.
     *
     * @return list<string>
     */
    public static function urls(): array
    {
        $campers = Camper::query()->published()->orderBy('position')->pluck('slug')
            ->map(fn (string $slug): string => route('campers.show', $slug));

        $documents = LegalDocument::query()->approved()->get()
            ->reject(fn (LegalDocument $document): bool => $document->key->isFile())
            ->sortBy(fn (LegalDocument $document): int|false => array_search($document->key, LegalDocumentKey::cases(), true))
            ->map(fn (LegalDocument $document): string => $document->key->url());

        return [
            ...array_map(fn (string $route): string => route($route), self::ROUTES),
            ...$campers->values()->all(),
            ...$documents->values()->all(),
        ];
    }
}
