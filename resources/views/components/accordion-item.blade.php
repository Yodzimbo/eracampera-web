{{-- Pytanie z rozwijaną odpowiedzią (s10-2). Klawiaturę i stan dla czytnika ekranu daje przeglądarka, także bez skryptu. --}}
@props(['title'])
<details {{ $attributes->class('group border-t border-line-strong') }}>
    <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-4 py-3 [&::-webkit-details-marker]:hidden">
        <h3 class="min-w-0 font-body text-body font-semibold">{{ $title }}</h3>
        <svg aria-hidden="true" class="shrink-0 transition-transform group-open:rotate-180" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div class="max-w-4xl pb-5">{{ $slot }}</div>
</details>
