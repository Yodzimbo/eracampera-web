<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * Tymczasowe repozytorium z tagiem v1.0.0 i commitem po tagu oraz atrapy composer, npm, rsync i ssh.
 * Atrapy dopisują swoje wywołania do dziennika; ssh kończy się błędem, gdy polecenie zawiera DEPLOY_TEST_FAIL.
 * Z DEPLOY_TEST_RSYNC atrapa rsync uruchamia prawdziwy rsync, z katalogiem DEPLOY_TEST_SERVER zamiast serwera.
 *
 * @return array{directory: string, log: string, env: array<string, string>}
 */
function deployFixture(): array
{
    $directory = sys_get_temp_dir().'/deploy-script-'.bin2hex(random_bytes(6));
    $files = new Filesystem;
    $files->ensureDirectoryExists("{$directory}/repo/prototypes/makiety/foto");
    $files->ensureDirectoryExists("{$directory}/repo/prototypes/makiety/testy");
    $files->ensureDirectoryExists("{$directory}/bin");
    test()->deployDirectories->append($directory);

    $repository = "{$directory}/repo";
    $files->put("{$repository}/artisan", "<?php\n");
    $files->put("{$repository}/prototypes/makiety/foto/kamper.svg", "<svg/>\n");
    $files->put("{$repository}/prototypes/makiety/testy/test.js", "\n");
    $git = fn (string ...$arguments) => (new Process(['git', ...$arguments], $repository, deployGitEnv()))->mustRun();
    $git('init', '-q', '-b', 'main');
    $git('add', '.');
    $git('commit', '-q', '-m', 'start');
    $git('tag', '-a', 'v1.0.0', '-m', 'v1.0.0');
    $files->put("{$repository}/po-tagu.php", "<?php\n");
    $git('add', '.');
    $git('commit', '-q', '-m', 'po tagu');

    $log = "{$directory}/calls.log";
    $fake = <<<'SH'
        #!/usr/bin/env bash
        name="$(basename "$0")"
        printf '%s' "$name" >> "$DEPLOY_TEST_LOG"
        printf ' [%s]' "$@" >> "$DEPLOY_TEST_LOG"
        printf '\n' >> "$DEPLOY_TEST_LOG"
        if [ "$name" = ssh ]; then
            printf '%s\n' "${*: -1}" >> "$DEPLOY_TEST_LOG.ssh"
        fi
        if [ "$name" = rsync ]; then
            source="${*: -2:1}"
            (cd "$source" && find . -type f | sort | sed 's/^/  plik /') >> "$DEPLOY_TEST_LOG"
        fi
        if [ "$name" = rsync ] && [ -n "${DEPLOY_TEST_RSYNC:-}" ]; then
            arguments=()
            skip=0
            for argument in "${@:1:$#-1}"; do
                if [ "$skip" = 1 ]; then skip=0; continue; fi
                if [ "$argument" = -e ]; then skip=1; continue; fi
                arguments+=("$argument")
            done
            exec "$DEPLOY_TEST_RSYNC" "${arguments[@]}" "$DEPLOY_TEST_SERVER/"
        fi
        if [ "$name" = ssh ] && [ -n "${DEPLOY_TEST_FAIL:-}" ] && [[ "${*: -1}" == *"$DEPLOY_TEST_FAIL"* ]]; then
            exit 1
        fi
        exit 0
        SH;
    foreach (['composer', 'npm', 'rsync', 'ssh'] as $name) {
        $files->put("{$directory}/bin/{$name}", $fake);
        chmod("{$directory}/bin/{$name}", 0755);
    }

    return ['directory' => $repository, 'log' => $log, 'env' => [
        'PATH' => "{$directory}/bin".PATH_SEPARATOR.getenv('PATH'),
        'HOME' => $directory,
        'DEPLOY_TEST_LOG' => $log,
        'DEPLOY_TARGET' => 'demo@serwer.example.com',
        'DEPLOY_SSH' => 'ssh -p 2222',
        'DEPLOY_PHP' => '/usr/local/bin/php',
    ]];
}

