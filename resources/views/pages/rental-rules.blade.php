{{-- Zasady najmu (s18). Kwoty i tabele są te same co w cenniku; teksty są w lang/pl/rental_rules.php. --}}
<x-layout :title="__('rental_rules.seo_title')" :description="__('rental_rules.description')">
    <div class="wrap pb-(--space-section) wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="zasady-h1">
            <x-page-header id="zasady-h1" :title="__('rental_rules.title')" :breadcrumb="__('rental_rules.breadcrumb')">{{ $documents ? __('rental_rules.intro_with_document') : __('rental_rules.intro') }}</x-page-header>
            <x-contents id="spis-h2" :title="__('rental_rules.index')" :items="array_map(fn (array $section, int $index): array => ['anchor' => $section['anchor'], 'number' => $index + 1, 'title' => $section['title']], $sections, array_keys($sections))" />
        </section>

        @foreach ($sections as $section)
            <x-page-section :id="$section['anchor'].'-h2'" :anchor="$section['anchor']" :title="$section['title']">
                @if ($section['lead'])
                    <p class="mt-4">{{ $section['lead'] }}</p>
                @endif
                @if ($section['anchor'] === 'sezony' && $pricing->seasons->isNotEmpty())
                    <x-season-prices :seasons="$pricing->seasons" class="mt-6" />
                @elseif ($section['anchor'] === 'platnosci' && $pricing->payments())
                    <x-schedule :rows="$pricing->payments()" class="mt-6" />
                    @if ($pricing->latePayment())
                        <p class="mt-4">{{ $pricing->latePayment() }}</p>
                    @endif
                @elseif ($section['anchor'] === 'rezygnacja' && $pricing->cancellation())
                    <x-schedule :rows="$pricing->cancellation()" class="mt-6" />
                @elseif ($section['anchor'] === 'oplaty')
                    <x-amounts :rows="$pricing->extraCharges()" class="mt-6" />
                @endif
                @foreach ($section['groups'] as $group)
                    @if ($group['title'])
                        <h3 class="mt-6 font-semibold">{{ $group['title'] }}</h3>
                    @endif
                    <ul class="mt-3 grid list-disc gap-y-1.5 pl-5">
                        @foreach ($group['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endforeach
            </x-page-section>
        @endforeach

        @if ($documents)
            <x-page-section id="dokumenty-h2" :title="__('rental_rules.documents')">
                <p class="mt-2 flex flex-wrap gap-x-7">
                    @foreach ($documents as $label => $url)
                        <a href="{{ $url }}" class="tlink">{{ $label }} <x-arrow /></a>
                    @endforeach
                </p>
            </x-page-section>
        @endif

        <x-inquiry-cta>
            <a href="{{ route('faq') }}" class="tlink">{{ __('navigation.links.faq') }} <x-arrow /></a>
        </x-inquiry-cta>
    </div>
</x-layout>
