{{-- Kolumna „Kontakt” i dane rejestrowe dojdą razem z ustawieniami firmy. --}}
<footer class="bg-surface-alt pb-8 pt-2 text-small lg:pt-16">
    <div class="wrap">
        <div class="grid grid-cols-2 gap-8 border-t border-line-strong pt-10 lg:grid-cols-12 lg:border-0 lg:pt-0">
            <div class="col-span-2 min-w-0 lg:col-span-4">
                <p class="flex items-center gap-3 font-display text-brand-footer font-semibold text-ink-brand"><img src="{{ asset('images/logo-badge.png') }}" alt="" width="170" height="192" loading="lazy" class="h-20 w-auto">{{ __('navigation.brand') }}</p>
                <p class="mt-4 text-body font-semibold leading-snug">@foreach (__('navigation.footer.claim') as $line)<span class="block">{{ $line }}</span> @endforeach</p>
                <p class="mt-3 text-ink-muted">@foreach (__('navigation.footer.location') as $line)<span class="block">{{ $line }}</span> @endforeach</p>
            </div>
            @foreach ($columns as $column => $links)
                <nav class="min-w-0 lg:col-span-2" aria-labelledby="stopka-{{ $column }}">
                    <h2 id="stopka-{{ $column }}" class="font-display font-semibold">{{ __("navigation.footer.columns.{$column}") }}</h2>
                    <ul class="mt-1">
                        @foreach ($links as $label => $url)
                            <li><a href="{{ $url }}" class="inline-flex min-h-11 items-center text-ink-muted hover:text-ink">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach
            {{-- Na telefonie „Warunki” wypełniają wolne miejsce obok nieparzystej kolumny linków. --}}
            <div @class(['min-w-0 lg:col-span-2', 'max-sm:col-span-2' => count($columns) % 2 === 0])>
                <h2 class="font-display font-semibold">{{ __('navigation.footer.columns.terms') }}</h2>
                <p class="mt-3 text-ink-muted">{{ __('navigation.footer.no_documents') }}</p>
            </div>
        </div>
        <p class="mt-10 border-t border-line-strong pt-5 text-ink-muted">© {{ now()->year }} {{ config('app.name') }}</p>
    </div>
</footer>
