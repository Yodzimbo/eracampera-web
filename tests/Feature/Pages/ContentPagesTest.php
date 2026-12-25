<?php

declare(strict_types=1);

use App\Enums\PageKey;
use App\Enums\PublicationStatus;
use App\Models\Addon;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\IncludedItem;
use App\Models\Page;
use App\Models\RentalTerms;
use Dom\HTMLDocument;

/** @param array<string, mixed> $content */
function changePage(PageKey $key, array $content): void
{
    $page = Page::for($key);
    $page->update(['content' => [...$page->content, ...$content]]);
}

/** Tekst samej treści, bez stylów i skryptów strony. */
function mainText(string $html): string
{
    return (string) HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('main')?->textContent;
}

const PHOTO = ['path' => 'pages/zdjecie.webp', 'alt' => 'Kampery na placu', 'width' => 1600, 'height' => 1000];

it('s08-1, s08-2: „Jak to działa” ma 4 kroki i część „Po powrocie”, obie listy i wymagania z liczbami z panelu', function () {
    CompanySettings::current()->update(['response_time' => 'w ciągu 24 godzin', 'emergency_phone' => '600 100 200', 'pickup_hours' => '15:00', 'return_hours' => '11:00', 'phone' => '600 700 800']);
    RentalTerms::current()->update([
        'min_driver_age' => 25, 'min_license_years' => 3, 'deposit_grosze' => 4500_00, 'deposit_return_days' => 7, 'deposit_settlement_days' => 14,
        'advance_percent' => 30, 'advance_due_days' => 3, 'balance_due_days' => 14, 'pickup_documents' => ['prawo jazdy', 'dowód osobisty', 'paszport'],
    ]);
    IncludedItem::factory()->create(['name' => 'Markiza']);
    Addon::factory()->count(2)->sequence(['name' => 'Pościel'], ['name' => 'Rowery'])->create();
    Addon::factory()->create(['name' => 'Ekspres', 'status' => PublicationStatus::Draft]);

    $html = (string) $this->get('/jak-to-dziala')->assertOk()->assertSeeTextInOrder([
        'Jak wynająć kampera krok po kroku',
        'Krok 1', 'Wybierasz', 'odpowiemy w ciągu 24 godzin.',
        'Krok 2', 'Rezerwujesz', 'potwierdzamy termin i wstępnie go blokujemy.', 'po wpłacie zadatku 30%, zwykle w ciągu 3 dni od potwierdzenia', 'Pozostałe 70% płacisz najpóźniej 14 dni przed odbiorem.',
        'Krok 3', 'Podpisujesz umowę', "Kaucję 4500\u{00A0}zł wpłacasz", 'Zabierz prawo jazdy, dowód osobisty i paszport.',
        'Krok 4', 'Ruszasz', 'Godziny wydania: 15:00.', '600 100 200',
        'Po powrocie', 'Zwrot kampera', 'Godziny zwrotu: 11:00.', 'Zwrot kaucji', 'w ciągu 7 dni', 'w ciągu 14 dni',
        'W kamperze już jest', 'Markiza', 'Na życzenie, za dopłatą: Pościel, Rowery',
        'Spakuj ze sobą', 'Prawo jazdy, dowód osobisty i paszport', 'Ładowarki do telefonu',
        'Wymagania', 'Minimum 25 lat.', 'Kategoria B, posiadana co najmniej od 3 lat.', "4500\u{00A0}zł, zwrotna",
        'Wolisz zadzwonić?', '600 700 800',
    ])->assertDontSeeText('Krok 5')->getContent();

    expect(mainText($html))->not->toContain('{')->not->toContain('Ekspres');
    expect(linksIn($html, 'main'))->toContain(['Sprawdź wolny termin', route('inquiries.create')], ['600 100 200', 'tel:+48600100200']);
});

it('bez wartości w panelu znikają zdania, a nie całe strony, i żadna zmienna nie wychodzi na stronę', function (string $path) {
    $html = (string) $this->get($path)->assertOk()->assertDontSeeText('Wymagania')->assertDontSeeText('W kamperze już jest')->getContent();

    expect(mainText($html))->not->toContain('{')->not->toContain('}');
})->with(['/jak-to-dziala', '/o-nas', '/kontakt']);

