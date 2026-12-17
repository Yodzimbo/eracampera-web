{{-- Ikona stanu. Stan zawsze ma też tekst (D69). --}}
@props(['type', 'size' => 20])
@php([$color, $paths] = match ($type) {
    'error' => ['text-danger', '<circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5M12 16.5v.01"/>'],
    'warning' => ['text-warning', '<path d="M12 3.5 2.5 20h19L12 3.5z"/><path d="M12 10v4.5M12 17.5v.01"/>'],
    'info' => ['text-ink', '<circle cx="12" cy="12" r="9"/><path d="M12 11v5.5M12 7.5v.01"/>'],
    'success' => ['text-success', '<circle cx="12" cy="12" r="10"/><path d="M7.5 12.5l3 3 6-6.5"/>'],
})
<svg aria-hidden="true" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" {{ $attributes->class($color) }}>{!! $paths !!}</svg>
