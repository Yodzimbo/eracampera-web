<?php

declare(strict_types=1);

use App\Models\Camper;
use App\Models\Season;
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

it('s06-4: pasek stoi na dole okna, a na końcu strony nad stopką', function (int $width) {
    $page = visit('/kampery')->resize($width, 700)->click(COMPARE_65)->assertVisible('[data-compare-tray]');

    $gaps = $page->script(<<<'JS'
        (() => {
            const tray = document.querySelector('[data-compare-tray]');
            document.querySelector('#nasze-kampery').scrollIntoView({ behavior: 'instant' });
            const bottom = innerHeight - tray.getBoundingClientRect().bottom;
            scrollTo({ top: document.documentElement.scrollHeight, behavior: 'instant' });
            return { bottom, footer: document.querySelector('footer').getBoundingClientRect().top - tray.getBoundingClientRect().bottom };
        })()
        JS);

    expect(abs($gaps['bottom']))->toBeLessThan(1)->and($gaps['footer'])->toBeGreaterThanOrEqual(-0.5);
})->with([320, 390, 1440]);

it('s06-4, s00-4: klawisz Tab nie prowadzi pod pasek, także przy czterech modelach', function (int $width, int $height, int $chosen) {
    foreach (['a', 'b'] as $slug) {
        Camper::query()->firstWhere('slug', 'baron-65')->replicate()->fill(['slug' => $slug, 'class_key' => $slug, 'model_name' => 'Model '.$slug])->save();
    }
    $page = visit('/kampery')->resize($width, $height);
    foreach (array_slice(['baron-573', 'baron-65', 'a', 'b'], 0, $chosen) as $slug) {
        $page->click("[data-compare-toggle][value=\"{$slug}\"]");
    }
    $page->assertSeeIn('[data-compare-names]', $chosen === 4 ? 'Model b' : 'Baron 573');

    $count = $page->script(<<<'JS'
        (() => {
            const items = [...document.querySelectorAll('#nasze-kampery article :is(a:not([tabindex="-1"]), input)')];
            items.forEach((item, index) => item.setAttribute('data-step', index));
            scrollTo({ top: 0, behavior: 'instant' });
            return items.length;
        })()
        JS);

    $covered = [];
    for ($step = 0; $step < $count - 1; $step++) {
        $page->keys("[data-step=\"{$step}\"]", 'Tab');
        $covered[] = $page->script('(() => { const box = document.activeElement.getBoundingClientRect(); return document.activeElement.dataset.step + ":" + (box.bottom > document.querySelector("[data-compare-tray]").getBoundingClientRect().top); })()');
    }

    expect($covered)->toBe(array_map(fn (int $step): string => "{$step}:false", range(1, $count - 1)));
})->with([[390, 844, 4], [320, 700, 4], [1440, 700, 1]]);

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

it('gdy przeglądarka blokuje sam zapis, wybór nadal działa', function () {
    $page = visit('/kampery');
    $page->script('(() => { Storage.prototype.setItem = () => { throw new Error("brak miejsca"); }; })()');

    $page->click(COMPARE_573)->assertChecked(COMPARE_573)->click(COMPARE_65)->assertSee('Porównaj (2)');
});

it('zmiana w drugiej karcie i powrót przyciskiem „Wstecz” odświeżają wybór', function (string $event) {
    $page = visit('/kampery')->assertNotChecked(COMPARE_65);
    // Przeglądarka w testach nie trzyma stron w pamięci „Wstecz”, dlatego zdarzenie wysyła test.
    $page->script("(() => { localStorage.setItem('eracampera-porownanie', '[\"baron-65\"]'); dispatchEvent({$event}); })()");

    $page->assertChecked(COMPARE_65)->assertVisible('[data-compare-tray]');
})->with(['new StorageEvent("storage")', 'new PageTransitionEvent("pageshow", { persisted: true })']);

it('s18-4: powrót na adres bez modeli przywraca nowszy wybór', function () {
    $page = visit('/kampery/porownaj')->assertSee('Nie wybrano jeszcze kamperów');
    $page->script("(() => { localStorage.setItem('eracampera-porownanie', '[\"baron-573\",\"baron-65\"]'); setTimeout(() => dispatchEvent(new PageTransitionEvent('pageshow', { persisted: true }))); })()");

    $page->assertSee('Pokaż tylko różnice');
});

it('uszkodzony zapis nie psuje strony', function (string $saved, string $expected) {
    $page = visit('/kampery');
    $page->script('(() => { localStorage.setItem("eracampera-porownanie", '.json_encode($saved).'); })()');

    $page->navigate('/kampery/porownaj')->assertSee($expected)->assertNoJavaScriptErrors();
    $page->navigate('/kampery')->assertDontSee('Porównaj (2)')->assertNoJavaScriptErrors();
})->with([
    'nie JSON' => ['{', 'Nie wybrano jeszcze kamperów'],
    'nie lista' => ['{"a":1}', 'Nie wybrano jeszcze kamperów'],
    'powtórzenie i śmieci' => ['["baron-65","baron-65","\\ud800",null]', 'W porównaniu jest tylko Baron 65.'],
]);

// Scenariusz: .ai/qa/kampery/kampery-001-cena-po-zapamietaniu.md
it('s18-4, s00-6: zapamiętane porównanie pokazuje cenę zmienioną w panelu po zapamiętaniu', function () {
    $page = visit('/kampery')->click(COMPARE_573)->click(COMPARE_65)->assertSee('Porównaj (2)');
    $page->navigate('/kampery/porownaj')->assertSee('od 400 zł za dobę');

    Season::query()->where('name', 'Sezon niski')->sole()->update(['price_per_day_grosze' => 450_00]);

    $page->navigate('/kampery/porownaj')->assertSee('Pokaż tylko różnice')->assertSee('od 450 zł za dobę')->assertDontSee('od 400 zł za dobę');
    expect($page->url())->toEndWith(COMPARE_PAGE);
});
