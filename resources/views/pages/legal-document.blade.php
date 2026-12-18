{{-- Dokument prawny (s14): jeden szablon dla wszystkich. W podglądzie w panelu projekt ma pasek. --}}
@php
    // Odstępy i listy w treści z Markdowna. Numer, od którego zaczyna się lista, zostaje z dokumentu.
    $prose = '[&>*]:mt-4 [&_h3]:font-semibold [&_h4]:font-semibold [&_li]:mt-2 [&_li]:pl-1 [&_a]:underline [&_a]:decoration-action [&_a]:underline-offset-4 [&_table]:w-full [&_:is(th,td)]:border-t [&_:is(th,td)]:border-line-strong [&_:is(th,td)]:py-2 [&_:is(th,td)]:pr-4 [&_:is(th,td)]:text-left [&_:is(th,td)]:align-top';
@endphp
<x-layout :title="$document->title" :description="__('legal.descriptions.'.$document->key->value)" :noindex="$isPreview">
    <div class="wrap pb-(--space-section) wrap-anywhere">
        @unless ($document->isApproved())
            <div class="msg msg-warning mt-(--space-section)" role="note">
                <x-status-icon type="warning" />
                <div class="min-w-0">
                    <p class="font-semibold">{{ __('legal.draft.title') }}</p>
                    <p class="mt-1 text-small">{{ __('legal.draft.text') }}</p>
                </div>
            </div>
        @endunless

        <section class="pt-(--space-section)" aria-labelledby="dokument-h1">
            <x-page-header id="dokument-h1" :title="$document->title" :breadcrumb="$document->key->getLabel()" />
            @if ($document->effective_from)
                <p class="mt-4 text-small text-ink-muted">{{ __('legal.effective_from', ['date' => $document->effective_from->translatedFormat('j F Y')]) }}</p>
            @endif

            @if ($text->intro)
                <x-rich-text :html="$text->intro" class="mt-2 {{ $prose }}" />
            @endif
            @if ($hasAgreement)
                <p id="wzor-umowy" tabindex="-1" class="mt-4 scroll-mt-4"><a href="{{ route('legal.rental-agreement') }}" class="tlink">{{ __('legal.agreement') }} <x-arrow /></a></p>
            @endif

            @if ($text->sections)
                <x-contents id="spis-h2" :title="__('legal.contents')" :items="$text->sections" />
            @endif
        </section>

        @foreach ($text->sections as $section)
            <x-page-section :id="$section['anchor'].'-h2'" :anchor="$section['anchor']" :title="$section['number'] ? $section['number'].'. '.$section['title'] : $section['title']">
                <x-rich-text :html="$section['html']" :class="$prose" />
            </x-page-section>
        @endforeach
    </div>
</x-layout>
