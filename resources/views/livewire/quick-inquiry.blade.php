{{-- Zwykły formularz z adresem /zapytanie: bez skryptu i przy awarii klient i tak tam trafi, a daty sprawdzi pełny formularz.
     Pola kontaktowe nie mają `name`, więc dane klienta nigdy nie trafią do adresu. --}}
@php
    $label = 'block text-small font-medium';
    $invalid = fn (string ...$fields): string => $errors->hasAny($fields) ? 'true' : 'false';
@endphp
{{-- Układ zależy od szerokości karty, a nie okna: pole daty węższe niż 146 px ucina rok. --}}
<div class="@container">
    <form action="{{ route('inquiries.create') }}" method="get" novalidate aria-label="{{ __("home.inquiry.label.{$place}") }}" x-data="quickInquiry(@js($place))" x-on:submit.prevent="send" x-bind:aria-busy="sending"
        @class(['relative grid gap-3 @min-[19rem]:grid-cols-2', '@min-[56rem]:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,6rem)_auto] @min-[56rem]:items-start @min-[56rem]:gap-5' => $row && ! $asksContact, '@min-[56rem]:grid-cols-4 @min-[56rem]:gap-5' => $row && $asksContact])>
        {{-- Bez wire:model: odpowiedź serwera kasowałaby datę wpisaną z klawiatury do połowy. --}}
        @foreach (['pickup_date' => 'od', 'return_date' => 'do'] as $field => $name)
            <div class="min-w-0">
                <label for="{{ $place }}-{{ $name }}" class="{{ $label }}">{{ __("home.inquiry.{$field}") }}</label>
                <input id="{{ $place }}-{{ $name }}" name="{{ $name }}" type="date" min="{{ $earliest[$field] }}" class="field mt-1 min-h-12" x-ref="{{ $field }}" x-on:change="chosen('{{ $field }}')" x-on:blur="left('{{ $field }}')" aria-required="true" aria-invalid="{{ $invalid($field) }}" aria-describedby="{{ $place }}-blad-{{ $name }}">
                <div aria-live="polite"><x-field-error :field="$field" :id="$place.'-blad-'.$name" /></div>
            </div>
        @endforeach
        <div class="min-w-0">
            <label for="{{ $place }}-elastycznie" class="{{ $label }}">{{ __('inquiry.labels.flexible_days') }}</label>
            <select id="{{ $place }}-elastycznie" name="elastycznie" x-ref="flexible_days" class="field mt-1 min-h-12">
                @foreach ($flexibleDaysOptions as $days => $option)
                    <option value="{{ $days }}">{{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div class="min-w-0">
            <label for="{{ $place }}-osoby" class="{{ $label }}">{{ __('home.inquiry.people') }}</label>
            <select id="{{ $place }}-osoby" name="osoby" x-ref="people" class="field mt-1 min-h-12">
                @foreach ($peopleOptions as $people)
                    <option value="{{ $people }}" @selected($people === 2)>{{ $people }}</option>
                @endforeach
            </select>
        </div>
        @if ($asksContact)
            {{-- Puste miejsca na komunikaty są poza siatką, więc nie dodają odstępu. --}}
            <div wire:key="podpowiedz" @class(['col-span-full', 'absolute' => ! $minimumHint]) aria-live="polite">
                @if ($minimumHint)
                    <p class="hint"><x-status-icon type="info" /><span class="min-w-0">{{ $minimumHint }}</span></p>
                @endif
            </div>
            <div wire:key="kontakt" class="col-span-full grid min-w-0 gap-3 border-t border-line-strong pt-4">
                <p id="{{ $place }}-podpowiedz-kontakt" class="font-semibold">{{ __('home.inquiry.contact') }}</p>
                <div @class(['grid min-w-0 gap-3', '@min-[40rem]:grid-cols-3' => $row])>
                    @foreach (['name' => 'text', 'phone' => 'tel', 'email' => 'email'] as $field => $type)
                        <div class="min-w-0">
                            <label for="{{ $place }}-{{ $field }}" class="{{ $label }}">{{ $field === 'name' ? __('home.inquiry.name') : __("inquiry.labels.{$field}") }}</label>
                            <input id="{{ $place }}-{{ $field }}" type="{{ $type }}" autocomplete="{{ ['name' => 'name', 'phone' => 'tel', 'email' => 'email'][$field] }}" class="field mt-1 min-h-12" wire:model="fields.{{ $field }}" x-on:blur="$el.value && check('{{ $field }}')" x-on:input.debounce.300ms="$el.getAttribute('aria-invalid') === 'true' && check('{{ $field }}')"
                                @if ($field === 'name') aria-required="true" aria-invalid="{{ $invalid('name') }}" aria-describedby="{{ $place }}-blad-name" @else aria-invalid="{{ $invalid($field, 'contact') }}" aria-describedby="{{ $place }}-podpowiedz-kontakt {{ $place }}-blad-{{ $field }} {{ $place }}-blad-contact" @endif>
                            <div aria-live="polite"><x-field-error :field="$field" :id="$place.'-blad-'.$field" /></div>
                        </div>
                    @endforeach
                </div>
                <div aria-live="polite" @class(['absolute' => ! $errors->has('contact')])><x-field-error field="contact" :id="$place.'-blad-contact'" /></div>
                <div class="sr-only" aria-hidden="true">
                    <label for="{{ $place }}-website">{{ __('inquiry.labels.website') }}</label>
                    <input id="{{ $place }}-website" type="text" tabindex="-1" autocomplete="off" wire:model="website">
                </div>
                <div class="min-w-0">
                    <div class="flex gap-3">
                        <input id="{{ $place }}-consent" type="checkbox" class="check mt-0.5 shrink-0" wire:model="fields.consent" x-on:change="check('consent')" aria-required="true" aria-invalid="{{ $invalid('consent') }}" aria-describedby="{{ $place }}-blad-consent">
                        <label for="{{ $place }}-consent" class="text-small">{{ __('inquiry.consent') }}@if ($privacyUrl) {{ __('inquiry.consent_policy.0') }} <a href="{{ $privacyUrl }}" class="font-semibold underline decoration-action underline-offset-4">{{ __('inquiry.consent_policy.1') }}</a>.@endif</label>
                    </div>
                    <div aria-live="polite"><x-field-error field="consent" :id="$place.'-blad-consent'" /></div>
                    @if ($privacyNotice)
                        <x-rich-text :html="$privacyNotice" class="mt-3 text-small text-ink-muted" />
                    @endif
                </div>
                <div aria-live="assertive" @class(['absolute' => ! $blocked]) x-bind:class="failure && 'static!'">
                    @if ($blocked)
                        <div x-show="! failure"><x-sending-failure reason="blocked" :phone="$phone" /></div>
                    @endif
                    <template x-if="failure === 'server'"><x-sending-failure reason="server" :phone="$phone" /></template>
                    <template x-if="failure === 'network'"><x-sending-failure reason="network" :phone="$phone" /></template>
                </div>
                <button type="submit" class="btn w-full" x-bind:disabled="sending" x-text="sending ? @js(__('inquiry.submitting')) : @js(__('home.inquiry.submit'))">{{ __('home.inquiry.submit') }}</button>
            </div>
        @else
            <button wire:key="dalej" type="submit" @class(['btn col-span-full', '@min-[56rem]:col-span-1 @min-[56rem]:mt-7' => $row]) x-bind:disabled="sending">{{ __('home.inquiry.next') }}</button>
        @endif
    </form>
</div>

@script
<script>
    Alpine.data('quickInquiry', (place) => ({
        sending: false,
        sent: false,
        failure: null,

        init() {
            // Przy awarii formularz idzie zwykłą drogą, więc okienko Livewire jest zbędne.
            this.$wire.$interceptRequest(({ onError }) => onError(({ preventDefault }) => preventDefault()));

            // Po „Wstecz” przeglądarka pokazuje stronę z chwili wyjścia, czyli z zablokowanym przyciskiem.
            // Wysłane zapytanie nie może wrócić do pól: strona wczytuje się wtedy od nowa.
            window.addEventListener('pageshow', () => { this.sent ? location.reload() : this.sending = false; });
        },

        // Serwer zawsze dostaje to, co widać w polach, także po tym, jak przeglądarka sama je wypełni.
        sync() {
            ['pickup_date', 'return_date', 'flexible_days', 'people'].forEach((field) => this.$wire.$set(`fields.${field}`, this.$refs[field].value, false));
        },

        // Bez nazwy pola sprawdza daty.
        check(field = null) {
            // Chwila zwłoki: błąd przesuwa układ, a dotknięty w tym momencie przycisk nie może uciec spod palca.
            setTimeout(() => {
                if (! this.sending) {
                    this.sync();
                    (field ? this.$wire.leave(field) : this.$wire.check()).catch(() => {});
                }
            }, 200);
        },

        // Rok w trakcie wpisywania z klawiatury (0002, 0202) to jeszcze nie data.
        chosen(field) {
            const { pickup_date: pickup, return_date: back } = this.$refs;

            if (this.$refs[field].value < '2000') {
                return;
            }

            if (field === 'pickup_date') {
                // To samo minimum odda serwer. Zmienione później skasowałoby datę zwrotu wpisaną do połowy.
                back.min = pickup.value > pickup.min ? pickup.value : pickup.min;
            }

            this.check();
        },

        left(field) {
            const { value } = this.$refs[field];

            // Skasowana data odbioru może unieważnić błąd przy zwrocie.
            if (value < '2000' && (value !== '' || this.$root.querySelector('[aria-invalid="true"]'))) {
                this.check();
            }
        },

        async send() {
            if (this.sending) {
                return;
            }

            this.sending = true;
            this.failure = null;
            this.sync();

            this.$wire.asksContact ? await this.sendInquiry() : await this.askContact();
        },

        focusInvalid() {
            this.$nextTick(() => this.$root.querySelector('[aria-invalid="true"]')?.focus());
        },

        async askContact() {
            try {
                // Gdy odpowiedź nie przychodzi, klient nie czeka dłużej niż 8 sekund.
                const timeout = new Promise((resolve, reject) => setTimeout(reject, 8000));

                const ready = await Promise.race([this.$wire.next(), timeout]);
                this.sending = false;
                ready ? this.$nextTick(() => document.getElementById(`${place}-name`).focus()) : this.focusInvalid();

                return;
            } catch {
                // Wygasła sesja, awaria albo brak odpowiedzi: daty sprawdzi strona zapytania.
            }

            this.$root.submit();
        },

        async sendInquiry() {
            try {
                // Po zapisaniu przycisk zostaje zablokowany aż do strony potwierdzenia.
                if (await this.$wire.submit(this.$wire.token)) {
                    this.sent = true;
                    this.keepDrafts([]);

                    return;
                }

                this.focusInvalid();
            } catch (error) {
                // Wygasła sesja: ta strona już nic nie wyśle. Dane przejmuje z pamięci karty pełny formularz i mówi, co się stało.
                if (error?.status === 419) {
                    const target = new URL(this.$root.action).pathname;
                    this.keepDrafts([{ fields: { ...this.$wire.fields }, token: this.$wire.token, addresses: [target], carriedTo: target, expired: true }]);
                    location.assign(target);

                    return;
                }

                this.failure = error?.status ? 'server' : 'network';
            }

            this.sending = false;
        },

        // Ten sam zapis, z którego pełny formularz przywraca niewysłane dane (s05-6). Pamięć karty bywa wyłączona.
        keepDrafts(drafts) {
            try {
                sessionStorage.setItem('inquiry-drafts', JSON.stringify(drafts));
            } catch {}
        },
    }));
</script>
@endscript
