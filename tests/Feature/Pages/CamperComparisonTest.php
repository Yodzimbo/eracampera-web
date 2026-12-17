<?php

declare(strict_types=1);

use App\Enums\BodyType;
use App\Enums\Gearbox;
use App\Models\Camper;
use App\Models\Season;
use Dom\Element;
use Dom\HTMLDocument;

/**
 * Wiersze tabeli: nazwa pola => wartości kolejnych kamperów. Wiersze ukrywane przez „Pokaż tylko różnice” są osobno.
 *
 * @return array{all: array<string, list<string>>, same: list<string>}
 */
function comparisonRows(string $html): array
{
    $rows = ['all' => [], 'same' => []];
    $text = fn (Element $element): string => trim((string) preg_replace('/[ \n]+/', ' ', (string) $element->textContent));

    foreach (HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('tbody tr:has(th[scope="row"])') as $row) {
        $label = $text($row->querySelector('th'));
        $rows['all'][$label] = array_map($text, iterator_to_array($row->querySelectorAll('td:not(:empty)'), preserve_keys: false));

        if (str_contains((string) $row->getAttribute('class'), '#tylko-roznice')) {
            $rows['same'][] = $label;
        }
    }

    return $rows;
}

beforeEach(function () {
    $plan = ['path' => 'campers/rzut.webp', 'alt' => 'Rzut kampera', 'width' => 950, 'height' => 500];

    publishedCamper([
        'model_name' => 'Baron 573', 'slug' => 'baron-573', 'position' => 1, 'units_count' => 2, 'seats' => 4, 'sleeps' => 4, 'length_cm' => 741,
        'gearbox' => Gearbox::Automatic, 'best_for' => ['para', 'rodzina'], 'floor_plan' => $plan,
        'living_area' => '<p><strong>stół</strong> z ławką</p>', 'kitchen' => '<p>lodówka 137 l</p>', 'rear' => '<p>dwa łóżka</p>',
        'equipment_inside' => ['ogrzewanie', 'garnki'], 'equipment_outside' => ['markiza'], 'engine' => 'Fiat Ducato', 'gross_weight_kg' => 3500,
    ]);
    publishedCamper([
        'model_name' => 'Baron 65', 'slug' => 'baron-65', 'position' => 2, 'body_type' => BodyType::Alcove, 'units_count' => 1, 'seats' => 5, 'sleeps' => 4, 'length_cm' => 699,
        'best_for' => ['rodzina', 'para'],
        'living_area' => '<p>stół z ławką</p>', 'above_cab' => '<p>alkowa</p>', 'rear' => '<p>dwa łóżka</p>',
        'equipment_inside' => ['garnki', 'ogrzewanie'], 'equipment_outside' => ['markiza', 'rowery'], 'engine' => 'Fiat Ducato', 'gross_weight_kg' => 3500,
    ]);
});

it('s18-1: pokazuje modele obok siebie z polami z panelu, w kolejności z karty', function () {
    Season::factory()->create(['price_per_day_grosze' => 400_00]);

    $response = $this->get('/kampery/porownaj?modele=baron-573,baron-65')->assertOk()->assertSeeTextInOrder([
        'Strona główna', 'Kampery', 'Porównanie',
        'Porównanie kamperów', 'Ceny są takie same dla wszystkich kamperów.',
        'Baron 573', 'półintegra · 2 auta we flocie', "od 400\u{00A0}zł za dobę",
        'Baron 65', 'alkowa · 1 auto we flocie', "od 400\u{00A0}zł za dobę",
        'Najważniejsze w skrócie', 'Wnętrze', 'Wyposażenie w cenie', 'Parametry techniczne',
    ]);

    expect(comparisonRows((string) $response->getContent())['all'])->toBe([
        'Miejsca do jazdy' => ['4', '5'],
        'Miejsca do spania' => ['4', '4'],
        'Długość' => ["7,41\u{00A0}m", "6,99\u{00A0}m"],
        'Skrzynia biegów' => ['automatyczna', '—brak w opisie'],
        'Dla kogo' => ['para · rodzina', 'rodzina · para'],
        'Część dzienna' => ['stół z ławką', 'stół z ławką'],
        'Nad kabiną' => ['—brak w opisie', 'alkowa'],
        'Kuchnia' => ['lodówka 137 l', '—brak w opisie'],
        'Z tyłu' => ['dwa łóżka', 'dwa łóżka'],
        'Rzut' => ['Powiększ', '—brak w opisie'],
        'W środku' => ['ogrzewanie garnki', 'garnki ogrzewanie'],
        'Na zewnątrz' => ['markiza', 'markiza rowery'],
        'Typ zabudowy' => ['półintegra', 'alkowa'],
        'Silnik' => ['Fiat Ducato', 'Fiat Ducato'],
        'DMC' => ["3500\u{00A0}kg", "3500\u{00A0}kg"],
    ]);
});