/**
 * @return array<string, string>
 */
function deployGitEnv(): array
{
    return [
        'GIT_CONFIG_GLOBAL' => '/dev/null',
        'GIT_CONFIG_NOSYSTEM' => '1',
        'GIT_AUTHOR_NAME' => 'Test',
        'GIT_AUTHOR_EMAIL' => 'test@example.com',
        'GIT_COMMITTER_NAME' => 'Test',
        'GIT_COMMITTER_EMAIL' => 'test@example.com',
    ];
}

/**
 * Uruchamia `.github/scripts/deploy.sh` w repozytorium z atrapami.
 *
 * @param  array{directory: string, log: string, env: array<string, string>}  $fixture
 * @param  list<string>  $arguments
 * @param  array<string, string|false>  $env
 * @return array{exitCode: int, output: string, error: string, calls: list<string>}
 */
function runDeploy(array $fixture, array $arguments, array $env = []): array
{
    $process = new Process(
        ['bash', dirname(__DIR__, 2).'/.github/scripts/deploy.sh', ...$arguments],
        $fixture['directory'],
        [...deployGitEnv(), ...$fixture['env'], ...$env],
    );
    $process->run();
    $calls = is_file($fixture['log']) ? file($fixture['log'], FILE_IGNORE_NEW_LINES) : [];

    return [
        'exitCode' => (int) $process->getExitCode(),
        'output' => $process->getOutput(),
        'error' => $process->getErrorOutput(),
        'calls' => $calls === false ? [] : $calls,
    ];
}

/**
 * Polecenia wysłane przez ssh na serwer (ostatni argument ssh), w kolejności.
 *
 * @param  array{directory: string, log: string, env: array<string, string>}  $fixture
 * @return list<string>
 */
function remoteCommands(array $fixture): array
{
    $commands = is_file("{$fixture['log']}.ssh") ? file("{$fixture['log']}.ssh", FILE_IGNORE_NEW_LINES) : [];

    return $commands === false ? [] : $commands;
}

beforeEach(function () {
    $this->deployDirectories = new ArrayObject;
});

afterEach(function () {
    foreach ($this->deployDirectories as $directory) {
        (new Filesystem)->deleteDirectory($directory);
    }
});

it('odmawia bez taga, z nieznaną opcją, z nieistniejącym tagiem i bez adresu serwera', function (array $arguments, array $env, string $reason) {
    $fixture = deployFixture();

    $result = runDeploy($fixture, $arguments, $env);

    expect($result['exitCode'])->toBe(1)
        ->and($result['error'])->toContain($reason)
        ->and($result['calls'])->toBe([]);
})->with([
    'bez taga' => [[], [], 'użycie'],
    'dwa tagi' => [['v1.0.0', 'v1.0.1'], [], 'użycie'],
    'nieznana opcja' => [['v1.0.0', '--force'], [], 'użycie'],
    'nieistniejący tag' => [['v9.9.9'], [], 'nie ma taga „v9.9.9”'],
    'bez DEPLOY_TARGET' => [['v1.0.0'], ['DEPLOY_TARGET' => false], 'brak DEPLOY_TARGET'],
]);

it('buduje paczkę z taga, a nie z bieżącego stanu repozytorium', function () {
    $fixture = deployFixture();

    $result = runDeploy($fixture, ['v1.0.0']);

    expect($result['exitCode'])->toBe(0, $result['error'])
        ->and($result['calls'])->toContain('  plik ./artisan')
        ->and($result['calls'])->not->toContain('  plik ./po-tagu.php')
        ->and($result['calls'][0])->toBe('composer [install] [--no-dev] [--optimize-autoloader] [--no-interaction] [--no-progress]')
        ->and($result['calls'][1])->toBe('npm [ci] [--no-audit] [--no-fund]')
        ->and($result['calls'][2])->toBe('npm [run] [build]');
});

