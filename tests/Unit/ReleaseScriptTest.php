<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

const RELEASE_CHANGELOG = <<<'MD'
# 0.2.0 (2027-01-15)

## Najważniejsze
Druga wersja.

## ✨ Funkcje
- ✨ Nowa funkcja. (#120) *(@example)*

# 0.1.0 (2026-12-22)

## Najważniejsze
Pierwsza wersja.

MD;

/**
 * Zmienne, które odcinają git od konfiguracji użytkownika (podpisy, domyślna gałąź) i podają autora.
 *
 * @return array<string, string>
 */
function releaseGitEnv(): array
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
 * Tymczasowe repozytorium z plikami npm w wersji 0.1.0, wpisami w CHANGELOG.md i podanymi tagami.
 * Katalog znika po teście.
 *
 * @param  list<string>  $tags
 */
function releaseRepository(array $tags = ['v0.1.0'], string $changelog = RELEASE_CHANGELOG): string
{
    $directory = sys_get_temp_dir().'/release-script-'.bin2hex(random_bytes(6));
    $files = new Filesystem;
    $files->ensureDirectoryExists("{$directory}/prototypes/makiety/testy");
    test()->releaseDirectories->append($directory);

    $json = fn (array $data): string => json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n";
    $files->put("{$directory}/package.json", $json(['name' => 'example', 'version' => '0.1.0', 'private' => true]));
    $files->put("{$directory}/package-lock.json", $json([
        'name' => 'example',
        'version' => '0.1.0',
        'lockfileVersion' => 3,
        'packages' => ['' => ['name' => 'example', 'version' => '0.1.0']],
    ]));
    $files->put("{$directory}/prototypes/makiety/testy/package.json", $json(['private' => true, 'type' => 'commonjs']));
    $files->put("{$directory}/CHANGELOG.md", $changelog);

    $git = fn (string ...$arguments) => (new Process(['git', ...$arguments], $directory, releaseGitEnv()))->mustRun();
    $git('init', '-q', '-b', 'main');
    $git('add', '.');
    $git('commit', '-q', '-m', 'start');
    foreach ($tags as $tag) {
        $git('tag', '-a', $tag, '-m', $tag);
    }

    return $directory;
}

/**
 * Uruchamia `.github/scripts/release.sh` w podanym repozytorium.
 *
 * @param  list<string>  $arguments
 * @param  array<string, string>  $env
 * @return array{exitCode: int, output: string, error: string}
 */
function runRelease(string $directory, array $arguments, array $env = []): array
{
    $process = new Process(
        ['bash', dirname(__DIR__, 2).'/.github/scripts/release.sh', ...$arguments],
        $directory,
        [...releaseGitEnv(), ...$env],
    );
    $process->run();

    return ['exitCode' => (int) $process->getExitCode(), 'output' => $process->getOutput(), 'error' => $process->getErrorOutput()];
}

/**
 * Atrapa `gh`: zamiast API GitHuba podaje pliki JSON i przepuszcza je przez to samo wyrażenie `--jq` co skrypt.
 *
 * @param  list<string>|null  $required  wymagane sprawdzenia gałęzi main; null oznacza brak ochrony
 * @param  list<array{int, string, string, string|null}>  $checkRuns  [id, nazwa, status, wynik]
 * @return array<string, string>
 */
function fakeGitHub(string $directory, ?array $required, array $checkRuns, array $requiredChecks = []): array
{
    $bin = "{$directory}/.fake-bin";
    $files = new Filesystem;
    $files->ensureDirectoryExists($bin);

    $protection = $required === null ? new stdClass : ['protection' => ['required_status_checks' => [
        'contexts' => $required,
        'checks' => array_map(fn (string $context): array => ['context' => $context, 'app_id' => null], $requiredChecks),
    ]]];
    $files->put("{$bin}/branches.json", (string) json_encode($protection));
    $files->put("{$bin}/check-runs.json", (string) json_encode(['check_runs' => array_map(
        fn (array $run): array => ['id' => $run[0], 'name' => $run[1], 'status' => $run[2], 'conclusion' => $run[3]],
        $checkRuns,
    )]));
    $files->put("{$bin}/gh", <<<'SH'
        #!/usr/bin/env bash
        dir="$(dirname "$0")"
        endpoint="" expression="."
        while [ $# -gt 0 ]; do
            case "$1" in
                --jq) expression="$2"; shift ;;
                api | --paginate) ;;
                *) endpoint="$1" ;;
            esac
            shift
        done
        case "$endpoint" in
            'repos/{owner}/{repo}/branches/main') jq -r "$expression" "$dir/branches.json" ;;
            'repos/{owner}/{repo}/commits/'*'/check-runs?per_page=100') jq -r "$expression" "$dir/check-runs.json" ;;
            *) echo "nieznany adres $endpoint" >&2; exit 1 ;;
        esac
        SH);
    chmod("{$bin}/gh", 0755);

    return ['PATH' => $bin.PATH_SEPARATOR.getenv('PATH')];
}

