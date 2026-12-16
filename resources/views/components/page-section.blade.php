{{-- Sekcja podstrony ze stałym odstępem nad treścią. `anchor` to adres sekcji, np. /cennik#dodatki. --}}
@props(['id', 'title', 'anchor' => null, 'kicker' => null])
<section @if ($anchor) id="{{ $anchor }}" tabindex="-1" @endif aria-labelledby="{{ $id }}" {{ $attributes->class('pt-(--space-section)') }}>
    @if ($kicker)
        <p class="kicker mb-3">{{ $kicker }}</p>
    @endif
    <h2 id="{{ $id }}" class="text-h2 font-normal tracking-display">{{ $title }}</h2>
    {{ $slot }}
</section>