it('s18-2: jednakowe wiersze to te same wartości, bez względu na pogrubienie i kolejność na liście', function () {
    $html = (string) $this->get('/kampery/porownaj?modele=baron-573,baron-65')->getContent();

    expect(comparisonRows($html)['same'])->toBe(['Miejsca do spania', 'Dla kogo', 'Część dzienna', 'Z tyłu', 'W środku', 'Silnik', 'DMC']);
});

it('czytnik ekranu dostaje przy każdej wartości model i nazwę pola', function () {
    $document = HTMLDocument::createFromString((string) $this->get('/kampery/porownaj?modele=baron-573,baron-65')->getContent(), LIBXML_NOERROR);
    $cells = $document->querySelectorAll('tbody td[headers]');

    expect($cells->length)->toBe(30);
    foreach ($cells as $cell) {
        [$model, $field, $phone] = explode(' ', (string) $cell->getAttribute('headers'));

        expect($document->getElementById($model)?->textContent)->toContain('Baron')
            ->and(trim((string) $document->getElementById($field)?->textContent))->toBe(trim((string) $document->getElementById($phone)?->textContent))->not->toBe('');
    }
});

it('s18-2: nagłówek grupy znika razem z ostatnim wierszem, a grupy bez danych nie ma', function () {
    Camper::query()->update(['equipment_inside' => [], 'equipment_outside' => [], 'body_type' => BodyType::Alcove]);

    $response = $this->get('/kampery/porownaj?modele=baron-573,baron-65')->assertDontSeeText('Wyposażenie w cenie');
    $groups = HTMLDocument::createFromString((string) $response->getContent(), LIBXML_NOERROR)->querySelectorAll('tbody');

    expect(array_map(fn (Element $group): bool => str_contains((string) $group->getAttribute('class'), '#tylko-roznice'), iterator_to_array($groups, preserve_keys: false)))
        ->toBe([false, false, true]);
});

it('bez cen i rzutów nie zostawia po nich śladu', function () {
    Camper::query()->update(['floor_plan' => null]);

    $this->get('/kampery/porownaj?modele=baron-573,baron-65')
        ->assertDontSeeText('Ceny są takie same')->assertDontSeeText('za dobę')->assertDontSeeText('Rzut')->assertDontSeeText('Zdjęcia poglądowe.');
});

it('s18-3: przy jednym modelu prosi o drugi i pozwala go dodać', function () {
    $response = $this->get('/kampery/porownaj?modele=baron-65')->assertOk()
        ->assertSeeText('W porównaniu jest tylko Baron 65. Dodaj jeszcze jeden kamper, żeby zobaczyć modele obok siebie.')
        ->assertDontSee('<table', escape: false);

    expect(linksIn((string) $response->getContent(), '#tresc'))
        ->toContain(['Dodaj Baron 573', url('/kampery/porownaj?modele=baron-65,baron-573')])
        ->toContain(['Zobacz kampery', url('/kampery')]);
});

