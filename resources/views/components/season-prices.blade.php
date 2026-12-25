{{-- Jeden sezon w wierszu. Na telefonie nazwa i cena stoją obok siebie, a terminy i minimum pod nimi. --}}
@props(['seasons'])
<dl {{ $attributes->class('border-b border-line-strong') }}>
    @foreach ($seasons as $season)
        <div class="grid grid-cols-[minmax(0,1fr)_auto] items-baseline gap-x-6 gap-y-3 border-t border-line-strong py-4 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)_minmax(0,2.4fr)_minmax(0,1.2fr)] lg:gap-x-10 lg:py-6">
            <dt class="min-w-0 font-semibold">{{ $season->name }}</dt>
            <dd class="min-w-0 text-right lg:text-left"><span class="font-display text-h2 font-light leading-none tracking-display"><x-price :grosze="$season->price_per_day_grosze" /></span> <span class="block text-small text-ink-muted">{{ __('pricing.per_day') }}</span></dd>
            @if ($season->periods)
                <dd class="col-span-2 min-w-0 lg:col-span-1"><span class="block text-small text-ink-muted">{{ __('pricing.dates') }}</span> {{ $season->dates() }}</dd>
            @endif
            <dd class="col-span-2 min-w-0 lg:col-span-1 lg:col-start-4"><span class="block text-small text-ink-muted">{{ __('pricing.minimum') }}</span> {{ $season->minimum() }}</dd>
        </div>
    @endforeach
</dl>
