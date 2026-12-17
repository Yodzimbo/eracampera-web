{{-- Księga Pokładowa (s13). Klient czyta ją w trasie na telefonie; numery rozdziałów wynikają z kolejności w panelu. --}}
@use('App\Enums\HandbookBlockType')
<x-layout :title="__('handbook.seo_title')" :description="__('handbook.description')">
    <div class="wrap pb-(--space-section) wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="ksiega-h1">
            <x-page-header id="ksiega-h1" :title="__('handbook.title')" :breadcrumb="__('handbook.breadcrumb')">{{ $chapters->isEmpty() ? __('handbook.empty') : __('handbook.intro') }}</x-page-header>

            @if ($chapters->isNotEmpty())
                <div class="hint mt-6">
                    <x-status-icon type="info" />
                    <p class="min-w-0"><strong class="font-semibold">{{ __('handbook.install.title') }}</strong> {{ __('handbook.install.text') }}</p>
                </div>

                <x-contents id="rozdzialy-h2" :title="__('handbook.index')" :items="$chapters->map(fn (array $chapter, int $index): array => ['anchor' => $chapter['anchor'], 'number' => $index + 1, 'title' => $chapter['short_title']])" />
            @endif
        </section>

        @foreach ($chapters as $chapter)
            <x-page-section :id="'rozdzial-'.$chapter['anchor'].'-h2'" :anchor="$chapter['anchor']" :kicker="__('handbook.chapter', ['number' => $loop->iteration])" :title="$chapter['title']">
                <div class="mt-4 grid gap-y-4">
                    @foreach ($chapter['blocks'] as $block)
                        @if ($block['type'] === HandbookBlockType::Warning)
                            <div class="msg msg-warning">
                                <x-status-icon type="warning" />
                                <p class="min-w-0"><span class="sr-only">{{ __('handbook.warning') }}</span> <strong class="font-semibold">{{ $block['title'] }}</strong> {{ $block['text'] }}</p>
                            </div>
                        @elseif ($block['type'] === HandbookBlockType::EmergencyPhone && $company->emergency_phone)
                            <div>
                                <p class="font-semibold">{{ $block['title'] }}</p>
                                <x-phone-link :phone="$company->emergency_phone" icon class="btn btn-dark btn-lg mt-2 max-sm:w-full" />
                                @if ($company->emergency_phone_is_24h)
                                    <p class="mt-2 text-small text-ink-muted">{{ __('handbook.around_the_clock') }}</p>
                                @endif
                                @if ($block['text']->isNotEmpty())
                                    <p class="mt-2">{{ $block['text'] }}</p>
                                @endif
                            </div>
                        @elseif ($block['type'] === HandbookBlockType::EmergencyPhone)
                            <p>{{ $block['text'] }}</p>
                        @else
                            <p><strong class="font-semibold">{{ $block['title'] }}</strong> {{ $block['text'] }}</p>
                        @endif
                    @endforeach
                    @if ($chapter['checklist'])
                        <x-check-list :items="$chapter['checklist']" />
                    @endif
                </div>
            </x-page-section>
        @endforeach

        <div class="pt-(--space-section)">
            <p>{{ __('handbook.question') }}</p>
            <p class="mt-8"><a href="{{ route('inquiries.create') }}" class="btn max-sm:w-full">{{ __('navigation.links.inquiry') }}</a></p>
        </div>
    </div>
</x-layout>
