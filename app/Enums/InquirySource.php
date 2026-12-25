<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Formularz, z którego przyszło zapytanie.
 */
enum InquirySource: string implements HasLabel
{
    case InquiryPage = 'inquiry_page';
    case CamperPage = 'camper_page';
    case HomePage = 'home_page';

    public function getLabel(): string
    {
        return match ($this) {
            self::InquiryPage => 'Strona zapytania',
            self::CamperPage => 'Karta kampera',
            self::HomePage => 'Strona główna',
        };
    }
}