beforeEach(function () {
    $this->releaseDirectories = new ArrayObject;
});

afterEach(function () {
    foreach ($this->releaseDirectories as $directory) {
        (new Filesystem)->deleteDirectory($directory);
    }
});

it('liczy wersję od najwyższego taga vX.Y.Z, porównując liczby, nie tekst', function (string $kind, string $expected) {
    $directory = releaseRepository(['v0.9.0', 'v0.10.0', 'v2.0.0-rc.1', 'wersja-3']);

    expect(runRelease($directory, ['next', $kind]))->toMatchArray(['exitCode' => 0, 'output' => "{$expected}\n"]);
})->with([
    'patch' => ['patch', '0.10.1'],
    'minor' => ['minor', '0.11.0'],
    'major' => ['major', '1.0.0'],
]);

it('bez żadnego taga liczy od 0.0.0', function () {
    expect(runRelease(releaseRepository([]), ['next', 'minor'])['output'])->toBe("0.1.0\n");
});

it('przyjmuje własny numer wyższy od ostatniego taga', function () {
    expect(runRelease(releaseRepository(), ['next', 'własny', '0.1.1']))->toMatchArray(['exitCode' => 0, 'output' => "0.1.1\n"]);
});

it('odmawia złego numeru i wersji, która nie jest wyższa od ostatniej', function (array $arguments, string $reason) {
    $result = runRelease(releaseRepository(['v0.1.0', 'v0.3.0']), ['next', ...$arguments]);

    expect($result['exitCode'])->toBe(1)
        ->and($result['output'])->toBe('')
        ->and($result['error'])->toContain($reason);
})->with([
    'istniejący tag' => [['własny', '0.1.0'], 'tag v0.1.0 już istnieje'],
    'ta sama co ostatnia' => [['własny', '0.3.0'], 'tag v0.3.0 już istnieje'],
    'niższa od ostatniej' => [['własny', '0.2.0'], 'nie jest wyższa od ostatniej (0.3.0)'],
    'bez trzeciej liczby' => [['własny', '1.2'], 'postać X.Y.Z'],
    'z sufiksem' => [['własny', '1.0.0-rc.1'], 'postać X.Y.Z'],
    'z zerem wiodącym' => [['własny', '0.04.0'], 'postać X.Y.Z'],
    'z wstrzyknięciem' => [['własny', '1.0.0; touch hacked'], 'postać X.Y.Z'],
    'numer przy patch' => [['patch', '1.0.0'], 'tylko z rodzajem „własny”'],
    'nieznany rodzaj' => [['duży'], 'patch, minor, major albo własny'],
]);

it('wpisuje nową wersję do package.json i obu pól package-lock.json, pomijając prototypy', function () {
    $directory = releaseRepository();

    expect(runRelease($directory, ['bump', 'minor']))->toMatchArray(['exitCode' => 0, 'output' => "0.2.0\n"]);

    $read = fn (string $file): array => json_decode((string) file_get_contents("{$directory}/{$file}"), true);
    expect($read('package.json')['version'])->toBe('0.2.0')
        ->and($read('package-lock.json')['version'])->toBe('0.2.0')
        ->and($read('package-lock.json')['packages']['']['version'])->toBe('0.2.0')
        ->and($read('prototypes/makiety/testy/package.json'))->toBe(['private' => true, 'type' => 'commonjs'])
        ->and(runRelease($directory, ['check', '0.2.0'])['exitCode'])->toBe(0);
});

it('odmawia wydania, gdy któraś wersja w plikach npm jest inna', function () {
    $directory = releaseRepository();
    $lock = json_decode((string) file_get_contents("{$directory}/package-lock.json"), true);
    $lock['version'] = '0.2.0';
    file_put_contents("{$directory}/package-lock.json", json_encode($lock));
    file_put_contents("{$directory}/package.json", json_encode(['name' => 'example', 'version' => '0.2.0']));

    $result = runRelease($directory, ['check', '0.2.0']);

    expect($result['exitCode'])->toBe(1)
        ->and($result['error'])->toContain('package-lock.json ma wersję 0.2.0 / 0.1.0, a wydanie to 0.2.0');
});

it('odmawia wydania bez wpisu w CHANGELOG.md z nagłówkiem „# X.Y.Z (RRRR-MM-DD)”', function (string $changelog) {
    $directory = releaseRepository(changelog: $changelog);
    file_put_contents("{$directory}/package.json", json_encode(['version' => '0.2.0']));
    file_put_contents("{$directory}/package-lock.json", json_encode(['version' => '0.2.0', 'packages' => ['' => ['version' => '0.2.0']]]));

    foreach (['check', 'notes'] as $command) {
        $result = runRelease($directory, [$command, '0.2.0']);
        expect($result['exitCode'])->toBe(1)
            ->and($result['error'])->toContain('brakuje wpisu „# 0.2.0 (RRRR-MM-DD)”');
    }
})->with([
    'brak wpisu' => "# 0.1.0 (2026-12-22)\n\nPierwsza.\n",
    'nagłówek bez daty' => "# 0.2.0\n\nDruga.\n",
    'nagłówek drugiego poziomu' => "## 0.2.0 (2027-01-15)\n\nDruga.\n",
    'inna wersja o tym samym początku' => "# 0.2.0.1 (2027-01-15)\n\nDruga.\n",
]);

