<x-layout :title="__('errors.not_found.title')">
    <section class="pt-(--space-section) pb-(--space-section)" aria-labelledby="nie-ma-h1">
        <div class="wrap">
            <div class="max-w-3xl">
                <h1 id="nie-ma-h1" class="text-h2 font-normal tracking-display">{{ __('errors.not_found.title') }}</h1>
                <p class="mt-4 text-body text-ink-muted">{{ __('errors.not_found.before_address') }} <span class="font-semibold text-ink wrap-anywhere">/{{ request()->decodedPath() }}</span> {{ __('errors.not_found.after_address') }}</p>
                {{-- Przyciski do zapytania i kamperów oraz telefon dojdą razem z tymi stronami (#7). --}}
                <div class="mt-8">
                    <a href="{{ route('pricing') }}" class="tlink">{{ __('errors.not_found.pricing_link') }} <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
