@props(['id', 'title', 'breadcrumb'])
<nav aria-label="Okruszki" class="text-small text-ink-muted">
    <ol class="flex flex-wrap items-center gap-x-2">
        <li><a href="{{ route('home') }}" class="inline-flex min-h-11 items-center underline decoration-line-strong underline-offset-4 hover:text-ink">Strona główna</a></li>
        <li aria-hidden="true">›</li>
        <li><span aria-current="page" class="text-ink">{{ $breadcrumb }}</span></li>
    </ol>
</nav>
<h1 id="{{ $id }}" class="mt-2 text-h2 font-normal tracking-display">{{ $title }}</h1>
@if ($slot->isNotEmpty())
    <p class="mt-4 text-body text-ink-muted">{{ $slot }}</p>
@endif
