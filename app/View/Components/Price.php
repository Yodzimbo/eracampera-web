<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\View\Component;

/**
 * Jedyne miejsce, które zamienia grosze na tekst. Używa go strona i panel.
 */
class Price extends Component
{
    public function __construct(public int $grosze) {}

    public static function format(int $grosze): string
    {
        $decimals = $grosze % 100 === 0 ? 0 : 2;
        // Zapis jak w makietach: „5000 zł”, odstęp dopiero od pięciu cyfr.
        $thousands = abs($grosze) >= 10_000_00 ? "\u{00A0}" : '';

        return number_format($grosze / 100, $decimals, ',', $thousands)."\u{00A0}zł";
    }

    public function render(): string
    {
        return '{{ \App\View\Components\Price::format($grosze) }}';
    }
}
