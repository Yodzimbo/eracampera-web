<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Dokumenty prawne, w kolejności ze stopki. Wzór umowy jest plikiem PDF na stronie warunków najmu (D66), reszta to strony.
 */
enum LegalDocumentKey: string implements HasLabel
{
    case RentalTerms = 'rental_terms';
    case RentalAgreement = 'rental_agreement';
    case SiteTerms = 'site_terms';
    case PrivacyPolicy = 'privacy_policy';
    case CookiePolicy = 'cookie_policy';

    public function getLabel(): string
    {
        return (string) __("legal.names.{$this->value}");
    }

    public function isFile(): bool
    {
        return $this === self::RentalAgreement;
    }

    /** Adres, pod którym klient znajdzie dokument. */
    public function url(): string
    {
        return match ($this) {
            self::RentalTerms => route('legal.rental-terms'),
            self::RentalAgreement => route('legal.rental-terms').'#wzor-umowy',
            self::SiteTerms => route('legal.site-terms'),
            self::PrivacyPolicy => route('legal.privacy-policy'),
            self::CookiePolicy => route('legal.cookie-policy'),
        };
    }
}
