<?php

declare(strict_types=1);

use App\Enums\PetPolicy;
use App\Models\Addon;
use App\Models\IncludedItem;
use App\Models\RentalTerms;
use App\Models\Season;
use App\View\ContentVariables;

it('s09-1: pokazuje cenę, terminy i minimum każdego sezonu w kolejności z panelu', function () {
    Season::factory()->create(['name' => 'Sezon wysoki', 'periods' => [['from' => '07-01', 'to' => '08-31']], 'price_per_day_grosze' => 695_00, 'min_days' => 7, 'position' => 2]);
    Season::factory()->create(['name' => 'Sezon niski', 'periods' => [['from' => '11-01', 'to' => '03-31']], 'price_per_day_grosze' => 400_00, 'min_days' => 3, 'position' => 1]);

    $this->get('/cennik')
        ->assertOk()
        ->assertSeeTextInOrder([
            'Sezon niski', "400\u{00A0}zł", 'za dobę', 'listopad–marzec', '3 doby',
            'Sezon wysoki', "695\u{00A0}zł", 'za dobę', 'lipiec–sierpień', '7 dób',
            'Ceny są takie same dla wszystkich kamperów.',
        ]);
});

it('mówi o aktualizacji, gdy nie ma żadnego sezonu', function () {
    $this->get('/cennik')
        ->assertOk()
        ->assertSeeText('Cennik właśnie aktualizujemy.')
        ->assertDontSeeText('Najkrótszy najem');
});

