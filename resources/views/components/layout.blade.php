@props(['title', 'description' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} – {{ config('app.name') }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @fonts
    @vite('resources/css/app.css')
</head>
<body>
    {{-- Nagłówek i stopka dojdą razem z pierwszą pełną stroną. --}}
    <main id="tresc" tabindex="-1">
        {{ $slot }}
    </main>
</body>
</html>
