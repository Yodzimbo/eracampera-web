<?php

declare(strict_types=1);

use App\Enums\PetPolicy;
use App\Models\Addon;
use App\Models\IncludedItem;
use App\Models\RentalTerms;
use App\Models\Season;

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
        ->assertDontSeeText('Terminy');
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
        'service_fee_grosze' => 200_00, 'mileage_limit' => '300 km na dobę',
        'advance_percent' => 30, 'advance_due_days' => 3, 'balance_due_days' => 14,
        'pet_policy' => PetPolicy::WithConsent, 'pet_fee_grosze' => 100_00,
        'cancellation_tiers' => [['days_before' => 0, 'refund_percent' => 0], ['days_before' => 30, 'refund_percent' => 100], ['days_before' => 15, 'refund_percent' => 50]],
        'extra_charges' => [['name' => 'Spóźnienie', 'amount_grosze' => 150_00, 'unit' => 'za rozpoczętą godzinę'], ['name' => 'Palenie', 'amount_grosze' => 1500_00, 'unit' => null]],
    ]);

    $html = (string) $this->get('/cennik')->assertOk()->assertSeeTextInOrder([
        'Ceny są takie same dla wszystkich kamperów. Najem trwający dłużej niż 21 dni wyceniamy indywidualnie.',
        'W cenie najmu', 'Markiza', 'Kliny poziomujące',
        'Dodatki', 'Pościel', 'Świeżo uprana.', "Cena: 80\u{00A0}zł za komplet", 'Rowery',
        'Kaucja i opłaty',
        "Kaucja 5000\u{00A0}zł", 'Kaucja jest zwrotna. Wpłacasz ją najpóźniej w dniu odbioru, forma: przelew.',
        'Zwrot do 7 dni roboczych, gdy protokół jest bez uwag, albo do 14 dni roboczych, gdy trzeba coś rozliczyć.',
        "Udział własny w szkodzie z AC: do 4000\u{00A0}zł.",
        'Opłata serwisowa', "200\u{00A0}zł",
        'Kilometry i paliwo', 'Limit kilometrów: 300 km na dobę. Paliwo: odbierasz z pełnym bakiem',
        'Przykład: tydzień w kamperze', 'przykład, bez limitu km',
        'Sezon wysoki – tydzień (7 dób)', "7 × 695\u{00A0}zł", "4865\u{00A0}zł", '+ opłata serwisowa', "200\u{00A0}zł", 'Razem', "5065\u{00A0}zł",
        '+ dodatki, jeśli wybierzesz', "Pościel: 80\u{00A0}zł za komplet",
        'Sezon niski – tydzień (7 dób)', "7 × 400\u{00A0}zł", "2800\u{00A0}zł", 'Razem', "3000\u{00A0}zł",
        "Kaucja: 5000\u{00A0}zł – zwrotna, nie wlicza się do kosztu.",
        'Zadatek i rezygnacja',
        'Rezerwację potwierdza zadatek – 30% ceny najmu, płatny w ciągu 3 dni od potwierdzenia terminu. Pozostałe 70% płacisz najpóźniej 14 dni przed odbiorem.',
        'Rezygnacja: 30 dni lub więcej przed wyjazdem – zwracamy całą wpłatę; od 29 do 15 dni – zwracamy połowę zadatku; 14 dni i mniej – zadatek przepada.',
        'Opłaty dodatkowe', 'Spóźnienie', "150\u{00A0}zł za rozpoczętą godzinę", 'Palenie', "1500\u{00A0}zł",
        'Jasne zasady od początku', 'Wiesz, na jakich zasadach podróżujesz.',
        'minimalny wiek kierowcy', '25 lat', 'prawo jazdy kat. B', '3 lata', 'kaucja zwrotna', "5000\u{00A0}zł",
        'w cenie wynajmu', 'OC + AC + assistance', 'wynajem kamperów', 'Cały rok', 'odbiór i zwrot', 'Kamieniec Wrocławski',
        'Zwierzęta', "Po pisemnej zgodzie, opłata 100\u{00A0}zł",
        'Poznajesz zasady, zanim podejmiesz decyzję.',
    ])->assertDontSeeText('Sezon średni – tydzień')->getContent();

    foreach (['dodatki', 'przyklad', 'warunki'] as $anchor) {
        expect(substr_count($html, "id=\"{$anchor}\""))->toBe(1);
    }
});

