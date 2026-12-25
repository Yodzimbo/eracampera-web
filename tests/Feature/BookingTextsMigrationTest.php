<?php

declare(strict_types=1);

use App\Enums\PageKey;
use App\Models\FaqItem;
use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

function bookingTextsMigration(): Migration
{
    return require database_path('migrations/2026_12_25_160000_apply_agreed_booking_texts.php');
}

it('nietknięte FAQ dostaje nowe odpowiedzi, a puste zostaje puste', function () {
    bookingTextsMigration()->up();
    expect(FaqItem::query()->count())->toBe(0);

    FaqItem::factory()->create(['question' => 'Stare pytanie?']);
    bookingTextsMigration()->up();

    expect(FaqItem::query()->where('question', 'Stare pytanie?')->exists())->toBeFalse()
        ->and(FaqItem::query()->where('question', 'Czy zapytanie blokuje termin?')->exists())->toBeTrue();
});

it('FAQ zmienione w panelu zostaje w całości', function () {
    FaqItem::factory()->create(['question' => 'Nietknięte?']);
    $edited = FaqItem::factory()->create();
    $this->travel(5)->minutes();
    $edited->update(['question' => 'Zmienione?']);

    bookingTextsMigration()->up();

    expect(FaqItem::query()->orderBy('id')->pluck('question')->all())->toBe(['Nietknięte?', 'Zmienione?']);
});

it('w „Jak to działa” podmienia tylko pierwotne zdania i umie to cofnąć', function () {
    $new = Page::for(PageKey::HowItWorks)->content['steps'];
    bookingTextsMigration()->down();
    $page = Page::for(PageKey::HowItWorks);
    $old = $page->content['steps'];

    expect($old[1]['text'])->toContain('Rezerwację potwierdza zadatek')->and($new[1]['text'])->toContain('wstępnie go blokujemy');

    bookingTextsMigration()->up();
    expect($page->refresh()->content['steps'])->toEqual($new)->and($page->updated_at)->toBeNull();

    $page->update(['content' => ['steps' => [['title' => 'Rezerwacja', 'text' => 'Własny tekst obsługi.']]]]);
    bookingTextsMigration()->up();
    expect($page->refresh()->content['steps'][0]['text'])->toBe('Własny tekst obsługi.');
});
