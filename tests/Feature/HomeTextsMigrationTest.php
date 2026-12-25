<?php

declare(strict_types=1);

use App\Enums\PageKey;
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