it('s09-2, s09-3, s09-4: pokazuje wszystkie koszty i zasady z panelu w kolejności z prototypu', function () {
    Season::factory()->create(['name' => 'Sezon niski', 'price_per_day_grosze' => 400_00, 'min_days' => 3]);
    Season::factory()->create(['name' => 'Sezon średni', 'price_per_day_grosze' => 550_00, 'min_days' => 5]);
    Season::factory()->create(['name' => 'Sezon wysoki', 'price_per_day_grosze' => 695_00, 'min_days' => 7]);
    IncludedItem::factory()->count(2)->sequence(['name' => 'Markiza'], ['name' => 'Kliny poziomujące'])->create();
    Addon::factory()->create(['name' => 'Pościel', 'description' => 'Świeżo uprana.', 'price_grosze' => 80_00, 'unit' => 'za komplet']);
    Addon::factory()->create(['name' => 'Rowery']);
    RentalTerms::current()->update([
        'min_driver_age' => 25, 'min_license_years' => 3, 'custom_quote_after_days' => 21,
        'deposit_grosze' => 5000_00, 'deposit_method' => 'przelew', 'deposit_return_days' => 7, 'deposit_settlement_days' => 14, 'damage_excess_grosze' => 4000_00,
        'service_fee_grosze' => 200_00, 'mileage_limit' => '3000 km na tydzień',
        'advance_percent' => 30, 'advance_due_days' => 3, 'balance_due_days' => 14,
        'pet_policy' => PetPolicy::WithConsent, 'pet_fee_grosze' => 100_00,
        'cancellation_tiers' => [['days_before' => 0, 'retained_percent' => 100], ['days_before' => 31, 'retained_percent' => 0], ['days_before' => 15, 'retained_percent' => 30], ['days_before' => 4, 'retained_percent' => 50]],
        'extra_charges' => [['name' => 'Spóźnienie', 'amount_grosze' => 150_00, 'unit' => 'za rozpoczętą godzinę', 'action' => 'Oddajesz kampera o umówionej godzinie'], ['name' => 'Palenie', 'amount_grosze' => 1500_00, 'unit' => null]],
    ]);

    $html = (string) $this->get('/cennik')->assertOk()->assertSeeTextInOrder([
        'W cenie: 3000 km na tydzień.', 'Ceny są takie same dla wszystkich kamperów. Najem trwający dłużej niż 21 dni wyceniamy indywidualnie.',
        'W cenie najmu', 'Markiza', 'Kliny poziomujące',
        'Dodatki', 'Pościel', 'Świeżo uprana.', "Cena: 80\u{00A0}zł za komplet", 'Rowery',
        'Kaucja i opłaty',
        "Kaucja 5000\u{00A0}zł", 'Kaucja jest zwrotna. Wpłacasz ją najpóźniej w dniu odbioru, forma: przelew.',
        'Zwrot do 7 dni, gdy protokół jest bez uwag, albo do 14 dni, gdy trzeba coś rozliczyć.',
        "Udział własny w szkodzie: do 4000\u{00A0}zł.",
        'Opłata serwisowa', "200\u{00A0}zł za cały najem.",
        'Paliwo, gaz i AdBlue', 'z takim poziomem, jaki był przy odbiorze',
        'Przykład: tydzień w kamperze', 'Przykładowy koszt najmu na 7 dób.',
        'Sezon wysoki – tydzień (7 dób)', "7 × 695\u{00A0}zł", "4865\u{00A0}zł", '+ opłata serwisowa', "200\u{00A0}zł", 'Razem', "5065\u{00A0}zł",
        '+ dodatki, jeśli wybierzesz', "Pościel: 80\u{00A0}zł za komplet",
        'Sezon niski – tydzień (7 dób)', "7 × 400\u{00A0}zł", "2800\u{00A0}zł", 'Razem', "3000\u{00A0}zł",
        "Kaucja: 5000\u{00A0}zł – zwrotna, nie wlicza się do kosztu.",
        'Jasne zasady od początku', 'Wiesz, na jakich zasadach podróżujesz.',
        'minimalny wiek kierowcy', '25 lat', 'prawo jazdy kat. B', '3 lata', 'kaucja zwrotna', "5000\u{00A0}zł",
        'w cenie wynajmu', 'Ubezpieczenie', 'wynajem kamperów', 'Cały rok', 'odbiór i zwrot', 'Kamieniec Wrocławski',
        'Zwierzęta', "Po zgłoszeniu w zapytaniu, opłata 100\u{00A0}zł za cały najem",
        'Poznajesz zasady, zanim podejmiesz decyzję.',
        'Zadatek i rezygnacja', 'Jak płacisz',
        'Do 3 dni od potwierdzenia terminu', '30% ceny', 'To zadatek, który rezerwuje kampera.',
        'Najpóźniej 14 dni przed odbiorem', '70% ceny', "Reszta, razem z opłatą serwisową 200\u{00A0}zł.",
        'Rezerwujesz mniej niż 14 dni przed odbiorem? Całość płacisz od razu, w ciągu 24 godzin.',
        'Co, jeśli zrezygnujesz?',
        '31 dni lub więcej przed wyjazdem', 'Oddajemy wszystko', 'od 30 do 15 dni przed wyjazdem', 'Zatrzymujemy zadatek', 'Czyli 30% ceny.',
        'od 14 do 4 dni przed wyjazdem', 'Zatrzymujemy połowę ceny', '3 dni lub mniej przed wyjazdem', 'Nie oddajemy ceny najmu',
        'Opłatę serwisową oddajemy zawsze.',
        "tydzień kosztuje 2800\u{00A0}zł. Rezygnujesz 10 dni przed wyjazdem? Zatrzymujemy 1400\u{00A0}zł i oddajemy 1400\u{00A0}zł oraz opłatę serwisową.",
        'Wolisz zmienić termin?', 'Jeśli to my odwołamy najem,', 'Sprawdź wolny termin',
        'Jak oddać kampera bez dopłat', 'Zwykłe sprzątanie po podróży robimy my',
        'Oddajesz kampera o umówionej godzinie', "150\u{00A0}zł za rozpoczętą godzinę", 'Palenie', "1500\u{00A0}zł", 'Pełną listę opłat dostajesz razem z umową.',
    ])->assertDontSeeText('Sezon średni – tydzień')->getContent();

    foreach (['dodatki', 'przyklad', 'warunki'] as $anchor) {
        expect(substr_count($html, "id=\"{$anchor}\""))->toBe(1);
    }
});

