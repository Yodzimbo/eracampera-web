<?php

declare(strict_types=1);

use App\Models\Addon;
use App\Models\Camper;
use App\Models\Season;
use Database\Seeders\CamperSeeder;
use Database\Seeders\RentalTermsSeeder;
use Database\Seeders\SeasonSeeder;

beforeEach(function () {
    $this->seed([CamperSeeder::class, SeasonSeeder::class, RentalTermsSeeder::class]);
});

it('s00-1, s07-1: karta nie przewija się w bok, zdjęcia się wczytują, konsola jest czysta', function (int $width, string $slug, string $name) {
    $page = visit("/kampery/{$slug}")->resize($width, 900);

    $page->assertSee($name)->assertNoSmoke();

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width)
        ->and($page->script(<<<'JS'
            Promise.all([...document.querySelectorAll('main img[src]')].map((image) => {
                image.loading = 'eager';
                return image.decode().then(() => image.naturalWidth > 0, () => false);
            })).then((loaded) => loaded.length > 6 && loaded.every(Boolean))
            JS))->toBeTrue();
})->with([320, 360, 390, 1440])->with([
    'Baron 573' => ['baron-573', 'Elnagh Baron 573'],
    'Baron 65' => ['baron-65', 'Elnagh Baron 65'],
]);

it('s00-1: długi adres albo słowo z panelu łamie się zamiast rozpychać kartę', function () {
    $long = 'https://example.com/'.str_repeat('dane-producenta', 4);
    Camper::query()->where('slug', 'baron-573')->sole()->update([
        'model_name' => str_repeat('Baron', 8),
        'specs_note' => $long,
        'kitchen' => "<p>{$long}</p>",
        'best_for' => [$long],
        'alternative_question' => $long,
    ]);
    Season::query()->get()->each(fn (Season $season) => $season->update(['name' => substr($long, 0, 50).$season->id]));
    Addon::query()->update(['name' => DB::raw("'{$long}' || id")]);

    $page = visit('/kampery/baron-573')->resize(320, 800)->assertSee('Parametry techniczne');

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual(320);
});

it('s00-2: poza tytułem są trzy rozmiary pisma, a sekcje dzieli stały odstęp', function (int $width, int $gap) {
    $page = visit('/kampery/baron-573')->resize($width, 900);

    expect($page->script(<<<'JS'
        [...new Set([...document.querySelectorAll('main *:not(h1)')]
            .filter((element) => element.checkVisibility() && [...element.childNodes].some((node) => node.nodeType === 3 && node.textContent.trim()))
            .map((element) => getComputedStyle(element).fontSize))].length
        JS))->toBe(3)
        ->and($page->script('[...new Set([...document.querySelectorAll("main section:not(:first-child)")].map((section) => getComputedStyle(section).paddingTop))].join()'))->toBe("{$gap}px");
})->with([[390, 48], [1440, 72]]);

it('s02-3: galeria przewija się strzałkami i klawiszami, od pierwszego do ostatniego zdjęcia', function (int $width) {
    $page = visit('/kampery/baron-573')->resize($width, 900);
    $left = 'Math.round(document.querySelector("[data-track]").scrollLeft)';
    $settled = fn (string $state): string => "new Promise((resolve, reject) => { const start = Date.now(); const check = () => {$state} ? resolve(true) : Date.now() - start > 5000 ? reject(new Error('galeria stoi')) : setTimeout(check, 50); check(); })";

    $page->assertDisabled('[data-previous]');
    // Pierwsze zdjęcie zaczyna się na krawędzi treści.
    expect($page->script('Math.round(document.querySelector("[data-track] img").getBoundingClientRect().left - document.querySelector("#kamper-h1").getBoundingClientRect().left)'))->toEqual(0);

    $page->click('[data-next]');
    expect($page->script($settled('!document.querySelector("[data-previous]").disabled')))->toBeTrue();

    for ($i = 0; $i < 5; $i++) {
        $page->keys('[data-track]', 'ArrowRight');
        $page->wait(0.6);
    }
    expect($page->script($settled('document.querySelector("[data-next]").disabled')))->toBeTrue()
        ->and($page->script($left))->toBeGreaterThan(0)
        ->and($page->script('document.activeElement.hasAttribute("data-track") && getComputedStyle(document.activeElement).outline.includes("2px solid")'))->toBeTrue();
})->with([390, 1440]);

it('s02-4: rzut otwiera się z klawiatury, powiększa, a Escape wraca w to samo miejsce', function (int $width, int $height) {
    $page = visit('/kampery/baron-573')->resize($width, $height);
    $planWidth = 'document.querySelector("[data-image]").getBoundingClientRect().width';

    $page->keys('[data-floor-plan]', 'Enter')->assertSee('Rzut Elnagh Baron 573');
    $scroll = $page->script('scrollY');
    $start = $page->script($planWidth);
    $page->keys('[data-close]', '+');

    expect($scroll)->toBeGreaterThan(0)->and($page->script($planWidth))->toBeGreaterThan($start);

    $page->keys('[data-close]', 'Escape');
    expect($page->script('document.querySelector("dialog").open'))->toBeFalse()
        ->and($page->script('scrollY'))->toEqual($scroll)
        ->and($page->script('document.activeElement.hasAttribute("data-floor-plan")'))->toBeTrue();
})->with([[390, 844], [1440, 900]]);

it('D47: na komputerze rzut ma wysokość listy stref, a na telefonie stoi nad nią', function () {
    $box = fn (string $edge): string => "Math.round(document.querySelector('[data-floor-plan]').getBoundingClientRect().{$edge} - document.querySelector('[aria-labelledby=\"wnetrze-h2\"] dl').getBoundingClientRect().{$edge})";

    $page = visit('/kampery/baron-573')->resize(1440, 900);
    expect($page->script($box('top')))->toEqual(0)->and($page->script($box('bottom')))->toEqual(0);

    $page->resize(390, 844);
    expect($page->script($box('bottom')))->toBeLessThan(0);
});

it('z listy wchodzi się na kartę, a okruszki wracają na listę', function () {
    visit('/kampery')->resize(390, 844)
        ->click('#baron-573-h3 a')->assertPathIs('/kampery/baron-573')->assertSee('Parametry techniczne')
        ->click('[aria-label="Okruszki"] li:nth-of-type(3) a')->assertPathIs('/kampery');
});
