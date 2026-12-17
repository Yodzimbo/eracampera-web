<?php

declare(strict_types=1);

use App\Enums\HandbookBlockType;
use App\Models\HandbookChapter;
use Database\Seeders\DatabaseSeeder;

it('s00-1: Księga mieści się na ekranie i działa bez błędów', function (int $width) {
    $this->seed(DatabaseSeeder::class);
    $word = str_repeat('długiesłowo', 7);
    HandbookChapter::factory()->create([
        'title' => $word, 'short_title' => str_repeat('ż', 40), 'checklist' => [$word],
        'blocks' => array_map(fn (HandbookBlockType $type): array => ['type' => $type->value, 'title' => $word, 'text' => $word], HandbookBlockType::cases()),
    ]);

    $page = visit('/ksiega-pokladowa')->resize($width, 900)->assertVisible('main .btn[href$="/zapytanie"]')->assertNoSmoke();

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);
})->with([320, 360, 390, 1440]);

it('s13-2: adres #awaria otwiera rozdział z telefonem awaryjnym widocznym od razu', function (int $width, int $height) {
    $this->seed(DatabaseSeeder::class);

    $page = visit('/ksiega-pokladowa#awaria')->resize($width, $height);
    $page->script('document.querySelector("#awaria").scrollIntoView()');
    $box = fn (string $selector): array => $page->script("(() => { const box = document.querySelector('{$selector}').getBoundingClientRect(); return [box.top, box.bottom]; })()");

    expect($box('#awaria-h2')[0])->toBeGreaterThanOrEqual($box('header')[1])
        ->and($box('#awaria a[href^="tel:"]')[1])->toBeLessThanOrEqual($height);
})->with([[320, 568], [390, 844], [1440, 900]]);

it('s13-1, s00-4: spis działa z klawiatury, a fokus jest widoczny', function () {
    $this->seed(DatabaseSeeder::class);

    $page = visit('/ksiega-pokladowa')->resize(390, 844);
    $page->keys('a[href="#toaleta"]', 'Tab');
    expect($page->script('document.activeElement.getAttribute("href")'))->toBe('#truma')
        ->and($page->script('getComputedStyle(document.activeElement).outlineStyle'))->toBe('solid');

    $page->keys('a[href="#truma"]', 'Enter')->assertFragmentIs('truma');
    expect($page->script('document.querySelector("#truma-h2").getBoundingClientRect().top'))->toBeLessThan(844);
});