it('puste pola nie zostawiają śladu', function () {
    Season::factory()->create(['min_days' => 10]);

    $response = $this->get('/cennik')->assertOk()->assertSeeText('Paliwo, gaz i AdBlue')->assertSeeText('Ubezpieczenie');

    foreach (['Kiedy', 'wyceniamy indywidualnie', 'W cenie najmu', 'Dodatki', 'Kaucja i opłaty Kaucja', 'Opłata serwisowa', 'W cenie:', 'Przykład', 'Zadatek i rezygnacja', 'Jak oddać kampera', 'wiek kierowcy', 'kaucja zwrotna', 'Zwierzęta'] as $text) {
        $response->assertDontSeeText($text);
    }
});

it('s09-2: progi rezygnacji obejmują każdy dzień', function (array $tiers, array $expected, string $sentence) {
    RentalTerms::current()->update(['cancellation_tiers' => array_map(
        fn (array $tier): array => ['days_before' => $tier[0], 'retained_percent' => $tier[1]],
        $tiers,
    )]);

    $this->get('/cennik')->assertSeeTextInOrder($expected);
    expect(ContentVariables::current()->values['progi_rezygnacji'])->toBe($sentence);
})->with([
    'jeden próg' => [[[0, 0]], ['w dowolnym terminie', 'Oddajemy wszystko', 'Resztę oddajemy w ciągu 7 dni.'], 'w dowolnym terminie – oddajemy wszystko'],
    'próg na jeden dzień i dzień wyjazdu' => [
        [[2, 0], [1, 20], [0, 100]],
        ['2 dni lub więcej przed wyjazdem', 'Oddajemy wszystko', '1 dzień przed wyjazdem', 'Zatrzymujemy 20% ceny', 'w dniu wyjazdu', 'Nie oddajemy ceny najmu'],
        '2 dni lub więcej przed wyjazdem – oddajemy wszystko; 1 dzień przed wyjazdem – zatrzymujemy 20% ceny; w dniu wyjazdu – nie oddajemy ceny najmu',
    ],
]);

it('zdania o kaucji, opłacie serwisowej i zadatku zależą od wypełnionych pól', function (array $terms, string $expected) {
    RentalTerms::current()->update($terms);

    $this->get('/cennik')->assertSeeText($expected);
})->with([
    'kaucja bez formy i terminów' => [['deposit_grosze' => 100_00], 'Wpłacasz ją najpóźniej w dniu odbioru.'],
    'tylko zwrot z rozliczeniem' => [['deposit_grosze' => 100_00, 'deposit_settlement_days' => 1], 'Zwrot do 1 dnia, gdy trzeba coś rozliczyć.'],
    'tylko jeden termin zwrotu' => [['deposit_grosze' => 100_00, 'deposit_return_days' => 7], 'Zwrot do 7 dni od oddania kampera.'],
    'udział własny bez kaucji' => [['damage_excess_grosze' => 4000_00], "Udział własny w szkodzie Do 4000\u{00A0}zł."],
    'bez opłaty serwisowej' => [['service_fee_grosze' => 0], 'Nie doliczamy jej.'],
    'zadatek bez terminów' => [['advance_percent' => 30], 'Po potwierdzeniu terminu 30% ceny'],
    'dopłata przy odbiorze' => [['advance_percent' => 30, 'advance_due_days' => 1, 'balance_due_days' => 0], 'Najpóźniej w dniu odbioru 70% ceny Reszta ceny najmu.'],
    'zakaz zwierząt' => [['pet_policy' => PetPolicy::NotAllowed], 'Nie przyjmujemy'],
]);

it('s09-2: pokazuje każdą stawkę opłaty o tej samej nazwie', function () {
    RentalTerms::current()->update(['extra_charges' => [
        ['name' => 'Spóźnienie', 'amount_grosze' => 150_00, 'unit' => 'za godzinę'],
        ['name' => 'Spóźnienie', 'amount_grosze' => 900_00, 'unit' => 'za dobę'],
    ]]);

    $this->get('/cennik')->assertSeeTextInOrder(['Spóźnienie', "150\u{00A0}zł za godzinę", "900\u{00A0}zł za dobę"]);
});

