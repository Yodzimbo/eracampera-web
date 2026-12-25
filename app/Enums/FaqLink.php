<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Link pod odpowiedzią. Obsługa wybiera cel z listy, więc nie wpisze adresu, którego nie ma.
 */
enum FaqLink: string implements HasLabel
{
    case Pricing = 'pricing';
    case Addons = 'addons';
    case Campers = 'campers';
    case HowItWorks = 'how_it_works';
    case RentalRules = 'rental_rules';
    case Directions = 'directions';
    case Contact = 'contact';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pricing => 'Zobacz cennik i warunki',
            self::Addons => 'Zobacz dodatki',
            self::Campers => 'Zobacz kampery',
            self::HowItWorks => 'Zobacz, jak to działa',
            self::RentalRules => 'Zobacz zasady najmu',
            self::Directions => 'Zobacz dojazd',
            self::Contact => 'Zobacz kontakt',
        };
    }

    public function url(): string
    {
        return match ($this) {
            self::Pricing => route('pricing'),
            self::Addons => route('pricing').'#dodatki',
            self::Campers => route('campers.index'),
            self::HowItWorks => route('how-it-works'),
            self::RentalRules => route('rental-rules'),
            self::Directions => route('contact').'#dojazd',
            self::Contact => route('contact'),
        };
    }
}
