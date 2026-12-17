{{-- Jak to działa (s08). Kroki, w których brakuje wszystkich wartości z panelu, się nie pokazują. --}}
@php
    $steps = collect($page->items('steps'))->mapWithKeys(fn (array $step): array => [$step['title'] => $variables->text($step['text'])])->filter->isNotEmpty();
    $packing = collect($page->items('packing'))->map($variables->text(...))->filter->isNotEmpty();
    $requirements = array_filter([
        'driver_age' => $terms->min_driver_age ? __('pages.how_it_works.driver_age_text', ['years' => trans_choice('units.years', $terms->min_driver_age)]) : null,
        'licence' => $terms->min_license_years ? __('pages.how_it_works.licence_text', ['years' => trans_choice('units.from_years', $terms->min_license_years)]) : null,
        'deposit' => $terms->deposit_grosze ? __('pages.how_it_works.deposit_text', ['amount' => \App\View\Components\Price::format($terms->deposit_grosze)]) : null,
    ]);
@endphp
<x-layout :title="$page->seo_title ?? __('pages.how_it_works.seo_title')" :description="$page->seo_description ?? __('pages.how_it_works.description')">
    <div class="wrap pb-(--space-section) wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="jak-h1">
            <x-page-header id="jak-h1" :title="__('pages.how_it_works.title')" :breadcrumb="__('pages.how_it_works.breadcrumb')">{{ $variables->text($page->text('intro')) }}</x-page-header>
        </section>

        @if ($steps->isNotEmpty())
            <x-page-section id="kroki-h2" :title="__('pages.how_it_works.steps')">
                <x-steps :steps="$steps" class="mt-(--space-content) max-w-4xl" />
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
                        <div class="min-w-0 border-t border-line-strong py-3 lg:py-5">
                            <dt class="font-semibold">{{ __("pages.how_it_works.{$label}") }}</dt>
                            <dd class="mt-1 text-ink-muted">{{ $text }}</dd>
                        </div>
                    @endforeach
                </dl>
            </x-page-section>
        @endif

        <div class="mt-8 flex flex-wrap items-center gap-x-8 gap-y-4">
            <a href="{{ route('inquiries.create') }}" class="btn max-sm:w-full">{{ __('navigation.links.inquiry') }}</a>
            <x-call-us :phone="$company->phone" />
        </div>
    </div>
</x-layout>