it('wysyła rsynkiem bez konfiguracji środowiska i storage serwera, z prototypów tylko zdjęcia zastępcze', function () {
    $fixture = deployFixture();

    $result = runDeploy($fixture, ['v1.0.0']);
    $rsync = collect($result['calls'])->first(fn (string $call): bool => str_starts_with($call, 'rsync '));

    expect($result['exitCode'])->toBe(0, $result['error'])
        ->and($rsync)->toContain('[--delete-after]')
        ->and($rsync)->toContain('[-e] [ssh -p 2222]')
        ->and($rsync)->toContain('[--exclude=/.env*]')
        ->and($rsync)->toContain('[--exclude=/storage]')
        ->and($rsync)->toContain('[--exclude=/.mcp.json]')
        ->and($rsync)->toContain('[--exclude=/public/storage]')
        ->and($rsync)->toContain('[--include=/prototypes/makiety/foto/***] [--exclude=/prototypes/**]')
        ->and($rsync)->toEndWith('[demo@serwer.example.com:public_html/eracampera/]');
});

it('na serwerze: tryb przerwy, migracje, czyszczenie widoków, koniec przerwy i site:check, bez seederów', function () {
    $fixture = deployFixture();

    $result = runDeploy($fixture, ['v1.0.0']);
    $commands = remoteCommands($fixture);

    expect($result['exitCode'])->toBe(0, $result['error'])
        ->and($commands)->toHaveCount(4)
        ->and($commands[0])->toBe('cd public_html/eracampera && if [ -f artisan ]; then /usr/local/bin/php artisan down --retry=60; fi')
        ->and($commands[1])->toContain('ln -sfn ../storage/app/public public/storage')
        ->and($commands[1])->toEndWith('&& /usr/local/bin/php artisan migrate --force')
        ->and($commands[2])->toBe('cd public_html/eracampera && /usr/local/bin/php artisan view:clear && /usr/local/bin/php artisan up')
        ->and($commands[3])->toBe('cd public_html/eracampera && /usr/local/bin/php artisan site:check')
        ->and(implode("\n", $commands))->not->toContain('db:seed')
        ->and(array_search('rsync', array_map(fn (string $call): string => strtok($call, ' '), $result['calls']), true))
        ->toBeGreaterThan(array_search('ssh', array_map(fn (string $call): string => strtok($call, ' '), $result['calls']), true));
});

it('z --seed uruchamia seedery treści startowych po migracjach, przed końcem przerwy', function () {
    $fixture = deployFixture();

    $result = runDeploy($fixture, ['v1.0.0', '--seed']);
    $commands = remoteCommands($fixture);
    $seeders = array_values(array_filter($commands, fn (string $command): bool => str_contains($command, 'db:seed')));

    expect($result['exitCode'])->toBe(0, $result['error'])
        ->and($seeders)->toHaveCount(9)
        ->and($seeders[0])->toBe('cd public_html/eracampera && /usr/local/bin/php artisan db:seed --class=SeasonSeeder --force')
        ->and($seeders[8])->toContain('--class=PageSeeder')
        ->and($commands[1])->toContain('migrate --force')
        ->and($commands[11])->toContain('artisan up');
});

it('z --dry-run tylko pokazuje zmiany rsync i niczego nie robi na serwerze', function () {
    $fixture = deployFixture();

    $result = runDeploy($fixture, ['--dry-run', 'v1.0.0']);
    $rsync = collect($result['calls'])->first(fn (string $call): bool => str_starts_with($call, 'rsync '));

    expect($result['exitCode'])->toBe(0, $result['error'])
        ->and($rsync)->toContain('[--dry-run]')
        ->and($rsync)->toContain('[--exclude=/.env*]')
        ->and(remoteCommands($fixture))->toBe([]);
});

