<?php

declare(strict_types=1);

use App\Livewire\Forms\InquiryFields;
use App\Livewire\InquiryForm;
use App\Models\Camper;

use function Pest\Livewire\livewire;

it('lista liczby osób idzie od 1 do liczby miejsc największego kampera, ale co najmniej do 2', function (array $seats, array $expected) {
    $campers = collect(array_map(fn (?int $count): Camper => Camper::factory()->make(['seats' => $count]), $seats));

    expect(InquiryFields::peopleOptions($campers))->toBe($expected);
})->with([
    'kampery z 1, 4 i 5 miejscami' => [[1, 4, 5], [1, 2, 3, 4, 5]],
    'jeden kamper z 1 miejscem' => [[1], [1, 2]],
    'kampery bez liczby miejsc' => [[null, null], [1, 2]],
    'bez kamperów' => [[], [1, 2]],
]);

it('formularz odrzuca 0 osób i więcej osób niż miejsc, także gdy kampery mają mniej niż 2 miejsca', function (string $people, bool $rejected) {
    publishedCamper(['slug' => 'jednoosobowy', 'seats' => 1]);

    $form = livewire(InquiryForm::class)->set('fields.people', $people)->call('submit');

    $rejected ? $form->assertHasErrors(['people']) : $form->assertHasNoErrors(['people']);
})->with([
    '0 osób' => ['0', true],
    '1 osoba' => ['1', false],
    '2 osoby' => ['2', false],
    '3 osoby' => ['3', true],
]);

it('termin można przesunąć o 0, 1, 3 albo 7 dni, a inną liczbę dni formularz odrzuca', function (string $days, bool $accepted) {
    $form = livewire(InquiryForm::class)
        ->assertSeeHtmlInOrder(['<option value="0">', '<option value="1">', '<option value="3">', '<option value="7">'])
        ->set('fields.flexible_days', $days)->call('submit');

    $accepted ? $form->assertHasNoErrors(['flexible_days']) : $form->assertHasErrors(['flexible_days']);
})->with([
    '0 dni' => ['0', true],
    '1 dzień' => ['1', true],
    '3 dni' => ['3', true],
    '7 dni' => ['7', true],
    '-1 dzień' => ['-1', false],
    '2 dni' => ['2', false],
    '4 dni' => ['4', false],
    '6 dni' => ['6', false],
    '8 dni' => ['8', false],
]);
