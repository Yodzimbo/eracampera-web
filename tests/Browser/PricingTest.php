<?php

declare(strict_types=1);

use App\Enums\PetPolicy;
use App\Models\Addon;
use App\Models\IncludedItem;
use App\Models\RentalTerms;
use App\Models\Season;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SeasonSeeder;
use PragmaRX\Google2FA\Google2FA;

it('pokazuje cennik bez przewijania w bok i bez błędów', function (int $width) {
    $this->seed(DatabaseSeeder::class);
    RentalTerms::current()->update(['service_fee_grosze' => 200_00, 'pet_policy' => PetPolicy::WithConsent]);
    Addon::query()->update(['price_grosze' => 80_00, 'unit' => 'za komplet']);

    $page = visit('/cennik')->resize($width, 900);

    $page->assertSee('Sezon wysoki')->assertSee('Poznajesz zasady')->assertNoSmoke();

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width)
        // Krój i kolor z tokenów: dowód, że style się wczytały.
        ->and($page->script('getComputedStyle(document.body).fontFamily'))->toContain('Albert Sans')
        ->and($page->script('getComputedStyle(document.body).backgroundColor'))->toBe('rgb(246, 241, 234)');
})->with([320, 360, 390, 1440]);

it('s00-1: długie słowo z panelu łamie się zamiast rozpychać cennik', function () {
    $this->seed(DatabaseSeeder::class);
    $long = str_repeat('dane-producenta', 4);
    Season::query()->where('name', 'Sezon niski')->update(['name' => $long]);
    IncludedItem::query()->where('position', 1)->update(['name' => $long]);
    Addon::query()->where('position', 1)->update(['name' => $long, 'description' => $long, 'price_grosze' => 80_00, 'unit' => $long]);
    RentalTerms::current()->update(['mileage_limit' => $long, 'extra_charges' => [['name' => $long, 'amount_grosze' => 150_00, 'unit' => $long]]]);

    $page = visit('/cennik')->resize(320, 800)->assertSee('Poznajesz zasady');

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual(320);
});

it('s09-3: adres z kotwicą otwiera sekcję pod nagłówkiem', function (string $anchor, int $width) {
    $this->seed(DatabaseSeeder::class);

    $page = visit("/cennik#{$anchor}")->resize($width, 900)->assertSee('Cennik wynajmu kampera');
    // Po zmianie rozmiaru okna wchodzimy pod adres jeszcze raz, jak klient z linku.
    $page->script("location.hash = ''; location.hash = '{$anchor}'");

    $top = $page->script("Math.round(document.getElementById('{$anchor}').getBoundingClientRect().top - document.querySelector('header').getBoundingClientRect().bottom)");

    expect($top)->toBeGreaterThanOrEqual(-1)->toBeLessThanOrEqual(1);
})->with(['dodatki', 'przyklad', 'warunki'])->with([390, 1440]);

it('s00-2: są trzy rozmiary pisma, a sekcje dzieli stały odstęp', function (int $width, int $gap) {
    $this->seed(DatabaseSeeder::class);
    $page = visit('/cennik')->resize($width, 900);

    expect($page->script(<<<'JS'
        [...new Set([...document.querySelectorAll('main *')]
            .filter((element) => element.checkVisibility() && [...element.childNodes].some((node) => node.nodeType === 3 && node.textContent.trim()))
            .map((element) => getComputedStyle(element).fontSize))].length
        JS))->toBe(3)
        ->and($page->script('[...new Set([...document.querySelectorAll("main section")].map((section) => getComputedStyle(section).paddingTop))].join()'))->toBe("{$gap}px");
})->with([[390, 48], [1440, 72]]);

it('obsługa zmienia terminy sezonu w panelu i widzi je w cenniku', function () {
    $this->seed(DatabaseSeeder::class);
    $this->actingAs(User::factory()->staff()->create());
    $season = Season::query()->where('name', 'Sezon niski')->sole();

    $page = visit("/admin/seasons/{$season->id}/edit")
        ->fill('li:nth-child(2) input[id*=periods][id$=to]', '15.03')
        ->press('Zapisz')
        ->assertSee('Zapisano zmiany');

    $page->navigate('/cennik')->assertSee('7 stycznia – 15 marca');
    $page->navigate('/admin/seasons')->assertSee('Dni bez sezonu: 16–31 marca.');
});

it('obsługa zmienia cenę w panelu i widzi ją w cenniku', function () {
    $this->seed(SeasonSeeder::class);
    User::factory()->staff()->create(['email' => 'obsluga@example.com']);
    $season = Season::query()->where('name', 'Sezon niski')->sole();

    $page = visit('/admin/login')
        ->fill('input[type=email]', 'obsluga@example.com')
        ->fill('input[type=password]', 'password')
        // Ten sam napis ma nagłówek strony, dlatego selektor, a nie tekst.
        ->click('button[type=submit]')
        // Panel sam wysyła formularz po wpisaniu szóstej cyfry kodu.
        ->fill('input[autocomplete=one-time-code]', app(Google2FA::class)->getCurrentOtp('JBSWY3DPEHPK3PXP'))
        ->assertSee('Sezony i ceny')
        ->assertPathIs('/admin');

    $page->navigate('/cennik')->assertSee("400\u{00A0}zł");

    // Wejście pod adres, a nie kliknięcie w listę: test czeka wtedy na pełne wczytanie formularza.
    $page->navigate("/admin/seasons/{$season->id}/edit")
        ->fill('input[id*=price_per_day_grosze]', '425.50')
        ->press('Zapisz')
        ->assertSee('Zapisano zmiany');

    $page->navigate('/cennik')->assertSee("425,50\u{00A0}zł");
});
