{{-- „Dodaj do porównania” (D79). Wybór pamięta compare.js, dlatego bez skryptu pola nie ma. --}}
@props(['camper'])
<label {{ $attributes->class('inline-flex min-h-11 cursor-pointer items-center gap-2.5 text-small font-medium noscript:hidden') }}>
    <input type="checkbox" class="check shrink-0" value="{{ $camper->slug }}" autocomplete="off" data-compare-toggle>
    <span>{{ __('compare.toggle') }}<span class="sr-only">: {{ $camper->model_name }}</span></span>
</label>
