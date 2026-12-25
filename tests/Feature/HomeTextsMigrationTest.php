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
