<?php

declare(strict_types=1);

use App\Enums\BodyType;
use App\Enums\Gearbox;
use App\Enums\LicenceCategory;
use App\Enums\PublicationStatus;
use App\Models\Addon;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\RentalTerms;
use App\Models\Season;

const CAMPER_PHOTO = ['path' => 'campers/wnetrze.webp', 'alt' => 'Kuchnia ze zlewem', 'width' => 960, 'height' => 525];
const CAMPER_PLAN = ['path' => 'campers/rzut.webp', 'alt' => 'Rzut kampera', 'width' => 950, 'height' => 500];

/**
 * Kamper z wypełnionymi wszystkimi polami karty.
 *
 * @param  array<string, mixed>  $attributes
 */
function fullCamper(array $attributes = []): Camper
{
    return publishedCamper([
        'model_name' => 'Baron 573',
        'slug' => 'baron-573',
        'units_count' => 2,
        'gallery' => [CAMPER_PHOTO, CAMPER_PHOTO],
        'floor_plan' => CAMPER_PLAN,
        'gearbox' => Gearbox::Automatic,
        'licence_category' => LicenceCategory::B,
        'production_year' => 2024,
        'living_area' => '<p><strong>fotele obracane</strong> do stołu</p>',
        'above_living_area' => '<p>łóżko opuszczane</p>',
        'above_cab' => '<p>schowek</p>',
        'kitchen' => '<p>lodówka 137 l</p>',
        'bathroom' => '<p>osobny prysznic</p>',
        'rear' => '<p>dwa łóżka</p>',
        'equipment_inside' => ['ogrzewanie', 'garnki'],
        'equipment_outside' => ['markiza'],
        'engine' => 'Fiat Ducato, 140 KM',
        'gross_weight_kg' => 3500,
        'heating' => 'Truma Combi',
        'water_tank_l' => 100,
        'windows' => 'boczne i dachowe',
        'power_supply' => 'gniazdka 230 V',
        'storage_space' => 'garaż 115 × 95 cm',
        'specs_note' => 'Dane producenta.',
        ...$attributes,
    ]);
}

/** @param array<string, mixed> $attributes */
function setRentalTerms(array $attributes): void
{
    RentalTerms::current()->update($attributes);
}

it('s02-1, s02-8: pokazuje sekcje w kolejności standardu karty, z danymi z panelu', function () {
    fullCamper();
    Season::factory()->create(['name' => 'Sezon wysoki', 'periods' => [['from' => '07-01', 'to' => '08-31']], 'price_per_day_grosze' => 695_00, 'min_days' => 7, 'position' => 2]);
    Season::factory()->create(['name' => 'Sezon niski', 'periods' => [['from' => '11-01', 'to' => '03-31']], 'price_per_day_grosze' => 400_00, 'min_days' => 3, 'position' => 1]);
    setRentalTerms(['min_driver_age' => 25, 'min_license_years' => 3, 'deposit_grosze' => 5000_00, 'cancellation_tiers' => [
        ['days_before' => 45, 'retained_percent' => 0],
        ['days_before' => 30, 'retained_percent' => 0],
        ['days_before' => 0, 'retained_percent' => 100],
    ]]);

    Addon::factory()->count(2)->sequence(['name' => 'Pościel'], ['name' => 'Rowery'])->create();

    $this->get('/kampery/baron-573')->assertOk()->assertSeeTextInOrder([
        'Strona główna', 'Kampery', 'Elnagh Baron 573',
        'półintegra · 2 auta we flocie',
        "od 400\u{00A0}zł za dobę",
        'Najważniejsze w skrócie',
        'Miejsca do jazdy', '4', 'Miejsca do spania', '4', 'Długość', "7,41\u{00A0}m",
        'Skrzynia biegów', 'automatyczna', 'Prawo jazdy', 'kat. B', 'Rok produkcji', '2024',
        'Dla kogo:', 'rodzina z dziećmi · dwie pary',
        'Cena i termin',
        'Sezon niski', 'listopad–marzec', "400\u{00A0}zł", 'Sezon wysoki', 'lipiec–sierpień', "695\u{00A0}zł",
        'Kaucja zwrotna', "5000\u{00A0}zł", 'Ceny są takie same dla wszystkich kamperów.', 'Zobacz cennik i warunki',
        'Wnętrze',
        'Część dzienna', 'fotele obracane', 'Nad częścią dzienną', 'łóżko opuszczane', 'Nad kabiną', 'schowek',
        'Kuchnia', 'lodówka 137 l', 'Łazienka', 'osobny prysznic', 'Z tyłu', 'dwa łóżka',
        'Wyposażenie', 'W cenie, bez dopłat', 'W środku', 'ogrzewanie', 'garnki', 'Na zewnątrz', 'markiza', 'Ubezpieczenie jest w cenie najmu.',
        'Na życzenie, za dopłatą', 'Pościel', 'Rowery',
        'Parametry techniczne',
        'Marka / model', 'Elnagh Baron 573', 'Typ zabudowy', 'półintegra', 'Silnik', 'Fiat Ducato, 140 KM', 'DMC', "3500\u{00A0}kg (kat. B)",
        'Ogrzewanie', 'Truma Combi', 'Zbiornik wody', "100\u{00A0}l", 'Okna', 'boczne i dachowe', 'Prąd', 'gniazdka 230 V', 'Schowki', 'garaż 115 × 95 cm',
        'Dane producenta.',
        'Warunki najmu w skrócie',
        'Wiek kierowcy', 'od 25 lat', 'Prawo jazdy', 'kat. B, od 3 lat',
        'Rezygnacja', 'bez kosztów do 30 dni przed wyjazdem', 'Minimalny najem', 'od 3 dób (zależy od sezonu)',
    ]);
});

