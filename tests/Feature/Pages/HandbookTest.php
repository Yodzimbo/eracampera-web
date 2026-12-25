<?php

declare(strict_types=1);

use App\Enums\HandbookBlockType;
use App\Enums\LegalDocumentKey;
use App\Enums\PublicationStatus;
use App\Models\CompanySettings;
use App\Models\HandbookChapter;
use App\Models\RentalTerms;
use App\View\ContentVariables;
use Database\Seeders\HandbookChapterSeeder;
use Dom\Element;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Schema;

/** @return array{type: string, title: string, text: string} */
function handbookBlock(string $text, HandbookBlockType $type = HandbookBlockType::Text, string $title = 'Tytuł'): array
{
    return ['type' => $type->value, 'title' => $title, 'text' => $text];
}

it('s13-1: spis prowadzi do 19 rozdziałów, a ostrzeżenia mają ikonę i tekst', function () {
    $this->seed(HandbookChapterSeeder::class);

    $html = (string) $this->get('/ksiega-pokladowa')->assertOk()->assertSeeTextInOrder(['Rozdział 1', 'Zanim ruszysz', 'Rozdział 18', 'Awaria, kolizja, szkoda', 'Rozdział 19', 'Zwrot kampera'])->getContent();

    expect(linksIn($html, 'nav[aria-labelledby="rozdzialy-h2"]'))->toHaveCount(19);
    $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $targets = array_map(fn (Element $link): string => (string) $link->getAttribute('href'), iterator_to_array($page->querySelectorAll('nav[aria-labelledby="rozdzialy-h2"] a')));
    expect($targets)->toBe([
        '#checklista', '#elektryka', '#gabaryty', '#prad', '#woda', '#truma', '#gaz', '#lodowka', '#kuchnia', '#postoj',
        '#toaleta', '#markiza', '#lozka', '#okna-i-drzwi', '#klimatyzacja', '#rowery', '#zima', '#awaria', '#zwrot',
    ]);
    foreach ($targets as $target) {
        expect($page->querySelectorAll("section{$target} h2"))->toHaveCount(1);
    }

    $warnings = $page->querySelectorAll('section .msg-warning');
    expect($warnings)->toHaveCount(22);
    foreach ($warnings as $warning) {
        expect($warning->querySelector('svg'))->not->toBeNull()->and(trim((string) $warning->textContent))->toStartWith('Ostrzeżenie.');
    }
    expect($page->querySelectorAll('#checklista li'))->toHaveCount(15);
});

it('s13-2: rozdział #awaria ma telefon awaryjny do kliknięcia', function () {
    $this->seed(HandbookChapterSeeder::class);
    CompanySettings::current()->update(['phone' => '600 100 200', 'emergency_phone' => '600 300 400']);

    $html = (string) $this->get('/ksiega-pokladowa')->assertDontSeeText('Działa całą dobę.')->getContent();
    expect(linksIn($html, '#awaria'))->toBe([['600 300 400', 'tel:+48600300400']]);

    CompanySettings::current()->update(['emergency_phone_is_24h' => true]);
    $this->get('/ksiega-pokladowa')->assertSeeTextInOrder(['Telefon w razie awarii:', '600 300 400', 'Działa całą dobę.', 'Gdy ktoś jest ranny']);
});

it('bez telefonu awaryjnego zostaje sama rada, bez pustej etykiety', function () {
    $this->seed(HandbookChapterSeeder::class);
    CompanySettings::current()->update(['emergency_phone_is_24h' => true]);

    $this->get('/ksiega-pokladowa')->assertOk()->assertSeeText('Gdy ktoś jest ranny')->assertDontSeeText('Telefon w razie awarii')->assertDontSeeText('Działa całą dobę.');
});

it('s13-2: telefon awaryjny zostaje, gdy tekst pod nim znika z braku wartości', function () {
    CompanySettings::current()->update(['emergency_phone' => '600 300 400', 'response_time' => null]);
    HandbookChapter::factory()->create(['anchor' => 'awaria', 'blocks' => [handbookBlock('Oddzwonimy {czas_odpowiedzi}.', HandbookBlockType::EmergencyPhone, 'Zadzwoń')]]);

    $html = (string) $this->get('/ksiega-pokladowa')->assertSeeText('Zadzwoń:')->assertDontSeeText('Oddzwonimy')->getContent();
    expect(linksIn($html, '#awaria'))->toBe([['600 300 400', 'tel:+48600300400']]);

    CompanySettings::current()->update(['emergency_phone' => null]);
    $this->get('/ksiega-pokladowa')->assertDontSee('id="awaria"', escape: false);
});

