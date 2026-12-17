{{-- Kafle kamperów. Telefon: pasek przewijany w bok (D48), komputer: siatka. --}}
@props(['campers', 'priceFrom' => null, 'comparable' => false])
<div data-carousel>
    <div class="relative mt-(--space-content) flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2 max-md:-mx-(--gutter) max-md:scroll-px-(--gutter) max-md:px-(--gutter) md:grid md:grid-cols-2 md:gap-x-12 md:gap-y-14 md:overflow-visible md:pb-0 lg:gap-x-16" role="group" aria-label="{{ __('campers.fleet.label') }}" data-track>
        @foreach ($campers as $camper)
            <x-camper-card :camper="$camper" :price-from="$priceFrom" :comparable="$comparable" class="w-[84%] shrink-0 snap-start scroll-mt-4 only:w-full md:w-auto" data-type="{{ $camper->body_type->urlKey() }}" tabindex="-1" />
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
