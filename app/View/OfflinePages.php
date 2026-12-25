<?php

declare(strict_types=1);

namespace App\View;

/**
 * Strony, które przeglądarka może zapamiętać na czas bez sieci (brief § 7). Lista jest zamknięta:
 * formularza zapytania, potwierdzenia i panelu tu nie ma i nie może być.
 */
class OfflinePages
{
    /** Działają bez sieci od pierwszej wizyty, nawet jeśli klient ich nie otwierał (s12-3, s13-3, s16-1). */
    private const array ALWAYS = ['offline', 'handbook.index', 'contact'];

    /** Działają, jeśli klient już na nich był. Karty kamperów dochodzą osobno. */
    private const array VISITED = [
        'home', 'campers.index', 'pricing', 'how-it-works', 'rental-rules', 'faq', 'about',
        'legal.rental-terms', 'legal.site-terms', 'legal.privacy-policy', 'legal.cookie-policy',
    ];

    /**
     * Ustawienia dla resources/js/service-worker.js. Nowa wersja plików zmienia treść skryptu, więc przeglądarka sama go wymienia.
     *
     * @return array{offline: string, always: list<string>, visited: list<string>, campers: string, comparison: string, assets: list<string>}
     */
    public static function settings(): array
    {
        return [
            'offline' => self::path('offline'),
            'always' => array_map(self::path(...), self::ALWAYS),
            'visited' => array_map(self::path(...), self::VISITED),
            'campers' => self::path('campers.index').'/',
            'comparison' => self::path('campers.compare'),
            'assets' => [...self::builtAssets(), '/images/logo-badge.png'],
        ];
    }

    private static function path(string $route): string
    {
        return route($route, absolute: false);
    }

    /**
     * Style, skrypty i krój pisma. Starszy format kroju (woff) pomijamy: przeglądarka, która zna ten mechanizm, zna też woff2.
     *
     * @return list<string>
     */
    private static function builtAssets(): array
    {
        $manifest = public_path('build/manifest.json');

        // Bez zbudowanych plików (npm run dev) zostają same strony.
        if (! is_file($manifest)) {
            return [];
        }

        $files = array_column((array) json_decode((string) file_get_contents($manifest), true, flags: JSON_THROW_ON_ERROR), 'file');

        return array_values(array_map(
            fn (string $file): string => "/build/{$file}",
            array_filter($files, fn (string $file): bool => preg_match('/\.(css|js|woff2)$/', $file) === 1),
        ));
    }
}
