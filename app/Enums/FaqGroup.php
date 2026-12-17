<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Grupy pytań w kolejności najmu. Nagłówki sekcji są w lang/pl/faq.php.
 */
enum FaqGroup: string implements HasLabel
{
    case Booking = 'booking';
    case Driver = 'driver';
    case Deposit = 'deposit';
    case Equipment = 'equipment';
    case OnTheRoad = 'on_the_road';
    case Returning = 'returning';

    public function getLabel(): string
    {
        return match ($this) {
            self::Booking => 'Rezerwacja',
            self::Driver => 'Kierowca',
            self::Deposit => 'Kaucja i ubezpieczenie',
            self::Equipment => 'Wyposażenie',
            self::OnTheRoad => 'W trasie',
            self::Returning => 'Zwrot',
        };
    }

    /** Adres sekcji, np. /faq#kaucja. */
    public function anchor(): string
    {
        return match ($this) {
            self::Booking => 'rezerwacja',
            self::Driver => 'kierowca',
            self::Deposit => 'kaucja',
            self::Equipment => 'wyposazenie',
            self::OnTheRoad => 'w-trasie',
            self::Returning => 'zwrot',
        };
    }
}
