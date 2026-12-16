{{-- Jedna pozycja listy <dl>: pogrubiony tytuł i opis pod nim. --}}
@props(['title'])
<div class="min-w-0 border-t border-line-strong pt-3">
    <dt class="font-semibold">{{ $title }}</dt>
    {{ $slot }}
</div>
