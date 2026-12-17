{{-- Zdjęcie na całą szerokość swojego miejsca, z podpisem „zdjęcie poglądowe” w rogu. Kadr podaje `image`. --}}
@props(['photo', 'illustrative' => false, 'image' => '', 'creditLeft' => false, 'eager' => false])
<figure {{ $attributes->class('relative overflow-hidden') }}>
    <x-photo :photo="$photo" :loading="$eager ? null : 'lazy'" :fetchpriority="$eager ? 'high' : null" :class="'w-full object-cover '.$image" />
    @if ($illustrative)
        <figcaption @class(['credit bottom-0', $creditLeft ? 'left-0' : 'right-0'])>{{ __('campers.photo_credit') }}</figcaption>
    @endif
</figure>
