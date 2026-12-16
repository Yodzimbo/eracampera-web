{{-- „Dodaj do porównania” i pasek porównania dojdą w #28. --}}
@php($inquiryUrl = \App\View\Navigation::urlTo('inquiries.create'))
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
            @if ($inquiryUrl)
                <div class="mt-10 grid gap-x-16 gap-y-3 border-t border-line-strong pt-7 md:grid-cols-2 lg:mt-14">
                    <h2 class="text-body font-semibold">{{ __('campers.help.title') }}</h2>
                    <div>
                        <p>{{ __('campers.help.text') }}</p>
                        <a href="{{ $inquiryUrl }}" class="tlink mt-2">{{ __('campers.help.link') }} <x-arrow /></a>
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
                {{-- Telefon: pasek przewijany w bok (D48), komputer: siatka. --}}
                <div data-carousel>
                    <div class="relative mt-(--space-content) flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2 max-md:-mx-(--gutter) max-md:scroll-px-(--gutter) max-md:px-(--gutter) md:grid md:grid-cols-2 md:gap-x-12 md:gap-y-14 md:overflow-visible md:pb-0 lg:gap-x-16" role="group" aria-label="{{ __('campers.fleet.label') }}" data-track>
                        @foreach ($campers as $camper)
                            <x-camper-card :camper="$camper" :price-from="$priceFrom" class="w-[84%] shrink-0 snap-start scroll-mt-4 only:w-full md:w-auto" data-type="{{ $camper->body_type->urlKey() }}" tabindex="-1" />
                        @endforeach
                    </div>
                    @if ($campers->count() > 1)
                        <div class="mt-4 flex items-center justify-between gap-3 noscript:hidden md:hidden">
                            <p class="text-small text-ink-muted" aria-live="polite" aria-atomic="true"><span data-current>1</span> {{ __('campers.fleet.of') }} {{ $campers->count() }}</p>
                            <div class="flex gap-2">
                                <button type="button" class="inline-flex size-11 items-center justify-center rounded-sm border border-line-strong disabled:opacity-40" aria-label="{{ __('campers.fleet.previous') }}" data-previous><x-arrow size="20" left /></button>
                                <button type="button" class="inline-flex size-11 items-center justify-center rounded-sm border border-line-strong disabled:opacity-40" aria-label="{{ __('campers.fleet.next') }}" data-next><x-arrow size="20" /></button>
                            </div>
                        </div>
                    @endif
                </div>
                <p class="mt-8 text-small text-ink-muted">{{ __('campers.fleet.note') }}</p>
            </div>
        </section>
        <x-floor-plan-dialog />
    @endif
</x-layout>
