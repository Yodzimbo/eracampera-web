<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Symfony\Component\Process\PhpExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * Uruchamia wiersz o kluczu ze skryptu `composer setup` w pustym katalogu.
 * Zamiast aplikacji jest tam atrapa `artisan`, więc test nie dotyka prawdziwego `.env`.
 */
function runSetupKeyStep(string $env, int $artisanExitCode = 0): array
{
    $composer = json_decode(File::get(base_path('composer.json')), associative: true, flags: JSON_THROW_ON_ERROR);
    $steps = array_values(array_filter(
        $composer['scripts']['setup'],
        fn (string $step): bool => str_contains($step, 'key:generate'),
    ));
    expect($steps)->toHaveCount(1);

    $php = (new PhpExecutableFinder)->find();
    $directory = storage_path('framework/testing/composer-setup-'.bin2hex(random_bytes(6)));
    File::ensureDirectoryExists($directory);

    try {
        File::put("{$directory}/.env", $env);
        File::put("{$directory}/artisan", "<?php file_put_contents('wywolanie', implode(' ', array_slice(\$argv, 1))); exit({$artisanExitCode});");

        // Composer zamienia `@php` na ścieżkę do PHP tylko na początku wiersza.
        $process = Process::fromShellCommandline(
            (string) preg_replace('/^@php /', escapeshellarg((string) $php).' ', $steps[0]),
            $directory,
        );
        $process->run();

        return [
            'exitCode' => $process->getExitCode(),
            'output' => $process->getOutput().$process->getErrorOutput(),
            'artisan' => File::exists("{$directory}/wywolanie") ? File::get("{$directory}/wywolanie") : null,
        ];
    } finally {
        File::deleteDirectory($directory);
    }
}

it('nie podmienia klucza, który już jest w .env', function (string $line) {
    $result = runSetupKeyStep("APP_NAME=EraCampera\n{$line}\nAPP_DEBUG=true\n");

    expect($result['artisan'])->toBeNull()
        ->and($result['exitCode'])->toBe(0)
        ->and($result['output'])->not->toContain('przykladowy');
})->with([
    'bez cudzysłowu' => 'APP_KEY=base64:przykladowy-klucz=',
    'w cudzysłowie' => 'APP_KEY="base64:przykladowy-klucz="',
]);

it('tworzy klucz, gdy w .env go brakuje', function (string $line) {
    $result = runSetupKeyStep("APP_NAME=EraCampera\n{$line}\nAPP_DEBUG=true\n");

    expect($result['artisan'])->toBe('key:generate')
        ->and($result['exitCode'])->toBe(0);
})->with([
    'pusty' => 'APP_KEY=',
    'pusty cudzysłów' => 'APP_KEY=""',
    'sam komentarz' => 'APP_KEY= # uzupełnij',
    'komentarz bez odstępu' => 'APP_KEY=#uzupelnij',
]);

it('przerywa setup, gdy nie udało się utworzyć klucza', function () {
    expect(runSetupKeyStep("APP_KEY=\n", artisanExitCode: 1)['exitCode'])->toBe(1);
});
