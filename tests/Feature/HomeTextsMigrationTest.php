<?php

declare(strict_types=1);

use App\Enums\PageKey;
use App\Models\CompanySettings;
use App\Models\Page;

it('strona główna mówi, że wyposażenie jest na cały wyjazd, a tekst z panelu zostaje', function () {
    $migration = require database_path('migrations/2026_12_25_200000_say_equipment_is_included_for_whole_trip.php');
    $page = Page::for(PageKey::Home);
    expect($page->content['pricing_included'])->toContain('wyposażenie kempingowe na cały wyjazd');

    $migration->down();
    expect($page->refresh()->content['pricing_included'])->toContain('wyposażenie kempingowe na start');

    $migration->up();
    expect($page->refresh()->content['pricing_included'])->toContain('na cały wyjazd')->and($page->updated_at)->toBeNull();

    $page->update(['content' => [...$page->content, 'pricing_included' => '<p>Własny tekst obsługi.</p>']]);
    $migration->up();
    expect($page->refresh()->content['pricing_included'])->toBe('<p>Własny tekst obsługi.</p>');
});

it('ramka zapytania i cennik mają nowe teksty, a tekst z panelu zostaje', function () {
    $migration = require database_path('migrations/2026_12_25_220000_simplify_home_inquiry_and_price_texts.php');
    $page = Page::for(PageKey::Home);
    $new = $page->content;
    expect($new['pricing_text'])->toContain('Podajemy ceny z VAT.')->and($new['final_text'])->toBe($new['inquiry_text']);

    $migration->down();
    expect($page->refresh()->content['pricing_text'])->toContain('Wszystkie kwoty są brutto.')->and($page->content['final_text'])->toStartWith('Podaj termin');

    $migration->up();
    expect($page->refresh()->content)->toEqual($new)->and($page->updated_at)->toBeNull();

    $page->update(['content' => [...$page->content, 'inquiry_text' => 'Własny tekst.']]);
    $migration->up();
    expect($page->refresh()->content['inquiry_text'])->toBe('Własny tekst.');
});

it('cztery kroki są krótkie, a krok zmieniony w panelu zostaje', function () {
    $migration = require database_path('migrations/2026_12_25_210000_shorten_home_steps.php');
    $page = Page::for(PageKey::Home);
    $short = $page->content['steps'];
    CompanySettings::current()->update(['response_time' => 'w ciągu 24 godzin']);

    $this->get('/')->assertSeeTextInOrder([
        'Wybierasz', 'Rezerwujesz', 'W ciągu 24 godzin otrzymujesz od nas potwierdzenie dostępności, cenę oraz warunki najmu.',
        'Podpisujesz umowę', 'Krok 4', 'Ruszasz', 'Kamper gotowy, Ty gotowy. Trasa należy teraz do Ciebie.',
    ])->assertDontSeeText('protokół zdawczo-odbiorczy');

    $migration->down();
    expect($page->refresh()->content['steps'][2]['text'])->toContain('protokół zdawczo-odbiorczy');

    $migration->up();
    expect($page->refresh()->content['steps'])->toEqual($short)->and($page->updated_at)->toBeNull();

    $page->update(['content' => [...$page->content, 'steps' => [['title' => 'Ruszasz', 'text' => 'Własny tekst obsługi.']]]]);
    $migration->up();
    expect($page->refresh()->content['steps'][0]['text'])->toBe('Własny tekst obsługi.');
});

it('„Jak to działa” ma cztery kroki ze strony głównej, a zmiany z panelu zostają', function () {
    $migration = require database_path('migrations/2026_12_25_230000_align_how_it_works_with_home_steps.php');
    $page = Page::for(PageKey::HowItWorks);
    $four = $page->content;
    expect(array_column($four['steps'], 'title'))->toBe(array_column(Page::for(PageKey::Home)->content['steps'], 'title'))
        ->and(array_column($four['after'], 'title'))->toBe(['Zwrot kampera', 'Zwrot kaucji']);

    $migration->down();
    $seven = $page->refresh()->content;
    expect($seven['steps'])->toHaveCount(7)->and($seven['steps'][4]['text'])->toStartWith('Ubezpieczenie jest w cenie.')->and($seven)->not->toHaveKey('after');

    $seven['steps'][0]['text'] = 'Tekst z panelu.';
    $page->update(['content' => $seven]);
    $migration->up();
    expect($page->refresh()->content['steps'][0])->toEqual(['title' => 'Wybierasz', 'text' => 'Tekst z panelu.'])
        ->and(array_slice($page->content['steps'], 1))->toEqual(array_slice($four['steps'], 1))->and($page->content['after'])->toEqual($four['after']);

    $own = [...$four, 'steps' => [['title' => 'Własny krok', 'text' => 'Z panelu.']]];
    $page->update(['content' => $own]);
    $migration->up();
    $migration->down();
    expect($page->refresh()->content)->toEqual($own);
});
