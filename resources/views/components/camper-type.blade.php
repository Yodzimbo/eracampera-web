{{-- Typ zabudowy w „Dopasuj kampera”. Liczba osób, rzut i link biorą się z kamperów tego typu (D78). --}}
@props(['type', 'campers'])
@php
    $text = "campers.types.{$type->value}";
    $withPlan = $campers->firstWhere('floor_plan', '!=', null);
    $camperUrl = \App\View\Navigation::urlTo('campers.show', $campers->first()->slug);
@endphp
<div {{ $attributes->class('min-w-0') }}>
    @if ($withPlan)
        <x-floor-plan :camper="$withPlan" class="mb-6" />
    @endif
    <h2 class="text-body font-semibold">{{ Str::ucfirst($type->getLabel()) }}</h2>
    <p class="mt-1 text-small text-ink-muted">{{ __("{$text}.audience") }} · {{ trans_choice('units.up_to_people', $campers->max('seats')) }}</p>
    <p class="mt-2"><strong class="font-semibold">{{ __("{$text}.lead") }}</strong> {{ __("{$text}.text") }}</p>
    @if ($campers->count() > 1)
        <a href="{{ route('campers.index', ['typ' => $type->urlKey()]) }}" class="tlink mt-2">{{ __('campers.see_type', ['type' => __("{$text}.plural"), 'count' => $campers->count()]) }}</a>
    @elseif ($camperUrl)
        <a href="{{ $camperUrl }}" class="tlink mt-2">{{ __('campers.see', ['name' => $campers->first()->model_name]) }} <x-arrow /></a>
    @endif
</div>
