<?php

declare(strict_types=1);

use App\Enums\InquirySource;
use App\Livewire\QuickInquiry;
use App\Models\CompanySettings;
use App\Models\Inquiry;
use App\Models\Season;
use Illuminate\Support\Carbon;
use Livewire\Features\SupportTesting\Testable;

use function Pest\Livewire\livewire;

beforeEach(fn () => Carbon::setTestNow('2026-12-17 12:00:00'));

it('s01-3: zła data od razu ma błąd, a pusta dopiero po kliknięciu przycisku', function () {
    livewire(QuickInquiry::class, ['place' => 'wstep'])
        ->set('fields.pickup_date', '2026-12-16')->call('check')
        ->assertSee('Data odbioru nie może być w przeszłości.')->assertDontSee('Podaj datę zwrotu.')
        ->set('fields.pickup_date', '2026-12-20')->set('fields.return_date', '2026-12-20')->call('check')
        ->assertDontSee('Data odbioru nie może być w przeszłości.')->assertSee('Data zwrotu musi być późniejsza niż data odbioru.')
        ->set('fields.return_date', '')->call('check')->assertHasNoErrors()
        ->set('fields.pickup_date', '')->call('next')->assertReturned(false)->assertSet('asksContact', false)
        ->assertSee('Podaj datę odbioru.')->assertSee('Podaj datę zwrotu.');
});

/** @param array<string, mixed> $contact */
function quickInquiryWithContact(array $contact = []): Testable
{
    $fields = ['name' => 'Anna', 'phone' => '600 100 200', 'consent' => true, ...$contact];

    return livewire(QuickInquiry::class, ['place' => 'wstep'])
        ->set('fields.pickup_date', '2026-12-17')->set('fields.return_date', '2026-12-18')->call('next')
        ->set(collect($fields)->mapWithKeys(fn (mixed $value, string $field): array => ["fields.{$field}" => $value])->all());
}

it('s01-4: po poprawnych datach pyta w tej samej ramce o kontakt i niczego jeszcze nie zapisuje', function () {
    livewire(QuickInquiry::class, ['place' => 'wstep'])
        ->assertSee('Dalej')->assertDontSee('Gdzie mamy odpowiedzieć?')
        ->set('fields.pickup_date', '2026-12-17')->set('fields.return_date', '2026-12-18')
        ->call('next')->assertReturned(true)->assertHasNoErrors()
        ->assertSee('Gdzie mamy odpowiedzieć?')->assertSeeHtml('id="wstep-phone"')->assertSee('Wyślij')->assertDontSee('Dalej');

    expect(Inquiry::query()->exists())->toBeFalse();
});

it('s01-4: dane klienta nie mają nazw pól, więc nie trafią do adresu', function () {
    expect(quickInquiryWithContact()->html())->not->toMatch('/name="(name|email|phone|consent|website)"/')->toContain('name="od"');
});

it('s01-11: zapisuje zapytanie z ramki i prowadzi do potwierdzenia', function () {
    quickInquiryWithContact()->set('fields.flexible_days', '3')->set('fields.people', '1')
        ->call('submit')->assertReturned(true)->assertHasNoErrors()->assertRedirectContains('/zapytanie/wyslano?expires=');

    expect(Inquiry::query()->sole())
        ->source->toBe(InquirySource::HomePage)->source->getLabel()->toBe('Strona główna')
        ->name->toBe('Anna')->phone->toBe('600 100 200')->email->toBeNull()
        ->flexible_days->toBe(3)->people->toBe(1)->camper_name->toBeNull()->message->toBeNull();
});

it('s01-11: bez imienia, kontaktu albo zgody pokazuje błędy i nic nie zapisuje', function () {
    quickInquiryWithContact(['name' => '', 'phone' => '', 'consent' => false])
        ->call('submit')->assertReturned(false)
        ->assertSee('Podaj imię.')->assertDontSee('Podaj imię i nazwisko.')->assertSee('Podaj e-mail albo telefon.')->assertSee('Zaznacz zgodę');

    $this->assertDatabaseEmpty('inquiries');
});

it('s01-11: ma tę samą ochronę przed automatami co pełny formularz', function () {
    quickInquiryWithContact()->set('website', 'spam')->call('submit')->assertReturned(false)
        ->assertSet('blocked', true)->assertSee('Spróbuj ponownie za kilka minut.');

    $this->assertDatabaseEmpty('inquiries');
});

it('s01-11: w drugim kroku można jeszcze zmienić daty, a błąd widać od razu', function () {
    quickInquiryWithContact()->set('fields.return_date', '2026-12-17')->call('check')
        ->assertSee('Data zwrotu musi być późniejsza niż data odbioru.')->assertSee('Gdzie mamy odpowiedzieć?')
        ->call('submit')->assertReturned(false);

    $this->assertDatabaseEmpty('inquiries');
});

it('s01-11: mówi o minimum sezonu i pokazuje klauzulę z panelu', function () {
    Season::factory()->create(['name' => 'Sezon niski', 'periods' => [['from' => '11-01', 'to' => '03-31']], 'min_days' => 3]);
    CompanySettings::current()->update(['inquiry_privacy_notice' => '<p>Kto dba o Twoje dane.</p>']);

    quickInquiryWithContact()->assertSee('Sezon niski: minimalny najem to 3 doby')->assertSee('Kto dba o Twoje dane.');
});

it('bez skryptu jest zwykłym formularzem, a lista osób kończy się na największym kamperze', function () {
    publishedCamper(['seats' => 4]);

    livewire(QuickInquiry::class, ['place' => 'final'])
        ->assertSeeHtml('action="'.route('inquiries.create').'"')->assertSeeHtml('method="get"')
        ->assertSeeHtml('id="final-od"')->assertSeeHtml('name="do"')
        ->assertSeeHtml('<option value="4"')->assertDontSeeHtml('<option value="5"');
});

it('s01-2: ma te same opcje elastycznego terminu co pełny formularz', function () {
    livewire(QuickInquiry::class, ['place' => 'final'])->assertSee('Termin elastyczny')->assertSeeHtml('name="elastycznie"')
        ->assertSeeHtmlInOrder(['<option value="0">nie', '<option value="1">±1 dzień', '<option value="3">±3 dni', '<option value="7">±7 dni']);
});

it('zła data ma jeden komunikat, a data zwrotu bez daty odbioru nie ma błędu kolejności', function () {
    $form = livewire(QuickInquiry::class, ['place' => 'wstep'])
        ->set('fields.pickup_date', '2026-12-20')->set('fields.return_date', 'jutro')->call('check');
    expect($form->errors()->get('return_date'))->toBe(['Podaj datę zwrotu.']);

    $form->set('fields.pickup_date', 'dziś')->set('fields.return_date', '')->call('check');
    expect($form->errors()->get('pickup_date'))->toBe(['Podaj datę odbioru.']);

    $form->set('fields.pickup_date', '')->set('fields.return_date', '2026-12-16')->call('next')
        ->assertSee('Podaj datę odbioru.')->assertDontSee('Data zwrotu musi być późniejsza niż data odbioru.')->assertHasNoErrors(['return_date']);
});
