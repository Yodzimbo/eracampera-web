{{-- Zapytanie nie dotarło: co się stało, numer telefonu i co z wpisanymi danymi. --}}
@props(['reason', 'phone'])
<div {{ $attributes->class(['msg', 'msg-warning' => $reason === 'network']) }}>
    <x-status-icon :type="$reason === 'network' ? 'warning' : 'error'" />
    <div class="min-w-0">
        <p class="font-semibold">{{ __("inquiry.failure.{$reason}.0") }}@if ($phone) {{ __('inquiry.failure.call') }} <x-phone-link :phone="$phone" class="underline decoration-action underline-offset-4" />@endif</p>
        <p class="mt-1 text-small">{{ __("inquiry.failure.{$reason}.1") }}</p>
    </div>
</div>
