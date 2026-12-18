{{--
    Karta kampera według docs/design/standard-karty-kampera.md, jeden układ dla każdego modelu.
--}}
@php
    $priceFrom = $page->priceFrom();
    $h2 = 'text-h2 font-normal tracking-display';
    $arrowButton = 'inline-flex size-11 items-center justify-center rounded-sm border border-line-strong disabled:opacity-40';
@endphp
<x-layout :title="$page->title()" :description="$page->description()">
    <section aria-labelledby="kamper-h1">
        <x-photo-figure :photo="$camper->main_photo" :illustrative="$camper->photos_are_illustrative" hero class="h-[50svh] min-h-72 lg:h-[min(40vw,calc(100svh-var(--header-h)))] lg:min-h-[32rem]" />
        <div class="wrap pt-(--space-section) wrap-anywhere">
            <x-breadcrumbs :current="$camper->name" :parents="[__('campers.breadcrumb') => route('campers.index')]" />
            <h1 id="kamper-h1" class="hero-title mt-2 text-display font-light tracking-display">{{ $camper->name }}</h1>
            <p class="mt-4 text-body text-ink-muted">{{ $camper->body_type->getLabel() }} · {{ trans_choice('units.vehicles', $camper->units_count) }} {{ __('camper.in_fleet') }}</p>
            <div class="mt-6 flex flex-wrap items-center gap-x-8 gap-y-4">
                @if ($priceFrom !== null)
                    <p class="text-ink-muted">{{ __('pricing.from') }} <strong class="font-semibold text-ink"><x-price :grosze="$priceFrom" /></strong> {{ __('pricing.per_day') }}</p>
                @endif
                <a href="#zapytanie" class="btn max-sm:w-full">{{ __('camper.inquiry') }}</a>
            </div>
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
    <div class="wrap wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="skrot-h2">
            <h2 id="skrot-h2" class="sr-only">{{ __('camper.titles.summary') }}</h2>
            {{-- Na komputerze jeden wiersz, także gdy któregoś pola brakuje. --}}
            <x-facts :facts="$page->summary()" class="sm:grid-cols-3 lg:grid-flow-col lg:auto-cols-fr lg:grid-cols-none" />
            <p class="border-t border-line-strong pt-3"><span class="text-small text-ink-muted">{{ __('camper.best_for') }}</span> <strong class="font-semibold">{{ implode(' · ', $camper->best_for) }}</strong></p>
            @if ($camper->alternative)
                <p class="mt-2 flex flex-wrap items-center gap-x-2"><span class="text-ink-muted">{{ $camper->alternative_question }}</span> <a href="{{ route('campers.show', $camper->alternative->slug) }}" class="tlink">{{ __('campers.see', ['name' => $camper->alternative->model_name]) }} <x-arrow /></a></p>
            @endif
            @if ($comparable->count() > 1)
                <div class="mt-2 flex flex-wrap items-center gap-x-6 noscript:hidden" data-compare="{{ $comparable->pluck('model_name', 'slug')->toJson() }}" data-max="{{ \App\View\CamperComparison::MAX_CAMPERS }}">
                    <x-compare-toggle :camper="$camper" />
                    <div aria-live="polite">
                        <p class="text-small text-ink-muted" data-compare-one hidden>{{ __('compare.one_on_card') }}</p>
                        <p class="text-small text-ink-muted" data-compare-full hidden>{{ __('compare.full', ['max' => \App\View\CamperComparison::MAX_CAMPERS]) }}</p>
                        <a href="{{ route('campers.compare') }}" class="tlink" data-compare-link hidden><span>{{ __('compare.link_on_card') }} (<span data-compare-count></span>)</span> <x-arrow /></a>
                    </div>
                </div>
            @endif
        </section>
    </div>

    {{-- Komputer: dwie kolumny z pionową kreską. Telefon: dwie ramki, cena nad formularzem (D59–D61). --}}
    @php($panel = 'relative min-w-0 rounded-lg border border-line bg-surface-raised p-(--space-panel) lg:rounded-none lg:border-0 lg:bg-transparent')
    <section class="wrap pt-(--space-section) wrap-anywhere" aria-labelledby="cena-h2">
        <h2 id="cena-h2" class="{{ $h2 }}">{{ $page->seasons->isEmpty() ? __('camper.titles.term') : __('camper.titles.price') }}</h2>
        <div @class(['mt-6 grid gap-6 lg:mt-8 lg:gap-0', 'lg:grid-cols-2' => $page->seasons->isNotEmpty(), 'max-w-[52rem]' => $page->seasons->isEmpty()])>
            @if ($page->seasons->isNotEmpty())
                {{-- Sezon klienta podaje formularz po wyborze daty odbioru (s03-2). --}}
                <div class="{{ $panel }}" x-data="{ season: null }" x-on:season-chosen.window="season = $event.detail.season">
                    <h3 class="text-body font-semibold leading-snug">{{ __('camper.price.per_day') }}</h3>
                    <p class="sr-only" aria-live="polite">
                        @foreach ($page->seasons as $season)
                            <template x-if="season === {{ $season->id }}"><span>{{ __('camper.price.your_term') }}: {{ $season->name }}, <x-price :grosze="$season->price_per_day_grosze" /> {{ __('pricing.per_day') }}.</span></template>
                        @endforeach
                    </p>
                    <dl class="mt-4">
                        @foreach ($page->seasons as $season)
                            <div class="-mx-3 flex items-baseline justify-between gap-x-4 rounded-sm border-t border-line-strong px-3 py-2.5 transition-colors data-active:bg-surface-alt" x-bind:data-active="season === {{ $season->id }}">
                                <dt class="min-w-0"><span class="text-ink-muted">{{ $season->name }}</span> <span hidden x-bind:hidden="season !== {{ $season->id }}" class="text-small font-semibold">· {{ __('camper.price.your_term') }}</span><span class="block text-small text-ink-muted">{{ $season->dates() }}</span></dt>
                                <dd class="shrink-0 font-semibold"><x-price :grosze="$season->price_per_day_grosze" /></dd>
                            </div>
                        @endforeach
                        @if ($page->terms->deposit_grosze !== null)
                            <div class="-mx-3 flex flex-wrap items-baseline justify-between gap-x-4 border-t border-line-strong px-3 py-2.5">
                                <dt class="text-ink-muted">{{ __('camper.price.deposit') }}</dt>
                                <dd class="font-semibold"><x-price :grosze="$page->terms->deposit_grosze" /></dd>
                            </div>
                        @endif
                    </dl>
                    <p class="-mx-3 border-t border-line-strong px-3 pt-3 text-small text-ink-muted">{{ __('pricing.same_price') }}</p>
                    <a href="{{ route('pricing') }}" class="tlink mt-2">{{ __('pricing.link') }} <x-arrow /></a>
                </div>
            @endif
            <div id="zapytanie" tabindex="-1" @class([$panel, 'lg:before:absolute lg:before:inset-y-5 lg:before:left-0 lg:before:w-px lg:before:bg-line' => $page->seasons->isNotEmpty(), 'lg:px-0' => $page->seasons->isEmpty()])>
                <h3 id="zapytanie-h3" class="mb-4 text-body font-semibold leading-snug">{{ __('camper.inquiry') }}</h3>
                <x-inquiry-panel :phone="$phone" :camper="$camper" />
            </div>
        </div>
    </section>

    <div class="wrap pb-(--space-section) wrap-anywhere">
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
            <table class="mt-6 w-full border-t border-ink text-left" aria-labelledby="parametry-h2">
                <tbody>
                    @foreach ($page->specs() as $label => $value)
                        <tr class="border-b border-line-strong align-baseline">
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

        <p class="mt-8"><a href="#zapytanie" class="btn max-sm:w-full">{{ __('camper.inquiry') }}</a></p>
    </div>
    @if ($camper->floor_plan)
        <x-floor-plan-dialog />
    @endif
</x-layout>
