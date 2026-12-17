<?php

declare(strict_types=1);

use App\Enums\FaqLink;
use App\Models\FaqItem;
use Database\Seeders\DatabaseSeeder;

it('s00-1, s00-4: FAQ z rozwiniętymi odpowiedziami mieści się na ekranie i działa bez błędów', function (int $width) {
    $this->seed(DatabaseSeeder::class);
    $word = str_repeat('długiesłowo', 12);
    FaqItem::factory()->create(['question' => $word, 'answer' => "<p>{$word}</p><ul><li><p>{$word}</p></li></ul>", 'link' => FaqLink::Pricing]);

    $page = visit('/faq')->resize($width, 900)->assertVisible('main .btn[href$="/zapytanie"]')->assertNoSmoke();
    $page->script('document.querySelectorAll("details").forEach((item) => { item.open = true; })');

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);
})->with([320, 360, 390, 1440]);

it('s10-2: odpowiedź rozwija się dotknięciem i klawiaturą, a fokus jest widoczny', function () {
    FaqItem::factory()->create(['question' => 'Pierwsze?', 'answer' => '<p>Pierwsza odpowiedź.</p>']);
    FaqItem::factory()->create(['question' => 'Drugie?', 'answer' => '<p>Druga odpowiedź.</p>']);
    $isOpen = fn (int $item): string => "document.querySelectorAll('#rezerwacja details')[{$item}].open";

    $page = visit('/faq')->resize(390, 900)->assertDontSee('Pierwsza odpowiedź.');
    $page->click('#rezerwacja details:nth-of-type(1) summary')->assertSee('Pierwsza odpowiedź.')->assertDontSee('Druga odpowiedź.');

    $page->keys('#rezerwacja details:nth-of-type(1) summary', 'Tab');
    expect($page->script('document.activeElement.textContent.trim()'))->toBe('Drugie?')
        ->and($page->script('getComputedStyle(document.activeElement).outlineStyle'))->toBe('solid');

    $page->keys('#rezerwacja details:nth-of-type(2) summary', 'Enter')->assertSee('Druga odpowiedź.');
    $page->keys('#rezerwacja details:nth-of-type(2) summary', 'Space');
    expect($page->script($isOpen(1)))->toBeFalse()->and($page->script($isOpen(0)))->toBeTrue();
});

it('s10-1: link w spisie pokazuje grupę pod nagłówkiem strony', function () {
    $this->seed(DatabaseSeeder::class);

    $page = visit('/faq')->resize(390, 900)->click('nav[aria-label="Grupy pytań"] a[href="#kaucja"]')->assertFragmentIs('kaucja');
    $top = $page->script('document.querySelector("#kaucja-h2").getBoundingClientRect().top');

    expect($top)->toBeGreaterThanOrEqual($page->script('document.querySelector("header").getBoundingClientRect().bottom'))->toBeLessThan(900);
});
