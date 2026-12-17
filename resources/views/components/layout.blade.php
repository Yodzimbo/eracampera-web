@props(['title', 'description' => null, 'noindex' => false])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} – {{ config('app.name') }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @if ($noindex)
        <meta name="robots" content="noindex">
    @endif
    @fonts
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
