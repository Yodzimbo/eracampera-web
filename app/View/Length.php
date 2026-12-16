<?php

declare(strict_types=1);

namespace App\View;

/**
 * Jedyne miejsce, które zamienia centymetry z bazy na metry na stronie.
 */
class Length
{
    public static function metres(int $centimetres): string
    {
        return number_format($centimetres / 100, 2, ',')."\u{00A0}m";
    }
}
