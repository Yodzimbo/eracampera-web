<?php

declare(strict_types=1);

use App\Enums\BodyType;
use App\Models\Camper;
use App\Models\Season;
use Illuminate\Support\Facades\Route;

/** @param array<string, mixed> $attributes */
function publishedCamper(array $attributes = []): Camper
{
    return Camper::factory()->published()->create(['brand' => 'Elnagh', 'body_type' => BodyType::SemiIntegrated, ...$attributes]);
}

/** Trasy karty (#18) i strony zapytania (#20), do których prowadzą linki z listy. */
function addCamperLinkTargets(): void
{
    Route::get('/kampery/{slug}', fn (): string => 'ok')->name('campers.show');
    Route::get('/zapytanie', fn (): string => 'ok')->name('inquiries.create');
    Route::getRoutes()->refreshNameLookups();
}

it('s06-1: pod „Dopasuj kampera” pokazuje kafle modeli z liczbą aut, w kolejności z panelu', function () {
    Season::factory()->create(['price_per_day_grosze' => 695_00]);
    Season::factory()->create(['price_per_day_grosze' => 400_00]);
    publishedCamper(['model_name' => 'Baron 65', 'body_type' => BodyType::Alcove, 'seats' => 5, 'sleeps' => 5, 'length_cm' => 699, 'position' => 2]);
    publishedCamper(['model_name' => 'Baron 573', 'units_count' => 2, 'highlights' => ['kuchnia', 'markiza'], 'position' => 1]);

    $response = $this->get('/kampery')->assertOk()->assertSeeTextInOrder([
        'Dopasuj kampera do swojej podróży',
        'Półintegra', 'do 4 osób', 'Alkowa', 'do 5 osób',
        'Nasze kampery',
        'Elnagh Baron 573', 'półintegra · 2 auta', "4 osoby · 4 miejsca do spania · 7,41\u{00A0}m", 'Dwa pojedyncze łóżka z tyłu.', 'kuchnia · markiza', "od 400\u{00A0}zł / doba",
        'Elnagh Baron 65', 'alkowa · 1 auto', "5 osób · 5 miejsc do spania · 6,99\u{00A0}m", "od 400\u{00A0}zł / doba",
    ]);

    expect(substr_count((string) $response->getContent(), '<article'))->toBe(2);
});

it('nie pokazuje szkicu ani typu, który ma same szkice', function () {
    publishedCamper(['model_name' => 'Baron 573']);
    Camper::factory()->create(['model_name' => 'Baron 65', 'body_type' => BodyType::Alcove]);

    $this->get('/kampery')->assertSeeText('Baron 573')->assertDontSeeText('Baron 65')->assertDontSeeText('Alkowa');
});

it('bez kamperów mówi o aktualizacji', function () {
    Camper::factory()->create();

    $this->get('/kampery')
        ->assertOk()
        ->assertSeeText('Listę kamperów właśnie aktualizujemy.')
        ->assertDontSeeText('Nasze kampery');
});

it('puste dane nie zostawiają śladu: cena bez sezonów, cechy, rzut i dopisek o zdjęciu', function () {
    publishedCamper();

    $this->get('/kampery')
        ->assertDontSeeText('/ doba')
        ->assertDontSeeText('Cechy')
        ->assertDontSee('data-floor-plan=', escape: false)
        ->assertDontSeeText('zdjęcie poglądowe');
});

it('przy zdjęciach poglądowych mówi o tym', function () {
    publishedCamper(['photos_are_illustrative' => true]);

    $this->get('/kampery')->assertSeeText('zdjęcie poglądowe');
});

it('s06-2: przy jednym modelu typu link ma jego nazwę i prowadzi na kartę', function () {
    publishedCamper(['model_name' => 'Baron 573', 'slug' => 'baron-573']);
    addCamperLinkTargets();

    $html = (string) $this->get('/kampery')->getContent();

    expect(linksIn($html, '#tresc'))
        ->toContain(['Zobacz Baron 573', url('/kampery/baron-573')])
        ->toContain(['Elnagh Baron 573', url('/kampery/baron-573')])
        ->toContain(['Zobacz kampera', url('/kampery/baron-573')])
        ->toContain(['Sprawdź termin', url('/zapytanie?kamper=baron-573')])
        ->toContain(['Pomóżcie mi wybrać', url('/zapytanie')]);
});

it('s06-2: przy kilku modelach typu link prowadzi do ich kafli', function () {
    publishedCamper(['seats' => 4]);
    publishedCamper(['seats' => 5]);

    $html = (string) $this->get('/kampery')->assertSeeText('do 5 osób')->getContent();

    expect(linksIn($html, '#tresc'))->toContain(['Zobacz półintegry (2)', url('/kampery?typ=polintegra')]);
});

it('żaden link na liście nie prowadzi do 404, zanim powstaną karta i zapytanie', function () {
    publishedCamper();
    publishedCamper();

    $links = array_filter(array_column(linksIn((string) $this->get('/kampery')->getContent(), '#tresc'), 1));

    expect($links)->not->toBeEmpty();
    foreach ($links as $link) {
        $this->get($link)->assertOk();
    }
});

it('s06-3: nieznany typ w adresie pokazuje całą listę', function () {
    publishedCamper(['model_name' => 'Baron 573']);
    publishedCamper(['model_name' => 'Baron 65', 'body_type' => BodyType::Alcove]);

    $this->get('/kampery?typ=nieznany')->assertOk()->assertSeeText('Baron 573')->assertSeeText('Baron 65');
});

it('s06-5: rzut typu pochodzi z pierwszego modelu, który go ma', function () {
    publishedCamper(['model_name' => 'Bez rzutu', 'position' => 1]);
    publishedCamper(['model_name' => 'Z rzutem', 'position' => 2, 'floor_plan' => ['path' => 'campers/rzut.webp', 'alt' => 'Rzut kampera', 'width' => 950, 'height' => 500]]);

    $this->get('/kampery')
        ->assertSee('data-floor-plan="Rzut Elnagh Z rzutem"', escape: false)
        ->assertSee('src="/storage/campers/rzut.webp" alt="Rzut kampera" width="950" height="500"', escape: false);
});

it('s00-8: ma jeden H1 oraz własny tytuł i opis dla wyszukiwarki', function () {
    $html = (string) $this->get('/kampery')->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<title>Dopasuj kampera do swojej podróży – '.config('app.name').'</title>')
        ->and($html)->toContain('<meta name="description" content="Wyjazd we dwoje?');
});
