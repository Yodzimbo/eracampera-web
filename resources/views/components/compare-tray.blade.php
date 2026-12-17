{{--
    Pasek porównania na dole okna (s06-4). Ma stać na końcu <main>: „sticky” zatrzymuje go nad stopką,
    więc nie zasłania końca strony i nie wymaga liczenia wysokości.
--}}
@props(['campers'])
@php($max = \App\View\CamperComparison::MAX_CAMPERS)
<div class="sticky bottom-0 z-30" role="region" aria-label="{{ __('compare.tray.label') }}" aria-live="polite" data-compare="{{ $campers->pluck('model_name', 'slug')->toJson() }}" data-max="{{ $max }}">
    <div class="border-t border-line bg-surface" data-compare-tray hidden>
        <div class="wrap flex flex-wrap items-center justify-between gap-x-6 gap-y-2 py-3">
            <p class="min-w-0 wrap-anywhere"><span class="font-semibold">{{ __('compare.tray.chosen') }}</span> <span data-compare-names></span> <button type="button" class="ml-1 inline-flex min-h-11 items-center text-small text-ink-muted underline decoration-line-strong underline-offset-4 hover:text-ink" data-compare-clear>{{ __('compare.tray.clear') }}</button></p>
            <p class="text-small text-ink-muted" data-compare-one hidden>{{ __('compare.tray.one') }}</p>
            <p class="text-small text-ink-muted" data-compare-full hidden>{{ __('compare.full', ['max' => $max]) }}</p>
            <a href="{{ route('campers.compare') }}" class="btn btn-dark max-sm:w-full" data-compare-link hidden><span>{{ __('compare.tray.link') }} (<span data-compare-count></span>)</span> <x-arrow /></a>
        </div>
    </div>
</div>
