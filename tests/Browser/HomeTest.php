<?php

declare(strict_types=1);

use App\Enums\InquirySource;
use App\Enums\PageKey;
use App\Models\CompanySettings;
use App\Models\Inquiry;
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

it('s01-3, s01-4, s01-11: daty sprawdza od razu, a zapytanie wysyła z tej samej ramki', function (string $place) {
    $page = visit('/')->resize(390, 844);

    $page->fill("#{$place}-od", now()->subDays(3)->toDateString())->assertSee('Data odbioru nie może być w przeszłości.');
    expect($page->script(DATE_ERRORS))->toBe(1);
    $page->fill("#{$place}-od", $this->pickup)->assertDontSee('Data odbioru nie może być w przeszłości.');

    $page->click("form:has(#{$place}-od) button")->assertSee('Podaj datę zwrotu.');
    expect($page->script('document.activeElement.id'))->toBe("{$place}-do");

    $page->fill("#{$place}-do", $this->return)->assertDontSee('Podaj datę zwrotu.')->select("#{$place}-elastycznie", '3')->select("#{$place}-osoby", '4')
        ->click("form:has(#{$place}-od) button")->assertVisible("#{$place}-name")->wait(0.3);
    expect($page->script('document.activeElement.id'))->toBe("{$place}-name")
        ->and($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual(390);

    $page->fill("#{$place}-name", 'Anna')->click("form:has(#{$place}-od) button")->assertSee('Podaj e-mail albo telefon.')
        ->fill("#{$place}-phone", '600 100 200')->check("#{$place}-consent")->wait(0.5)
        ->click("form:has(#{$place}-od) button")->assertPathIs('/zapytanie/wyslano')->assertSee('Dziękujemy, zapytanie dotarło.');

    expect(Inquiry::query()->sole())->source->toBe(InquirySource::HomePage)->pickup_date->toDateString()->toBe($this->pickup)
        ->return_date->toDateString()->toBe($this->return)->flexible_days->toBe(3)->people->toBe(4)->name->toBe('Anna');
})->with(['wstep', 'final']);

it('s01-12: po wygaśnięciu sesji dane przejmuje pełny formularz, a przy awarii zostają w ramce', function (string $response, bool $movesOn, string $message) {
    $page = visit('/')->fill('#wstep-od', $this->pickup)->fill('#wstep-do', $this->return)->wait(1)
        ->click('form:has(#wstep-od) button')->assertVisible('#wstep-name')->fill('#wstep-name', 'Anna')->fill('#wstep-phone', '600 100 200')->check('#wstep-consent')->wait(1);
    $page->script("window.fetch = () => {$response}; null");
    $page->click('form:has(#wstep-od) button')->assertSee($message)
        ->assertPathIs($movesOn ? '/zapytanie' : '/')->assertValue($movesOn ? '#pole-name' : '#wstep-name', 'Anna')
        ->assertValue($movesOn ? '#pole-pickup_date' : '#wstep-od', $this->pickup);
})->with([
    'wygasła sesja' => ['Promise.resolve(new Response("", { status: 419 }))', true, 'Formularz był otwarty zbyt długo'],
    'błąd serwera' => ['Promise.resolve(new Response("", { status: 503 }))', false, 'Nie udało się wysłać zapytania.'],
    'brak sieci' => ['Promise.reject(new TypeError("offline"))', false, 'Brak sieci.'],
]);

it('s00-4: szybki formularz da się wypełnić i wysłać samą klawiaturą, także przy wolnym serwerze', function () {
    $page = visit('/')->assertVisible('#wstep-od');
    // Odpowiedź po pierwszej dacie przychodzi w trakcie wpisywania drugiej i nie może jej skasować ani pokazać błędu za wcześnie.
    $page->script(<<<'JS'
        const realFetch = window.fetch;
        window.fetch = (...request) => new Promise((done) => setTimeout(() => done(realFetch(...request)), 300));
        new MutationObserver(() => { window.sawError ||= document.querySelector('main .err') !== null; }).observe(document.querySelector('main'), { childList: true, subtree: true });
        null;
        JS);

    // Kolejność dnia i miesiąca zależy od języka przeglądarki, a oba są tu równe.
    $year = now()->addYear()->year;
    $page->typeSlowly('#wstep-od', "1010{$year}")->typeSlowly('#wstep-do', "1111{$year}")->wait(1)
        ->assertValue('#wstep-od', "{$year}-10-10")->assertValue('#wstep-do', "{$year}-11-11");
    expect($page->script('window.sawError === true'))->toBeFalse();

    $page->keys('#wstep-osoby', 'Tab');
    expect($page->script('document.activeElement.textContent.trim()'))->toBe('Dalej')
        ->and($page->script('getComputedStyle(document.activeElement).outlineStyle'))->toBe('solid')
        ->and($page->script('getComputedStyle(document.activeElement).outlineWidth'))->toBe('2px');

    $page->keys('form:has(#wstep-od) button', 'Enter')->assertVisible('#wstep-name')->assertValue('#wstep-od', "{$year}-10-10");
});

it('skasowana data odbioru zdejmuje błąd z daty zwrotu', function () {
    $page = visit('/')->fill('#wstep-od', $this->return)->fill('#wstep-do', $this->pickup)->assertSee('Data zwrotu musi być późniejsza niż data odbioru.');

    $page->click('#wstep-od')->fill('#wstep-od', '')->script('document.activeElement.blur()');
    $page->assertDontSee('Data zwrotu musi być późniejsza niż data odbioru.');
});

it('strona przywrócona przyciskiem „Wstecz” ma odblokowany przycisk', function () {
    $page = visit('/')->fill('#wstep-od', $this->pickup)->fill('#wstep-do', $this->return)->wait(1);
    $page->script('window.fetch = () => new Promise(() => {}); null');
    $page->click('form:has(#wstep-od) button')->assertDisabled('form:has(#wstep-od) button');

    $page->script('window.dispatchEvent(new PageTransitionEvent("pageshow", { persisted: true })); null');
    $page->assertEnabled('form:has(#wstep-od) button');
});

it('przy awarii daty i tak trafiają do zapytania, bez okienka Livewire', function (string $response) {
    $page = visit('/')->fill('#wstep-od', $this->pickup)->fill('#wstep-do', $this->return)->wait(1);
    $page->script("window.confirm = () => { sessionStorage.setItem('livewire-dialog', '1'); return false; }; window.fetch = () => {$response}; null");

    $page->click('form:has(#wstep-od) button')->assertPathIs('/zapytanie')->assertValue('#pole-pickup_date', $this->pickup);
    expect($page->script('sessionStorage.getItem("livewire-dialog")'))->toBeNull();
})->with([
    'wygasła sesja' => ['Promise.resolve(new Response("", { status: 419 }))'],
    'brak odpowiedzi' => ['new Promise(() => {})'],
]);

it('na każdej szerokości pole daty mieści cały rok', function (int $width) {
    $page = visit('/')->resize($width, 900)->assertVisible('#wstep-od');

    expect($page->script('Math.min(...[...document.querySelectorAll("main input[type=date]")].map((input) => input.offsetWidth))'))->toBeGreaterThanOrEqual(145);
})->with([320, 390, 768, 840, 900, 1024, 1100, 1440]);

it('s01-6: menu na telefonie otwiera się z każdego miejsca strony głównej', function () {
    $page = visit('/')->resize(390, 844);

    foreach (['#kampery', '#ceny-h2', '#final-h2'] as $selector) {
        $page->script("document.querySelector('{$selector}').scrollIntoView({ behavior: 'instant' })");
        $page->click('[data-menu-toggle]')->assertVisible('#menu-mobile');
        expect($page->script('document.querySelector("#menu-mobile a").getBoundingClientRect().top'))->toBeBetween(0, 844);
        $page->click('[data-menu-toggle]');
    }
});

it('s01-5: na telefonie kampery przewijają się w bok, na komputerze stoją obok siebie', function () {
    $page = visit('/')->resize(390, 844)->assertSee('1 z 2')->click('[data-next]')->assertSee('2 z 2');

    $page->resize(1440, 900);
    expect($page->script('document.querySelector("[data-next]").checkVisibility()'))->toBeFalse()
        ->and($page->script('new Set([...document.querySelectorAll("article")].map((card) => card.getBoundingClientRect().top)).size'))->toBe(1);

    $page->click('article:first-child h3 a')->assertPathIs('/kampery/baron-573');
});

// Scenariusz: .ai/qa/strona-glowna/strona-glowna-001-instagram-dlugie-nazwy.md
it('s01-9, s01-10, s00-1: sekcja Instagram nie rozpycha strony, link działa z klawiatury i nie ma błędów dostępności', function (int $width) {
    // Najdłuższa nazwa profilu, jaką dopuszcza Instagram (30 znaków).
    $profile = str_repeat('example', 4).'_x';
    CompanySettings::current()->update(['instagram_url' => "https://www.instagram.com/{$profile}/"]);
    $home = Page::for(PageKey::Home);
    $home->update(['content' => [...$home->content, 'instagram_title' => str_repeat('długiesłowo', 7), 'instagram_text' => str_repeat('długiesłowo', 12)]]);

    $page = visitForAudit('/', $width)->assertSee("@{$profile} na Instagramie")->assertNoSmoke();
    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);

    $page->keys('form:has(#final-od) button[type=submit]', 'Tab');
    expect($page->script('document.activeElement.getAttribute("href")'))->toBe("https://www.instagram.com/{$profile}/");

    $page->assertNoAccessibilityIssues(level: 3);
})->with([320, 360, 390, 1440]);