it('kroki i zasady o tym samym tytule pokazują się wszystkie', function () {
    $boxes = [['title' => 'Odbiór', 'text' => 'Pierwszy.'], ['title' => 'Odbiór', 'text' => 'Drugi.']];
    changePage(PageKey::HowItWorks, ['steps' => $boxes]);
    changePage(PageKey::About, ['values' => $boxes]);

    $this->get('/jak-to-dziala')->assertSeeTextInOrder(['Krok 1', 'Odbiór', 'Pierwszy.', 'Krok 2', 'Odbiór', 'Drugi.']);
    $this->get('/o-nas')->assertSeeTextInOrder(['Odbiór', 'Pierwszy.', 'Odbiór', 'Drugi.']);
});

it('krok bez żadnego zdania i pusta lista znikają', function () {
    $this->get('/jak-to-dziala')->assertSeeText('Krok 4')->assertSeeText('Zwrot kampera')->assertDontSeeText('Zwrot kaucji')->assertSeeText('Spakuj ze sobą');

    changePage(PageKey::HowItWorks, ['steps' => [], 'after' => [], 'packing' => ['{dokumenty}'], 'intro' => null]);

    $this->get('/jak-to-dziala')->assertOk()->assertDontSeeText('Od zapytania do wyjazdu')->assertDontSeeText('Po powrocie')->assertDontSeeText('Spakuj ze sobą');
});

it('s11-1: „O nas” liczy auta i modele z opublikowanych kamperów', function () {
    publishedCamper(['model_name' => 'Baron 573', 'slug' => 'baron-573', 'class_key' => 'baron-573', 'units_count' => 2]);
    publishedCamper(['model_name' => 'Baron 65', 'slug' => 'baron-65', 'class_key' => 'baron-65', 'units_count' => 1]);
    Camper::factory()->create(['status' => PublicationStatus::Draft, 'units_count' => 5]);

    $html = (string) $this->get('/o-nas')->assertOk()->assertSeeTextInOrder([
        'O EraCampera', 'Kim jesteśmy', 'Mamy własne kampery: 3 auta, 2 modele.', 'Jak pracujemy', '3 auta, za które odpowiadamy', 'Bez niespodzianek.',
    ])->assertDontSeeText('pięć')->getContent();

    expect(linksIn($html, 'main'))->toContain(['Sprawdź wolny termin', route('inquiries.create')], ['Zobacz kampery', route('campers.index')]);
});

it('s11-2: „Kto za tym stoi” czeka na tekst i zdjęcie, a pustych ramek nie ma', function (array $content, bool $visible) {
    changePage(PageKey::About, $content);

    $response = $this->get('/o-nas')->assertOk();
    expect(str_contains((string) $response->getContent(), 'Kto za tym stoi'))->toBe($visible)
        ->and(substr_count((string) $response->getContent(), '/storage/pages/'))->toBe($visible ? 1 : 0);
})->with([
    'nic' => [[], false],
    'sam tekst' => [['team_text' => '<p>Anna i Jan</p>'], false],
    'samo zdjęcie' => [['team_photo' => PHOTO], false],
    'tekst i zdjęcie' => [['team_text' => '<p>Anna i Jan</p>', 'team_photo' => PHOTO], true],
]);

it('„O nas” bez treści pokazuje sam tytuł i przyciski', function () {
    changePage(PageKey::About, ['who_text' => null, 'values' => []]);

    $this->get('/o-nas')->assertOk()->assertSeeText('O EraCampera')->assertDontSeeText('Kim jesteśmy')->assertDontSeeText('Jak pracujemy');
});

it('HTML wpisany w opis dojazdu i w „Kto za tym stoi” nie działa na stronie', function () {
    CompanySettings::current()->update(['directions' => '<img src=x onerror=alert(1)>', 'customer_parking' => '<img src=x onerror=alert(2)>']);
    changePage(PageKey::About, ['team_text' => '<p>Anna<img src=x onerror=alert(3)></p>', 'team_photo' => PHOTO]);

    $this->get('/kontakt')->assertDontSee('<img src=x', escape: false)->assertSeeText('<img src=x onerror=alert(1)>')->assertSeeText('<img src=x onerror=alert(2)>');
    $this->get('/o-nas')->assertSeeText('Anna')->assertDontSee('alert(3)', escape: false);
});