it('s18-3: bez wybranych modeli mówi, jak je dodać, także przy błędnym adresie', function (string $query) {
    $response = $this->get("/kampery/porownaj{$query}")->assertOk()->assertSeeText('Nie wybrano jeszcze kamperów do porównania.');

    expect(linksIn((string) $response->getContent(), '#tresc'))->toContain(['Dodaj Baron 573', url('/kampery/porownaj?modele=baron-573')]);
})->with(['brak' => '', 'pusty' => '?modele=', 'nieznany' => '?modele=nieznany', 'tablica' => '?modele[]=baron-573', 'znak zerowy' => '?modele=%00']);

it('nie pokazuje szkicu ani tego samego modelu drugi raz', function () {
    Camper::factory()->create(['model_name' => 'Szkic', 'slug' => 'szkic']);

    $this->get('/kampery/porownaj?modele=baron-573,baron-573,szkic')->assertSeeText('W porównaniu jest tylko Baron 573.')->assertDontSeeText('Szkic');
});

it('s18-4: wybór przywraca tylko adres bez modeli', function () {
    $this->get('/kampery/porownaj')->assertSee('data-compare-restore', escape: false);
    $this->get('/kampery/porownaj?modele=')->assertDontSee('data-compare-restore', escape: false);
    $this->get('/kampery/porownaj?modele=baron-65')->assertDontSee('data-compare-restore', escape: false);
});

it('s18-5: ma zapytanie o każdy model, usuwanie i dodawanie', function () {
    publishedCamper(['model_name' => 'Baron 70', 'slug' => 'baron-70', 'position' => 3]);

    expect(linksIn((string) $this->get('/kampery/porownaj?modele=baron-65,baron-573')->getContent(), '#tresc'))
        ->toContain(['Zapytaj o ten kamper', url('/zapytanie?kamper=baron-65')])
        ->toContain(['Zapytaj o ten kamper', url('/zapytanie?kamper=baron-573')])
        ->toContain(['Baron 65', url('/kampery/baron-65')])
        ->toContain(['Usuń z porównania: Baron 65', url('/kampery/porownaj?modele=baron-573')])
        ->toContain(['Dodaj Baron 70', url('/kampery/porownaj?modele=baron-65,baron-573,baron-70')])
        ->toContain(['Wyczyść porównanie', url('/kampery/porownaj')]);
});

it('porównuje najwyżej cztery modele i piątego nie proponuje', function () {
    foreach ([3, 4, 5] as $number) {
        publishedCamper(['model_name' => "Model {$number}", 'slug' => "model-{$number}", 'position' => $number]);
    }

    $this->get('/kampery/porownaj?modele=baron-573,baron-65,model-3,model-4,model-5')
        ->assertSeeText('Model 4')->assertDontSeeText('Model 5')->assertDontSeeText('Dodaj');
});

it('ma noindex, jeden H1 i własny tytuł', function () {
    $html = (string) $this->get('/kampery/porownaj?modele=baron-573,baron-65')->getContent();

    expect($html)->toContain('<meta name="robots" content="noindex">')->toContain('<title>Porównanie kamperów – ')
        ->and(substr_count($html, '<h1'))->toBe(1);
});

it('s02-5, s06-4: „Dodaj do porównania” jest na liście i karcie, ale nie na stronie głównej', function () {
    foreach (['/kampery' => 2, '/kampery/baron-573' => 1, '/' => 0] as $path => $count) {
        expect(substr_count((string) $this->get($path)->assertOk()->getContent(), 'data-compare-toggle'))->toBe($count);
    }
});

it('przy jednym opublikowanym modelu nie ma czego porównywać', function (string $path) {
    Camper::query()->where('slug', 'baron-65')->delete();

    $this->get($path)->assertOk()->assertDontSeeText('Dodaj do porównania')->assertDontSee('data-compare', escape: false);
})->with(['/kampery', '/kampery/baron-573']);
