<?php

declare(strict_types=1);

use Database\Seeders\SeasonSeeder;

it('s00-1: pokazuje stronę główną bez przewijania w bok i bez błędów', function (int $width) {
    $this->seed(SeasonSeeder::class);

    $page = visit('/')->resize($width, 900);

    $page->assertSee('Wynajem kamperów Wrocław')->assertSee('Sezon wysoki')->assertNoSmoke();

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width)
        ->and($page->script('getComputedStyle(document.body).fontFamily'))->toContain('Albert Sans');
})->with([320, 360, 390, 1440]);

it('s00-4: przejście do cennika działa z klawiatury i ma widoczny fokus', function () {
    $this->seed(SeasonSeeder::class);

    $page = visit('/');

    $page->keys('#tresc', 'Tab');

    expect($page->script('document.activeElement.textContent.trim()'))->toBe('Zobacz cennik i warunki')
        ->and($page->script('getComputedStyle(document.activeElement).outlineStyle'))->toBe('solid')
        ->and($page->script('getComputedStyle(document.activeElement).outlineWidth'))->toBe('2px');

    $page->keys('.btn-dark', 'Enter')->assertPathIs('/cennik');
});
