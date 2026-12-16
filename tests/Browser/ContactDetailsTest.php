<?php

declare(strict_types=1);

use App\Models\CompanySettings;

beforeEach(function () {
    CompanySettings::current()->update([
        'pickup_address' => 'ul. Bardzo Długa Przykładowa 123/45, 00-000 Kamieniec Wrocławski',
        'phone' => '+48 600 100 200',
        'email' => 'bardzo.dlugi.adres.kontaktowy@wypozyczalnia-kamperow.example.com',
        'instagram_url' => 'https://example.com/ig',
        'legal_name' => 'Przykładowa Wypożyczalnia Kamperów Spółka z ograniczoną odpowiedzialnością',
        'nip' => '123-456-78-90',
        'regon' => '123456789',
    ]);
});

it('s17-1: telefon jest w nagłówku od 1280 px, węziej tylko w menu i stopce', function (int $width, string $display) {
    $page = visit('/')->resize($width, 900);

    expect($page->script('getComputedStyle(document.querySelector("header > div:first-child > a[href^=\'tel:\']")).display'))->toBe($display);
})->with([[390, 'none'], [1024, 'none'], [1279, 'none'], [1280, 'flex'], [1440, 'flex']]);

it('s00-1, s17-4: długie dane firmy nie wystają ze strony', function (string $path, int $width) {
    $page = visit($path)->resize($width, 900);

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width)
        ->and($page->script('[...document.querySelectorAll("footer address a, footer address p")].every((element) => element.scrollWidth <= element.closest("address").clientWidth + 1)'))->toBeTrue();
})->with(['/', '/strona-ktorej-nie-ma'])->with([320, 360, 390, 768, 1024, 1440]);

it('s17-2: telefon jest ostatni w menu i zamyka je po dotknięciu', function () {
    $page = visit('/')->resize(390, 900)->click('[data-menu-toggle]');

    expect($page->script('document.querySelector("#menu-mobile li:last-child a").getAttribute("href")'))->toBe('tel:+48600100200')
        ->and($page->script('document.querySelector("#menu-mobile li:last-child a").getBoundingClientRect().height'))->toBeGreaterThanOrEqual(44);

    $page->script('document.querySelector("#menu-mobile li:last-child a").addEventListener("click", (event) => event.preventDefault())');
    $page->click('#menu-mobile li:last-child a');
    expect($page->script('document.getElementById("menu-mobile").hidden'))->toBeTrue();
});
