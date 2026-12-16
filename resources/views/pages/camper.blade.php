{{--
    Karta kampera według docs/design/standard-karty-kampera.md, jeden układ dla każdego modelu.
    „Zapytaj o ten kamper” pojawi się ze stroną zapytania (#20), formularz w „Cena i termin” w #21,
    „Dodaj do porównania” w #28.
--}}
@php
    $inquiryUrl = \App\View\Navigation::urlTo('inquiries.create', ['kamper' => $camper->slug]);
    $priceFrom = $page->priceFrom();
    $h2 = 'text-h2 font-normal tracking-display';
    $arrowButton = 'inline-flex size-11 items-center justify-center rounded-sm border border-line-strong disabled:opacity-40';
@endphp
<x-layout :title="$page->title()" :description="$page->description()">
    <section aria-labelledby="kamper-h1">
        <div class="relative h-[50svh] min-h-72 overflow-hidden lg:h-[min(40vw,calc(100svh-var(--header-h)))] lg:min-h-[32rem]">
            <x-photo :photo="$camper->main_photo" fetchpriority="high" class="size-full object-cover" />
            @if ($camper->photos_are_illustrative)
                <p class="credit bottom-0 right-0">{{ __('campers.photo_credit') }}</p>
            @endif
        </div>
        <div class="wrap pt-(--space-section) wrap-anywhere">
            <x-breadcrumbs :current="$camper->name" :parents="[__('campers.breadcrumb') => route('campers.index')]" />
            <h1 id="kamper-h1" class="mt-2 text-display font-light tracking-display">{{ $camper->name }}</h1>
            <p class="mt-4 text-body text-ink-muted">{{ $camper->body_type->getLabel() }} · {{ trans_choice('units.vehicles', $camper->units_count) }} {{ __('camper.in_fleet') }}</p>
            @if ($priceFrom !== null || $inquiryUrl)
                <div class="mt-6 flex flex-wrap items-center gap-x-8 gap-y-4">
                    @if ($priceFrom !== null)
                        <p class="text-ink-muted">{{ __('pricing.from') }} <strong class="font-semibold text-ink"><x-price :grosze="$priceFrom" /></strong> {{ __('pricing.per_day') }}</p>
                    @endif
                    @if ($inquiryUrl)
                        <a href="{{ $inquiryUrl }}" class="btn max-sm:w-full">{{ __('camper.inquiry') }}</a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    @if ($camper->gallery)
        <section id="galeria" class="pt-(--space-section)" aria-label="{{ __('camper.gallery.title') }}" data-carousel>
            <div class="gallery-track relative flex snap-x snap-mandatory gap-3 overflow-x-auto pb-2 -outline-offset-2 lg:gap-4" role="group" aria-label="{{ __('camper.gallery.label') }}" data-track>
                @foreach ($camper->gallery as $photo)
                    <x-photo :photo="$photo" loading="lazy" class="aspect-video w-[86%] shrink-0 snap-start object-cover sm:w-[70%] lg:w-[56rem]" />
                @endforeach
            </div>
            <div class="wrap mt-3 flex items-center justify-between gap-3">
                @if ($camper->photos_are_illustrative)
                    <p class="text-small text-ink-muted">{{ __('camper.gallery.credit') }}</p>
                @endif
                @if (count($camper->gallery) > 1)
                    <div class="ml-auto flex gap-2 noscript:hidden">
                        <button type="button" class="{{ $arrowButton }}" aria-label="{{ __('camper.gallery.previous') }}" data-previous><x-arrow size="20" left /></button>
                        <button type="button" class="{{ $arrowButton }}" aria-label="{{ __('camper.gallery.next') }}" data-next><x-arrow size="20" /></button>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Długi adres wklejony w panelu łamie się, zamiast rozpychać stronę (s00-1). --}}
    <div class="wrap pb-(--space-section) wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="skrot-h2">
            <h2 id="skrot-h2" class="sr-only">{{ __('camper.titles.summary') }}</h2>
            {{-- Na komputerze jeden wiersz, także gdy któregoś pola brakuje. --}}
            <x-facts :facts="$page->summary()" class="sm:grid-cols-3 lg:grid-flow-col lg:auto-cols-fr lg:grid-cols-none" />
            <p class="border-t border-line-strong pt-3"><span class="text-small text-ink-muted">{{ __('camper.best_for') }}</span> <strong class="font-semibold">{{ implode(' · ', $camper->best_for) }}</strong></p>
            @if ($camper->alternative)
                <p class="mt-2 flex flex-wrap items-center gap-x-2"><span class="text-ink-muted">{{ $camper->alternative_question }}</span> <a href="{{ route('campers.show', $camper->alternative->slug) }}" class="tlink">{{ __('campers.see', ['name' => $camper->alternative->model_name]) }} <x-arrow /></a></p>
            @endif
        </section>

        @if ($page->seasons->isNotEmpty())
            <section class="pt-(--space-section)" aria-labelledby="cena-h2">
                <h2 id="cena-h2" class="{{ $h2 }}">{{ __('camper.titles.price') }}</h2>
                <div class="mt-6 max-w-[52rem] rounded-lg border border-line bg-surface-raised p-(--space-panel) lg:mt-8 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0">
                    <h3 class="text-body font-semibold leading-snug">{{ __('camper.price.per_day') }}</h3>
                    <dl class="mt-4 border-b border-line-strong">
                        @foreach ($page->seasons as $season)
                            <div class="flex items-baseline justify-between gap-x-4 border-t border-line-strong py-2.5">
                                <dt class="min-w-0"><span class="text-ink-muted">{{ $season->name }}</span><span class="block text-small text-ink-muted">{{ $season->dates() }}</span></dt>
                                <dd class="shrink-0 font-semibold"><x-price :grosze="$season->price_per_day_grosze" /></dd>
                            </div>
                        @endforeach
                        @if ($page->terms->deposit_grosze !== null)
                            <div class="flex flex-wrap items-baseline justify-between gap-x-4 border-t border-line-strong py-2.5">
                                <dt class="text-ink-muted">{{ __('camper.price.deposit') }}</dt>
                                <dd class="font-semibold"><x-price :grosze="$page->terms->deposit_grosze" /></dd>
                            </div>
                        @endif
                    </dl>
                    <p class="mt-3 text-small text-ink-muted">{{ __('pricing.same_price') }}</p>
                    <a href="{{ route('pricing') }}" class="tlink mt-2">{{ __('pricing.link') }} <x-arrow /></a>
                </div>
            </section>
        @endif

        @if ($page->zones() || $camper->floor_plan)
            <section class="pt-(--space-section)" aria-labelledby="wnetrze-h2">
                <h2 id="wnetrze-h2" class="{{ $h2 }}">{{ __('camper.titles.interior') }}</h2>
                <div @class(['mt-6 grid gap-6', 'lg:grid-cols-[minmax(0,1fr)_minmax(0,32rem)] lg:gap-16' => $page->zones() && $camper->floor_plan])>
                    @if ($page->zones())
                        <dl class="min-w-0 border-b border-line-strong max-lg:order-2">
                            @foreach ($page->zones() as $label => $html)
                                <div class="border-t border-line-strong py-3">
                                    <dt class="text-small text-ink-muted">{{ $label }}</dt>
                                    <dd class="mt-0.5"><x-rich-text :html="$html" /></dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                    @if ($camper->floor_plan)
                        <x-floor-plan :camper="$camper" stretch class="max-lg:order-1" />
                    @endif
                </div>
            </section>
        @endif

        @if ($page->equipment() || $page->addons->isNotEmpty())
            <section class="pt-(--space-section)" aria-labelledby="wyposazenie-h2">
                <h2 id="wyposazenie-h2" class="{{ $h2 }}">{{ __('camper.titles.equipment') }}</h2>
                @if ($page->equipment())
                    <p class="mt-6 text-small text-ink-muted">{{ __('camper.equipment.included') }}</p>
                    <div class="mt-3 grid gap-x-10 gap-y-6 sm:grid-cols-2">
                        @foreach ($page->equipment() as $label => $items)
                            <div class="min-w-0 border-t border-line-strong pt-3">
                                <h3 class="font-semibold">{{ $label }}</h3>
                                <x-check-list :items="$items" class="mt-2" />
                            </div>
                        @endforeach
                    </div>
                @endif
                <p class="mt-6 flex gap-2.5"><x-check /><span><strong class="font-semibold">{{ __('camper.equipment.insurance.0') }}</strong> {{ __('camper.equipment.insurance.1') }}</span></p>
                @if ($page->addons->isNotEmpty())
                    <p class="mt-6 text-small text-ink-muted">{{ __('camper.equipment.addons') }}</p>
                    <x-check-list :items="$page->addons->pluck('name')" class="mt-2" />
                @endif
            </section>
        @endif

        <section class="pt-(--space-section)" aria-labelledby="parametry-h2">
            <h2 id="parametry-h2" class="{{ $h2 }}">{{ __('camper.titles.specs') }}</h2>
            <table class="mt-6 w-full max-w-[52rem] border-t border-ink text-left" aria-labelledby="parametry-h2">
                <tbody>
                    @foreach ($page->specs() as $label => $value)
                        <tr class="border-b border-line align-baseline">
                            <th scope="row" class="w-[46%] py-3 pr-4 font-normal text-ink-muted">{{ $label }}</th>
                            <td class="py-3">{{ $value }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($camper->specs_note)
                <p class="mt-3 text-small text-ink-muted">{{ $camper->specs_note }}</p>
            @endif
        </section>

        @if ($page->rentalTerms())
            <section class="pt-(--space-section)" aria-labelledby="warunki-h2">
                <h2 id="warunki-h2" class="{{ $h2 }}">{{ __('camper.titles.terms') }}</h2>
                <x-facts :facts="$page->rentalTerms()" class="mt-6 border-b border-line-strong lg:grid-cols-4" />
                <a href="{{ route('pricing') }}" class="tlink mt-4">{{ __('pricing.link') }} <x-arrow /></a>
            </section>
        @endif

        @if ($inquiryUrl)
            <p class="mt-8"><a href="{{ $inquiryUrl }}" class="btn max-sm:w-full">{{ __('camper.inquiry') }}</a></p>
        @endif
    </div>
    @if ($camper->floor_plan)
        <x-floor-plan-dialog />
    @endif
</x-layout>
