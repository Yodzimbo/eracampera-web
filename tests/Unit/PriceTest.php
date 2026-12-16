<?php

declare(strict_types=1);

use App\View\Components\Price;

it('zamienia grosze na tekst', function (int $grosze, string $expected) {
    expect(Price::format($grosze))->toBe(str_replace(' ', "\u{00A0}", $expected));
})->with([
    'pełne złote' => [400_00, '400 zł'],
    'z groszami' => [49_50, '49,50 zł'],
    'cztery cyfry bez odstępu' => [5000_00, '5000 zł'],
    'pięć cyfr z odstępem' => [12500_00, '12 500 zł'],
    'zero' => [0, '0 zł'],
]);
