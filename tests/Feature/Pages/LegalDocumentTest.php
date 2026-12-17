<?php

declare(strict_types=1);

use App\Enums\LegalDocumentKey;
use App\Enums\LegalDocumentStatus;
use App\Models\CompanySettings;
use App\Models\LegalDocument;
use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

const LEGAL_PAGES = [
    'warunki najmu' => [LegalDocumentKey::RentalTerms, '/ogolne-warunki-najmu'],
    'regulamin' => [LegalDocumentKey::SiteTerms, '/regulamin'],
    'polityka prywatności' => [LegalDocumentKey::PrivacyPolicy, '/polityka-prywatnosci'],
    'polityka cookies' => [LegalDocumentKey::CookiePolicy, '/polityka-cookies'],
];

/** Wzór umowy z plikiem, zatwierdzony. */
function approvedAgreement(): LegalDocument
{
    Storage::fake(LegalDocument::FILE_DISK)->put('legal/umowa.pdf', '%PDF-1.4 wzór');

    return approvedDocument(LegalDocumentKey::RentalAgreement, ['content' => null, 'file_path' => 'legal/umowa.pdf']);
}

it('s14-1, s00-8: zatwierdzony dokument ma tytuł, datę, spis i adres każdego paragrafu', function (LegalDocumentKey $key, string $path) {
    $title = approvedDocument($key)->title;

    $html = (string) $this->get($path)->assertOk()
        ->assertSeeTextInOrder([$title, 'Obowiązuje od: 1 lutego 2027', 'Wstęp do dokumentu.', 'Spis paragrafów', "§\u{00A0}1", 'Definicje', "§\u{00A0}1. Definicje", 'Kamper', "§\u{00A0}2. Zwrot", 'Treść drugiego paragrafu.'])
        ->assertSee("<title>{$title} – EraCampera</title>", escape: false)->assertSee('<meta name="description" content="'.__("legal.descriptions.{$key->value}").'">', escape: false)
        ->assertDontSeeText('PROJEKT')->assertDontSee('noindex')->getContent();

    $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    expect($page->querySelectorAll('h1'))->toHaveCount(1)
        ->and(array_column(linksIn($html, 'nav[aria-labelledby="spis-h2"]'), 1))->toBe(['#par-1', '#par-2'])
        ->and($page->querySelectorAll('section#par-1 h2, section#par-2 h2'))->toHaveCount(2)
        ->and($page->querySelector('#par-1 ol strong')?->textContent)->toBe('Kamper');
})->with(LEGAL_PAGES);

it('s14-3: publiczny adres projektu to strona 404, także dla obsługi', function (LegalDocumentKey $key, string $path) {
    approvedDocument($key, ['status' => LegalDocumentStatus::Draft]);

    $this->get($path)->assertNotFound()->assertSeeText('Nie ma takiej strony')->assertDontSeeText('Wstęp do dokumentu.');
    actingAs(User::factory()->staff()->create())->get($path)->assertNotFound();
})->with(LEGAL_PAGES);

it('s14-4: wzór umowy da się pobrać dopiero po zatwierdzeniu obu dokumentów', function () {
    $agreement = approvedAgreement();
    $terms = approvedDocument(LegalDocumentKey::RentalTerms);

    $html = (string) $this->get('/ogolne-warunki-najmu')->assertSeeTextInOrder(['Wstęp do dokumentu.', 'Wzór umowy najmu (PDF)', 'Spis paragrafów'])->getContent();
    expect(linksIn($html, '#wzor-umowy'))->toBe([['Wzór umowy najmu (PDF)', route('legal.rental-agreement')]]);
    $this->get('/wzor-umowy-najmu')->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertDownload('wzor-umowy-najmu.pdf')->assertStreamedContent('%PDF-1.4 wzór');

    $terms->update(['status' => LegalDocumentStatus::Draft]);
    $this->get('/wzor-umowy-najmu')->assertNotFound();

    $terms->update(['status' => LegalDocumentStatus::Approved]);
    $agreement->update(['status' => LegalDocumentStatus::Draft]);
    $this->get('/wzor-umowy-najmu')->assertNotFound();
    $this->get('/ogolne-warunki-najmu')->assertOk()->assertDontSeeText('Wzór umowy najmu');
});

it('s14-2: projekt widzi tylko obsługa w podglądzie, z paskiem i bez wyszukiwarki', function () {
    $document = approvedDocument(LegalDocumentKey::PrivacyPolicy, ['status' => LegalDocumentStatus::Draft, 'effective_from' => null]);
    $url = "/admin/legal-documents/{$document->id}/preview";

    $this->get($url)->assertRedirect('/admin/login');
    actingAs(User::factory()->create())->get($url)->assertForbidden();

    actingAs(User::factory()->staff()->create())->get($url)->assertOk()
        ->assertSeeTextInOrder(['PROJEKT – nie publikować', 'Polityka prywatności', 'Wstęp do dokumentu.'])
        ->assertSee('<meta name="robots" content="noindex">', escape: false)->assertDontSeeText('Obowiązuje od');

    $document->update(['status' => LegalDocumentStatus::Approved]);
    $this->get($url)->assertOk()->assertDontSeeText('PROJEKT')->assertSee('noindex');
});

