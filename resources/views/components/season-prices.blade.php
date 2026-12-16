@props(['seasons'])
<dl {{ $attributes->class('grid gap-x-10 sm:grid-cols-3') }}>
    @foreach ($seasons as $season)
        <div class="min-w-0 border-t border-line-strong py-4 lg:py-6">
            <dt class="text-small text-ink-muted">{{ $season->name }}</dt>
            <dd class="mt-1 font-display text-h2 font-light leading-none tracking-display">{{ __('pricing.from') }} <x-price :grosze="$season->price_per_day_grosze" /></dd>
            <dd class="mt-2 text-small text-ink-muted">{{ __('pricing.per_day') }}</dd>
            @if ($season->periods)
                <dd class="mt-4 border-t border-line pt-3"><span class="block text-small text-ink-muted">{{ __('pricing.dates') }}</span>{{ $season->dates() }}</dd>
            @endif
            <dd class="mt-3"><span class="block text-small text-ink-muted">{{ __('pricing.minimum') }}</span>{{ trans_choice('units.days', $season->min_days) }}</dd>
        </div>
    @endforeach
</dl>
