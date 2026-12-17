<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\CompanySettings;
use App\View\OfflinePages;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

/**
 * Strona jako aplikacja na telefonie: działanie bez sieci i ikona (#29).
 */
class WebAppController extends Controller
{
    public function offline(): View
    {
        return view('pages.offline', ['company' => CompanySettings::current()]);
    }

    /**
     * Skrypt musi być pod „/”, bo obejmuje strony tylko ze swojego katalogu i głębiej. Wyłączony to skrypt,
     * który sprząta po poprzednim: zwykłe 404 zostawiłoby u klienta stary skrypt i jego pamięć.
     */
    public function serviceWorker(): Response
    {
        if (! config('pwa.service_worker')) {
            return $this->script(File::get(resource_path('js/service-worker-off.js')));
        }

        $settings = json_encode(OfflinePages::settings(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        $script = File::get(resource_path('js/service-worker.js'));
        // Logo nie ma skrótu w nazwie, więc jego podmiana też musi zmienić wersję.
        $version = substr(hash('sha256', $settings.$script.File::hash(public_path('images/logo-badge.png'))), 0, 12);

        return $this->script("const VERSION = '{$version}';\nconst SETTINGS = {$settings};\n\n{$script}");
    }

    private function script(string $script): Response
    {
        return response($script, headers: [
            'Content-Type' => 'text/javascript; charset=utf-8',
            'Cache-Control' => 'no-cache',
        ]);
    }

    public function manifest(): JsonResponse
    {
        return response()->json([
            'id' => '/',
            'name' => __('pwa.name'),
            'short_name' => __('pwa.name'),
            'description' => __('pwa.description'),
            'lang' => 'pl',
            // Ikonę dodaje klient w trasie, żeby mieć Księgę pod ręką (brief F4).
            'start_url' => route('handbook.index', absolute: false),
            'scope' => '/',
            'display' => 'standalone',
            // Plik nie czyta tokenów: to --krem-100 z docs/design/tokens.css, tło strony i nagłówka.
            'background_color' => '#F6F1EA',
            'theme_color' => '#F6F1EA',
            'icons' => [
                ['src' => '/icons/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => '/icons/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png'],
                ['src' => '/icons/icon-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
            'shortcuts' => [
                ['name' => __('pwa.shortcuts.handbook'), 'url' => route('handbook.index', absolute: false)],
                ['name' => __('pwa.shortcuts.phone'), 'url' => route('contact', absolute: false)],
                ['name' => __('pwa.shortcuts.directions'), 'url' => route('contact', absolute: false).'#dojazd'],
            ],
        ], headers: ['Content-Type' => 'application/manifest+json'], options: JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
