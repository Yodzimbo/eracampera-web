<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

/**
 * Zwraca wiersz skryptu Composera, który uruchamia Pest.
 */
function pestStep(string $script): string
{
    $composer = json_decode(File::get(base_path('composer.json')), associative: true, flags: JSON_THROW_ON_ERROR);
    $steps = array_values(array_filter(
        $composer['scripts'][$script],
        fn (string $step): bool => str_contains($step, 'vendor/bin/pest'),
    ));
    expect($steps)->toHaveCount(1);

    return $steps[0];
}

it('uruchamia testy w zwięzłym raporcie', function (string $script) {
    expect(pestStep($script))->toContain(' --compact');
})->with(['test', 'coverage', 'test:browser']);

it('nadal wymaga pełnego pokrycia w composer coverage', function () {
    expect(pestStep('coverage'))->toContain(' --coverage --min=100');
});
