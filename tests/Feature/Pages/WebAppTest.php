<?php

declare(strict_types=1);

use App\Models\CompanySettings;
use App\View\OfflinePages;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

it('s16-1: strona offline ma telefon, telefon awaryjny, adres odbioru i link do Księgi', function () {
    CompanySettings::current()->update(['phone' => '+48 600 100 200', 'emergency_phone' => '+48 600 999 999', 'pickup_address' => 'ul. Przykładowa 1, Kamieniec Wrocławski']);

    $response = $this->get('/offline')->assertOk()->assertSee('<meta name="robots" content="noindex">', escape: false)->assertSeeTextInOrder([
        'Jesteś offline', 'Telefon', '+48 600 100 200', 'W razie awarii w trasie', '+48 600 999 999',
        'Odbiór i zwrot kamperów', 'ul. Przykładowa 1, Kamieniec Wrocławski', 'Otwórz Księgę Pokładową', 'Spróbuj ponownie',
    ]);

    expect(linksIn((string) $response->getContent(), '#tresc'))->toBe([
        ['+48 600 100 200', 'tel:+48600100200'],
        ['+48 600 999 999', 'tel:+48600999999'],
        ['Otwórz Księgę Pokładową', route('handbook.index')],
    ]);
});

it('bez danych firmy strona offline nie zostawia pustych etykiet', function () {
    $this->get('/offline')->assertOk()->assertSeeText('Jesteś offline')->assertDontSee('<dl', escape: false)->assertDontSeeText('W razie awarii');
});

it('zapamiętuje tylko strony z listy: każda publiczna trasa jest albo na niej, albo świadomie poza nią', function () {
    $settings = OfflinePages::settings();
    $listed = [...$settings['always'], ...$settings['visited']];
    $never = ['/zapytanie', '/zapytanie/wyslano', '/kampery/porownaj', '/wzor-umowy-najmu', '/sw.js', '/manifest.webmanifest', '/sitemap.xml', '/robots.txt'];

    $public = collect(Route::getRoutes()->getRoutes())
        ->filter(fn ($route): bool => str_starts_with((string) $route->getActionName(), 'App\\Http\\Controllers\\') && ! str_contains($route->uri(), '{'))
        ->map(fn ($route): string => '/'.ltrim($route->uri(), '/'))
        ->values()->all();

    expect($settings['always'])->toBe(['/offline', '/ksiega-pokladowa', '/kontakt'])
        ->and($settings['campers'])->toBe('/kampery/')
        ->and($settings['comparison'])->toBe('/kampery/porownaj')
        ->and(array_intersect($listed, $never))->toBe([])
        ->and($public)->toEqualCanonicalizing([...$listed, ...$never]);
});

it('skrypt działania bez sieci ma wersję, która zmienia się razem z plikami', function () {
    config(['pwa.service_worker' => true]);
    $public = sys_get_temp_dir().'/eracampera-'.uniqid();
    File::ensureDirectoryExists("{$public}/build");
    File::ensureDirectoryExists("{$public}/images");
    File::put("{$public}/images/logo-badge.png", 'pierwsze logo');
    $this->app->usePublicPath($public);

    $build = function (string $style) use ($public): string {
        File::put("{$public}/build/manifest.json", (string) json_encode([
            'resources/css/app.css' => ['file' => "assets/{$style}"], 'krój' => ['file' => 'assets/kroj.woff2'], 'stary krój' => ['file' => 'assets/kroj.woff'],
        ]));

        return (string) $this->get('/sw.js')->assertOk()
            ->assertHeader('Content-Type', 'text/javascript; charset=utf-8')
            ->assertHeader('Cache-Control', 'no-cache, private')
            ->assertHeaderMissing('Set-Cookie')
            ->getContent();
    };
    $first = $build('app-1.css');
    $second = $build('app-2.css');
    File::put("{$public}/images/logo-badge.png", 'nowe logo');
    $third = $build('app-2.css');
    File::deleteDirectory($public);

    expect($first)->toContain('"/build/assets/app-1.css","/build/assets/kroj.woff2","/images/logo-badge.png"')->not->toContain('kroj.woff"')
        ->and(strtok($first, "\n"))->toStartWith("const VERSION = '")->not->toBe(strtok($second, "\n"))
        ->and(strtok($second, "\n"))->not->toBe(strtok($third, "\n"));
});

it('bez zbudowanych plików zapamiętuje same strony i logo', function () {
    $this->app->usePublicPath(sys_get_temp_dir().'/nie-ma');

    expect(OfflinePages::settings()['assets'])->toBe(['/images/logo-badge.png']);
});

it('wyłącznik zatrzymuje działanie bez sieci', function () {
    config(['pwa.service_worker' => false]);
    $this->get('/sw.js')->assertOk()->assertHeader('Cache-Control', 'no-cache, private')->assertSee('registration.unregister()', escape: false)->assertDontSee('SETTINGS');
    $this->get('/')->assertDontSee('data-service-worker', escape: false);

    config(['pwa.service_worker' => true]);
    $this->get('/')->assertSee('data-service-worker="/sw.js"', escape: false);
});

it('domyślnie działa na produkcji, a poza nią nie', function (string $environment, ?string $switch, bool $expected) {
    $previous = [$_ENV['APP_ENV'] ?? null, $_ENV['SERVICE_WORKER'] ?? null];
    $set = function (string $name, ?string $value): void {
        if ($value === null) {
            unset($_ENV[$name], $_SERVER[$name]);
            putenv($name);

            return;
        }
        $_ENV[$name] = $_SERVER[$name] = $value;
        putenv("{$name}={$value}");
    };

    $set('APP_ENV', $environment);
    $set('SERVICE_WORKER', $switch);
    $config = require config_path('pwa.php');
    $set('APP_ENV', $previous[0]);
    $set('SERVICE_WORKER', $previous[1]);

    expect($config['service_worker'])->toBe($expected);
})->with([['production', null, true], ['production', 'false', false], ['local', null, false], ['local', 'true', true]]);

it('ikona na telefonie otwiera Księgę, a jej pliki istnieją', function () {
    $manifest = $this->get('/manifest.webmanifest')->assertOk()->assertHeader('Content-Type', 'application/manifest+json')->json();

    expect($manifest)->toMatchArray(['name' => 'Era Campera', 'start_url' => '/ksiega-pokladowa', 'scope' => '/', 'display' => 'standalone'])
        ->and(array_column($manifest['shortcuts'], 'url', 'name'))->toBe(['Księga Pokładowa' => '/ksiega-pokladowa', 'Telefon' => '/kontakt', 'Dojazd' => '/kontakt#dojazd']);

    foreach ($manifest['icons'] as $icon) {
        [$width, $height] = (array) getimagesize(public_path($icon['src']));
        expect("{$width}x{$height}")->toBe($icon['sizes']);
    }

    $this->get('/')->assertSee('<link rel="manifest" href="/manifest.webmanifest">', escape: false)->assertSee('/icons/apple-touch-icon.png', escape: false);
    expect(public_path('icons/apple-touch-icon.png'))->toBeFile();
});

it('kolor w manifeście i w stronie to tło strony z tokenów', function () {
    preg_match('/--krem-100:\s*(#[0-9A-F]{6})/i', File::get(base_path('docs/design/tokens.css')), $token);

    $this->get('/manifest.webmanifest')->assertJson(['theme_color' => $token[1], 'background_color' => $token[1]]);
    $this->get('/')->assertSee("<meta name=\"theme-color\" content=\"{$token[1]}\">", escape: false);
});