it('s07-1: puste pola i sekcje nie zostawiają śladu', function () {
    publishedCamper(['slug' => 'baron-65']);

    $response = $this->get('/kampery/baron-65')->assertOk()->assertSeeText('Parametry techniczne');

    foreach (['Skrzynia biegów', 'Prawo jazdy', 'Rok produkcji', 'za dobę', 'Cena i termin', 'Kaucja', 'Wnętrze', 'W środku', 'Silnik', 'DMC', 'Zbiornik wody', 'Warunki najmu w skrócie', 'poglądowe'] as $text) {
        $response->assertDontSeeText($text);
    }
    $response->assertDontSee('id="galeria"', escape: false)->assertDontSee('id="wyposazenie-h2"', escape: false)->assertDontSee('data-floor-plan', escape: false);
});

it('pokazuje dodatki także wtedy, gdy kamper nie ma wpisanego wyposażenia, a szkic dodatku pomija', function () {
    publishedCamper(['slug' => 'baron-65']);
    Addon::factory()->create(['name' => 'Rowery']);
    Addon::factory()->create(['name' => 'Ekspres do kawy', 'status' => PublicationStatus::Draft]);

    $this->get('/kampery/baron-65')
        ->assertSeeTextInOrder(['Wyposażenie', 'Na życzenie, za dopłatą', 'Rowery'])
        ->assertDontSeeText('W cenie, bez dopłat')
        ->assertDontSeeText('Ekspres do kawy');
});

it('brak samej kategorii prawa jazdy, kaucji albo jednej grupy wyposażenia nie psuje reszty sekcji', function () {
    fullCamper(['licence_category' => null, 'equipment_outside' => [], 'specs_note' => null]);
    Season::factory()->create();
    setRentalTerms(['min_license_years' => 1]);

    $this->get('/kampery/baron-573')
        ->assertSeeText("3500\u{00A0}kg")->assertDontSeeText("3500\u{00A0}kg (")
        ->assertSeeText('od 1 roku')
        ->assertSeeText('W środku')->assertDontSeeText('Na zewnątrz')
        ->assertSeeText('Cena i termin')->assertDontSeeText('Kaucja zwrotna');
});

it('s00-6: minimalny najem i bezpłatna rezygnacja wynikają z pól w panelu', function (array $minDays, array $tiers, array $expected) {
    publishedCamper(['slug' => 'baron-573']);
    foreach ($minDays as $days) {
        Season::factory()->create(['min_days' => $days]);
    }
    setRentalTerms(['cancellation_tiers' => $tiers]);

    $this->get('/kampery/baron-573')->assertSeeTextInOrder($expected);
})->with([
    'to samo minimum w każdym sezonie' => [[3, 3], [['days_before' => 1, 'retained_percent' => 0]], ['bez kosztów do 1 dnia przed wyjazdem', 'Minimalny najem', '3 doby']],
    'bez kosztów do końca' => [[1, 2], [['days_before' => 0, 'retained_percent' => 0]], ['bez kosztów do dnia wyjazdu', 'od 1 doby (zależy od sezonu)']],
]);

it('nie obiecuje bezpłatnej rezygnacji, gdy żaden próg nie zwraca całości', function () {
    publishedCamper(['slug' => 'baron-573']);
    setRentalTerms(['min_driver_age' => 25, 'cancellation_tiers' => [['days_before' => 30, 'retained_percent' => 10]]]);

    $this->get('/kampery/baron-573')->assertSeeText('Wiek kierowcy')->assertDontSeeText('Rezygnacja');
});

it('s02-6: nieznany kamper i szkic to strona 404', function () {
    Camper::factory()->create(['slug' => 'szkic']);

    $this->get('/kampery/baron-999')->assertNotFound();
    $this->get('/kampery/szkic')->assertNotFound();
});

it('link do innego modelu pokazuje tylko, gdy ten model jest opublikowany', function () {
    $alternative = publishedCamper(['model_name' => 'Baron 65', 'slug' => 'baron-65', 'body_type' => BodyType::Alcove]);
    publishedCamper(['slug' => 'baron-573', 'alternative_question' => 'Potrzebujesz 5 miejsc?', 'alternative_id' => $alternative->id]);

    $html = (string) $this->get('/kampery/baron-573')->assertSeeText('Potrzebujesz 5 miejsc?')->getContent();
    expect(linksIn($html, '#tresc'))->toContain(['Zobacz Baron 65', url('/kampery/baron-65')]);

    $alternative->update(['status' => 'draft']);

    $this->get('/kampery/baron-573')->assertDontSeeText('Potrzebujesz 5 miejsc?')->assertDontSeeText('Baron 65');
});