it('s09-3: bez opublikowanych dodatków link „Wyposażenie” ze stopki prowadzi do „W cenie najmu”', function () {
    IncludedItem::factory()->create(['name' => 'Markiza']);

    $this->get('/cennik')->assertSeeInOrder(['id="dodatki"', 'W cenie najmu', 'Markiza'], escape: false);
});

it('nie mówi o dopłacie, gdy zadatek to cała cena', function () {
    RentalTerms::current()->update(['advance_percent' => 100, 'balance_due_days' => 14]);

    $this->get('/cennik')->assertSeeText('100% ceny')->assertDontSeeText('Reszta');
});

it('s09-4: przykład liczy się z cen w panelu, bez opłaty serwisowej nie ma sumy, a równe ceny dają jeden przykład', function () {
    Season::factory()->count(2)->create(['price_per_day_grosze' => 450_50]);

    $html = (string) $this->get('/cennik')->assertSeeText("3153,50\u{00A0}zł")->assertDontSeeText('Razem')->getContent();

    expect(substr_count($html, '– tydzień (7 dób)'))->toBe(1);
});

it('s09-5: bez zatwierdzonych dokumentów nie ma do nich linków, jest tylko wezwanie do zapytania', function () {
    expect(array_column(linksIn((string) $this->get('/cennik')->getContent(), 'main section'), 0))->toBe(['Strona główna', 'Sprawdź wolny termin']);

    expect(linksIn((string) $this->get('/cennik')->getContent(), '#warunki'))->toBe([['Sprawdź wolny termin', url('/zapytanie')]]);
});

it('s00-8: ma jeden H1 oraz własny tytuł i opis dla wyszukiwarki', function () {
    $html = (string) $this->get('/cennik')->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<title>Cennik wynajmu kampera – ')
        ->and($html)->toContain('<meta name="description" content="Ceny wynajmu kampera za dobę');
});

it('s09-1: sezon pokazuje majówkę z własnym minimum i Wielkanoc', function () {
    Season::factory()->create(['min_days' => 7, 'includes_easter' => true, 'periods' => [['from' => '06-15', 'to' => '08-31'], ['from' => '04-29', 'to' => '05-05', 'name' => 'majówka', 'min_days' => 4]]]);

    $this->get('/cennik')->assertSeeTextInOrder(['Kiedy', '15 czerwca – 31 sierpnia, majówka 29 kwietnia – 5 maja, Wielkanoc', 'Najkrótszy najem', '7 dób, majówka 4 doby'])
        ->assertDontSeeText('od 1');
});

it('s09-2: przykład rezygnacji znika, gdy tego dnia oddajemy wszystko albo nic, a bez opłaty serwisowej o niej nie mówi', function (int $percent, bool $isShown) {
    Season::factory()->create(['price_per_day_grosze' => 400_00, 'min_days' => 3]);
    RentalTerms::current()->update(['cancellation_tiers' => [['days_before' => 0, 'retained_percent' => $percent]]]);

    $response = $this->get('/cennik')->assertDontSeeText('serwisową');
    $isShown ? $response->assertSeeText("Zatrzymujemy 700\u{00A0}zł i oddajemy 2100\u{00A0}zł.") : $response->assertDontSeeText('Rezygnujesz 10 dni');
})->with([[0, false], [25, true], [100, false]]);

it('s09-5: przycisk do zapytania stoi pod zadatkiem, a opłaty są na samym końcu', function () {
    RentalTerms::current()->update(['advance_percent' => 30, 'extra_charges' => [['name' => 'Palenie', 'amount_grosze' => 100_00, 'unit' => null]]]);

    $html = (string) $this->get('/cennik')->assertSeeInOrder(['id="warunki"', 'id="zadatek-h2"', 'id="oplaty-dodatkowe-h2"'], escape: false)->getContent();

    expect(linksIn($html, '#warunki'))->toBe([])->and(linksIn($html, 'section[aria-labelledby="zadatek-h2"]'))->toBe([['Sprawdź wolny termin', url('/zapytanie')]]);
});
