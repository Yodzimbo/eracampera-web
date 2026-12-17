<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Stan wysyłki zapytania do Vanyard. Widzi go tylko obsługa.
 */
enum InquiryStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Sent = 'sent';
    case Duplicate = 'duplicate';
    case Retrying = 'retrying';
    case Failed = 'failed';

    public function isDelivered(): bool
    {
        return $this === self::Sent || $this === self::Duplicate;
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Oczekuje',
            self::Sent => 'Wysłane',
            self::Duplicate => 'Duplikat',
            self::Retrying => 'Ponawianie',
            self::Failed => 'Błąd do sprawdzenia',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Sent, self::Duplicate => 'success',
            self::Retrying => 'warning',
            self::Failed => 'danger',
        };
    }
}
