{{-- Opis z panelu pod tytułem. Pusty nie zostawia odstępu. --}}
@props(['text'])
@if (filled((string) $text))
    <p {{ $attributes->class('text-ink-muted') }}>{{ $text }}</p>
@endif
