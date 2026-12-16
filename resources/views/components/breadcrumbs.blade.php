{{-- Okruszki od strony głównej. `parents` to etykieta => adres stron pośrednich. --}}
@props(['current', 'parents' => []])
<nav aria-label="{{ __('navigation.breadcrumbs') }}" class="text-small text-ink-muted">
    <ol class="flex flex-wrap items-center gap-x-2">
        @foreach ([__('navigation.home') => route('home'), ...$parents] as $label => $url)
            <li><a href="{{ $url }}" class="inline-flex min-h-11 items-center underline decoration-line-strong underline-offset-4 hover:text-ink">{{ $label }}</a></li>
            <li aria-hidden="true">›</li>
        @endforeach
        <li><span aria-current="page" class="text-ink">{{ $current }}</span></li>
    </ol>
</nav>
