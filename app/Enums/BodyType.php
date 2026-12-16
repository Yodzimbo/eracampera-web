<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Typ zabudowy kampera.
 */
enum BodyType: string implements HasLabel
{
    case SemiIntegrated = 'semi_integrated';
    case Alcove = 'alcove';

    public function getLabel(): string
    {
        return match ($this) {
            self::SemiIntegrated => 'półintegra',
            self::Alcove => 'alkowa',
        };
    }

    /**
     * Wartość w adresie listy kamperów: /kampery?typ=polintegra.
     */
    public function urlKey(): string
    {
        return match ($this) {
            self::SemiIntegrated => 'polintegra',
            self::Alcove => 'alkowa',
        };
    }
}
