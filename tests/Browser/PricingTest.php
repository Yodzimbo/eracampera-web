<?php

declare(strict_types=1);

use App\Models\Season;
use App\Models\User;
use Database\Seeders\SeasonSeeder;

it('pokazuje cennik bez przewijania w bok i bez błędów', function (int $width) {
    $this->seed(SeasonSeeder::class);

    $page = visit('/cennik')->resize($width, 900);

    $page->assertSee('Sezon wysoki')->assertNoSmoke();

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width)
        // Krój i kolor z tokenów: dowód, że style się wczytały.
        ->and($page->script('getComputedStyle(document.body).fontFamily'))->toContain('Albert Sans')
        ->and($page->script('getComputedStyle(document.body).backgroundColor'))->toBe('rgb(246, 241, 234)');
})->with([320, 360, 390, 1440]);

it('obsługa zmienia cenę w panelu i widzi ją w cenniku', function () {
    $this->seed(SeasonSeeder::class);
    User::factory()->staff()->create(['email' => 'obsluga@example.com']);
    $season = Season::query()->where('name', 'Sezon niski')->sole();

    $page = visit('/admin/login')
        ->fill('input[type=email]', 'obsluga@example.com')
        ->fill('input[type=password]', 'password')
        // Ten sam napis ma nagłówek strony, dlatego selektor, a nie tekst.
        ->click('button[type=submit]')
        ->assertSee('Sezony i ceny')
        ->assertPathIs('/admin');

    $page->navigate('/cennik')->assertSee("od 400\u{00A0}zł");

    // Wejście pod adres, a nie kliknięcie w listę: test czeka wtedy na pełne wczytanie formularza.
    $page->navigate("/admin/seasons/{$season->id}/edit")
        ->fill('input[id*=price_per_day_grosze]', '425.50')
        ->press('Zapisz')
        ->assertSee('Zapisano zmiany');

    $page->navigate('/cennik')->assertSee("od 425,50\u{00A0}zł");
});
