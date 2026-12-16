@php($responseTime = $company->response_time)
<x-layout :title="__('inquiry.title')" :description="__('inquiry.description')">
    <section class="pt-(--space-section) pb-(--space-section)" aria-labelledby="zapytanie-h1">
        <div class="wrap">
            <x-page-header id="zapytanie-h1" :title="__('inquiry.title')" :breadcrumb="__('inquiry.breadcrumb')">{{ $responseTime ? __('inquiry.intro_with_time', ['time' => $responseTime]) : __('inquiry.intro') }}</x-page-header>
            <div class="mt-(--space-content) grid gap-x-16 gap-y-12 lg:grid-cols-12">
                <div class="min-w-0 rounded-lg border border-line bg-surface-raised p-(--space-panel) lg:col-span-7">
                    <noscript><x-sending-failure reason="script" :phone="$company->phone" class="mb-4" /></noscript>
                    <div hidden class="mb-4" data-form-fallback><x-sending-failure reason="not_loaded" :phone="$company->phone" /></div>
                    {{-- Formularz odblokuje się sam, gdy zacznie działać. Wcześniej wpisane dane by zginęły. --}}
                    <div inert><livewire:inquiry-form /></div>
                    <x-call-us :phone="$company->phone" class="mt-6 border-t border-line-strong pt-4" />
                </div>
                <aside class="min-w-0 lg:col-span-5" aria-labelledby="dalej-h2">
                    <h2 id="dalej-h2" class="text-body font-semibold leading-snug">{{ __('inquiry.steps_title') }}</h2>
                    <x-next-steps />
                    <p class="mt-8">{{ __('inquiry.other_term') }}</p>
                    <x-call-us :phone="$company->phone" class="mt-6 border-t border-line-strong pt-4" />
                </aside>
            </div>
        </div>
    </section>
</x-layout>
