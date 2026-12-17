<x-layout :title="__('errors.not_found.title')" noindex>
    {{-- Okno bez nagłówka: rysunek kończy się przy dole okna, a stopka jest zaraz pod nim. --}}
    <section class="flex min-h-[calc(100svh-var(--header-h))] flex-col pt-(--space-section)" aria-labelledby="nie-ma-h1">
        <div class="wrap pb-(--space-content)">
            <div class="mx-auto max-w-3xl text-center">
                <h1 id="nie-ma-h1" class="text-h2 font-normal tracking-display">{{ __('errors.not_found.title') }}</h1>
                <p class="mt-4 text-body text-balance text-ink-muted">{{ __('errors.not_found.before_address') }} <span class="font-semibold text-ink wrap-anywhere">/{{ request()->decodedPath() }}</span> {{ __('errors.not_found.after_address') }} <span class="block">{{ __('errors.not_found.hint') }}</span></p>
                {{-- Przyciski do zapytania i kamperów oraz telefon dojdą razem z tymi stronami (#7). --}}
                <div class="mt-8">
                    <a href="{{ route('home') }}" class="tlink">{{ __('errors.not_found.home_link') }} <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                </div>
            </div>
        </div>
        <x-road-illustration class="mt-auto block h-72 w-full shrink-0 lg:h-auto" />
    </section>
</x-layout>
