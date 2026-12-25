<?php

declare(strict_types=1);

use App\Enums\FaqGroup;
use App\Enums\FaqLink;
use App\Enums\PublicationStatus;
use App\Models\CompanySettings;
use App\Models\FaqItem;
use App\Models\RentalTerms;
use App\View\ContentVariables;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\FaqItemSeeder;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Schema;

it('s10-1: każda z 6 grup ma link w spisie i własny adres na stronie', function () {
    foreach (array_reverse(FaqGroup::cases()) as $group) {
        FaqItem::factory()->create(['group' => $group]);
    }

    $html = (string) $this->get('/faq')->assertOk()->assertSeeTextInOrder([
        'Najczęstsze pytania o wynajem kampera', 'Rezerwacja i terminy', 'Kto może prowadzić kamper', 'Kaucja i ubezpieczenie', 'Co jest w kamperze', 'Podczas podróży', 'Zwrot kampera',
    ])->getContent();

    expect(linksIn($html, 'nav[aria-label="Grupy pytań"]'))->toBe([
        ['Rezerwacja', '#rezerwacja'], ['Kierowca', '#kierowca'], ['Kaucja i ubezpieczenie', '#kaucja'], ['Wyposażenie', '#wyposazenie'], ['W trasie', '#w-trasie'], ['Zwrot', '#zwrot'],
    ]);
    $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    foreach (FaqGroup::cases() as $group) {
        expect($page->querySelectorAll("section#{$group->anchor()} details"))->toHaveCount(1);
    }
});

it('pytania są w kolejności z panelu, bez szkiców i bez pustych grup', function () {
    FaqItem::factory()->create(['question' => 'Drugie?', 'position' => 2]);
    FaqItem::factory()->create(['question' => 'Pierwsze?', 'position' => 1]);
    FaqItem::factory()->create(['question' => 'Szkic?', 'group' => FaqGroup::Returning, 'status' => PublicationStatus::Draft]);

    $this->get('/faq')->assertSeeTextInOrder(['Pierwsze?', 'Drugie?'])->assertDontSeeText('Szkic?')->assertDontSee('#zwrot', escape: false)->assertDontSeeText('Zwrot kampera');
});

it('s00-6: odpowiedź bierze liczby z panelu, a pytanie bez odpowiedzi znika razem z grupą', function () {
    FaqItem::factory()->create(['question' => 'Ile wynosi kaucja?', 'answer' => '<p>{kaucja} – zwrotna.</p>', 'group' => FaqGroup::Deposit]);
    $this->get('/faq')->assertOk()->assertDontSeeText('Ile wynosi kaucja?')->assertDontSee('Grupy pytań')
        ->assertSeeTextInOrder(['Zebraliśmy pytania', 'Pytania właśnie uzupełniamy.']);

    RentalTerms::current()->update(['deposit_grosze' => 4500_00]);
    $this->get('/faq')->assertSeeTextInOrder(['Ile wynosi kaucja?', "4500\u{00A0}zł – zwrotna."]);
});

it('odpowiedź jest oczyszczona, a telefon awaryjny i link z listy można kliknąć', function () {
    CompanySettings::current()->update(['emergency_phone' => '600 100 200']);
    FaqItem::factory()->create(['question' => '<b>Awaria?</b>', 'answer' => '<h1>Awaria</h1><p>Dzwoń: {telefon_awaryjny}.<script>alert(1)</script></p>', 'link' => FaqLink::Pricing]);
    FaqItem::factory()->create(['question' => 'Bez linku?']);

    $html = (string) $this->get('/faq')->assertDontSee('alert(1)', escape: false)->assertDontSee('<b>Awaria', escape: false)->assertSeeText('<b>Awaria?</b>')->getContent();

    expect(linksIn($html, 'details'))->toBe([['600 100 200', 'tel:+48600100200'], ['Zobacz cennik i warunki', route('pricing')]])
        ->and(substr_count($html, '<h1'))->toBe(1);
});

