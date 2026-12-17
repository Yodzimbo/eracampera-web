{{-- Spis części strony: rozdziały Księgi, paragrafy dokumentu (DS-14). Pozycja to anchor, number i title. --}}
@props(['id', 'title', 'items'])
<nav {{ $attributes->class('mt-(--space-content)') }} aria-labelledby="{{ $id }}">
    <h2 id="{{ $id }}" class="text-body font-semibold">{{ $title }}</h2>
    <ol class="mt-3 grid gap-x-10 border-b border-line sm:grid-cols-2">
        @foreach ($items as $item)
            <li class="min-w-0 border-t border-line">
                <a href="#{{ $item['anchor'] }}" class="flex min-h-11 items-baseline gap-3 py-2">
                    @if ($item['number'])
                        <span class="min-w-8 shrink-0 text-small text-ink-muted">{{ $item['number'] }}</span>
                    @endif
                    <span class="min-w-0 font-semibold underline decoration-line-strong underline-offset-4 hover:decoration-action">{{ $item['title'] }}</span>
                </a>
            </li>
        @endforeach
    </ol>
</nav>
