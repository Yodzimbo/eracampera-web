{{-- Strona offline (s16). Przeglądarka ma ją w pamięci i pokazuje pod adresem, którego nie może wczytać. --}}
@php($contact = array_filter([
    'phone' => $company->phone,
    'emergency_phone' => $company->emergency_phone,
    'address' => $company->pickup_address,
]))
<x-layout :title="__('pwa.offline.title')" noindex>
    <section class="pt-(--space-section) pb-(--space-section) wrap-anywhere" aria-labelledby="offline-h1">
        <div class="wrap">
            <h1 id="offline-h1" class="text-h2 font-normal tracking-display">{{ __('pwa.offline.title') }}</h1>
            <p class="mt-4 text-body text-ink-muted">{{ __('pwa.offline.text') }} <span data-offline-inquiry="{{ route('inquiries.create', absolute: false) }}" hidden>{{ __('pwa.offline.inquiry') }}</span></p>
            @if ($contact)
                <dl class="mt-6 border-b border-line-strong">
                    @foreach ($contact as $key => $value)
                        <div class="border-t border-line-strong py-3">
                            <dt class="text-small text-ink-muted">{{ __("pwa.offline.{$key}") }}</dt>
                            <dd class="mt-0.5">
                                @if ($key === 'address')
                                    {{ $value }}
                                @else
                                    <x-phone-link :phone="$value" icon class="tlink" />
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            @endif
            <a href="{{ route('handbook.index') }}" class="tlink mt-6">{{ __('pwa.offline.handbook') }} <x-arrow /></a>
            <p class="mt-1 text-small text-ink-muted">{{ __('pwa.offline.always') }}</p>
            <p class="mt-8"><button type="button" class="btn btn-dark max-sm:w-full" data-retry="{{ route('offline', absolute: false) }}">{{ __('pwa.offline.retry') }}</button></p>
            <div aria-live="polite"><p class="hint mt-4" data-still-offline hidden><x-status-icon type="info" /><span class="min-w-0">{{ __('pwa.offline.still_offline') }}</span></p></div>
        </div>
    </section>
</x-layout>
