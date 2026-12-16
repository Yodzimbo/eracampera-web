<x-layout :title="__('pricing.title')">
    <section class="pt-(--space-section) pb-(--space-section)" aria-labelledby="cennik-h1">
        <div class="wrap">
            <x-page-header id="cennik-h1" :title="__('pricing.title')" :breadcrumb="__('pricing.breadcrumb')">{{ __('pricing.intro') }}</x-page-header>

            @if ($seasons->isEmpty())
                <p class="mt-(--space-content)">{{ __('pricing.empty') }}</p>
            @else
                <x-season-prices :seasons="$seasons" class="mt-(--space-content)" />
                <p class="mt-6">{{ __('pricing.same_price') }}</p>
            @endif
        </div>
    </section>
</x-layout>
