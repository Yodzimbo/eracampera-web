<?php

declare(strict_types=1);

use App\Enums\LegalDocumentKey;
use App\Models\RentalTerms;
use App\View\ContentVariables;
use Database\Seeders\DatabaseSeeder;
use Dom\HTMLDocument;
use Illuminate\Support\Arr;

it('s18-1: spis prowadzi do każdej zasady, a kwoty są z panelu', function () {
    $this->seed(DatabaseSeeder::class);

    $html = (string) $this->get('/zasady-najmu')->assertOk()->assertSeeTextInOrder([
        'Zasady najmu', 'Wszystkie zasady w jednym miejscu', 'Spis zasad',
        'Kto może prowadzić kampera', 'co najmniej 25 lat', 'do 3 kierowców',
        'Sezon niski', "400\u{00A0}zł", 'majówka 4 doby', 'każdą dobę liczymy według stawki jej sezonu',
        'od 15:00 pierwszego dnia, a oddajesz do 11:00', "150\u{00A0}zł za każdą rozpoczętą godzinę",
        'W porządku, bez dopłat', "Mocne zabrudzenie: 300\u{00A0}zł", 'Czyszczenie specjalistyczne',
        '30% ceny', '70% ceny', 'Zapytanie nie blokuje terminu',
        "5000\u{00A0}zł i jest zwrotna", 'przelew albo blokada na karcie', 'w ciągu 7 dni',
        'Zatrzymujemy zadatek', 'kontakt@example.com', 'Opłatę serwisową oddajemy zawsze.', 'Raz możesz to zrobić za darmo', '10% rabatu',
        '3000 km na tydzień', 'najwyżej 2 zwierzęta', "1000\u{00A0}zł + koszt czyszczenia", 'festiwale',
        'Zakaz wjazdu: Rosja, Białoruś', 'Opłaty dodatkowe', 'Nieumyte naczynia', "50\u{00A0}zł",
    ])->assertDontSee('dokumenty-h2')->getContent();

    $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $links = array_column(linksIn($html, 'nav[aria-labelledby="spis-h2"]'), 1);
    expect($links)->toHaveCount(13)->and((string) $page->querySelector('main')?->textContent)->not->toContain('{');
    foreach ($links as $anchor) {
        expect($page->querySelectorAll("section{$anchor} h2"))->toHaveCount(1);
    }
});

it('s18-1: bez wartości w panelu zdania i kwoty znikają, a reszta zasad zostaje', function () {
    $this->get('/zasady-najmu')->assertOk()->assertSeeText('Prowadzić mogą tylko osoby wpisane do umowy.')->assertSeeText('Resztę oddajemy w ciągu 7 dni.')
        ->assertDontSeeText('Mocne zabrudzenie')->assertDontSeeText('Plamy na tapicerce')->assertDontSeeText('Kaucja wynosi')
        ->assertDontSee('id="kilometry"', escape: false)->assertDontSee('id="oplaty"', escape: false);
});

it('s18-1: bez terminu dopłaty nie ma zdania o późnej rezerwacji', function () {
    RentalTerms::current()->update(['advance_percent' => 30]);

    $this->get('/zasady-najmu')->assertSeeText('30% ceny')->assertDontSeeText('Rezerwujesz mniej niż');
});

it('s18-2: wstęp i koniec strony mówią o dokumentach tylko wtedy, gdy są zatwierdzone', function () {
    approvedDocument(LegalDocumentKey::RentalTerms);

    $html = (string) $this->get('/zasady-najmu')->assertSeeText('Wiążące są ogólne warunki najmu')->getContent();
    expect(linksIn($html, 'section[aria-labelledby="dokumenty-h2"]'))->toHaveCount(1);
});

it('teksty używają tylko znanych zmiennych', function () {
    $this->seed(DatabaseSeeder::class);
    $variables = ContentVariables::current();

    foreach (array_filter(Arr::dot(__('rental_rules.sections')), is_string(...)) as $key => $text) {
        expect($variables->unknown("{$key} {$text}"))->toBe([]);
    }
});
