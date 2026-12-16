<?php

declare(strict_types=1);

use App\Enums\BodyType;
use App\Models\Camper;
use Database\Seeders\CamperSeeder;
use Database\Seeders\SeasonSeeder;

const PLAN_OPEN = 'document.querySelector("[data-floor-plan-dialog]").open';
const PLAN_WIDTH = 'document.querySelector("[data-floor-plan-dialog] img").getBoundingClientRect().width';
const PLAN_AREA = 'document.querySelector("[data-area]").clientWidth';
const COUNTER = 'document.querySelector("[data-current]").parentElement.textContent.trim()';

beforeEach(function () {
    // Pliki trafiają na prawdziwy dysk, bo przeglądarka wczytuje je spod /storage; są to obrazki z repozytorium.
    $this->seed([CamperSeeder::class, SeasonSeeder::class]);
});

it('s00-1: lista nie przewija się w bok, zdjęcia się wczytują, konsola jest czysta', function (int $width) {
    $page = visit('/kampery')->resize($width, 900);

    $page->assertSee('Dopasuj kampera do swojej podróży')->assertSee('Elnagh Baron 65')->assertNoSmoke();

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width)
        ->and($page->script('document.querySelector("[data-floor-plan] img").naturalWidth'))->toBeGreaterThan(0);
})->with([320, 360, 390, 1440]);

it('s00-2: w treści są trzy rozmiary pisma', function (int $width) {
    $sizes = visit('/kampery')->resize($width, 900)->script(<<<'JS'
        [...new Set([...document.querySelectorAll('main *')]
            .filter((element) => element.checkVisibility() && [...element.childNodes].some((node) => node.nodeType === 3 && node.textContent.trim()))
            .map((element) => getComputedStyle(element).fontSize))].length
        JS);

    expect($sizes)->toBe(3);
})->with([390, 1440]);

it('D48: na telefonie kafle przewijają się strzałkami i klawiszami, a licznik mówi, który widać', function () {
    $page = visit('/kampery')->resize(390, 844);
    expect($page->script(COUNTER))->toBe('1 z 2')
        ->and($page->script('document.querySelector("[data-previous]").disabled'))->toBeTrue();

    $page->click('[data-next]')->assertSee('2 z 2')->assertDisabled('[data-next]');
    // Wyłączona strzałka oddaje fokus drugiej.
    expect($page->script('document.activeElement.hasAttribute("data-previous")'))->toBeTrue();

    // Alt i strzałka to w przeglądarce „Wstecz”, więc pasek ich nie przejmuje.
    expect($page->script('document.querySelector("[data-track]").dispatchEvent(new KeyboardEvent("keydown", { key: "ArrowLeft", altKey: true, bubbles: true, cancelable: true }))'))->toBeTrue();

    $page->keys('[data-track]', 'ArrowLeft')->assertSee('1 z 2');
});

it('na komputerze kafle stoją w siatce, bez strzałek i bez zbędnego miejsca na fokus', function () {
    $page = visit('/kampery')->resize(1440, 900);

    expect($page->script('document.querySelector("[data-next]").checkVisibility()'))->toBeFalse()
        ->and($page->script('document.querySelector("[data-track]").hasAttribute("tabindex")'))->toBeFalse()
        ->and($page->script('new Set([...document.querySelectorAll("article")].map((card) => card.getBoundingClientRect().top)).size'))->toBe(1);
});

it('s06-3: typ w adresie przewija do modelu, a nieznany do całej listy', function (int $width, string $type, string $selector) {
    $page = visit("/kampery?typ={$type}")->resize($width, 600);
    // Rozmiar okna zmienia się po wczytaniu, dlatego strona wczytuje się jeszcze raz.
    $page->navigate("/kampery?typ={$type}")->assertSee('Nasze kampery');

    expect($page->script('scrollY'))->toBeGreaterThan(0)
        ->and($page->script("Math.round(document.querySelector('{$selector}').getBoundingClientRect().top - document.querySelector('header').getBoundingClientRect().bottom)"))->toBeBetween(-1, 20)
        ->and($page->script("document.querySelector('{$selector}').getBoundingClientRect().left"))->toBeLessThan($width / 2 + 40);
})->with([
    'telefon, alkowa' => [390, 'alkowa', 'article[data-type="alkowa"]'],
    'telefon, półintegra' => [390, 'polintegra', 'article[data-type="polintegra"]'],
    'telefon, nieznany' => [390, 'nieznany', '#nasze-kampery'],
    'komputer, nieznany' => [1440, 'nieznany', '#nasze-kampery'],
]);

