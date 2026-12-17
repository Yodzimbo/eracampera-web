<?php

declare(strict_types=1);

use App\Enums\LegalDocumentKey;
use App\Enums\LegalDocumentStatus;
use App\Filament\Resources\LegalDocuments\Pages\EditLegalDocument;
use App\Filament\Resources\LegalDocuments\Pages\ListLegalDocuments;
use App\Models\LegalDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

it('nie wpuszcza nikogo spoza obsługi i nie pozwala mu na żadną operację', function () {
    $document = LegalDocument::for(LegalDocumentKey::RentalTerms);
    $urls = ['/admin/legal-documents', "/admin/legal-documents/{$document->id}/edit"];

    foreach ($urls as $url) {
        $this->get($url)->assertRedirect('/admin/login');
    }

    actingAs($user = User::factory()->create());
    foreach ($urls as $url) {
        $this->get($url)->assertForbidden();
    }
    foreach (['viewAny' => LegalDocument::class, 'create' => LegalDocument::class, 'deleteAny' => LegalDocument::class, 'reorder' => LegalDocument::class, 'view' => $document, 'update' => $document, 'delete' => $document] as $ability => $subject) {
        expect($user->can($ability, $subject))->toBeFalse();
    }
});

describe('obsługa', function () {
    beforeEach(function () {
        Storage::fake(LegalDocument::FILE_DISK);
        actingAs($this->staff = User::factory()->staff()->create());
        $this->edit = fn (LegalDocumentKey $key) => livewire(EditLegalDocument::class, ['record' => LegalDocument::for($key)->id]);
        $this->approval = ['status' => LegalDocumentStatus::Approved, 'effective_from' => '2027-02-01', 'reviewed_at' => '2026-11-20', 'is_confirmed' => true];
    });

    it('widzi pięć dokumentów ze statusem i nie może ich dodać, usunąć ani przestawić', function () {
        $documents = LegalDocument::query()->orderBy('id')->get();

        livewire(ListLegalDocuments::class)->assertCanSeeTableRecords($documents, inOrder: true)->assertSee('Wzór umowy najmu')->assertSee('Projekt');
        foreach (['create' => LegalDocument::class, 'deleteAny' => LegalDocument::class, 'reorder' => LegalDocument::class, 'delete' => $documents[0]] as $ability => $subject) {
            expect($this->staff->can($ability, $subject))->toBeFalse();
        }
    });

    it('zapisuje projekt z notatkami, a po zatwierdzeniu gotowy tekst jest na stronie', function () {
        $page = ($this->edit)(LegalDocumentKey::PrivacyPolicy)->assertFormFieldHidden('file_path')->assertActionHidden('preview')
            ->fillForm(['content' => "## § 1. Administrator\n\nNIP __FIRMA_NIP__."])->call('save')->assertHasNoFormErrors()->assertActionVisible('preview');
        $this->get('/polityka-prywatnosci')->assertNotFound();

        $page->fillForm($this->approval)->call('save')->assertHasFormErrors(['content'])->assertSee('__FIRMA_NIP__”');
        expect(LegalDocument::for(LegalDocumentKey::PrivacyPolicy)->isApproved())->toBeFalse();

        $page->fillForm(['content' => "## § 1. Administrator\n\nPrzykładowa Firma."])->call('save')->assertHasNoFormErrors();
        $this->get('/polityka-prywatnosci')->assertOk()->assertSeeText('Przykładowa Firma.')->assertSeeText('Obowiązuje od: 1 lutego 2027');
    });

    it('każdy zapis zatwierdzonego dokumentu wymaga nowego potwierdzenia', function () {
        approvedDocument(LegalDocumentKey::SiteTerms);
        $page = ($this->edit)(LegalDocumentKey::SiteTerms)->fillForm(['title' => 'Regulamin strony', 'is_confirmed' => true])->call('save')->assertHasNoFormErrors();

        $page->fillForm(['title' => 'Inny tytuł'])->call('save')->assertHasFormErrors(['is_confirmed' => 'accepted']);
        expect(LegalDocument::for(LegalDocumentKey::SiteTerms)->title)->toBe('Regulamin strony');

        $page->fillForm(['status' => LegalDocumentStatus::Draft])->call('save')->assertHasNoFormErrors();
        $this->get('/regulamin')->assertNotFound();
    });

    it('nie zatwierdzi dokumentu z brakami', function (array $data, string $field) {
        ($this->edit)(LegalDocumentKey::RentalTerms)
            ->fillForm(['content' => '## § 1. Definicje', ...$this->approval, ...$data])
            ->call('save')->assertHasFormErrors([$field]);

        expect(LegalDocument::for(LegalDocumentKey::RentalTerms)->isApproved())->toBeFalse();
    })->with([
        'bez tytułu' => [['title' => ' '], 'title'],
        'projekt w tytule' => [['title' => 'PROJEKT regulaminu'], 'title'],
        'fragment, którego strona nie pokaże' => [['content' => 'Adres: <adres firmy>'], 'content'],
        'za długa treść' => [['content' => str_repeat('a', 100_001)], 'content'],
        'bez treści' => [['content' => ' '], 'content'],
        'tytuł w treści' => [['content' => "Wstęp\n\n# Ogólne warunki"], 'content'],
        'bez daty obowiązywania' => [['effective_from' => null], 'effective_from'],
        'bez daty sprawdzenia' => [['reviewed_at' => null], 'reviewed_at'],
        'bez potwierdzenia' => [['is_confirmed' => false], 'is_confirmed'],
    ]);

    it('data sprawdzenia może być dzisiejsza w Polsce, ale nie późniejsza', function () {
        $this->travelTo('2027-01-25 23:30');
        $page = ($this->edit)(LegalDocumentKey::RentalTerms)->fillForm(['content' => '## § 1. Definicje', ...$this->approval, 'reviewed_at' => '2027-01-27']);

        $page->call('save')->assertHasFormErrors(['reviewed_at'])->assertSee('Ta data nie może być w przyszłości.');
        $page->fillForm(['reviewed_at' => '2027-01-26'])->call('save')->assertHasNoFormErrors();
    });

    it('wzór umowy to plik PDF: podmiana usuwa stary, a klient pobiera nowy', function () {
        approvedDocument(LegalDocumentKey::RentalTerms);
        $pdf = fn (string $text): UploadedFile => UploadedFile::fake()->createWithContent('umowa.pdf', "%PDF-1.4\n{$text}")->mimeType('application/pdf');

        $page = ($this->edit)(LegalDocumentKey::RentalAgreement)->assertFormFieldHidden('content')->assertActionHidden('preview');
        $page->fillForm($this->approval)->call('save')->assertHasFormErrors(['file_path' => 'required']);
        $page->fillForm(['file_path' => $pdf('pierwszy')])->call('save')->assertHasNoFormErrors()->assertActionVisible('preview');
        $first = LegalDocument::for(LegalDocumentKey::RentalAgreement)->file_path;
        expect($first)->toStartWith('legal/')->toEndWith('.pdf');

        ($this->edit)(LegalDocumentKey::RentalAgreement)->fillForm(['is_confirmed' => true])->call('save')->assertHasNoFormErrors();
        Storage::disk(LegalDocument::FILE_DISK)->assertExists($first);

        ($this->edit)(LegalDocumentKey::RentalAgreement)->set('data.file_path', [])->fillForm(['file_path' => $pdf('drugi'), 'is_confirmed' => true])->call('save')->assertHasNoFormErrors();
        Storage::disk(LegalDocument::FILE_DISK)->assertMissing($first)->assertExists(LegalDocument::for(LegalDocumentKey::RentalAgreement)->file_path);
        $this->get('/wzor-umowy-najmu')->assertOk()->assertStreamedContent("%PDF-1.4\ndrugi");
    });

    it('nieudany zapis pliku nie kasuje starego i nie udaje sukcesu', function () {
        $disk = Storage::disk(LegalDocument::FILE_DISK);
        $disk->put('legal/stary.pdf', '%PDF-1.4');
        approvedDocument(LegalDocumentKey::RentalAgreement, ['file_path' => 'legal/stary.pdf']);
        $page = ($this->edit)(LegalDocumentKey::RentalAgreement)->set('data.file_path', [])
            ->fillForm(['file_path' => UploadedFile::fake()->create('umowa.pdf', 10, 'application/pdf'), 'is_confirmed' => true]);
        Storage::set(LegalDocument::FILE_DISK, Mockery::mock($disk)->makePartial()->shouldReceive('put')->andReturnFalse()->getMock());

        expect(fn () => $page->call('save'))->toThrow(RuntimeException::class, 'Nie udało się zapisać pliku PDF.');
        expect(LegalDocument::for(LegalDocumentKey::RentalAgreement)->file_path)->toBe('legal/stary.pdf')
            ->and($disk->exists('legal/stary.pdf'))->toBeTrue();
    });

    it('puste pole w projekcie nie kasuje dodanego pliku', function () {
        Storage::disk(LegalDocument::FILE_DISK)->put('legal/stary.pdf', '%PDF-1.4');
        LegalDocument::for(LegalDocumentKey::RentalAgreement)->update(['file_path' => 'legal/stary.pdf']);

        ($this->edit)(LegalDocumentKey::RentalAgreement)->set('data.file_path', [])->call('save')->assertHasFormErrors(['file_path' => 'required']);
        Storage::disk(LegalDocument::FILE_DISK)->assertExists('legal/stary.pdf');
    });

    it('nie przyjmuje pliku, który nie jest PDF-em, ani cudzej ścieżki', function () {
        Storage::disk(LegalDocument::FILE_DISK)->put('inne/tajne.pdf', '%PDF-1.4');

        ($this->edit)(LegalDocumentKey::RentalAgreement)->fillForm(['file_path' => UploadedFile::fake()->createWithContent('umowa.pdf', '<html><script>alert(1)</script></html>')->mimeType('text/html')])
            ->call('save')->assertHasFormErrors(['file_path']);
        ($this->edit)(LegalDocumentKey::RentalAgreement)->fillForm(['file_path' => UploadedFile::fake()->create('umowa.pdf', 10 * 1024 + 1, 'application/pdf')])
            ->call('save')->assertHasFormErrors(['file_path']);
        ($this->edit)(LegalDocumentKey::RentalAgreement)->set('data.file_path', ['x' => 'inne/tajne.pdf'])->call('save');

        expect(LegalDocument::for(LegalDocumentKey::RentalAgreement)->file_path)->toBeNull();
    });
});
