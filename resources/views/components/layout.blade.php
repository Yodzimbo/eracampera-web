@props(['title', 'description' => null, 'noindex' => false])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if (config('pwa.service_worker')) data-service-worker="{{ route('service-worker', absolute: false) }}" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} – {{ config('app.name') }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @if ($noindex)
        <meta name="robots" content="noindex">
    @else
        {{-- Bez parametrów: /kampery?typ=… i /zapytanie?kamper=… to dla wyszukiwarki ta sama strona. --}}
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    {{-- Kolor paska przeglądarki to tło nagłówka: --krem-100 z tokens.css. --}}
    <meta name="theme-color" content="#F6F1EA">
    <link rel="manifest" href="{{ route('manifest', absolute: false) }}">
    <link rel="icon" href="/icons/icon-192.png" type="image/png">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    {{-- Krój tekstu, zanim przeglądarka dojdzie do CSS. Pozostałe grubości pobiera dopiero, gdy są na ekranie. --}}
    @foreach (['latin', 'latin-ext'] as $subset)
        <link rel="preload" href="{{ Vite::asset("resources/fonts/albert-sans/albert-sans-400-{$subset}.woff2") }}" as="font" type="font/woff2" crossorigin>
    @endforeach
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-svh flex-col">
    <a href="#tresc" class="absolute -top-52 left-3 z-50 rounded-sm bg-surface-raised p-3 text-small font-semibold focus:top-3">{{ __('navigation.skip') }}</a>
    <x-site-header />
    {{-- flex-1: na krótkiej stronie stopka stoi na dole okna. --}}
    <main id="tresc" tabindex="-1" class="flex-1">
        {{ $slot }}
    </main>
    <x-site-footer />
</body>
</html>