it('podaje do opisu Release sam wpis wersji, bez nagłówka i bez starszych wersji', function () {
    $result = runRelease(releaseRepository(), ['notes', '0.2.0']);

    expect($result['exitCode'])->toBe(0)
        ->and($result['output'])->toBe("## Najważniejsze\nDruga wersja.\n\n## ✨ Funkcje\n- ✨ Nowa funkcja. (#120) *(@example)*\n");
});

it('odmawia opisu Release z pustego wpisu', function () {
    $result = runRelease(releaseRepository(changelog: "# 0.2.0 (2027-01-15)\n\n# 0.1.0 (2026-12-22)\n\nPierwsza.\n"), ['notes', '0.2.0']);

    expect($result['exitCode'])->toBe(1)
        ->and($result['error'])->toContain('wpis „# 0.2.0” w CHANGELOG.md jest pusty');
});

it('przepuszcza commit, na którym każde wymagane sprawdzenie skończyło się sukcesem', function () {
    $directory = releaseRepository();
    $env = fakeGitHub($directory, ['Build', 'Testy w przeglądarce'], [
        [10, 'Build', 'completed', 'failure'],
        [11, 'Build', 'completed', 'success'],
        [12, 'Testy w przeglądarce', 'completed', 'success'],
        [13, 'Nocne testy', 'completed', 'failure'],
    ]);

    $result = runRelease($directory, ['ci', str_repeat('a', 40)], $env);

    expect($result['exitCode'])->toBe(0)
        ->and($result['output'])->toContain('Wymagane sprawdzenia zielone na '.str_repeat('a', 40).': Build, Testy w przeglądarce.');
});

it('odmawia, gdy wymagane sprawdzenie nie jest zielone na tym commicie', function (array $checkRuns, string $reason) {
    $directory = releaseRepository();
    $env = fakeGitHub($directory, ['Build', 'Testy'], [[1, 'Build', 'completed', 'success'], ...$checkRuns]);

    $result = runRelease($directory, ['ci', str_repeat('b', 40)], $env);

    expect($result['exitCode'])->toBe(1)
        ->and($result['error'])->toContain($reason)
        ->and($result['error'])->toContain('nie są zielone');
})->with([
    'błąd' => [[[2, 'Testy', 'completed', 'failure']], '„Testy”: completed / failure.'],
    'w toku' => [[[2, 'Testy', 'in_progress', null]], '„Testy”: in_progress.'],
    'pominięte' => [[[2, 'Testy', 'completed', 'skipped']], '„Testy”: completed / skipped.'],
    'ponowione z błędem' => [[[2, 'Testy', 'completed', 'success'], [3, 'Testy', 'completed', 'failure']], '„Testy”: completed / failure.'],
    'brak przebiegu' => [[], '„Testy”: brak przebiegu na'],
]);

it('bierze wymagane sprawdzenia z contexts i z checks[].context, bez powtórzeń', function (array $contexts, array $checks, array $checkRuns, int $exitCode, string $message) {
    $directory = releaseRepository();
    $env = fakeGitHub($directory, $contexts, $checkRuns, $checks);

    $result = runRelease($directory, ['ci', str_repeat('d', 40)], $env);

    expect($result['exitCode'])->toBe($exitCode)
        ->and($result['output'].$result['error'])->toContain($message);
})->with([
    'tylko checks' => [[], ['Build'], [[1, 'Build', 'completed', 'success']], 0, ': Build.'],
    'oba pola, wspólna nazwa raz' => [['Build'], ['Build', 'Testy'], [[1, 'Build', 'completed', 'success'], [2, 'Testy', 'completed', 'success']], 0, ': Build, Testy.'],
    'brak przebiegu z checks' => [['Build'], ['Testy'], [[1, 'Build', 'completed', 'success']], 1, '„Testy”: brak przebiegu na'],
]);

it('odmawia, gdy main nie ma listy wymaganych sprawdzeń albo SHA jest niepełny', function (?array $required, string $sha, string $reason) {
    $directory = releaseRepository();
    $env = fakeGitHub($directory, $required, [[1, 'Build', 'completed', 'success']]);

    $result = runRelease($directory, ['ci', $sha], $env);

    expect($result['exitCode'])->toBe(1)
        ->and($result['error'])->toContain($reason);
})->with([
    'brak ochrony' => [null, str_repeat('c', 40), 'nie ma listy wymaganych sprawdzeń'],
    'pusta lista' => [[], str_repeat('c', 40), 'nie ma listy wymaganych sprawdzeń'],
    'krótki SHA' => [['Build'], 'abc1234', 'pełny SHA'],
]);

it('odmawia nieznanego polecenia', function () {
    expect(runRelease(releaseRepository(), ['tag'])['error'])->toContain('next, bump, check, notes albo ci');
});
