<?php

declare(strict_types=1);

use App\View\PhoneNumber;

it('zamienia numer na link, z polskim kierunkowym, gdy go brakuje', function (string $phone, string $href) {
    expect(PhoneNumber::href($phone))->toBe($href);
})->with([
    ['600 100 200', 'tel:+48600100200'],
    ['+48 600-100-200', 'tel:+48600100200'],
    ['+49 (30) 1234567', 'tel:+49301234567'],
]);
