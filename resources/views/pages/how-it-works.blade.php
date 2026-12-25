{{-- Jak to działa (s08). Kroki, w których brakuje wszystkich wartości z panelu, się nie pokazują. --}}
@php
    $steps = $variables->boxes($page->items('steps'));
    $after = $variables->boxes($page->items('after'));
    $packing = collect($page->items('packing'))->map($variables->text(...))->filter->isNotEmpty();
    $requirements = array_filter([
        'driver_age' => $terms->min_driver_age ? __('pages.how_it_works.driver_age_text', ['years' => trans_choice('units.years', $terms->min_driver_age)]) : null,
        'licence' => $terms->min_license_years ? __('pages.how_it_works.licence_text', ['years' => trans_choice('units.from_years', $terms->min_license_years)]) : null,
        'deposit' => $terms->deposit_grosze ? __('pages.how_it_works.deposit_text', ['amount' => \App\View\Components\Price::format($terms->deposit_grosze)]) : null,
    ]);
@endphp
<x-layout :title="$page->seo_title ?: __('pages.how_it_works.seo_title')" :description="$page->seo_description ?: __('pages.how_it_works.description')">
    <div class="wrap pb-(--space-section) wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="jak-h1">
            <x-page-header id="jak-h1" :title="__('pages.how_it_works.title')" :breadcrumb="__('pages.how_it_works.breadcrumb')">{{ $variables->text($page->text('intro')) }}</x-page-header>
        </section>

        @if ($steps)
            <x-page-section id="kroki-h2" :title="__('pages.how_it_works.steps')">
                <x-steps :steps="$steps" class="mt-(--space-content)" />
            </x-page-section>
        @endif

        @if ($after)
            <x-page-section id="po-powrocie-h2" :title="__('pages.how_it_works.after')">
                <dl class="mt-6 grid gap-x-10 gap-y-6 lg:grid-cols-2">
                    @foreach ($after as ['title' => $title, 'text' => $text])
                        <x-info-box :title="$title"><dd class="mt-1 text-ink-muted">{{ $text }}</dd></x-info-box>
                    @endforeach
                </dl>
            </x-page-section>
        @endif

        @if ($included || $packing->isNotEmpty())
            <div class="grid gap-x-16 md:grid-cols-2">
                @if ($included)
                    <x-page-section id="w-kamperze-h2" :title="__('pages.how_it_works.included')" class="min-w-0">
                        <x-check-list :items="$included" class="mt-6" />
                    </x-page-section>
                @endif
                @if ($packing->isNotEmpty())
                    <x-page-section id="spakuj-h2" :title="__('pages.how_it_works.packing')" class="min-w-0">
                        <x-check-list :items="$packing" class="mt-6" />
                    </x-page-section>
                @endif
            </div>
        @endif

        @if ($requirements)
            <x-page-section id="wymagania-h2" :title="__('pages.how_it_works.requirements')">
                <dl class="mt-6 grid gap-x-10 border-b border-line-strong sm:grid-cols-3">
                    @foreach ($requirements as $label => $text)
                        <div class="list-row min-w-0">
                            <dt class="font-semibold">{{ __("pages.how_it_works.{$label}") }}</dt>
                            <dd class="mt-1 text-ink-muted">{{ $text }}</dd>
                        </div>
                    @endforeach
                </dl>
            </x-page-section>
        @endif

        <x-inquiry-cta>
            <x-call-us :phone="$company->phone" />
        </x-inquiry-cta>
    </div>
</x-layout>