it('s14-2: pliki dokumentów są na dysku bez publicznego adresu', function () {
    $disk = config('filesystems.disks.'.LegalDocument::FILE_DISK);

    expect($disk)->root->toBe(storage_path('app/private'))->not->toHaveKeys(['url', 'visibility']);
    expect(config('filesystems.links'))->not->toContain($disk['root']);
});

it('gdy pliku brakuje na dysku, klient widzi stronę 404, a błąd trafia do logu', function () {
    Log::spy();
    $agreement = approvedAgreement();
    approvedDocument(LegalDocumentKey::RentalTerms);
    Storage::disk(LegalDocument::FILE_DISK)->delete((string) $agreement->file_path);

    $this->get('/wzor-umowy-najmu')->assertNotFound();
    Log::shouldHaveReceived('error')->once()->with('Brakuje pliku dokumentu prawnego.', ['document' => 'rental_agreement']);
});

it('s14-2: plik projektu umowy otwiera tylko obsługa', function () {
    $agreement = approvedAgreement();
    $agreement->update(['status' => LegalDocumentStatus::Draft]);
    $url = "/admin/legal-documents/{$agreement->id}/preview";

    $this->get($url)->assertRedirect('/admin/login');
    $this->get('/storage/legal/umowa.pdf')->assertForbidden();

    actingAs(User::factory()->staff()->create())->get($url)->assertOk()->assertHeader('Content-Disposition', 'inline; filename=wzor-umowy-najmu.pdf');
    $agreement->update(['file_path' => null]);
    $this->get($url)->assertNotFound();
});

it('s17-5: kolumna „Warunki” w stopce pokazuje tylko zatwierdzone dokumenty', function () {
    CompanySettings::current()->update(['legal_name' => 'Przykładowa Firma']);
    approvedDocument(LegalDocumentKey::CookiePolicy);
    approvedAgreement();
    $links = fn (): array => linksIn((string) $this->get('/')->getContent(), 'footer [aria-labelledby="stopka-terms"]');

    expect($links())->toBe([['Polityka cookies', route('legal.cookie-policy')]]);
    $this->get('/')->assertDontSeeText('Dokumenty pojawią się po zatwierdzeniu.')->assertDontSeeText('Polityka prywatności');

    foreach (LEGAL_PAGES as [$key]) {
        approvedDocument($key);
    }
    expect($links())->toBe([
        ['Ogólne warunki najmu', route('legal.rental-terms')],
        ['Wzór umowy najmu', route('legal.rental-terms').'#wzor-umowy'],
        ['Regulamin serwisu', route('legal.site-terms')],
        ['Polityka prywatności', route('legal.privacy-policy')],
        ['Polityka cookies', route('legal.cookie-policy')],
    ]);
    $this->get('/')->assertSeeTextInOrder(['© '.now()->year, 'Przykładowa Firma', '· Polityka prywatności']);
    foreach ($links() as [, $url]) {
        $this->get($url)->assertOk();
    }
});

it('s09-5: cennik linkuje tylko do zatwierdzonych dokumentów', function () {
    approvedAgreement();
    $this->get('/cennik')->assertDontSeeText('zapoznać się z dokumentami')->assertDontSeeText('Zobacz ogólne warunki najmu')->assertDontSeeText('Zobacz wzór umowy');

    approvedDocument(LegalDocumentKey::RentalTerms);
    expect(linksIn((string) $this->get('/cennik')->assertSeeText('spokojnie zapoznać się z dokumentami.')->getContent(), '#warunki'))->toBe([
        ['Zobacz ogólne warunki najmu', route('legal.rental-terms')],
        ['Zobacz wzór umowy', route('legal.rental-terms').'#wzor-umowy'],
        ['Sprawdź wolny termin', route('inquiries.create')],
    ]);
});

it('s03-17: przy zgodzie jest link do zatwierdzonej polityki prywatności', function (string $path) {
    publishedCamper(['slug' => 'baron-573']);
    $this->get($path)->assertSeeText("zapytanie.\u{00A0}*")->assertDontSeeText('polityce prywatności');

    approvedDocument(LegalDocumentKey::PrivacyPolicy);
    $html = (string) $this->get($path)->assertSeeText("w celu odpowiedzi na to zapytanie. Więcej w polityce prywatności.\u{00A0}*")->getContent();
    expect(linksIn($html, 'label[for="pole-consent"]'))->toBe([['polityce prywatności', route('legal.privacy-policy')]]);
})->with(['/zapytanie', '/kampery/baron-573']);

it('migrację dokumentów da się cofnąć i uruchomić ponownie', function () {
    $migration = require database_path('migrations/2026_12_17_230000_create_legal_documents_table.php');

    $migration->down();
    expect(Schema::hasTable('legal_documents'))->toBeFalse();

    $migration->up();
    expect(LegalDocument::query()->orderBy('id')->get()->pluck('key')->all())->toBe(LegalDocumentKey::cases())
        ->and(LegalDocument::query()->approved()->exists())->toBeFalse();
});
