<x-layout :title="__('campers.title')" :description="__('campers.fleet.text')">
    <section @class(['pt-(--space-section)', 'pb-(--space-section)' => $campers->isEmpty()]) aria-labelledby="kampery-h1">
        <div class="wrap">
            <x-page-header id="kampery-h1" :title="__('campers.title')" :breadcrumb="__('campers.breadcrumb')" />
            @if ($campers->isEmpty())
                <p class="mt-(--space-content)">{{ __('campers.empty') }}</p>
            @else
                <div class="mt-(--space-content) grid gap-x-16 gap-y-10 md:grid-cols-2">
                    @foreach ($campersByType as $campersOfType)
                        <x-camper-type :type="$campersOfType->first()->body_type" :campers="$campersOfType" />
                    @endforeach
                </div>
            @endif
            @if ($campers->count() > 1)
                <div class="mt-10 grid gap-x-16 gap-y-3 border-t border-line-strong pt-7 md:grid-cols-2 lg:mt-14">
                    <h2 class="text-body font-semibold">{{ __('campers.help.title') }}</h2>
                    <div>
                        <p>{{ __('campers.help.text') }}</p>
                        <a href="{{ \App\View\CamperComparison::url($campers->take(\App\View\CamperComparison::MAX_CAMPERS)->implode('slug', ',')) }}" class="tlink mt-2">{{ __('campers.help.link') }} <x-arrow /></a>
                    </div>
                </div>
            @endif
        </div>
    </section>
    @if ($campers->isNotEmpty())
        <section id="nasze-kampery" class="pt-(--space-section) pb-(--space-section)" aria-labelledby="flota-h2">
            <div class="wrap">
                <h2 id="flota-h2" class="text-h2 font-normal tracking-display">{{ __('campers.fleet.title') }}</h2>
                <p class="mt-4 text-body text-ink-muted">{{ __('campers.fleet.text') }}</p>
                <x-camper-fleet :campers="$campers" :price-from="$priceFrom" :comparable="$campers->count() > 1" />
            </div>
        </section>
        <x-floor-plan-dialog />
        @if ($campers->count() > 1)
            <x-compare-tray :campers="$campers" />
        @endif
    @endif
</x-layout>
