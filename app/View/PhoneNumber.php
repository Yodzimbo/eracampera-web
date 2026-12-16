<?php

declare(strict_types=1);

namespace App\View;

/**
 * Zamienia numer wpisany w panelu na adres „tel:”. Numer bez kierunkowego jest polski,
 * a z „+48” da się zadzwonić także z zagranicy.
 */
class PhoneNumber
{
    public static function href(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        return str_starts_with($phone, '+') ? "tel:+{$digits}" : "tel:+48{$digits}";
    }
}