it('tytuł fragmentu dostaje dwukropek tylko wtedy, gdy nie kończy się innym znakiem', function (string $title, string $shown) {
    HandbookChapter::factory()->create(['blocks' => [handbookBlock('Zadzwoń.', title: $title)]]);

    $this->get('/ksiega-pokladowa')->assertSeeText("{$shown} Zadzwoń.");
})->with([['Co robić', 'Co robić:'], ['Co robić?', 'Co robić?'], ['Uwaga!', 'Uwaga!'], ['Ważne:', 'Ważne:']]);

it('żadna nazwa w spisie nie powtarza adresu innej części strony', function () {
    approvedDocument(LegalDocumentKey::SiteTerms);
    foreach (['Rozdziały', 'Rozdziały h2', 'Księga h1', 'Stopka campers', 'Stopka terms', 'Menu mobile', 'Treść', 'Awaria', 'Awaria h2'] as $title) {
        HandbookChapter::factory()->create(['short_title' => $title]);
    }

    $page = HTMLDocument::createFromString((string) $this->get('/ksiega-pokladowa')->getContent(), LIBXML_NOERROR);
    $ids = array_map(fn (Element $element): string => $element->id, iterator_to_array($page->querySelectorAll('[id]')));
    expect(array_diff_assoc($ids, array_unique($ids)))->toBe([]);
});

it('s13-4: pod wstępem jest podpowiedź dla Androida i iPhone’a', function () {
    HandbookChapter::factory()->create(['title' => 'Markiza']);

    $this->get('/ksiega-pokladowa')->assertSeeTextInOrder(['Przeczytaj przed wyjazdem', 'Miej Księgę pod ręką', 'na Androidzie w Chrome', 'na iPhonie w Safari', 'Rozdziały', 'Markiza']);
});

it('rozdziały są w kolejności z panelu, bez szkiców i pustych, a numery idą po kolei', function () {
    HandbookChapter::factory()->create(['title' => 'Drugi', 'short_title' => 'B', 'position' => 3]);
    HandbookChapter::factory()->create(['title' => 'Pierwszy', 'short_title' => 'A', 'position' => 1]);
    HandbookChapter::factory()->create(['title' => 'Pusty', 'short_title' => 'C', 'position' => 2, 'blocks' => []]);
    HandbookChapter::factory()->create(['title' => 'Niegotowy', 'short_title' => 'D', 'position' => 0, 'status' => PublicationStatus::Draft]);
    HandbookChapter::factory()->create(['title' => 'Sama lista', 'short_title' => 'E', 'position' => 4, 'blocks' => [], 'checklist' => ['Okna zamknięte.']]);

    $this->get('/ksiega-pokladowa')->assertSeeTextInOrder(['Rozdział 1', 'Pierwszy', 'Rozdział 2', 'Drugi', 'Rozdział 3', 'Sama lista', 'Okna zamknięte.'])
        ->assertDontSeeText('Pusty')->assertDontSeeText('Niegotowy')->assertDontSeeText('Rozdział 4');
});

it('s00-6: teksty biorą liczby z panelu, a fragment bez wartości znika', function () {
    HandbookChapter::factory()->create(['title' => 'Kaucja', 'blocks' => [handbookBlock('Wynosi {kaucja}.', title: 'Kwota')], 'checklist' => ['Masz {kaucja}.']]);
    $this->get('/ksiega-pokladowa')->assertSeeText('Rozdziały właśnie uzupełniamy.')->assertDontSeeText('Miej Księgę')->assertDontSee('rozdzialy-h2')->assertDontSeeText('Kwota');

    RentalTerms::current()->update(['deposit_grosze' => 4500_00]);
    $this->get('/ksiega-pokladowa')->assertSeeTextInOrder(['Kwota:', "Wynosi 4500\u{00A0}zł.", "Masz 4500\u{00A0}zł."]);
});

