<?php

declare(strict_types=1);

use App\Models\Camper;
use Database\Seeders\CamperSeeder;
use Database\Seeders\SeasonSeeder;

const COMPARE_PAGE = '/kampery/porownaj?modele=baron-573,baron-65';
const COMPARE_573 = '[data-compare-toggle][value="baron-573"]';
const COMPARE_65 = '[data-compare-toggle][value="baron-65"]';
const COMPARE_LINK = '[data-compare-link]';

beforeEach(function () {
    $this->seed([CamperSeeder::class, SeasonSeeder::class]);
});

it('s00-1: porównanie nie przewija się w bok, konsola jest czysta', function (string $path, int $width) {
    $page = visit($path)->resize($width, 900)->assertSee('Porównanie kamperów')->assertNoSmoke();

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width)
        // Dwa modele widać bez przewijania tabeli.
        ->and($page->script('(() => { const frame = document.querySelector("table")?.parentElement; return frame ? frame.scrollWidth - frame.clientWidth : 0; })()'))->toBe(0);
})->with([COMPARE_PAGE, '/kampery/porownaj?modele=baron-65'])->with([320, 360, 390, 1440]);

it('cztery modele z długim słowem przewijają się w ramce tabeli, a nie całą stroną', function (int $width) {
    foreach (['a', 'b'] as $slug) {
        Camper::query()->firstWhere('slug', 'baron-573')->replicate()->fill(['slug' => $slug, 'class_key' => $slug, 'model_name' => 'Model '.$slug, 'engine' => str_repeat('silnik', 20)])->save();
    }

    $page = visit('/kampery/porownaj?modele=baron-573,baron-65,a,b')->resize($width, 900)->assertSee('Model b');

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);
})->with([320, 390, 768, 1440]);

it('przy czterech modelach na telefonie widać dwa całe, a po przewinięciu nazwa modelu stoi przy wartości', function (int $width) {
    foreach (['a', 'b'] as $slug) {
        Camper::query()->firstWhere('slug', 'baron-573')->replicate()->fill(['slug' => $slug, 'class_key' => $slug, 'model_name' => 'Model '.$slug])->save();
    }

    $seen = visit('/kampery/porownaj?modele=baron-573,baron-65,a,b')->resize($width, 900)->script(<<<'JS'
        (() => {
            const frame = document.querySelector('table').parentElement;
            const whole = () => [...document.querySelectorAll('thead th')].filter((cell) => {
                const [box, edge] = [cell.firstElementChild.getBoundingClientRect(), frame.getBoundingClientRect()];
                return box.left >= edge.left - 1 && box.right <= edge.right + 1;
            }).length;
            const start = whole();
            frame.scrollLeft = frame.scrollWidth;
            return { start, end: whole(), last: [...document.querySelectorAll('tbody td:last-child')].find((cell) => cell.checkVisibility()).innerText.trim() };
        })()
        JS);

    expect($seen['start'])->toBe(2)->and($seen['end'])->toBe(2)->and($seen['last'])->toStartWith('Model b');
})->with([320, 390]);

it('s00-2: w treści są trzy rozmiary pisma', function (int $width) {
    $sizes = visit(COMPARE_PAGE)->resize($width, 900)->script(<<<'JS'
        [...new Set([...document.querySelectorAll('main *')]
            .filter((element) => element.checkVisibility() && [...element.childNodes].some((node) => node.nodeType === 3 && node.textContent.trim()))
            .map((element) => getComputedStyle(element).fontSize))].length
        JS);

    expect($sizes)->toBe(3);
})->with([390, 1440]);

it('s18-1: kolumny modeli są równe i zajmują całą szerokość treści', function (int $width) {
    $columns = visit(COMPARE_PAGE)->resize($width, 900)->script(<<<'JS'
        (() => {
            const [first, second] = [...document.querySelectorAll('thead th')].map((cell) => cell.getBoundingClientRect());
            return { difference: first.width - second.width, left: document.querySelector('main nav').getBoundingClientRect().right - second.right };
        })()
        JS);

    expect(abs($columns['difference']))->toBeLessThan(1)->and(abs($columns['left']))->toBeLessThan(1);
})->with([320, 390, 1440]);