it('każdy link z listy prowadzi do istniejącej strony i sekcji', function (FaqLink $link) {
    $this->seed(DatabaseSeeder::class);
    $html = (string) $this->get($link->url())->assertOk()->getContent();
    $anchor = parse_url($link->url(), PHP_URL_FRAGMENT);

    expect($link->getLabel())->toStartWith('Zobacz')->and($anchor === null || str_contains($html, "id=\"{$anchor}\""))->toBeTrue();
})->with(FaqLink::cases());

it('s10-4, s00-8: na końcu są oba przyciski, a strona ma własny tytuł i opis', function () {
    $html = (string) $this->get('/faq')->assertOk()->assertSee('<title>Wynajem kampera – kaucja i warunki: pytania – EraCampera</title>', escape: false)
        ->assertSee('<meta name="description" content="Kaucja, ubezpieczenie', escape: false)->getContent();

    expect(array_slice(linksIn($html, 'main'), -2))->toBe([['Sprawdź wolny termin', route('inquiries.create')], ['Zadaj pytanie', route('contact')]]);
});

it('teksty początkowe nie mają nieznanych zmiennych ani kwot, procentów i terminów wpisanych na sztywno', function () {
    $this->seed(DatabaseSeeder::class);
    $variables = ContentVariables::current();

    expect(FaqItem::query()->count())->toBe(38)->and(FaqItem::query()->distinct()->pluck('group'))->toHaveCount(6);
    foreach (FaqItem::all() as $item) {
        // Opłata za obsługę mandatu nie ma pola w panelu.
        $answer = str_replace('doliczamy 100 zł', '', $item->answer);
        expect($variables->unknown($answer))->toBe([])->and($answer)->not->toMatch('/\d+\s*(zł|%|dni|lat)/u');
    }

    $html = (string) $this->get('/faq')->assertSeeText('Zabierz prawo jazdy i dwa dokumenty tożsamości ze zdjęciem.')->assertSeeText('która ma co najmniej 25 lat, a prawo jazdy kat. B co najmniej 3 lata.')
        ->assertSeeText('W cenie: 3000 km na tydzień.')->assertSeeText('Nasza zasada: po zgłoszeniu w zapytaniu')->getContent();
    expect((string) HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('main')?->textContent)->not->toContain('{');
});

it('teksty początkowe mają sens także bez wartości w panelu', function () {
    $this->seed(FaqItemSeeder::class);

    $html = (string) $this->get('/faq')->assertOk()->assertSeeText('Nie. Zapytanie nic nie kosztuje')->assertDontSeeText('Za palenie płacisz')
        ->assertDontSeeText('Twój samochód na czas najmu')->assertDontSeeText('Spóźniony zwrot kosztuje')->getContent();

    expect(linksIn($html, '#w-trasie'))->toContain(['Zobacz kontakt', route('contact')]);
});

it('seeder nie dopisuje tekstów do pytań z panelu', function () {
    FaqItem::factory()->create();
    $this->seed(FaqItemSeeder::class);

    expect(FaqItem::query()->count())->toBe(1);
});

it('migrację pytań da się cofnąć i uruchomić ponownie', function () {
    $migration = require database_path('migrations/2026_12_17_180000_create_faq_items_table.php');

    $migration->down();
    expect(Schema::hasTable('faq_items'))->toBeFalse();

    $migration->up();
    expect(Schema::hasTable('faq_items'))->toBeTrue();
});

it('mówi, kiedy termin jest zablokowany', function () {
    $this->seed(DatabaseSeeder::class);

    $this->get('/faq')->assertSeeTextInOrder(['Czy zapytanie blokuje termin?', 'Nie. Zapytanie nic nie kosztuje', 'masz 48 godzin na decyzję', 'na czas wpłaty zadatku: 3 dni.', 'mniej niż 20 dni, masz 24 godziny na decyzję']);
});
