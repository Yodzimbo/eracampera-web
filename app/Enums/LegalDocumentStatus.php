<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Projekt widzi tylko obsługa, w podglądzie w panelu.
 */
enum LegalDocumentStatus: string implements HasColor, HasLabel
{
    case Draft = 'draft';
    case Approved = 'approved';

    public function getLabel(): string
    {
        return match ($this) {
            self::Draft => 'Projekt',
            self::Approved => 'Zatwierdzony przez prawnika',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Approved => 'success',
        };
    }
}