it('s02-2: „Zapytaj o ten kamper” jest pod ceną i na końcu karty i przenosi do formularza', function () {
    fullCamper();

    $html = (string) $this->get('/kampery/baron-573')->assertSee('id="zapytanie"', escape: false)->getContent();
    $links = linksIn($html, '#tresc');
    $inquiry = ['Zapytaj o ten kamper', '#zapytanie'];

    expect(array_keys($links, $inquiry, strict: true))->toHaveCount(2)
        ->and(array_last($links))->toBe($inquiry);
});

it('s03-1, s03-16: formularz ma wpisany model z linkiem „zmień”, a pod spodem telefon', function () {
    fullCamper();
    Season::factory()->create();
    CompanySettings::current()->update(['phone' => '600 100 200', 'response_time' => 'w ciągu 24 godzin']);

    $response = $this->get('/kampery/baron-573')->assertSeeTextInOrder([
        'Cena i termin', 'Cena za dobę', 'Zapytaj o ten kamper', 'Kamper:', 'Elnagh Baron 573', 'zmień',
        'Wyślij zapytanie', 'To zapytanie, a nie rezerwacja. Odpowiemy w ciągu 24 godzin', 'Wolisz zadzwonić?', '600 100 200',
        'Parametry techniczne',
    ])->assertDontSee('id="pole-camper"', escape: false);

    expect(linksIn((string) $response->getContent(), '#zapytanie'))->toContain(['zmień', url('/zapytanie?kamper=baron-573')]);
});

it('formularz jest na karcie także wtedy, gdy w panelu nie ma cen', function () {
    fullCamper();

    $this->get('/kampery/baron-573')->assertSeeTextInOrder(['Termin', 'Zapytaj o ten kamper', 'Wyślij zapytanie'])
        ->assertDontSeeText('Cena za dobę')->assertDontSeeText('Cena i termin');
});

it('galeria z jednym zdjęciem nie ma strzałek, a przy zdjęciach poglądowych jest o tym dopisek', function () {
    fullCamper(['gallery' => [CAMPER_PHOTO], 'photos_are_illustrative' => true]);

    $this->get('/kampery/baron-573')
        ->assertSee('src="/storage/campers/wnetrze.webp" alt="Kuchnia ze zlewem" width="960" height="525"', escape: false)
        ->assertSeeTextInOrder(['zdjęcie poglądowe', 'zdjęcia poglądowe'])
        ->assertDontSee('data-next', escape: false);
});

it('oczyszcza HTML wpisany w edytorze', function () {
    fullCamper(['kitchen' => '<p><strong>płyta</strong> gazowa<script>alert(1)</script><img src="x" onerror="alert(2)"></p>']);

    $this->get('/kampery/baron-573')
        ->assertSee('<strong>płyta</strong> gazowa', escape: false)
        ->assertDontSee('alert(', escape: false);
});

it('s00-8: nagłówek i link wklejone w strefę wnętrza zostają samym tekstem', function () {
    fullCamper(['kitchen' => '<h1>Płyta</h1><ul><li>lodówka</li></ul><p><a href="https://example.com">piekarnik</a></p>']);

    $html = (string) $this->get('/kampery/baron-573')->assertSeeTextInOrder(['Płyta', 'lodówka', 'piekarnik'])->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)->and($html)->not->toContain('https://example.com');
});

it('bez wymaganego stażu podaje samą kategorię prawa jazdy', function () {
    fullCamper();
    setRentalTerms(['min_license_years' => 0]);

    $this->get('/kampery/baron-573')->assertSeeText('Warunki najmu w skrócie')->assertDontSeeText('od 0 lat');
});

it('s00-8: ma jeden H1 oraz tytuł i opis ułożone z danych', function () {
    fullCamper();

    $html = (string) $this->get('/kampery/baron-573')->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<title>Kamper Elnagh Baron 573 na wynajem – '.config('app.name').'</title>')
        ->and($html)->toContain("<meta name=\"description\" content=\"Kamper Elnagh Baron 573 (półintegra) na wynajem: 4 osoby, 4 miejsca do spania, 7,41\u{00A0}m.");
});

it('s00-8: tytuł i opis z panelu mają pierwszeństwo', function () {
    fullCamper(['seo_title' => 'Własny tytuł', 'seo_description' => 'Własny opis']);

    $this->get('/kampery/baron-573')
        ->assertSee('<title>Własny tytuł – ', escape: false)
        ->assertSee('<meta name="description" content="Własny opis">', escape: false);
});

it('s00-8: sama spacja w polach wyszukiwarki to puste pole', function () {
    fullCamper(['seo_title' => ' ', 'seo_description' => ' ']);

    $this->get('/kampery/baron-573')
        ->assertSee('<title>Kamper Elnagh Baron 573 na wynajem', escape: false)
        ->assertSee('<meta name="description" content="Kamper Elnagh', escape: false);
});
