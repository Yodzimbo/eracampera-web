<x-layout :title="__('inquiry.sent.title')" noindex>
    <section class="pt-(--space-section) pb-(--space-section)" aria-labelledby="wyslano-h1">
        <div class="wrap grid gap-x-16 gap-y-10 lg:grid-cols-12">
            <div class="min-w-0 lg:col-span-7">
                <x-status-icon type="success" size="40" />
                <h1 id="wyslano-h1" class="mt-3 text-h2 font-normal tracking-display">{{ __('inquiry.sent.title') }}</h1>
                <h2 class="mt-8 text-body font-semibold leading-snug lg:mt-10">{{ __('inquiry.sent.steps_title') }}</h2>
                <x-next-steps />
                <p class="mt-8">{{ __('inquiry.other_term') }}</p>
                @if ($inquiry?->email)
                    <p class="mt-4 wrap-anywhere">{{ __('inquiry.sent.mail') }} <strong class="font-semibold">{{ $inquiry->email }}</strong>. {{ __('inquiry.sent.mail_fallback') }}</p>
                @endif
            </div>
            <div class="min-w-0 lg:col-span-5">
                @if ($inquiry)
                    <section class="rounded-lg border border-line bg-surface-raised p-(--space-panel) wrap-anywhere" aria-labelledby="podsumowanie-h2">
                        <h2 id="podsumowanie-h2" class="text-body font-semibold leading-snug">{{ __('inquiry.sent.summary') }}</h2>
                        <dl class="mt-4 border-b border-line-strong">
                            @foreach ([
                                'camper' => [$inquiry->camperLabel()],
                                'term' => [$inquiry->term()],
                                'people' => [$inquiry->people],
                                'contact' => array_filter([$inquiry->name, $inquiry->email, $inquiry->phone]),
                            ] as $label => $lines)
                                <div class="border-t border-line-strong py-3">
                                    <dt class="text-small text-ink-muted">{{ __("inquiry.sent.{$label}") }}</dt>
                                    <dd class="mt-0.5">@foreach ($lines as $line)<span class="block">{{ $line }}</span>@endforeach</dd>
                                </div>
                            @endforeach
                        </dl>
                    </section>
                @endif
                <x-call-us :phone="$company->phone" @class(['mt-6' => $inquiry]) />
                <a href="{{ route('home') }}" class="tlink">{{ __('navigation.home') }} <x-arrow /></a>
            </div>
        </div>
    </section>
</x-layout>
