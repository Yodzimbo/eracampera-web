<?php

declare(strict_types=1);

use Symfony\Component\Process\Process;

/**
 * Uruchamia skrypt bramki mutacyjnej na podanym wyjściu `composer test:mutate` i zwraca kod wyjścia.
 */
function mutationTimeoutsExitCode(string $output): int
{
    $log = tempnam(sys_get_temp_dir(), 'mutate');
    file_put_contents($log, $output);

    try {
        return (new Process(['bash', dirname(__DIR__, 2).'/.github/scripts/mutation-timeouts.sh', $log]))->run();
    } finally {
        unlink($log);
    }
}

it('przepuszcza przebieg, w którym każdy mutant zginął w testach', function () {
    expect(mutationTimeoutsExitCode("Mutations: 9 tested\nScore: 100.00%\n"))->toBe(0);
});

it('oblewa przebieg z mutantem, który przekroczył czas, choć Pest liczy go jako zabitego', function () {
    expect(mutationTimeoutsExitCode("Mutations: 1 timeout, 8 tested\nScore: 100.00%\n"))->toBe(1);
});

it('oblewa przebieg bez podsumowania mutacji', function () {
    expect(mutationTimeoutsExitCode("Playwright is not installed\n"))->toBe(1);
});
