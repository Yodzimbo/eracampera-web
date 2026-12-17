<?php

declare(strict_types=1);

use Database\Seeders\DatabaseSeeder;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

it('s00-1, s00-4: strony z treścią mieszczą się na ekranie i działają bez błędów', function (string $path, int $width) {
    $page = visit($path)->resize($width, 900)->assertVisible('main .btn[href$="/zapytanie"]')->assertNoSmoke();

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);
})->with(['/jak-to-dziala', '/o-nas', '/kontakt'])->with([320, 360, 390, 1440]);

it('s12-1, s00-4: z kontaktu klawiaturą przechodzi się do zapytania, a fokus jest widoczny', function () {
    $page = visit('/kontakt')->keys('main a[href^="mailto:"]', 'Tab');

    expect($page->script('document.activeElement.getAttribute("href")'))->toEndWith('/zapytanie')
        ->and($page->script('getComputedStyle(document.activeElement).outlineStyle'))->toBe('solid');
    $page->keys('main a.btn[href$="/zapytanie"]', 'Enter')->assertPathIs('/zapytanie');
});

it('s12-2: adres #dojazd pokazuje sekcję pod nagłówkiem', function () {
    $page = visit('/kontakt#dojazd')->assertVisible('#dojazd');
    $top = $page->script('document.querySelector("#dojazd-h2").getBoundingClientRect().top');
    $header = $page->script('document.querySelector("header").getBoundingClientRect().bottom');

    expect($top)->toBeGreaterThanOrEqual($header)->toBeLessThan($page->script('window.innerHeight'));
});
