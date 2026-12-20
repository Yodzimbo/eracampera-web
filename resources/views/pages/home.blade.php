{{-- Strona główna (s01). Kolejność sekcji jest stała, a sekcja bez zdjęcia pokazuje sam tekst. --}}
@php
    $illustrative = $page->isOn('photos_are_illustrative');
    $hero = $page->photo('hero_photo');
    $stepsPhoto = $page->photo('steps_photo');
    $firstPhoto = $page->photo('first_photo');
    $finalPhoto = $page->photo('final_photo');
    $included = $variables->html($page->text('pricing_included'));
    $steps = $variables->boxes($page->items('steps'));
    $firstItems = $page->items('first_items');
    $card = 'rounded-lg border border-line bg-surface-raised p-(--space-panel)';
    $title = 'text-h2 font-normal tracking-display';
@endphp
<x-layout :title="$page->seo_title ?: __('home.title')" :description="$page->seo_description ?: __('home.description')">
    {{-- Odstęp nad stopką ma cała treść, bo ostatnia sekcja zależy od panelu (Instagram). --}}
    <div class="wrap-anywhere pb-(--space-section)">
        <section class="relative" aria-label="{{ __('home.brand') }} {{ $page->text('tagline') }}">
            @if ($hero)
                <x-photo-figure :photo="$hero" :illustrative="$illustrative" hero class="h-[min(76svh,46rem)] min-h-[28rem] lg:h-[calc(100svh-var(--header-h))] lg:min-h-[40rem]" image="object-[34%_50%] lg:object-[40%_50%]" />
            @endif
            {{-- Tytuł na niebie: jedyny wyjątek od zasady, że tekst nie leży na zdjęciu. --}}
            <div @class(['absolute inset-x-0 top-0' => $hero])>
                <p @class(['wrap pt-8 lg:pt-14', 'hero-title' => $hero])><span class="block text-display font-light tracking-display">{{ __('home.brand') }}</span> <span class="mt-1 block max-w-[16ch] text-tagline font-light tracking-display sm:max-w-none lg:mt-3">{{ $page->text('tagline') }}</span></p>
            </div>
        </section>

        <section class="pt-(--space-section)" aria-labelledby="wstep-h1">
            <div class="wrap">
                <div class="text-center">
                    <h1 id="wstep-h1" class="kicker">{{ __('home.title') }}</h1>
                    <p class="mt-3 {{ $title }} text-balance lg:mt-4">{{ $page->text('intro_title') }}</p>
                    <x-optional-text :text="$variables->text($page->text('intro_text'))" class="mt-4" />
                </div>
                <div class="{{ $card }} mt-(--space-content)">
                    <h2 class="text-body font-semibold leading-snug">{{ __('home.inquiry.title') }}</h2>
                    <x-optional-text :text="$variables->text($page->text('inquiry_text'))" class="mt-1" />
                    <div class="mt-5"><livewire:quick-inquiry place="wstep" row /></div>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-x-6 gap-y-1">
                        <p class="text-small text-ink-muted">{{ __('home.inquiry.not_booking') }} {{ $responseTime ? __('home.inquiry.response', ['time' => $responseTime]) : '' }}</p>
                        @if ($campers->isNotEmpty())
                            <a href="#kampery" class="tlink text-small">{{ __('home.inquiry.campers') }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        @if ($campers->isNotEmpty())
            <div class="wrap">
                <x-page-section id="flota-h2" anchor="kampery" :title="__('campers.fleet.title')">
                    <p class="mt-4 text-ink-muted">{{ __('campers.fleet.text') }}</p>
                    <x-camper-fleet :campers="$campers" :price-from="$priceFrom" />
                </x-page-section>
            </div>
        @endif

        <div class="wrap">
            <x-page-section id="ceny-h2" :title="__('home.pricing')">
                <x-optional-text :text="$variables->text($page->text('pricing_text'))" class="mt-4" />
                @if ($seasons->isEmpty())
                    <p class="mt-(--space-content)">{{ __('pricing.empty') }}</p>
                @else
                    <x-season-prices :seasons="$seasons" class="mt-(--space-content)" />
                    <div class="mt-6 border-t border-line-strong pt-6 lg:mt-8">
                        @if ($included)
                            <x-rich-text :html="$included" class="mb-6 lg:mb-8" />
                        @endif
                        <a href="{{ route('pricing') }}" class="btn btn-dark btn-lg max-sm:w-full">{{ __('pricing.link') }} <x-arrow size="20" stroke="1.75" /></a>
                    </div>
                @endif
            </x-page-section>
        </div>

        @if ($steps)
            <section @class(['pt-(--space-section)', 'grid lg:grid-cols-2' => $stepsPhoto]) aria-labelledby="kroki-h2">
                @if ($stepsPhoto)
                    <x-photo-figure :photo="$stepsPhoto" :illustrative="$illustrative" credit-left class="lg:sticky lg:top-(--header-h) lg:h-[calc(100svh-var(--header-h))] lg:self-start" image="aspect-video object-[30%_60%] lg:aspect-auto lg:h-full lg:object-[40%_50%]" />
                @endif
                <div @class(['wrap', 'pt-10 lg:max-w-[40rem] lg:px-16 lg:pt-32' => $stepsPhoto])>
                    <h2 id="kroki-h2" class="{{ $title }}">{{ $page->text('steps_title') }}</h2>
                    <x-steps :steps="$steps" class="mt-8 lg:mt-12" />
                </div>
            </section>
        @endif

        <section @class(['pt-(--space-section)', 'grid lg:grid-cols-2 lg:items-center' => $firstPhoto]) aria-labelledby="pierwszy-h2">
            @if ($firstPhoto)
                <x-photo-figure :photo="$firstPhoto" :illustrative="$illustrative" class="lg:order-2 lg:h-[min(46rem,calc(100svh-var(--header-h)))]" image="aspect-video object-[50%_70%] lg:aspect-auto lg:h-full" />
            @endif
            <div @class(['wrap', 'pt-10 lg:max-w-[40rem] lg:px-16 lg:py-24' => $firstPhoto])>
                <p class="kicker">{{ __('home.first_time.kicker') }}</p>
                <h2 id="pierwszy-h2" class="mt-3 {{ $title }}">{{ $page->text('first_title') }}</h2>
                <x-optional-text :text="$variables->text($page->text('first_text'))" class="mt-4" />
                @if ($firstItems)
                    <p class="mt-3 text-ink-muted">{{ __('home.first_time.items') }}</p>
                    <ul class="dot-list flex flex-wrap gap-x-2 text-ink-muted">
                        @foreach ($firstItems as $item)
                            <li class="min-w-0">{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif
                <p class="mt-5 font-semibold">{{ __('home.first_time.handbook') }}</p>
                <a href="{{ route('handbook.index') }}" class="tlink mt-1">{{ __('home.first_time.link') }} <x-arrow /></a>
            </div>
        </section>

        <section class="pt-(--space-section)" aria-labelledby="final-h2">
            @if ($finalPhoto)
                <x-photo-figure :photo="$finalPhoto" :illustrative="$illustrative" image="aspect-[1088/1445] sm:aspect-[4/3] sm:object-[50%_52%] lg:aspect-video lg:object-[50%_46%]" />
            @endif
            <div @class(['wrap grid gap-x-16 gap-y-10 lg:grid-cols-12 lg:items-stretch', 'pt-(--space-section)' => $finalPhoto])>
                <div class="flex min-w-0 flex-col justify-center text-center lg:col-span-7">
                    @if ($page->text('final_kicker'))
                        <p class="kicker">{{ $page->text('final_kicker') }}</p>
                    @endif
                    <h2 id="final-h2" class="mx-auto mt-3 max-w-[14ch] {{ $title }}">{{ $page->text('final_title') }}</h2>
                </div>
                <div class="{{ $card }} min-w-0 lg:col-span-5">
                    <h3 class="text-body font-semibold leading-snug">{{ __('home.inquiry.title') }}</h3>
                    <x-optional-text :text="$variables->text($page->text('final_text'))" class="mt-1" />
                    <div class="mt-5"><livewire:quick-inquiry place="final" /></div>
                    <p class="mt-3 text-small text-ink-muted">{{ __('home.inquiry.not_booking') }}</p>
                </div>
            </div>
        </section>

        @if ($instagramUrl && $page->text('instagram_title'))
            {{-- Sam link do profilu, bez zdjęć i skryptów z Instagrama (s01-10). --}}
            <div class="wrap">
                <x-page-section id="instagram-h2" :title="$page->text('instagram_title')">
                    <x-optional-text :text="$variables->text($page->text('instagram_text'))" class="mt-4" />
                    <a href="{{ $instagramUrl }}" class="tlink mt-3">{{ $instagramProfile ? __('home.instagram.profile', ['name' => $instagramProfile]) : __('home.instagram.link') }} <x-arrow /></a>
                </x-page-section>
            </div>
        @endif
    </div>
</x-layout>
