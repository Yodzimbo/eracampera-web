{{--
    Kafel kampera. Zdjęcie i nazwa prowadzą tam, gdzie „Zobacz kampera” (D49).
    Linki działają od chwili, gdy powstanie karta (#18) i strona zapytania (#20); do tego czasu nie mają adresu.
--}}
@props(['camper', 'priceFrom' => null])
@php
    $url = \App\View\Navigation::urlTo('campers.show', $camper->slug);
    $inquiryUrl = \App\View\Navigation::urlTo('inquiries.create', ['kamper' => $camper->slug]);
@endphp
<article aria-labelledby="{{ $camper->slug }}-h3" {{ $attributes->class('min-w-0') }}>
    {{-- Ten sam cel ma nazwa pod zdjęciem, dlatego klawiatura i czytnik pomijają ten link. --}}
    <a @if ($url) href="{{ $url }}" tabindex="-1" aria-hidden="true" @endif class="group relative block overflow-hidden">
        <x-photo :photo="$camper->main_photo" loading="lazy" class="aspect-[3/2] w-full object-cover transition-transform duration-500 group-hover:scale-[1.03] md:aspect-[4/3]" />
        @if ($camper->photos_are_illustrative)
            <span class="credit bottom-0 right-0">{{ __('campers.photo_credit') }}</span>
        @endif
    </a>
    <div class="mt-5 flex items-baseline justify-between gap-4">
        <h3 id="{{ $camper->slug }}-h3" class="text-body font-semibold leading-snug"><a @if ($url) href="{{ $url }}" class="decoration-1 underline-offset-4 hover:underline" @endif>{{ $camper->name }}</a></h3>
        <p class="shrink-0 text-small text-ink-muted">{{ $camper->body_type->getLabel() }} · {{ trans_choice('units.vehicles', $camper->units_count) }}</p>
    </div>
    <dl class="mt-3 grid gap-y-2 border-t border-line pt-3 text-small">
        <div><dt class="sr-only">{{ __('campers.card.size') }}</dt><dd class="text-body">{{ trans_choice('units.people', $camper->seats) }} · {{ trans_choice('units.sleeps', $camper->sleeps) }} · {{ number_format($camper->length_cm / 100, 2, ',') }}&nbsp;m</dd></div>
        <div><dt class="sr-only">{{ __('campers.card.beds') }}</dt><dd class="text-ink-muted">{{ $camper->beds_summary }}</dd></div>
        @if ($camper->highlights)
            <div><dt class="sr-only">{{ __('campers.card.highlights') }}</dt><dd class="text-ink-muted">{{ implode(' · ', $camper->highlights) }}</dd></div>
        @endif
    </dl>
    @if ($priceFrom !== null)
        <p class="mt-4 border-t border-line pt-3"><span class="font-semibold">{{ __('pricing.from') }} <x-price :grosze="$priceFrom" /></span> / {{ __('campers.card.per_day') }}</p>
    @endif
    @if ($url || $inquiryUrl)
        <div class="mt-2 flex flex-wrap gap-x-7">
            @if ($url)
                <a href="{{ $url }}" class="tlink">{{ __('campers.card.link') }} <x-arrow /></a>
            @endif
            @if ($inquiryUrl)
                <a href="{{ $inquiryUrl }}" class="tlink font-medium decoration-line-strong decoration-1">{{ __('campers.card.inquiry') }}</a>
            @endif
        </div>
    @endif
</article>
