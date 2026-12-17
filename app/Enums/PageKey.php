<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Strony o stałym układzie, których teksty i zdjęcia zmienia obsługa.
 */
enum PageKey: string implements HasLabel
{
    case Home = 'home';
    case HowItWorks = 'how_it_works';
    case About = 'about';
    case Contact = 'contact';

    public function getLabel(): string
    {
        return match ($this) {
            self::Home => 'Strona główna',
            self::HowItWorks => 'Jak to działa',
            self::About => 'O nas',
            self::Contact => 'Kontakt',
        };
    }

    public function routeName(): string
    {
        return match ($this) {
            self::Home => 'home',
            self::HowItWorks => 'how-it-works',
            self::About => 'about',
            self::Contact => 'contact',
        };
    }
}
