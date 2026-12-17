<?php

declare(strict_types=1);

use App\Enums\PageKey;
use App\Models\Page;
use Database\Seeders\DatabaseSeeder;

const DATE_ERRORS = 'document.querySelectorAll("main .err").length';

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->pickup = now()->addMonths(2)->toDateString();
    $this->return = now()->addMonths(2)->addDays(10)->toDateString();
});

it('s00-1: strona główna nie przewija się w bok, także z błędami formularza, i działa bez błędów', function (int $width) {
    $page = visit('/')->resize($width, 900);

    $page->assertSee('Wynajem kamperów Wrocław')->assertSee('Sezon wysoki')->assertNoSmoke();
    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width)
        ->and($page->script('getComputedStyle(document.body).fontFamily'))->toContain('Albert Sans');

    $page->click('form:has(#final-od) button')->assertSee('Podaj datę odbioru.');
    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);
})->with([320, 360, 390, 1440]);

it('s00-1: długie słowa z panelu nie rozpychają strony', function () {
    $word = str_repeat('długiesłowo', 12);
    $page = Page::for(PageKey::Home);
    $page->update(['content' => [...$page->content, 'tagline' => $word, 'intro_title' => $word, 'inquiry_text' => $word, 'steps_title' => $word, 'steps' => [['title' => $word, 'text' => $word]], 'first_items' => [$word, $word], 'final_title' => $word]]);

    expect(visit('/')->resize(320, 900)->assertVisible('#wstep-od')->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual(320);
});

it('s00-2: pod zdjęciem są trzy rozmiary pisma, a odstęp między sekcjami jest stały', function (int $width, string $gap) {
    $page = visit('/')->resize($width, 900)->assertVisible('#wstep-od');

    expect($page->script(<<<'JS'
        new Set([...document.querySelectorAll('main section:not(:first-of-type) *')]
            .filter((element) => element.closest('section[aria-labelledby]') && element.checkVisibility() && [...element.childNodes].some((node) => node.nodeType === 3 && node.textContent.trim()))
            .map((element) => getComputedStyle(element).fontSize)).size
        JS))->toBe(3)
        ->and($page->script('[...new Set([...document.querySelectorAll("main section[aria-labelledby]")].map((section) => getComputedStyle(section).paddingTop))].join()'))->toBe($gap);
})->with([[390, '48px'], [1440, '72px']]);

it('s01-3, s01-4: daty sprawdza od razu, a poprawne przenosi do zapytania', function (string $place) {
    $page = visit('/')->resize(390, 844);

    $page->fill("#{$place}-od", now()->subDays(3)->toDateString())->assertSee('Data odbioru nie może być w przeszłości.');
    expect($page->script(DATE_ERRORS))->toBe(1);
    $page->fill("#{$place}-od", $this->pickup)->assertDontSee('Data odbioru nie może być w przeszłości.');

    $page->click("form:has(#{$place}-od) button")->assertSee('Podaj datę zwrotu.');
    expect($page->script('document.activeElement.id'))->toBe("{$place}-do");

    $page->fill("#{$place}-do", $this->return)->assertDontSee('Podaj datę zwrotu.')->select("#{$place}-osoby", '4')
        ->click("form:has(#{$place}-od) button")->assertPathIs('/zapytanie')
        ->assertValue('#pole-pickup_date', $this->pickup)->assertValue('#pole-return_date', $this->return)->assertValue('#pole-people', '4');
})->with(['wstep', 'final']);

it('s00-4: szybki formularz da się wypełnić i wysłać samą klawiaturą', function () {
    $page = visit('/')->fill('#wstep-od', $this->pickup)->fill('#wstep-do', $this->return);

    $page->keys('#wstep-osoby', 'Tab');
    expect($page->script('document.activeElement.textContent.trim()'))->toBe('Sprawdź wolny termin')
        ->and($page->script('getComputedStyle(document.activeElement).outlineStyle'))->toBe('solid')
        ->and($page->script('getComputedStyle(document.activeElement).outlineWidth'))->toBe('2px');

    $page->keys('form:has(#wstep-od) button', 'Enter')->assertPathIs('/zapytanie')->assertValue('#pole-pickup_date', $this->pickup);
});

it('po „Wstecz” przycisk dalej działa', function () {
    $page = visit('/')->fill('#wstep-od', $this->pickup)->fill('#wstep-do', $this->return)
        ->click('form:has(#wstep-od) button')->assertPathIs('/zapytanie');

    $page->back()->assertPathIs('/')->assertEnabled('form:has(#wstep-od) button')
        ->fill('#wstep-od', $this->pickup)->fill('#wstep-do', $this->return)
        ->click('form:has(#wstep-od) button')->assertPathIs('/zapytanie')->assertValue('#pole-return_date', $this->return);
});

it('po wygaśnięciu sesji daty i tak trafiają do zapytania', function () {
    $page = visit('/')->fill('#wstep-od', $this->pickup)->fill('#wstep-do', $this->return)->assertSee('Nasze kampery');
    $page->script('window.fetch = () => Promise.resolve(new Response("", { status: 419 })); null');

    $page->click('form:has(#wstep-od) button')->assertPathIs('/zapytanie')->assertValue('#pole-pickup_date', $this->pickup);
});

it('s01-5: na telefonie kampery przewijają się w bok, na komputerze stoją obok siebie', function () {
    $page = visit('/')->resize(390, 844)->assertSee('1 z 2')->click('[data-next]')->assertSee('2 z 2');

    $page->resize(1440, 900);
    expect($page->script('document.querySelector("[data-next]").checkVisibility()'))->toBeFalse()
        ->and($page->script('new Set([...document.querySelectorAll("article")].map((card) => card.getBoundingClientRect().top)).size'))->toBe(1);

    $page->click('article:first-child h3 a')->assertPathIs('/kampery/baron-573');
});

it('zdjęcie główne rusza się przy wejściu i zostaje w tyle przy przewijaniu', function () {
    $page = visit('/')->resize(1440, 900)->assertVisible('[data-parallax]');
    expect($page->script('getComputedStyle(document.querySelector("[data-parallax] img")).animationName'))->toBe('hero-photo');

    // Strona przewinięta o 400 px, zdjęcie o 35% mniej (bez wysokości nagłówka).
    $shift = $page->script('new Promise((done) => { scrollTo(0, 400); setTimeout(() => done(new DOMMatrix(getComputedStyle(document.querySelector("[data-parallax]")).transform).m42), 300); })');
    expect($shift)->toBeBetween(100, 140);
});
