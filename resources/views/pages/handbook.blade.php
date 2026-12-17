{{-- Księga Pokładowa (s13). Klient czyta ją w trasie na telefonie; numery rozdziałów wynikają z kolejności w panelu. --}}
@use('App\Enums\HandbookBlockType')
<x-layout :title="__('handbook.seo_title')" :description="__('handbook.description')">
    <div class="wrap pb-(--space-section) wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="ksiega-h1">
            <x-page-header id="ksiega-h1" :title="__('handbook.title')" :breadcrumb="__('handbook.breadcrumb')">{{ $chapters->isEmpty() ? __('handbook.empty') : __('handbook.intro') }}</x-page-header>

            @if ($chapters->isNotEmpty())
                <div class="hint mt-6 max-w-4xl">
                    <x-status-icon type="info" />
                    <p class="min-w-0"><strong class="font-semibold">{{ __('handbook.install.title') }}</strong> {{ __('handbook.install.text') }}</p>
                </div>

                <nav class="mt-(--space-content)" aria-labelledby="rozdzialy-h2">
                    <h2 id="rozdzialy-h2" class="text-body font-semibold">{{ __('handbook.index') }}</h2>
                    <ol class="mt-3 grid gap-x-10 border-b border-line sm:grid-cols-2">
                        @foreach ($chapters as $chapter)
                            <li class="min-w-0 border-t border-line">
                                <a href="#{{ $chapter['anchor'] }}" class="flex min-h-11 items-baseline gap-3 py-2">
                                    <span class="w-8 shrink-0 text-small text-ink-muted">{{ $loop->iteration }}</span>
                                    <span class="min-w-0 font-semibold underline decoration-line-strong underline-offset-4 hover:decoration-action">{{ $chapter['short_title'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @endif
        </section>

        @foreach ($chapters as $chapter)
            <x-page-section :id="'rozdzial-'.$chapter['anchor'].'-h2'" :anchor="$chapter['anchor']" :kicker="__('handbook.chapter', ['number' => $loop->iteration])" :title="$chapter['title']">
                <div class="mt-4 grid max-w-4xl gap-y-4">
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
            <p class="max-w-4xl">{{ __('handbook.question') }}</p>
            <p class="mt-8"><a href="{{ route('inquiries.create') }}" class="btn max-sm:w-full">{{ __('navigation.links.inquiry') }}</a></p>
        </div>
    </div>
</x-layout>
