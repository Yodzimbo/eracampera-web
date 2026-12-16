{{-- Prosta wersja: zdjęcia, karta zapytania, kampery i kolejne sekcje dojdą w #11. --}}
<x-layout :title="__('home.title')" :description="__('home.description')">
    <section class="pt-(--space-section)" aria-label="{{ __('home.brand') }} {{ __('home.tagline') }}">
        <div class="wrap">
            <p><span class="block text-display font-light tracking-display">{{ __('home.brand') }}</span> <span class="mt-1 block text-tagline font-light tracking-display lg:mt-3">{{ __('home.tagline') }}</span></p>
        </div>
    </section>

    <section class="pt-(--space-section)" aria-labelledby="wstep-h1">
        <div class="wrap">
            <h1 id="wstep-h1" class="kicker">{{ __('home.title') }}</h1>
            <p class="mt-3 text-h2 font-normal tracking-display text-balance lg:mt-4">{{ __('home.intro') }}</p>
            <p class="mt-4 text-body text-ink-muted">{{ __('home.intro_hint') }}</p>
        </div>
    </section>

    <section class="pt-(--space-section) pb-(--space-section)" aria-labelledby="ceny-h2">
        <div class="wrap">
            <h2 id="ceny-h2" class="text-h2 font-normal tracking-display">{{ __('home.pricing.title') }}</h2>
            <p class="mt-4 text-body text-ink-muted">{{ __('home.pricing.text') }}</p>

            @if ($seasons->isEmpty())
                <p class="mt-(--space-content)">{{ __('pricing.empty') }}</p>
            @else
                <x-season-prices :seasons="$seasons" class="mt-(--space-content)" />
                <a href="{{ route('pricing') }}" class="btn btn-dark btn-lg mt-6 max-sm:w-full lg:mt-8">{{ __('home.pricing.link') }} <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            @endif
        </div>
    </section>
</x-layout>
