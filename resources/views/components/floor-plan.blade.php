{{-- Rzut wnętrza, który otwiera podgląd (D77). Strona musi mieć też <x-floor-plan-dialog />. --}}
@props(['camper'])
<button type="button" data-floor-plan="{{ __('campers.floor_plan.title', ['name' => $camper->name]) }}" {{ $attributes->class('group block w-full cursor-zoom-in rounded-lg text-left') }}>
    <span class="flex aspect-[19/10] items-center justify-center rounded-lg border border-line bg-surface-raised p-4 lg:p-6"><x-photo :photo="$camper->floor_plan" class="max-h-full w-full max-w-[475px] object-contain mix-blend-multiply" /></span>
    <span class="mt-2 flex items-center justify-between gap-3 text-small text-ink-muted">
        <span aria-hidden="true">{{ __('campers.floor_plan.caption', ['name' => $camper->name]) }}</span>
        <span class="inline-flex shrink-0 items-center gap-1.5 font-semibold text-ink decoration-action decoration-2 underline-offset-4 group-hover:underline"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 20 20M10.5 7.5v6M7.5 10.5h6"/></svg>{{ __('campers.floor_plan.zoom') }}</span>
    </span>
</button>
