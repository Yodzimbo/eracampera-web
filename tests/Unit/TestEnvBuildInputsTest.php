<?php

declare(strict_types=1);

/**
 * Lista BUILD_INPUTS ze skryptu środowiska QA, czyli pliki, po których zmianie skrypt powtarza `npm run build`.
 *
 * @return list<string>
 */
function testEnvBuildInputs(): array
{
    $script = file_get_contents(dirname(__DIR__, 2).'/.ai/scripts/test-env-up.sh');

    preg_match('/^BUILD_INPUTS="([^"]*)"/m', (string) $script, $matches);

    return preg_split('/\s+/', trim($matches[1] ?? ''), flags: PREG_SPLIT_NO_EMPTY) ?: [];
}

/**
 * Sprawdza, czy plik albo katalog (ścieżka od katalogu repozytorium) leży w którymś z wejść buildu.
 *
 * @param  list<string>  $inputs
 */
function coveredByBuildInputs(string $path, array $inputs): bool
{
    foreach ($inputs as $input) {
        if ($path === $input || str_starts_with($path, $input.'/')) {
            return true;
        }
    }

    return false;
}

it('przebudowuje style środowiska QA po zmianie klas Tailwinda w widokach i klasach PHP (#70)', function () {
    $inputs = testEnvBuildInputs();

    foreach (['resources/css', 'resources/js', 'resources/views', 'app'] as $source) {
        expect(coveredByBuildInputs($source, $inputs))->toBeTrue("BUILD_INPUTS nie obejmuje {$source}");
    }
});

it('przebudowuje style środowiska QA po zmianie pliku importowanego w app.css (#70)', function () {
    $root = dirname(__DIR__, 2);
    $inputs = testEnvBuildInputs();

    preg_match_all("/^@import\s+'(\.[^']+)'/m", (string) file_get_contents($root.'/resources/css/app.css'), $matches);

    expect($matches[1])->not->toBeEmpty();

    foreach ($matches[1] as $import) {
        $path = str_replace($root.'/', '', (string) realpath($root.'/resources/css/'.$import));

        expect(coveredByBuildInputs($path, $inputs))->toBeTrue("BUILD_INPUTS nie obejmuje {$path}");
    }
});