it('gdy migracja się nie uda, kończy błędem, nie zdejmuje przerwy i mówi, jak ją zdjąć', function () {
    $fixture = deployFixture();

    $result = runDeploy($fixture, ['v1.0.0'], ['DEPLOY_TEST_FAIL' => 'migrate']);
    $commands = remoteCommands($fixture);

    expect($result['exitCode'])->not->toBe(0)
        ->and($result['error'])->toContain('cd public_html/eracampera && /usr/local/bin/php artisan up')
        ->and($commands)->toHaveCount(2)
        ->and(implode("\n", $commands))->not->toContain('artisan up');
});

it('braki z site:check nie przerywają wdrożenia', function () {
    $fixture = deployFixture();

    $result = runDeploy($fixture, ['v1.0.0'], ['DEPLOY_TEST_FAIL' => 'site:check']);

    expect($result['exitCode'])->toBe(0, $result['error'])
        ->and($result['output'])->toContain('Wdrożono v1.0.0.')
        ->and($result['error'])->not->toContain('przerwane');
});

it('rsync zostawia na serwerze konfigurację środowiska i storage, kasuje pliki spoza paczki i nie zmienia praw katalogu aplikacji', function () {
    $rsync = (new ExecutableFinder)->find('rsync');
    if ($rsync === null) {
        test()->markTestSkipped('Brak rsync w systemie.');
    }
    $fixture = deployFixture();
    $server = dirname($fixture['directory']).'/serwer';
    $files = new Filesystem;
    $files->ensureDirectoryExists("{$server}/storage/app/public");
    $files->ensureDirectoryExists("{$server}/public");
    $files->put("{$server}/.env", "APP_KEY=klucz-z-serwera\n");
    $files->put("{$server}/storage/app/public/zdjecie.jpg", "zdjęcie\n");
    $files->put("{$server}/stary-plik.php", "<?php\n");
    symlink('../storage/app/public', "{$server}/public/storage");
    chmod($server, 0755);

    $result = runDeploy($fixture, ['v1.0.0'], ['DEPLOY_TEST_RSYNC' => $rsync, 'DEPLOY_TEST_SERVER' => $server]);
    clearstatcache();

    expect($result['exitCode'])->toBe(0, $result['error'])
        ->and(file_get_contents("{$server}/.env"))->toBe("APP_KEY=klucz-z-serwera\n")
        ->and("{$server}/storage/app/public/zdjecie.jpg")->toBeFile()
        ->and(is_link("{$server}/public/storage"))->toBeTrue()
        ->and("{$server}/stary-plik.php")->not->toBeFile()
        ->and("{$server}/artisan")->toBeFile()
        ->and("{$server}/prototypes/makiety/foto/kamper.svg")->toBeFile()
        ->and("{$server}/prototypes/makiety/testy")->not->toBeDirectory()
        ->and(sprintf('%o', fileperms($server) & 0777))->toBe('755');
});

it('cytuje katalog aplikacji w poleceniach na serwerze', function () {
    $fixture = deployFixture();

    $result = runDeploy($fixture, ['v1.0.0'], ['DEPLOY_PATH' => 'www/moja aplikacja']);

    expect($result['exitCode'])->toBe(0, $result['error'])
        ->and(remoteCommands($fixture)[0])->toStartWith('cd www/moja\ aplikacja && ');
});

it('czyta ustawienia z pliku DEPLOY_CONFIG', function () {
    $fixture = deployFixture();
    $config = dirname($fixture['directory']).'/deploy.conf';
    file_put_contents($config, "DEPLOY_TARGET=inny@serwer.example.com\nDEPLOY_PATH=www/aplikacja\n");

    $result = runDeploy($fixture, ['v1.0.0'], ['DEPLOY_TARGET' => false, 'DEPLOY_CONFIG' => $config]);
    $rsync = collect($result['calls'])->first(fn (string $call): bool => str_starts_with($call, 'rsync '));

    expect($result['exitCode'])->toBe(0, $result['error'])
        ->and($rsync)->toEndWith('[inny@serwer.example.com:www/aplikacja/]')
        ->and(remoteCommands($fixture)[0])->toStartWith('cd www/aplikacja && ');
});
