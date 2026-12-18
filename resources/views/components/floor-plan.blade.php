{{-- Rzut wnętrza, który otwiera podgląd (D77). `stretch`: na komputerze ma wysokość sąsiedniej kolumny (D47). `compact`: mały rzut bez podpisu, do tabeli porównania. Strona musi mieć też <x-floor-plan-dialog />. --}}
@props(['camper', 'stretch' => false, 'compact' => false])
<button type="button" data-floor-plan="{{ __('campers.floor_plan.title', ['name' => $camper->name]) }}" {{ $attributes->class(['group block w-full cursor-zoom-in rounded-lg text-left', 'lg:flex lg:h-full lg:flex-col' => $stretch]) }}>
    <span @class(['flex aspect-[19/10] items-center justify-center rounded-lg border border-line bg-surface-raised', $compact ? 'p-2 lg:p-3' : 'p-4 lg:p-6', 'lg:aspect-auto lg:min-h-0 lg:flex-1' => $stretch])><x-photo :photo="$camper->floor_plan" class="max-h-full w-full max-w-[29.6875rem] text-red-500 object-contain mix-blend-multiply" /></span>
    <span class="mt-2 flex items-center justify-between gap-3 text-small text-ink-muted">
        @unless ($compact)
            <span aria-hidden="true">{{ __('campers.floor_plan.caption', ['name' => $camper->name]) }}</span>
        @endunless
        <span class="inline-flex shrink-0 items-center gap-1.5 font-semibold text-ink decoration-action decoration-2 underline-offset-4 group-hover:underline"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 20 20M10.5 7.5v6M7.5 10.5h6"/></svg>{{ __('campers.floor_plan.zoom') }}</span>
    </span>
</button>