it('puste pola nie zostawiają śladu', function () {
    Season::factory()->create(['min_days' => 10]);

    $response = $this->get('/cennik')->assertOk()->assertSeeText('Kilometry i paliwo')->assertSeeText('OC + AC + assistance');

    foreach (['Terminy', 'wyceniamy indywidualnie', 'W cenie najmu', 'Dodatki', 'Kaucja i opłaty Kaucja', 'Opłata serwisowa', 'Limit kilometrów', 'Przykład', 'Zadatek i rezygnacja', 'Opłaty dodatkowe', 'wiek kierowcy', 'kaucja zwrotna', 'Zwierzęta', 'Sprawdź wolny termin'] as $text) {
        $response->assertDontSeeText($text);
    }
});

it('s09-2: progi rezygnacji obejmują każdy dzień', function (array $tiers, string $expected) {
    RentalTerms::current()->update(['cancellation_tiers' => array_map(
        fn (array $tier): array => ['days_before' => $tier[0], 'refund_percent' => $tier[1]],
        $tiers,
    )]);

    $this->get('/cennik')->assertSeeText("Rezygnacja: {$expected}.");
})->with([
    'jeden próg' => [[[0, 100]], 'w dowolnym terminie – zwracamy całą wpłatę'],
    'próg na jeden dzień i dzień wyjazdu' => [[[2, 100], [1, 30], [0, 0]], '2 dni lub więcej przed wyjazdem – zwracamy całą wpłatę; 1 dzień przed wyjazdem – zwracamy 30% zadatku; w dniu wyjazdu – zadatek przepada'],
]);

it('zdania o kaucji, opłacie serwisowej i zadatku zależą od wypełnionych pól', function (array $terms, string $expected) {
    RentalTerms::current()->update($terms);

    $this->get('/cennik')->assertSeeText($expected);
})->with([
    'kaucja bez formy i terminów' => [['deposit_grosze' => 100_00], 'Wpłacasz ją najpóźniej w dniu odbioru.'],
    'tylko zwrot z rozliczeniem' => [['deposit_grosze' => 100_00, 'deposit_settlement_days' => 1], 'Zwrot do 1 dnia roboczego, gdy trzeba coś rozliczyć.'],
    'udział własny bez kaucji' => [['damage_excess_grosze' => 4000_00], "Udział własny w szkodzie z AC Do 4000\u{00A0}zł."],
    'bez opłaty serwisowej' => [['service_fee_grosze' => 0], 'Nie doliczamy jej.'],
    'zadatek bez terminów' => [['advance_percent' => 30], 'Rezerwację potwierdza zadatek – 30% ceny najmu.'],
    'dopłata przy odbiorze' => [['advance_percent' => 30, 'advance_due_days' => 1, 'balance_due_days' => 0], 'w ciągu 1 dnia od potwierdzenia terminu. Pozostałe 70% płacisz najpóźniej w dniu odbioru.'],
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

    $this->get('/cennik')->assertSeeText('100% ceny najmu')->assertDontSeeText('Pozostałe');
});

it('s09-4: przykład liczy się z cen w panelu, bez opłaty serwisowej nie ma sumy, a równe ceny dają jeden przykład', function () {
    Season::factory()->count(2)->create(['price_per_day_grosze' => 450_50]);

    $html = (string) $this->get('/cennik')->assertSeeText("3153,50\u{00A0}zł")->assertDontSeeText('Razem')->getContent();

    expect(substr_count($html, '– tydzień (7 dób)'))->toBe(1);
});

it('s09-5: bez zatwierdzonych dokumentów nie ma do nich linków, a wezwanie czeka na stronę zapytania', function () {
    expect(array_column(linksIn((string) $this->get('/cennik')->getContent(), 'main section'), 0))->toBe(['Strona główna']);

    addInquiryPage();

    expect(linksIn((string) $this->get('/cennik')->getContent(), '#warunki'))->toBe([['Sprawdź wolny termin', url('/zapytanie')]]);
});

it('s00-8: ma jeden H1 oraz własny tytuł i opis dla wyszukiwarki', function () {
    $html = (string) $this->get('/cennik')->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<title>Cennik wynajmu kampera – ')
        ->and($html)->toContain('<meta name="description" content="Ceny wynajmu kampera za dobę');
});
