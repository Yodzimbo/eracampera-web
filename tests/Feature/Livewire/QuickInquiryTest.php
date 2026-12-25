<?php

declare(strict_types=1);

use App\Livewire\QuickInquiry;
use App\Models\Inquiry;
use Illuminate\Support\Carbon;

use function Pest\Livewire\livewire;

beforeEach(fn () => Carbon::setTestNow('2026-12-17 12:00:00'));

it('s01-3: zła data od razu ma błąd, a pusta dopiero po kliknięciu przycisku', function () {
    livewire(QuickInquiry::class, ['place' => 'wstep'])
        ->set('pickup_date', '2026-12-16')->call('check')
        ->assertSee('Data odbioru nie może być w przeszłości.')->assertDontSee('Podaj datę zwrotu.')
        ->set('pickup_date', '2026-12-20')->set('return_date', '2026-12-20')->call('check')
        ->assertDontSee('Data odbioru nie może być w przeszłości.')->assertSee('Data zwrotu musi być późniejsza niż data odbioru.')
        ->set('return_date', '')->call('check')->assertHasNoErrors()
        ->set('pickup_date', '')->call('submit')->assertReturned(false)
        ->assertSee('Podaj datę odbioru.')->assertSee('Podaj datę zwrotu.');
});

it('s01-4: poprawne daty przepuszcza dalej i niczego nie zapisuje', function () {
    livewire(QuickInquiry::class, ['place' => 'wstep'])
        ->set('pickup_date', '2026-12-17')->set('return_date', '2026-12-18')
        ->call('submit')->assertReturned(true)->assertHasNoErrors();

    expect(Inquiry::query()->exists())->toBeFalse();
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
        ->set('pickup_date', '2026-12-20')->set('return_date', 'jutro')->call('check');
    expect($form->errors()->get('return_date'))->toBe(['Podaj datę zwrotu.']);

    $form->set('pickup_date', 'dziś')->set('return_date', '')->call('check');
    expect($form->errors()->get('pickup_date'))->toBe(['Podaj datę odbioru.']);

    $form->set('pickup_date', '')->set('return_date', '2026-12-16')->call('submit')
        ->assertSee('Podaj datę odbioru.')->assertDontSee('Data zwrotu musi być późniejsza niż data odbioru.')->assertHasNoErrors(['return_date']);
});
