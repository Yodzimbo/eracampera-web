<?php

declare(strict_types=1);

use Database\Seeders\SeasonSeeder;

const MENU_OPEN = '!document.getElementById("menu-mobile").hidden';
const MENU_EXPANDED = 'document.querySelector("[data-menu-toggle]").getAttribute("aria-expanded")';
const FOCUS_OUTLINE = 'getComputedStyle(document.activeElement).outline';

it('s17-1: telefon ma przycisk menu, komputer ma pozycje w nagłówku', function (int $width, string $nav, string $toggle) {
    $page = visit('/')->resize($width, 900);

    expect($page->script('getComputedStyle(document.querySelector("header nav")).display'))->toBe($nav)
        ->and($page->script('getComputedStyle(document.querySelector("[data-menu-toggle]")).display'))->toBe($toggle);
})->with([
    'telefon' => [390, 'none', 'flex'],
    'komputer' => [1440, 'block', 'none'],
]);

it('D73: nazwa przy logo znika z widoku dopiero poniżej 360 px', function (int $width, bool $visible) {
    $page = visit('/')->resize($width, 900);

    expect($page->script('document.querySelector("header a span").textContent'))->toBe('Era Campera')
        ->and($page->script('document.querySelector("header a span").getBoundingClientRect().width > 1'))->toBe($visible);
})->with([[320, false], [359, false], [360, true], [390, true]]);

it('s17-2: menu otwiera się z klawiatury, a Escape zamyka je i oddaje fokus przyciskowi', function () {
    $page = visit('/')->resize(390, 900);
    expect($page->script(MENU_OPEN))->toBeFalse();

    $page->keys('[data-menu-toggle]', 'Enter');
    expect($page->script(MENU_OPEN))->toBeTrue()
        ->and($page->script(MENU_EXPANDED))->toBe('true')
        ->and($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual(390);

    $page->keys('[data-menu-toggle]', 'Tab');
    expect($page->script('document.activeElement.textContent.trim()'))->toBe('Kampery')
        ->and($page->script(FOCUS_OUTLINE))->toContain('2px solid');

    $page->keys('#menu-mobile li:first-child a', 'Escape');
    expect($page->script(MENU_OPEN))->toBeFalse()
        ->and($page->script(MENU_EXPANDED))->toBe('false')
        ->and($page->script('document.activeElement.hasAttribute("data-menu-toggle")'))->toBeTrue();
});

it('s17-2: menu zamyka się po wyborze pozycji', function () {
    $page = visit('/')->resize(390, 900)->click('[data-menu-toggle]');

    // Bez przejścia na inną stronę: menu ma się zamknąć samo, także przed powrotem przyciskiem „Wstecz”.
    $page->script('document.querySelector("#menu-mobile a").addEventListener("click", (event) => event.preventDefault())');
    $page->click('#menu-mobile li:first-child a');
    expect($page->script(MENU_OPEN))->toBeFalse();

    // Wyjście ze strony inną drogą, np. przez logo.
    $page->click('[data-menu-toggle]');
    expect($page->script(MENU_OPEN))->toBeTrue();
    $page->script('window.dispatchEvent(new Event("pagehide"))');
    expect($page->script(MENU_OPEN))->toBeFalse();

    visit('/')->resize(390, 900)->click('[data-menu-toggle]')->click('#menu-mobile li:first-child a')->assertPathIs('/kampery');
});

it('s17-3: nagłówek zostaje u góry i nie zasłania sekcji otwartej z linku', function (int $width) {
    $this->seed(SeasonSeeder::class);

    $page = visit('/#ceny-h2')->resize($width, 500);
    $page->script('location.hash = ""; location.hash = "ceny-h2"');

    expect($page->script('scrollY'))->toBeGreaterThan(0)
        ->and($page->script('document.querySelector("header").getBoundingClientRect().top'))->toEqual(0)
        ->and($page->script('document.getElementById("ceny-h2").getBoundingClientRect().top - document.querySelector("header").getBoundingClientRect().bottom'))->toBeGreaterThanOrEqual(-1);
})->with([390, 1440]);

it('s00-4: „Przejdź do treści” stoi przed logo, a Enter przenosi do treści', function () {
    $page = visit('/');

    $page->keys('header > div > [href]:first-child', 'Shift+Tab');
    expect($page->script('document.activeElement.textContent'))->toBe('Przejdź do treści')
        ->and($page->script('document.activeElement.getBoundingClientRect().top'))->toBeGreaterThanOrEqual(0)
        ->and($page->script(FOCUS_OUTLINE))->toContain('2px solid');

    $page->keys('[href="#tresc"]', 'Enter');
    expect($page->script('document.activeElement.id'))->toBe('tresc');
});

it('s15: rysunek na stronie 404 kończy się przy stopce, a w wysokim oknie przy jego dole', function (int $width, int $height) {
    $page = visit('/strona-ktorej-nie-ma')->resize($width, $height);

    expect($page->script('Math.abs(document.querySelector("footer").getBoundingClientRect().top - document.querySelector("main section > svg").getBoundingClientRect().bottom)'))
        ->toBeLessThanOrEqual(1)
        ->and($page->script('Math.abs(innerHeight - document.querySelector("main section > svg").getBoundingClientRect().bottom)'))
        ->toBeLessThanOrEqual(1);
})->with([[390, 844], [1440, 900], [1440, 2000]]);

it('na krótkiej stronie stopka stoi na dole okna', function () {
    $page = visit('/cennik')->resize(1440, 2000);

    expect($page->script('Math.abs(innerHeight - document.querySelector("footer").getBoundingClientRect().bottom)'))->toBeLessThanOrEqual(1);
});

it('s17-4: na telefonie „Warunki” stoją obok jedynej kolumny linków, bez pustego miejsca', function () {
    $page = visit('/')->resize(390, 844);

    expect($page->script('(([links, terms]) => links.getBoundingClientRect().top - terms.getBoundingClientRect().top)([...document.querySelectorAll("footer h2")])'))->toEqual(0);
});
