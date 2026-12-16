<?php

declare(strict_types=1);

namespace App\View;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Jedyna lista pozycji nagłówka, menu na telefonie i stopki (docs/design/mapa-witryny.md § 2).
 *
 * Pozycja pojawia się sama, gdy powstanie trasa o podanej tu nazwie. Dzięki temu żaden link
 * nie prowadzi do strony, której nie ma. Klucz to etykieta z lang/pl/navigation.php.
 */
class Navigation
{
    private const array HEADER = [
        'campers' => 'campers.index',
        'pricing' => 'pricing',
        'how_it_works' => 'how-it-works',
        'faq' => 'faq',
        'about' => 'about',
        'contact' => 'contact',
    ];

    private const array MOBILE_MENU = self::HEADER + [
        'handbook' => 'handbook.index',
    ];

    private const array FOOTER = [
        'campers' => [
            'fleet' => 'campers.index',
            'pricing' => 'pricing',
            'equipment' => 'pricing#dodatki',
            'inquiry' => 'inquiries.create',
        ],
        'before_trip' => [
            'how_it_works' => 'how-it-works',
            'faq' => 'faq',
            'handbook' => 'handbook.index',
            'about' => 'about',
        ],
    ];

    /** @return array<string, string> etykieta => adres */
    public function header(): array
    {
        return $this->links(self::HEADER);
    }

    /** @return array<string, string> etykieta => adres */
    public function mobileMenu(): array
    {
        return $this->links(self::MOBILE_MENU);
    }

    /** @return array<string, array<string, string>> kolumna => (etykieta => adres), bez pustych kolumn */
    public function footer(): array
    {
        return array_filter(array_map($this->links(...), self::FOOTER));
    }

    /**
     * Adres strony albo null, dopóki nie ma jej trasy. Dla linków spoza menu, np. z kafla kampera do jego karty.
     *
     * @param  array<string, string>|string  $parameters
     */
    public static function urlTo(string $route, array|string $parameters = []): ?string
    {
        return Route::has($route) ? route($route, $parameters) : null;
    }

    /**
     * @param  array<string, string>  $routes  klucz etykiety => nazwa trasy, z sekcją strony po „#”
     * @return array<string, string>
     */
    private function links(array $routes): array
    {
        $links = [];

        foreach ($routes as $key => $target) {
            $route = Str::before($target, '#');

            if (Route::has($route)) {
                $links[(string) __("navigation.links.{$key}")] = route($route).Str::after($target, $route);
            }
        }

        return $links;
    }
}
