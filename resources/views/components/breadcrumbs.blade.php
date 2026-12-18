{{-- Okruszki od strony głównej. `parents` to etykieta => adres stron pośrednich. --}}
@props(['current', 'parents' => []])
<nav aria-label="{{ __('navigation.breadcrumbs') }}" class="text-small text-ink-muted">
    <ol class="flex flex-wrap items-center gap-x-2">
        @foreach ([__('navigation.home') => route('home'), ...$parents] as $label => $url)
            <li><a href="{{ $url }}" class="qlink inline-flex min-h-11 items-center">{{ $label }}</a></li>
            <li aria-hidden="true">›</li>
        @endforeach
        <li><span aria-current="page" class="text-ink">{{ $current }}</span></li>
    </ol>
</nav>
