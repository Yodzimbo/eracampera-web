<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Kategoria prawa jazdy potrzebna do prowadzenia kampera.
 */
enum LicenceCategory: string implements HasLabel
{
    case B = 'B';
    case C1 = 'C1';

    public function getLabel(): string
    {
        return "kat. {$this->value}";
    }
}