it('s06-3: po odświeżeniu strona zostaje tam, gdzie klient ją przewinął', function () {
    $page = visit('/kampery?typ=alkowa')->resize(390, 600);
    $page->script('scrollTo(0, 200)');

    $page->refresh()->assertSee('Nasze kampery');

    expect($page->script('performance.getEntriesByType("navigation")[0].type'))->toBe('reload')
        ->and($page->script('document.activeElement.matches("article")'))->toBeFalse()
        ->and($page->script('Math.round(scrollY)'))->toEqual(200);
});

it('s06-5, s00-4: rzut otwiera się i powiększa z klawiatury, a Escape wraca w to samo miejsce', function (int $width, int $height) {
    $page = visit('/kampery')->resize($width, $height);

    $page->keys('[data-floor-plan*="573"]', 'Enter')->assertSee('Rzut Elnagh Baron 573');
    $scroll = $page->script('scrollY');
    $start = $page->script(PLAN_WIDTH);

    expect($page->script(PLAN_OPEN))->toBeTrue()
        ->and($page->script('document.activeElement.hasAttribute("data-close")'))->toBeTrue()
        ->and($page->script('getComputedStyle(document.activeElement).outline'))->toContain('2px solid')
        ->and($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);

    $page->keys('[data-close]', '+');
    expect($page->script(PLAN_WIDTH))->toBeGreaterThan($start)
        ->and($page->script('document.querySelector("[data-area]").scrollWidth > '.PLAN_AREA))->toBeTrue();

    $page->keys('[data-close]', 'Escape');
    expect($page->script(PLAN_OPEN))->toBeFalse()
        ->and($page->script('scrollY'))->toEqual($scroll)
        ->and($page->script('document.activeElement.dataset.floorPlan'))->toBe('Rzut Elnagh Baron 573');
})->with([[390, 844], [1440, 900]]);

it('s06-5: na telefonie rzut zajmuje cały ekran, a przyciski działają do ostatniego stopnia', function () {
    $page = visit('/kampery')->resize(390, 844)->click('[data-floor-plan*="573"]');

    expect($page->script('(({ width, height }) => `${width} × ${height}`)(document.querySelector("dialog").getBoundingClientRect())'))->toBe('390 × 844')
        // Dopasowany rzut byłby tak mały jak na stronie, więc podgląd zaczyna od 2×.
        ->and($page->script(PLAN_WIDTH.' > '.PLAN_AREA))->toBeTrue();

    $page->click('[data-zoom-in]');
    expect($page->script('document.querySelector("[data-zoom-in]").disabled'))->toBeTrue()
        // Fokus zostaje w podglądzie, więc klawisz „−” nadal działa.
        ->and($page->script('document.activeElement.hasAttribute("data-area")'))->toBeTrue();

    $page->click('[data-zoom-out]')->click('[data-zoom-out]')->click('[data-zoom-out]');
    expect($page->script('document.querySelector("[data-zoom-out]").disabled'))->toBeTrue()
        ->and($page->script(PLAN_WIDTH.' <= '.PLAN_AREA))->toBeTrue();

    $page->click('[data-close]');
    expect($page->script(PLAN_OPEN))->toBeFalse();
});

it('jeden kamper na telefonie ma pełną szerokość i nie ma strzałek', function () {
    Camper::query()->where('body_type', BodyType::Alcove)->delete();

    $page = visit('/kampery')->resize(390, 844);

    expect($page->script('document.querySelector("[data-next]")'))->toBeNull()
        ->and($page->script('document.querySelector("article").getBoundingClientRect().width'))->toEqual(350)
        ->and($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual(390);
});
