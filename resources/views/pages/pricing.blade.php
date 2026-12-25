{{-- Cennik i warunki (s09). --}}
@php
    $examples = $page->examples();
    $payments = $page->payments();
    $cancellation = $page->cancellation();
    $returnRules = $page->returnRules();
@endphp
<x-layout :title="__('pricing.title')" :description="__('pricing.description')">
    {{-- Długi adres wklejony w panelu łamie się, zamiast rozpychać stronę (s00-1). --}}
    <div class="wrap pb-(--space-section) wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="cennik-h1">
            <x-page-header id="cennik-h1" :title="__('pricing.title')" :breadcrumb="__('pricing.breadcrumb')">{{ __('pricing.intro') }}</x-page-header>

            @if ($page->seasons->isEmpty())
                <p class="mt-(--space-content)">{{ __('pricing.empty') }}</p>
            @else
                <x-season-prices :seasons="$page->seasons" class="mt-(--space-content)" />
                @if ($page->terms->mileage_limit)
                    <p class="mt-6"><strong class="font-semibold">{{ __('pricing.mileage') }}</strong> {{ $page->terms->mileage_limit }}.</p>
                @endif
                <p class="mt-6">{{ __('pricing.same_price') }} {{ $page->customQuote() }}</p>
            @endif
        </section>

        @if ($page->includedItems->isNotEmpty())
            {{-- Bez dodatków link „Wyposażenie” ze stopki (#dodatki) prowadzi tutaj. --}}
            <x-page-section id="w-cenie-h2" :anchor="$page->addons->isEmpty() ? 'dodatki' : null" :title="__('pricing.titles.included')">
                <x-check-list :items="$page->includedItems->pluck('name')" class="mt-6 gap-x-10 sm:grid-cols-2" />
            </x-page-section>
        @endif

        @if ($page->addons->isNotEmpty())
            <x-page-section id="dodatki-h2" anchor="dodatki" :title="__('pricing.titles.addons')">
                <dl class="mt-6 grid gap-x-10 gap-y-6 sm:grid-cols-2">
                    @foreach ($page->addons as $addon)
                        <x-info-box :title="$addon->name">
                            @if ($addon->description)
                                <dd class="mt-1 text-ink-muted">{{ $addon->description }}</dd>
                            @endif
                            @if ($price = $page->addonPrice($addon))
                                <dd class="mt-2">{{ __('pricing.addon_price', ['price' => $price]) }}</dd>
                            @endif
                        </x-info-box>
                    @endforeach
                </dl>
            </x-page-section>
        @endif

        <x-page-section id="oplaty-h2" :title="__('pricing.titles.costs')">
            <dl class="mt-6 grid gap-x-10 gap-y-6 lg:grid-cols-3">
                @foreach ($page->costs() as $title => $text)
                    <x-info-box :title="$title">
                        <dd class="mt-1 text-ink-muted">{{ $text }}</dd>
                    </x-info-box>
                @endforeach
            </dl>
        </x-page-section>

        @if ($examples)
            <x-page-section id="przyklad-h2" anchor="przyklad" :title="__('pricing.titles.example')">
                <p class="mt-4 text-small text-ink-muted">{{ __('pricing.example.note') }}</p>
                <div class="mt-6 grid gap-x-16 gap-y-8 md:grid-cols-2">
                    @foreach ($examples as $title => $rows)
                        <div class="min-w-0">
                            <h3 class="font-semibold">{{ $title }}</h3>
                            <x-amounts :rows="$rows" class="mt-3" />
                        </div>
                    @endforeach
                </div>
                @if ($page->terms->deposit_grosze !== null)
                    <p class="mt-3 text-small text-ink-muted">{{ __('pricing.example.deposit', ['amount' => \App\View\Components\Price::format($page->terms->deposit_grosze)]) }}</p>
                @endif
            </x-page-section>
        @endif

        <x-page-section id="warunki-h2" anchor="warunki" :kicker="__('pricing.rules.kicker')" :title="__('pricing.titles.rules')">
            <p class="mt-4 text-ink-muted">{{ $documents ? __('pricing.rules.intro_with_documents') : __('pricing.rules.intro') }}</p>
            <dl class="mt-6 grid grid-cols-2 gap-x-5 border-b border-line-strong lg:grid-cols-3 lg:gap-x-10">
                @foreach ($page->rules() as $label => $value)
                    <div class="list-row flex min-w-0 flex-col-reverse justify-end">
                        <dt class="text-small text-ink-muted">{{ $label }}</dt>
                        <dd class="font-semibold">{{ $value }}</dd>
                    </div>
                @endforeach
                @if ($page->pets())
                    <div class="list-row col-span-2 lg:col-span-3">
                        <dt class="font-semibold">{{ __('pricing.rules.pets') }}</dt>
                        <dd class="text-small text-ink-muted">{{ $page->pets() }}</dd>
                    </div>
                @endif
            </dl>
            <p class="mt-6 font-semibold">{{ __('pricing.rules.closing') }}</p>
            @if ($documents)
                <p class="mt-2 flex flex-wrap gap-x-7">
                    @foreach ($documents as $label => $url)
                        <a href="{{ $url }}" class="tlink">{{ $label }} <x-arrow /></a>
                    @endforeach
                </p>
            @endif
            @if (! $payments && ! $cancellation)
                <x-inquiry-cta />
            @endif
        </x-page-section>

        @if ($payments || $cancellation)
            <x-page-section id="zadatek-h2" :title="__('pricing.titles.payment')">
                @if ($payments)
                    <h3 class="mt-6 font-semibold">{{ __('pricing.payments.title') }}</h3>
                    <x-schedule :rows="$payments" class="mt-3" />
                    @if ($page->latePayment())
                        <p class="mt-4">{{ $page->latePayment() }}</p>
                    @endif
                @endif
                @if ($cancellation)
                    <h3 class="mt-10 font-semibold">{{ __('pricing.cancellation.title') }}</h3>
                    <x-schedule :rows="$cancellation" class="mt-3" />
                    <p class="mt-4">{{ $page->cancellationRefund() }}</p>
                    @if ($page->cancellationExample())
                        <p class="mt-4 text-ink-muted">{{ $page->cancellationExample() }}</p>
                    @endif
                    <p class="mt-4"><strong class="font-semibold">{{ __('pricing.cancellation.change_title') }}</strong> {{ __('pricing.cancellation.change') }}</p>
                    <p class="mt-4"><strong class="font-semibold">{{ __('pricing.cancellation.by_us_title') }}</strong> {{ __('pricing.cancellation.by_us') }}</p>
                @endif
                <x-inquiry-cta />
            </x-page-section>
        @endif

        @if ($returnRules)
            <x-page-section id="oplaty-dodatkowe-h2" :title="__('pricing.titles.extra_charges')">
                <p class="mt-4">{{ __('pricing.extra_charges.intro') }} {{ $page->terms->service_fee_grosze ? __('pricing.extra_charges.cleaning') : '' }}</p>
                <x-amounts :rows="$returnRules" class="mt-6" />
                <p class="mt-4">{{ __('pricing.extra_charges.late') }}</p>
                <p class="mt-3 text-small text-ink-muted">{{ __('pricing.extra_charges.full_list') }}</p>
                <a href="{{ route('rental-rules') }}" class="tlink mt-4">{{ __('pricing.extra_charges.rules_link') }} <x-arrow /></a>
            </x-page-section>
        @endif
    </div>
</x-layout>
