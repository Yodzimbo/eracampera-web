{{-- Formularz zapytania z komunikatami na wypadek, gdyby nie zadziałał, i z numerem telefonu pod spodem. --}}
@props(['phone', 'camper' => null])
<noscript><x-sending-failure reason="script" :phone="$phone" class="mb-4" /></noscript>
<div hidden class="mb-4" data-form-fallback><x-sending-failure reason="not_loaded" :phone="$phone" /></div>
{{-- Formularz odblokuje się sam, gdy zacznie działać. Wcześniej wpisane dane by zginęły. --}}
<div inert><livewire:inquiry-form :camper="$camper" /></div>
<x-call-us :phone="$phone" class="mt-6 border-t border-line-strong pt-4" />
