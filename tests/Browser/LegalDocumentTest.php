<?php

declare(strict_types=1);

use App\Enums\LegalDocumentKey;
use App\Enums\LegalDocumentStatus;
use App\Models\LegalDocument;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

/** Dokument z wszystkim, co może rozepchnąć stronę. */
function longDocument(): string
{
    $word = str_repeat('długiesłowo', 7);

    return "{$word}\n\n".implode("\n\n", array_map(fn (int $number): string => "## § {$number}. Paragraf {$word}\n\n4. {$word}\n   - {$word}\n\n### {$word}\n\n[https://example.com/{$word}](https://example.com)\n\n| A | B |\n|---|---|\n| {$word} | 100 zł |", range(1, 14)));
}

it('s00-1: dokument i podgląd projektu mieszczą się na ekranie', function (int $width) {
    $this->seed(DatabaseSeeder::class);
    foreach (LegalDocumentKey::cases() as $key) {
        approvedDocument($key, ['content' => longDocument()]);
    }
    approvedDocument(LegalDocumentKey::RentalTerms, ['title' => str_repeat('długiesłowo', 10), 'content' => longDocument()]);
    $draft = approvedDocument(LegalDocumentKey::SiteTerms, ['status' => LegalDocumentStatus::Draft]);
    actingAs(User::factory()->staff()->create());

    foreach (['/ogolne-warunki-najmu', '/cennik', "/admin/legal-documents/{$draft->id}/preview"] as $path) {
        $page = visit($path)->resize($width, 900)->assertNoSmoke();
        expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);
    }
    $page->assertSee('PROJEKT – nie publikować');
})->with([320, 360, 390, 1440]);

it('s14-1, s00-4: spis działa z klawiatury, a nagłówek nie zasłania paragrafu', function (int $width) {
    approvedDocument(LegalDocumentKey::RentalTerms, ['content' => longDocument()]);

    $page = visit('/ogolne-warunki-najmu')->resize($width, 844)->keys('a[href="#par-1"]', 'Tab');
    expect($page->script('document.activeElement.getAttribute("href")'))->toBe('#par-2')
        ->and($page->script('getComputedStyle(document.activeElement).outlineStyle'))->toBe('solid');

    $page->keys('a[href="#par-2"]', 'Enter')->assertFragmentIs('par-2');
    $top = $page->script('document.querySelector("#par-2-h2").getBoundingClientRect().top');
    expect($top)->toBeGreaterThanOrEqual($page->script('document.querySelector("header").getBoundingClientRect().bottom'))->toBeLessThan(844);
})->with([390, 1440]);

it('s14-4: link „Zobacz wzór umowy” z cennika pokazuje link do pliku', function () {
    $this->seed(DatabaseSeeder::class);
    approvedDocument(LegalDocumentKey::RentalTerms, ['content' => longDocument()]);
    approvedDocument(LegalDocumentKey::RentalAgreement);

    $page = visit('/cennik')->resize(390, 844)->click('Zobacz wzór umowy')->assertPathIs('/ogolne-warunki-najmu')->assertFragmentIs('wzor-umowy');
    $box = $page->script('(() => { const box = document.querySelector("#wzor-umowy a").getBoundingClientRect(); return [box.top, box.bottom]; })()');
    // Link nie może stać tuż przy nagłówku: ułamek piksela zależy od komputera.
    expect($box[0])->toBeGreaterThan($page->script('document.querySelector("header").getBoundingClientRect().bottom') + 8)
        ->and($box[1])->toBeLessThanOrEqual(844);
});

it('s03-17: polityka prywatności przy zgodzie nie zaznacza pola, a po powrocie dane zostają', function () {
    approvedDocument(LegalDocumentKey::PrivacyPolicy);

    $page = visit('/zapytanie')->resize(390, 844)->fill('#pole-name', 'Anna Przykładowa')->wait(1)
        ->click('label[for="pole-consent"] a')->assertPathIs('/polityka-prywatnosci')->assertSee('Obowiązuje od');

    $page->back()->assertPathIs('/zapytanie')->assertValue('#pole-name', 'Anna Przykładowa')->assertNotChecked('#pole-consent');
});

// Scenariusz: .ai/qa/panel/panel-006-pdf-umowy-zatwierdzony.md
it('obsługa dodaje w panelu PDF umowy i zatwierdza go', function () {
    Storage::fake('tmp-for-tests');
    Storage::fake(LegalDocument::FILE_DISK);
    approvedDocument(LegalDocumentKey::RentalTerms);
    $agreement = LegalDocument::for(LegalDocumentKey::RentalAgreement);
    $agreement->update(['effective_from' => '2026-02-01', 'reviewed_at' => '2026-01-20']);
    actingAs(User::factory()->staff()->create());
    // Panel rozpoznaje typ po rozszerzeniu, a plik tymczasowy go nie ma.
    $file = UploadedFile::fake()->createWithContent('umowa.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n")->move(storage_path('framework/testing'), 'umowa.pdf');

    $page = visit("/admin/legal-documents/{$agreement->id}/edit")->resize(1440, 900)->attach(panelFileInput('file_path'), $file->getPathname())->assertSee('Przesłano')
        ->select('[id="form.status"]', 'approved')->check('[id="form.is_confirmed"]')->press('Zapisz')->assertSee('Zapisano zmiany')->assertNoJavaScriptErrors();

    expect($agreement->refresh())->isApproved()->toBeTrue()->file_path->toStartWith('legal/');
    $page->navigate('/ogolne-warunki-najmu')->assertSee('Wzór umowy najmu (PDF)');
});
