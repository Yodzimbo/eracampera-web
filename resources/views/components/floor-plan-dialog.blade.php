{{-- Podgląd rzutu: telefon cały ekran, komputer duża ramka. Obraz i tytuł wstawia resources/js/floor-plan.js. --}}
@php($button = 'inline-flex size-11 shrink-0 items-center justify-center rounded-sm border border-line-strong disabled:opacity-40')
<dialog class="m-0 h-dvh max-h-none w-full max-w-none border-0 bg-surface p-0 text-ink backdrop:bg-ink/60 lg:m-auto lg:h-[min(90vh,52rem)] lg:w-[min(92vw,90rem)] lg:rounded-lg lg:border lg:border-line" aria-labelledby="rzut-h2" data-floor-plan-dialog>
    <div class="flex h-full flex-col">
        <div class="flex items-center gap-2 border-b border-line px-4 py-2 lg:px-6">
            <div class="min-w-0 flex-1">
                <h2 id="rzut-h2" class="text-body font-semibold leading-snug" data-title></h2>
                <p class="text-small text-ink-muted">{{ __('campers.floor_plan.front') }}</p>
            </div>
            <button type="button" class="{{ $button }}" aria-label="{{ __('campers.floor_plan.zoom_out') }}" data-zoom-out><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M6 12h12"/></svg></button>
            <button type="button" class="{{ $button }}" aria-label="{{ __('campers.floor_plan.zoom') }}" data-zoom-in><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M12 6v12M6 12h12"/></svg></button>
            <button type="button" class="{{ $button }} ml-2" aria-label="{{ __('campers.floor_plan.close') }}" data-close><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="min-h-0 flex-1 overflow-auto overscroll-contain bg-surface-raised -outline-offset-2" tabindex="0" role="group" aria-label="{{ __('campers.floor_plan.area') }}" data-area>
            <div class="flex min-h-full w-max min-w-full p-4"><img alt="" class="m-auto block max-w-none mix-blend-multiply" data-image></div>
        </div>
        <p class="px-4 py-2 text-small text-ink-muted lg:px-6">{{ __('campers.floor_plan.hint') }}</p>
    </div>
</dialog>
