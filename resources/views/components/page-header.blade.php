@props(['id', 'title', 'breadcrumb', 'parents' => []])
<x-breadcrumbs :current="$breadcrumb" :parents="$parents" />
<h1 id="{{ $id }}" class="mt-2 text-h2 font-normal tracking-display">{{ $title }}</h1>
@if ($slot->isNotEmpty())
    <p class="mt-4 text-body text-ink-muted">{{ $slot }}</p>
@endif