it('tekst z edytora przechodzi oczyszczanie', function () {
    changePage(PageKey::About, ['who_text' => '<p>Jesteśmy <strong>stąd</strong>.<script>alert(1)</script></p><h1>Drugi tytuł</h1>', 'who_photo' => PHOTO]);

    $this->get('/o-nas')->assertSee('<strong>stąd</strong>', escape: false)->assertSee('alt="Kampery na placu"', escape: false)
        ->assertDontSee('alert(1)', escape: false)->assertDontSee('<h1>Drugi', escape: false);
});

it('s12-1, s12-2: kontakt ma dane z panelu, dojazd z mapą i trasą, bez formularza', function () {
    CompanySettings::current()->update([
        'phone' => '600 700 800', 'contact_hours' => 'pn–pt 9–17', 'email' => 'kontakt@example.com', 'pickup_address' => 'ul. Przykładowa 1', 'directions' => 'Za rondem w prawo.',
        'customer_parking' => 'Auto zostawisz na placu.', 'map_url' => 'https://maps.example.com/trasa', 'legal_name' => 'Firma Przykładowa', 'nip' => '000-000-00-00', 'regon' => '000000000',
    ]);
    changePage(PageKey::Contact, ['map_photo' => [...PHOTO, 'alt' => 'Mapa dojazdu']]);

    $html = (string) $this->get('/kontakt')->assertOk()->assertSeeTextInOrder([
        'Kontakt', 'Telefon', '600 700 800', 'pn–pt 9–17', 'E-mail', 'kontakt@example.com', 'Odbiór i zwrot kamperów', 'ul. Przykładowa 1',
        'Dojazd', 'Dokładny adres: ul. Przykładowa 1.', 'Za rondem w prawo.', 'Auto zostawisz na placu.', 'Wyznacz trasę',
        'Dane firmy', 'Firma Przykładowa', 'NIP: 000-000-00-00 · REGON: 000000000',
    ])->assertSee('id="dojazd"', escape: false)->assertSee('alt="Mapa dojazdu"', escape: false)
        ->assertDontSee('<form', escape: false)->assertDontSee('<iframe', escape: false)->getContent();

    expect(linksIn($html, 'main'))->toContain(
        ['600 700 800', 'tel:+48600700800'], ['kontakt@example.com', 'mailto:kontakt@example.com'],
        ['Sprawdź wolny termin', route('inquiries.create')], ['Wyznacz trasę', 'https://maps.example.com/trasa'],
    );
});

it('s12-1: bez danych firmy kontakt nie ma pustych etykiet', function () {
    $html = (string) $this->get('/kontakt')->assertOk()->assertSeeText('Dojazd')
        ->assertDontSeeText('Odbiór i zwrot kamperów')->assertDontSeeText('Dokładny adres')->assertDontSeeText('Wyznacz trasę')->assertDontSeeText('Dane firmy')->getContent();

    expect($html)->not->toContain('<dl')->not->toContain('tel:')->not->toContain('mailto:');
});

it('s00-8: każda strona ma jeden H1, własny tytuł i opis, które można zmienić w panelu', function (string $path, PageKey $key, string $title) {
    $html = (string) $this->get($path)->assertSee("<title>{$title} – EraCampera</title>", escape: false)->assertSee('<meta name="description"', escape: false)->getContent();
    expect(substr_count($html, '<h1'))->toBe(1);

    Page::for($key)->update(['seo_title' => 'Własny tytuł', 'seo_description' => 'Własny opis']);
    $this->get($path)->assertSee('<title>Własny tytuł – EraCampera</title>', escape: false)->assertSee('content="Własny opis"', escape: false);
})->with([
    ['/jak-to-dziala', PageKey::HowItWorks, 'Jak wynająć kampera – krok po kroku'],
    ['/o-nas', PageKey::About, 'Wynajem kampera Dolny Śląsk – o nas'],
    ['/kontakt', PageKey::Contact, 'Wypożyczalnia kamperów Kamieniec Wrocławski – kontakt'],
]);