it('s06-4: pasek prosi o drugi kamper, a przy dwóch prowadzi do porównania', function () {
    $page = visit('/kampery')->resize(390, 844)->assertMissing('[data-compare-tray]');

    $page->click(COMPARE_65)->assertVisible('[data-compare-tray]')->assertSee('Zaznacz jeszcze jeden kamper.')->assertMissing(COMPARE_LINK)
        ->click(COMPARE_573)->assertSee('Porównaj (2)')->assertSeeIn('[data-compare-names]', 'Baron 65, Baron 573')->assertDontSee('Zaznacz jeszcze jeden kamper.')
        ->click(COMPARE_LINK)->assertSee('Pokaż tylko różnice');

    expect($page->url())->toEndWith('/kampery/porownaj?modele=baron-65,baron-573');
});

it('s06-4: pasek nie zasłania końca strony ani elementu z fokusem', function (int $width) {
    $page = visit('/kampery')->resize($width, 700)->click(COMPARE_65)->assertVisible('[data-compare-tray]');

    // Pasek stoi na dole okna, dopóki widać treść, a na końcu strony zostaje nad stopką.
    $gaps = $page->script(<<<'JS'
        (() => {
            const tray = document.querySelector('[data-compare-tray]');
            const top = () => tray.getBoundingClientRect();
            document.querySelector('#nasze-kampery').scrollIntoView({ behavior: 'instant' });
            const bottom = innerHeight - top().bottom;
            const link = [...document.querySelectorAll('#nasze-kampery article a')].at(-1);
            link.focus();
            const focused = top().top - link.getBoundingClientRect().bottom;
            scrollTo({ top: document.documentElement.scrollHeight, behavior: 'instant' });
            return { bottom, focused, footer: document.querySelector('footer').getBoundingClientRect().top - top().bottom };
        })()
        JS);

    expect(abs($gaps['bottom']))->toBeLessThan(1)
        ->and($gaps['focused'])->toBeGreaterThanOrEqual(0)
        ->and($gaps['footer'])->toBeGreaterThanOrEqual(-0.5);
})->with([320, 390, 1440]);

it('s00-4: wybór i „Wyczyść” działają z klawiatury, a fokus wraca do pola', function () {
    $page = visit('/kampery')->resize(1440, 900);

    $page->keys(COMPARE_65, 'Space')->assertVisible('[data-compare-tray]')
        ->keys('[data-compare-clear]', 'Enter')->assertMissing('[data-compare-tray]')->assertNotChecked(COMPARE_65);

    expect($page->script('document.activeElement.value'))->toBe('baron-65');
});

it('s02-5: karta zapamiętuje kamper i przy dwóch pokazuje link do porównania', function () {
    $page = visit('/kampery/baron-573')->resize(390, 844);

    $page->click(COMPARE_573)->assertSee('Dodaj jeszcze jeden kamper, żeby porównać.')
        ->navigate('/kampery/baron-65')->assertNotChecked(COMPARE_65)->assertSee('Dodaj jeszcze jeden kamper, żeby porównać.')
        ->click(COMPARE_65)->assertSee('Zobacz porównanie (2)')
        ->navigate('/kampery')->assertChecked(COMPARE_573)->assertChecked(COMPARE_65)->assertSee('Porównaj (2)');
});

it('s18-4: wybór zostaje w przeglądarce, a adres bez modeli go przywraca', function () {
    $page = visit('/kampery')->click(COMPARE_573)->click(COMPARE_65)->assertSee('Porównaj (2)');

    $page->navigate('/kampery/porownaj')->assertSee('Pokaż tylko różnice');

    expect($page->url())->toEndWith(COMPARE_PAGE);
});

