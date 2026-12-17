{{-- Kontakt i dojazd (s12). Bez formularza (D13) i bez osadzonej mapy (Q8). --}}
@php
    $registration = array_filter([
        $company->legal_name, $company->legal_form, $company->registered_address,
        implode(' · ', array_filter([$company->nip ? "NIP: {$company->nip}" : null, $company->regon ? "REGON: {$company->regon}" : null])),
    ]);
    $map = $page->photo('map_photo');
@endphp
<x-layout :title="$page->seo_title ?: __('pages.contact.seo_title')" :description="$page->seo_description ?: __('pages.contact.description')">
    <div class="wrap pb-(--space-section) wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="kontakt-h1">
            <x-page-header id="kontakt-h1" :title="__('pages.contact.title')" :breadcrumb="__('pages.contact.breadcrumb')">{{ $variables->text($page->text('intro')) }}</x-page-header>

            @if ($company->phone || $company->email || $company->pickup_address)
                <dl class="mt-(--space-content) grid gap-x-10 border-b border-line-strong lg:auto-cols-fr lg:grid-flow-col">
                    @if ($company->phone)
                        <div class="min-w-0 border-t border-line-strong py-4">
                            <dt class="text-small text-ink-muted">{{ __('pages.contact.phone') }}</dt>
                            <dd class="mt-2"><x-phone-link :phone="$company->phone" icon class="btn btn-dark btn-lg max-sm:w-full" /></dd>
                            @if ($company->contact_hours)
                                <dd class="mt-2 text-small text-ink-muted">{{ $company->contact_hours }}</dd>
                            @endif
                        </div>
                    @endif
                    @if ($company->email)
                        <div class="min-w-0 border-t border-line-strong py-4">
                            <dt class="text-small text-ink-muted">{{ __('pages.contact.email') }}</dt>
                            <dd class="mt-2"><a href="mailto:{{ $company->email }}" class="tlink"><span class="min-w-0">{{ $company->email }}</span></a></dd>
                        </div>
                    @endif
                    @if ($company->pickup_address)
                        <div class="min-w-0 border-t border-line-strong py-4">
                            <dt class="text-small text-ink-muted">{{ __('pages.contact.address') }}</dt>
                            <dd class="mt-2">{{ $company->pickup_address }}</dd>
                        </div>
                    @endif
                </dl>
            @endif
            <p class="mt-8"><a href="{{ route('inquiries.create') }}" class="btn max-sm:w-full">{{ __('navigation.links.inquiry') }}</a></p>
        </section>

        <x-page-section id="dojazd-h2" anchor="dojazd" :title="__('pages.contact.directions')">
            <div @class(['mt-6', 'grid gap-x-16 gap-y-6 lg:grid-cols-2 lg:items-start' => $map])>
                <div class="min-w-0">
                    <p>{{ __('pages.contact.directions_text') }}@if ($company->pickup_address) {{ __('pages.contact.exact_address', ['address' => $company->pickup_address]) }}@endif</p>
                    @foreach (array_filter([$company->directions, $company->customer_parking]) as $text)
                        <p class="mt-4 whitespace-pre-line">{{ $text }}</p>
                    @endforeach
                    @if ($company->map_url)
                        <p class="mt-6"><a href="{{ $company->map_url }}" class="btn btn-dark btn-lg max-sm:w-full">{{ __('pages.contact.route') }} <x-arrow /></a></p>
                    @endif
                </div>
                @if ($map)
                    <x-photo :photo="$map" loading="lazy" class="h-auto w-full rounded-lg" />
                @endif
            </div>
        </x-page-section>

        @if ($registration)
            <x-page-section id="dane-firmy-h2" :title="__('pages.contact.company')">
                <p class="mt-4">@foreach ($registration as $line)<span class="block">{{ $line }}</span>@endforeach</p>
            </x-page-section>
        @endif
    </div>
</x-layout>
