<?php

declare(strict_types=1);

use App\Models\User;

use function Pest\Laravel\actingAs;

// Scenariusz: .ai/qa/panel/panel-001-bez-zewnetrznych-zasobow.md
it('panel po zalogowaniu nie pobiera niczego spoza swojego adresu, także awatara (#113)', function () {
    actingAs(User::factory()->staff()->create(['name' => 'Obsługa Testowa']));

    $page = visit('/admin')->resize(1440, 900)->assertSee('Obsługa Testowa');

    $foreignImages = $page->script(<<<'JS'
        () => [...document.images]
            .map((image) => image.currentSrc || image.src)
            .filter((src) => src && !src.startsWith('data:') && new URL(src).origin !== location.origin)
        JS);
    $foreignResources = $page->script(<<<'JS'
        () => performance.getEntriesByType('resource')
            .map((entry) => entry.name)
            .filter((url) => url.startsWith('http') && new URL(url).origin !== location.origin)
        JS);
    $avatar = $page->script("() => document.querySelector('.fi-user-menu img')?.getAttribute('src') ?? ''");

    expect($foreignImages)->toBe([])
        ->and($foreignResources)->toBe([])
        ->and($avatar)->toStartWith('data:image/svg+xml;base64,');
});
