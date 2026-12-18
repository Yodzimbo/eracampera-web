{{-- Koniec podstrony: przycisk „Sprawdź wolny termin”, obok opcjonalnie jedno drugorzędne przejście ze slotu. --}}
<div {{ $attributes->class('mt-8 flex flex-wrap items-center gap-x-8 gap-y-4') }}>
    <a href="{{ route('inquiries.create') }}" class="btn max-sm:w-full">{{ __('navigation.links.inquiry') }}</a>
    {{ $slot }}
</div>
