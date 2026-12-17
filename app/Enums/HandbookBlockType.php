<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Wygląd jednego fragmentu rozdziału Księgi Pokładowej.
 */
enum HandbookBlockType: string implements HasLabel
{
    case Text = 'text';
    case Warning = 'warning';
    case EmergencyPhone = 'emergency_phone';

    public function getLabel(): string
    {
        return match ($this) {
            self::Text => 'Tekst',
            self::Warning => 'Ostrzeżenie w ramce',
            self::EmergencyPhone => 'Tekst z telefonem awaryjnym',
        };
    }
}
