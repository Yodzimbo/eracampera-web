{{-- O nas (s11). „Kto za tym stoi” czeka na tekst i prawdziwe zdjęcie (s11-2). --}}
@php
    $who = $variables->html($page->text('who_text'));
    $team = $variables->html($page->text('team_text'));
    $values = collect($page->items('values'))->mapWithKeys(fn (array $value): array => [$value['title'] => $variables->text($value['text'])])->filter->isNotEmpty();
@endphp
<x-layout :title="$page->seo_title ?? __('pages.about.seo_title')" :description="$page->seo_description ?? __('pages.about.description')">
    <div class="wrap pb-(--space-section) wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="o-nas-h1">
            <x-page-header id="o-nas-h1" :title="__('pages.about.title')" :breadcrumb="__('pages.about.breadcrumb')">{{ $variables->text($page->text('intro')) }}</x-page-header>
        </section>

        @if ($who)
            <x-photo-text id="kim-jestesmy-h2" :title="__('pages.about.who')" :photo="$page->photo('who_photo')">
                <x-rich-text :html="$who" class="mt-4 grid gap-y-4" />
            </x-photo-text>
        @endif

        @if ($team && $page->photo('team_photo'))
            <x-photo-text id="kto-za-tym-stoi-h2" :title="__('pages.about.team')" :photo="$page->photo('team_photo')" photo-right>
                <x-rich-text :html="$team" class="mt-4 grid gap-y-4" />
            </x-photo-text>
        @endif

        @if ($values->isNotEmpty())
            <x-page-section id="jak-pracujemy-h2" :title="__('pages.about.values')">
                <dl class="mt-6 grid gap-x-10 gap-y-6 lg:grid-cols-3">
                    @foreach ($values as $title => $text)
                        <x-info-box :title="$title"><dd class="mt-1 text-ink-muted">{{ $text }}</dd></x-info-box>
                    @endforeach
                </dl>
            </x-page-section>
        @endif

        <div class="mt-8 flex flex-wrap items-center gap-x-8 gap-y-4">
            <a href="{{ route('inquiries.create') }}" class="btn max-sm:w-full">{{ __('navigation.links.inquiry') }}</a>
            <a href="{{ route('campers.index') }}" class="tlink">{{ __('pages.about.campers') }} <x-arrow /></a>
        </div>
    </div>
</x-layout>
