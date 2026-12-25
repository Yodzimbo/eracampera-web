<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PetPolicy: string implements HasLabel
{
    case NotAllowed = 'not_allowed';
    case WithConsent = 'with_consent';

    public function getLabel(): string
    {
        return match ($this) {
            self::NotAllowed => 'Nie przyjmujemy',
            self::WithConsent => 'Po zgłoszeniu w zapytaniu',
        };
    }
}