it('tekst z panelu nie wstawia HTML na stronę', function () {
    $html = '<script>alert(1)</script>';
    HandbookChapter::factory()->create([
        'title' => $html, 'short_title' => $html, 'checklist' => [$html],
        'blocks' => [handbookBlock($html, title: $html), handbookBlock($html, HandbookBlockType::Warning, $html), handbookBlock($html, HandbookBlockType::EmergencyPhone, $html)],
    ]);

    $this->get('/ksiega-pokladowa')->assertOk()->assertDontSee($html, escape: false);
});

it('adres rozdziału powstaje z nazwy w spisie, nie powtarza się i nie zmienia', function () {
    $chapter = HandbookChapter::factory()->create(['short_title' => 'Łóżka i stół']);
    expect($chapter->anchor)->toBe('lozka-i-stol');

    $chapter->update(['short_title' => 'Łóżka']);
    expect($chapter->refresh()->anchor)->toBe('lozka-i-stol');

    $anchors = fn (string $title): array => [HandbookChapter::factory()->create(['short_title' => $title])->anchor, HandbookChapter::factory()->create(['short_title' => $title])->anchor];
    expect($anchors('Woda'))->toBe(['woda', 'woda-2'])
        ->and($anchors('Treść'))->toBe(['tresc-2', 'tresc-3'])
        ->and($anchors('???'))->toBe(['rozdzial', 'rozdzial-2']);
});

it('s00-8: strona ma własny tytuł i opis, a na końcu przycisk zapytania', function () {
    $html = (string) $this->get('/ksiega-pokladowa')->assertOk()
        ->assertSee('<title>Księga Pokładowa – obsługa kampera krok po kroku – EraCampera</title>', escape: false)
        ->assertSee('<meta name="description" content="Toaleta, ogrzewanie', escape: false)->getContent();

    expect(array_slice(linksIn($html, 'main'), -1))->toBe([['Sprawdź wolny termin', route('inquiries.create')]]);
});

it('teksty początkowe nie mają nieznanych zmiennych, a seeder nie dopisuje ich do rozdziałów z panelu', function () {
    $this->seed(HandbookChapterSeeder::class);
    $variables = ContentVariables::current();

    foreach (HandbookChapter::all() as $chapter) {
        foreach ([...array_column($chapter->blocks, 'text'), ...$chapter->checklist] as $text) {
            expect($variables->unknown($text))->toBe([])->and($variables->hasLooseBrace($text))->toBeFalse();
        }
    }

    HandbookChapter::query()->where('anchor', '!=', 'awaria')->delete();
    $this->seed(HandbookChapterSeeder::class);
    expect(HandbookChapter::query()->count())->toBe(1);
});

it('migrację rozdziałów da się cofnąć i uruchomić ponownie', function () {
    $migration = require database_path('migrations/2026_12_17_200000_create_handbook_chapters_table.php');

    $migration->down();
    expect(Schema::hasTable('handbook_chapters'))->toBeFalse();

    $migration->up();
    expect(Schema::hasTable('handbook_chapters'))->toBeTrue();
});

it('nie podaje modeli urządzeń ani pojemności, których nikt nie sprawdził w naszych autach', function () {
    $this->seed(HandbookChapterSeeder::class);

    $this->get('/ksiega-pokladowa')->assertOk()->assertDontSeeText('Truma')->assertDontSeeText('FrostControl')->assertDontSeeText('nad drzwiami wejściowymi')->assertDontSeeText('120 l');
});

it('migracja wymienia nietkniętą Księgę, a zmienioną w panelu i pustą zostawia', function () {
    $migration = require database_path('migrations/2026_12_25_180000_apply_agreed_handbook_chapters.php');
    $migration->up();
    expect(HandbookChapter::query()->count())->toBe(0);

    $chapter = HandbookChapter::factory()->create(['anchor' => 'truma', 'title' => 'Ogrzewanie – Truma']);
    $migration->up();
    expect(HandbookChapter::query()->count())->toBe(19)->and(HandbookChapter::query()->firstWhere('anchor', 'truma')->title)->toBe('Ogrzewanie i ciepła woda');

    $this->travel(5)->minutes();
    HandbookChapter::query()->firstWhere('anchor', 'gaz')->update(['title' => 'Gaz po zmianie']);
    HandbookChapter::query()->where('anchor', 'zima')->delete();
    $migration->up();
    expect(HandbookChapter::query()->count())->toBe(18)->and($chapter->exists)->toBeTrue();
});
