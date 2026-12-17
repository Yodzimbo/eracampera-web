{{--
    Zdjęcie na całą szerokość swojego miejsca, z podpisem „zdjęcie poglądowe” w rogu. Kadr podaje `image`.
    `hero` to zdjęcie główne: wczytuje się od razu, lekko się przybliża, a przy przewijaniu zostaje w tyle (parallax.js).
--}}
@props(['photo', 'illustrative' => false, 'image' => '', 'creditLeft' => false, 'hero' => false])
<figure {{ $attributes->class('relative overflow-hidden') }}>
    @if ($hero)
        <div class="h-full will-change-transform" data-parallax><x-photo :photo="$photo" fetchpriority="high" :class="'hero-photo size-full object-cover '.$image" /></div>
    @else
        <x-photo :photo="$photo" loading="lazy" :class="'w-full object-cover '.$image" />
    @endif
    @if ($illustrative)
        <figcaption @class(['credit bottom-0', $creditLeft ? 'left-0' : 'right-0'])>{{ __('campers.photo_credit') }}</figcaption>
    @endif
</figure>
