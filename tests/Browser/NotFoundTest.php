<?php

declare(strict_types=1);

it('s00-1, s15-1: pokazuje stronę 404 bez przewijania w bok', function (int $width, string $path) {
    $page = visit($path)->resize($width, 900);

    $page->assertSee('Nie ma takiej strony')->assertSee('Zobacz cennik')->assertNoSmoke();

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width)
        ->and($page->script('getComputedStyle(document.body).fontFamily'))->toContain('Albert Sans');
})->with([320, 360, 390, 1440])->with([
    'krótki adres' => '/strona-ktorej-nie-ma',
    'bardzo długi adres' => '/'.str_repeat('bardzodlugiadres', 15),
]);

it('s00-4: link do cennika działa z klawiatury i ma widoczny fokus', function () {
    $page = visit('/strona-ktorej-nie-ma');

    $page->keys('#tresc', 'Tab');

    expect($page->script('document.activeElement.textContent.trim()'))->toBe('Zobacz cennik')
        ->and($page->script('getComputedStyle(document.activeElement).outlineStyle'))->toBe('solid')
        ->and($page->script('getComputedStyle(document.activeElement).outlineWidth'))->toBe('2px');

    $page->keys('.tlink', 'Enter')->assertPathIs('/cennik')->assertSee('Cennik wynajmu kampera');
});