it('s18-4: cudzy link pokazuje porównanie i nie zmienia mojego wyboru', function () {
    visit('/kampery')->click(COMPARE_65)->assertVisible('[data-compare-tray]')
        ->navigate(COMPARE_PAGE)->assertSee('Pokaż tylko różnice')
        ->navigate('/kampery')->assertChecked(COMPARE_65)->assertNotChecked(COMPARE_573);
});

it('s18-3: usuwa, dodaje i czyści, a lista o tym wie', function () {
    $page = visit(COMPARE_PAGE)->resize(390, 844);

    $page->click('[data-compare-save="baron-65"]')->assertSee('W porównaniu jest tylko Baron 65.')
        ->click('Dodaj Baron 573')->assertSee('Pokaż tylko różnice')
        ->navigate('/kampery')->assertSee('Porównaj (2)')
        ->navigate(COMPARE_PAGE)->click('Wyczyść porównanie')->assertSee('Nie wybrano jeszcze kamperów')
        ->navigate('/kampery')->assertNotChecked(COMPARE_573)->assertMissing('[data-compare-tray]');
});

it('s18-2: „Pokaż tylko różnice” ukrywa jednakowe wiersze', function (int $width) {
    $count = 'document.querySelectorAll("tbody tr").values().filter((row) => row.checkVisibility() && /^(Prawo jazdy|Długość)/.test(row.innerText.trim())).map((row) => row.innerText.trim().split(/\s/)[0]).toArray()';
    $page = visit(COMPARE_PAGE)->resize($width, 900)->assertDontSee('wiersze z takimi samymi wartościami są ukryte');

    expect($page->script($count))->toBe(['Długość', 'Prawo']);

    $page->check('#tylko-roznice')->assertSee('wiersze z takimi samymi wartościami są ukryte');

    expect($page->script($count))->toBe(['Długość']);
})->with([390, 1440]);

it('s02-4: rzut w porównaniu powiększa się', function () {
    visit(COMPARE_PAGE)->click('[data-floor-plan="Rzut Elnagh Baron 65"]')->assertVisible('[data-floor-plan-dialog]');
});

it('kamper ukryty w panelu wypada z zapamiętanego wyboru', function () {
    $page = visit('/kampery')->click(COMPARE_573)->click(COMPARE_65)->assertSee('Porównaj (2)');
    Camper::query()->firstWhere('slug', 'baron-65')->replicate()->fill(['slug' => 'nowy', 'class_key' => 'nowy', 'model_name' => 'Nowy'])->save();
    Camper::query()->where('slug', 'baron-65')->delete();

    $page->navigate('/kampery')->assertSee('Zaznacz jeszcze jeden kamper.')->assertSeeIn('[data-compare-names]', 'Baron 573')->assertMissing(COMPARE_LINK);
});

it('przy czterech wybranych kamperach piątego nie da się zaznaczyć', function () {
    foreach (['a', 'b', 'c'] as $slug) {
        Camper::query()->firstWhere('slug', 'baron-65')->replicate()->fill(['slug' => $slug, 'class_key' => $slug, 'model_name' => 'Model '.$slug])->save();
    }
    $page = visit('/kampery')->resize(1440, 900);
    foreach (['baron-573', 'baron-65', 'a', 'b'] as $slug) {
        $page->click("[data-compare-toggle][value=\"{$slug}\"]");
    }

    $page->assertSee('Porównasz najwyżej 4 kampery naraz.')->assertSee('Porównaj (4)')->assertDisabled('[data-compare-toggle][value="c"]')
        ->click(COMPARE_65)->assertEnabled('[data-compare-toggle][value="c"]')->assertDontSee('Porównasz najwyżej');
});

it('bez pamięci przeglądarki wybór działa na otwartej stronie', function () {
    $page = visit('/kampery');
    $page->script('(() => { for (const name of ["getItem", "setItem"]) { Storage.prototype[name] = () => { throw new Error("brak pamięci"); }; } })()');

    $page->click(COMPARE_573)->click(COMPARE_65)->assertSee('Porównaj (2)')->click(COMPARE_LINK)->assertSee('Pokaż tylko różnice');
});
