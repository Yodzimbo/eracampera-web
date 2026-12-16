@props(['id', 'title', 'breadcrumb'])
<x-breadcrumbs :current="$breadcrumb" />
<h1 id="{{ $id }}" class="mt-2 text-h2 font-normal tracking-display">{{ $title }}</h1>
@if ($slot->isNotEmpty())
    <p class="mt-4 text-body text-ink-muted">{{ $slot }}</p>
@endif
