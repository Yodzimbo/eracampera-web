{{-- Zachowanie pól (D81): błąd po wyjściu z pola, poprawka od razu, wszystko przy wysłaniu. Reguły są tylko na serwerze. --}}
@php
    $label = 'block text-small font-medium';
    $invalid = fn (string ...$fields): string => $errors->hasAny($fields) ? 'true' : 'false';
    $onCamperPage = $camperName !== null;
    // Podsumowanie prowadzi do pola; „contact” to para e-mail i telefon, a kamper na karcie zmienia się linkiem.
    $fieldId = fn (string $field): string => match (true) {
        $field === 'contact' => 'pole-email',
        $field === 'camper' && $onCamperPage => 'zmien-kamper',
        default => "pole-{$field}",
    };
    $today = \App\Livewire\Forms\InquiryFields::today();
@endphp
<form class="grid gap-4" novalidate aria-labelledby="{{ $onCamperPage ? 'zapytanie-h3' : 'zapytanie-h1' }}" x-data="inquiryForm(@js($onCamperPage))" x-on:submit.prevent="send" x-on:input="remember()" x-on:change="remember()" x-bind:aria-busy="sending">
    {{-- Puste miejsca na komunikaty są poza siatką, więc nie dodają odstępu. --}}
    <div x-ref="summary" tabindex="-1" role="alert" @class(['absolute' => ! $attempted || $errors->isEmpty()])>
        @if ($attempted && $errors->any())
            <div class="border-2 border-danger bg-surface-raised p-4 text-small">
                <p class="flex items-start gap-2 font-semibold text-danger"><x-status-icon type="error" class="mt-0.5 shrink-0" /><span>{{ __('inquiry.summary', ['count' => $errors->count()]) }}</span></p>
                <ul class="mt-2 grid gap-1 pl-7">
                    @foreach ($errors->keys() as $field)
                        <li><a href="#{{ $fieldId($field) }}" x-on:click.prevent="document.getElementById('{{ $fieldId($field) }}').focus()" class="underline decoration-danger underline-offset-4">{{ $errors->first($field) }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="min-w-0">
        @if ($onCamperPage)
            <div class="flex flex-wrap items-baseline justify-between gap-x-4 border-y border-line-strong py-2">
                <p class="min-w-0"><span class="text-ink-muted">{{ __('inquiry.labels.camper') }}:</span> <strong class="font-semibold">{{ $camperName }}</strong></p>
                {{-- Wpisane dane idą razem z klientem na stronę zapytania (s03-15). --}}
                <a id="zmien-kamper" href="{{ route('inquiries.create', ['kamper' => $fields->camper]) }}" x-on:click="carry($event)" class="tlink text-small" aria-label="{{ __('inquiry.change_camper_label') }}">{{ __('inquiry.change_camper') }}</a>
            </div>
        @else
            <label for="pole-camper" class="{{ $label }}">{{ __('inquiry.labels.camper') }}</label>
            <select id="pole-camper" class="field mt-1" wire:model.live="fields.camper" aria-invalid="{{ $invalid('camper') }}" aria-describedby="blad-camper podpowiedz-miejsca">
                <option value="">{{ __('inquiry.any_camper') }}</option>
                @foreach ($this->campers as $camper)
                    <option value="{{ $camper->slug }}">{{ $camper->name }}</option>
                @endforeach
            </select>
        @endif
        <x-field-error field="camper" />
    </div>

    <p class="text-small text-ink-muted">{{ __('inquiry.required_hint') }}</p>

    <fieldset class="grid min-w-0 grid-cols-2 gap-3 max-[24rem]:grid-cols-1">
        <legend class="mb-2 font-semibold">{{ __('inquiry.term') }}</legend>
        {{-- Bez wire:model: odpowiedź serwera kasowałaby datę wpisaną z klawiatury do połowy. Wartość ustawia showFields(). --}}
        @foreach (['pickup_date' => $today, 'return_date' => max($today, $fields->pickup_date)] as $field => $min)
            <div class="min-w-0">
                <label for="pole-{{ $field }}" class="{{ $label }}">{{ __("inquiry.labels.{$field}") }}</label>
                <input id="pole-{{ $field }}" type="date" min="{{ $min }}" class="field mt-1" x-on:input="$wire.$set('fields.{{ $field }}', $el.value, false)" x-on:change="dateChosen('{{ $field }}', $el)" x-on:blur="dateLeft('{{ $field }}', $el)" aria-required="true" aria-invalid="{{ $invalid($field) }}" aria-describedby="blad-{{ $field }} podpowiedz-minimum">
                <x-field-error :field="$field" />
            </div>
        @endforeach
        <div id="podpowiedz-minimum" @class(['col-span-full', 'absolute' => ! $minimumHint]) aria-live="polite">
            @if ($minimumHint)
                <p class="hint"><x-status-icon type="info" /><span class="min-w-0">{{ $minimumHint }}</span></p>
            @endif
        </div>
        <div class="min-w-0">
            <label for="pole-flexible_days" class="{{ $label }}">{{ __('inquiry.labels.flexible_days') }}</label>
            <select id="pole-flexible_days" class="field mt-1" wire:model="fields.flexible_days" aria-invalid="{{ $invalid('flexible_days') }}" aria-describedby="blad-flexible_days">
                @foreach (\App\Livewire\Forms\InquiryFields::flexibleDays() as $days)
                    <option value="{{ $days }}">{{ $days === 0 ? __('inquiry.not_flexible') : '±'.trans_choice('units.calendar_days', $days) }}</option>
                @endforeach
            </select>
            <x-field-error field="flexible_days" />
        </div>
        <div class="min-w-0">
            <label for="pole-people" class="{{ $label }}">{{ __('inquiry.labels.people') }}</label>
            <select id="pole-people" class="field mt-1" wire:model.live="fields.people" aria-invalid="{{ $invalid('people') }}" aria-describedby="blad-people podpowiedz-miejsca">
                @foreach ($peopleOptions as $people)
                    <option value="{{ $people }}">{{ $people }}</option>
                @endforeach
            </select>
            <x-field-error field="people" />
        </div>
        <div id="podpowiedz-miejsca" @class(['col-span-full', 'absolute' => ! $seatsHint]) aria-live="polite">
            @if ($seatsHint)
                <p class="hint">
                    <x-status-icon type="info" />
                    <span class="min-w-0">{{ $seatsHint }}
                        @if ($roomierCamper)
                            <a href="{{ route('campers.show', $roomierCamper->slug) }}" class="font-semibold underline decoration-action decoration-2 underline-offset-4">{{ __('campers.see', ['name' => $roomierCamper->model_name]) }}</a>
                        @endif
                    </span>
                </p>
            @endif
        </div>
    </fieldset>

    <div class="min-w-0">
        <label for="pole-name" class="{{ $label }}">{{ __('inquiry.labels.name') }}</label>
        <input id="pole-name" type="text" autocomplete="name" class="field mt-1" wire:model="fields.name" x-on:blur="left('name', $el)" x-on:input.debounce.300ms="corrected('name', $el)" aria-required="true" aria-invalid="{{ $invalid('name') }}" aria-describedby="blad-name" @if ($startsAtName) x-init="startHere($el)" @endif>
        <x-field-error field="name" />
    </div>

    <div class="grid min-w-0 gap-3 sm:grid-cols-2">
        <p id="podpowiedz-kontakt" class="text-small text-ink-muted sm:col-span-2">{{ __('inquiry.contact_hint') }}</p>
        @foreach (['email' => 'email', 'phone' => 'tel'] as $field => $type)
            <div class="min-w-0">
                <label for="pole-{{ $field }}" class="{{ $label }}">{{ __("inquiry.labels.{$field}") }}</label>
                <input id="pole-{{ $field }}" type="{{ $type }}" autocomplete="{{ $type }}" class="field mt-1" wire:model="fields.{{ $field }}" x-on:blur="left('{{ $field }}', $el)" x-on:input.debounce.300ms="corrected('{{ $field }}', $el)" aria-invalid="{{ $invalid($field, 'contact') }}" aria-describedby="podpowiedz-kontakt blad-{{ $field }} blad-contact">
                <x-field-error :field="$field" />
            </div>
        @endforeach
        <x-field-error field="contact" class="sm:col-span-2" />
    </div>

    <div class="min-w-0">
        <label for="pole-message" class="{{ $label }}">{{ __('inquiry.labels.message') }}</label>
        <textarea id="pole-message" rows="3" class="field mt-1 py-2" wire:model="fields.message" x-on:blur="left('message', $el)" x-on:input.debounce.300ms="corrected('message', $el)" aria-invalid="{{ $invalid('message') }}" aria-describedby="podpowiedz-wiadomosc blad-message"></textarea>
        <x-field-error field="message" />
        <p id="podpowiedz-wiadomosc" class="mt-1 text-small text-ink-muted">{{ $needsAdvice ? __('inquiry.message_hint_advice') : __('inquiry.message_hint') }}</p>
    </div>

    <div class="sr-only" aria-hidden="true">
        <label for="pole-website">{{ __('inquiry.labels.website') }}</label>
        <input id="pole-website" type="text" tabindex="-1" autocomplete="off" wire:model="website">
    </div>

    <div class="min-w-0">
        <div class="flex gap-3">
            <input id="pole-consent" type="checkbox" class="check mt-0.5 shrink-0" wire:model="fields.consent" x-on:change="$wire.leave('consent')" aria-required="true" aria-invalid="{{ $invalid('consent') }}" aria-describedby="blad-consent">
            <label for="pole-consent" class="text-small">{{ __('inquiry.consent') }}@if ($privacyUrl) {{ __('inquiry.consent_policy.0') }} <a href="{{ $privacyUrl }}" class="font-semibold underline decoration-action underline-offset-4">{{ __('inquiry.consent_policy.1') }}</a>.@endif&nbsp;*</label>
        </div>
        <x-field-error field="consent" />
        @if ($privacyNotice)
            <x-rich-text :html="$privacyNotice" class="mt-3 text-small text-ink-muted" />
        @endif
    </div>

    <p class="sr-only" aria-live="polite">{{ $announcement }}</p>

    <div aria-live="assertive">
        @if ($blocked)
            <div x-show="! failure"><x-sending-failure reason="blocked" :phone="$phone" /></div>
        @endif
        <template x-if="failure === 'expired'"><x-sending-failure reason="expired" :phone="$phone" /></template>
        <template x-if="failure === 'server'"><x-sending-failure reason="server" :phone="$phone" /></template>
        <template x-if="failure === 'network'"><x-sending-failure reason="network" :phone="$phone" /></template>
    </div>

    <div class="mt-1">
        <button type="submit" class="btn w-full" x-bind:disabled="sending" x-text="sending ? @js(__('inquiry.submitting')) : @js(__('inquiry.submit'))">{{ __('inquiry.submit') }}</button>
        <p class="mt-3 text-small text-ink-muted">{{ $responseTime ? __('inquiry.not_booking_with_time', ['time' => $responseTime]) : __('inquiry.not_booking') }}</p>
    </div>
</form>

@script
<script>
    Alpine.data('inquiryForm', (onCamperPage) => ({
        sending: false,
        failure: null,
        startField: null,
        token: null,
        remembered: false,
        camperElsewhere: null,
        // Adresy, pod którymi te dane wracają: ten i, po „zmień” na karcie kampera, także drugi.
        addresses: [location.pathname + location.search],

        init() {
            // Awarię pokazuje sam formularz, z numerem telefonu, a nie okienko Livewire.
            this.$wire.$interceptRequest(({ onError }) => onError(({ preventDefault }) => preventDefault()));

            this.restore();

            // Przeglądarka po „Wstecz” i odświeżeniu sama wpisuje w pola dawne wartości. Obowiązuje stan formularza.
            // Strona przywrócona z pamięci może mieć dane, które klient już wysłał albo poprawił gdzie indziej: decyduje zapis w karcie.
            window.addEventListener('pageshow', ({ persisted }) => {
                persisted && (this.sending || this.remembered) ? location.reload() : this.showFields();
            });

            document.querySelector('[data-form-fallback]')?.remove();
            this.$root.closest('[inert]')?.removeAttribute('inert');
        },

        // Niewysłane zapytania z tej karty przeglądarki, najnowsze na końcu. Każde ma swój numer zgłoszenia,
        // więc formularz na innej karcie kampera nie kasuje poprzedniego.
        drafts() {
            // Pamięć karty bywa wyłączona. Formularz działa wtedy bez przywracania danych.
            try {
                return JSON.parse(sessionStorage.getItem('inquiry-drafts')) ?? [];
            } catch {
                return [];
            }
        },

        store(drafts) {
            try {
                sessionStorage.setItem('inquiry-drafts', JSON.stringify(drafts));
                this.remembered = true;
            } catch {}
        },

        // Listy i zgoda zmieniają wartość dopiero przy „change”, dlatego formularz słucha obu zdarzeń.
        // Niewysłane dane i numer zgłoszenia zostają w tej karcie do wysłania (s05-6).
        remember(changes = {}) {
            const fields = { ...this.$wire.fields, ...(this.camperElsewhere === null ? {} : { camper: this.camperElsewhere }) };
            const draft = { fields, token: this.token, addresses: this.addresses, ...changes };

            this.store([...this.drafts().filter(({ token }) => token !== this.token), draft]);
        },

        // „zmień” na karcie: to samo zapytanie, z tym samym numerem, klient kończy na stronie zapytania (s03-15).
        // Nowa karta przeglądarki (Ctrl, Cmd, Shift) nie widzi pamięci tej, więc dane zostają tutaj.
        carry(event) {
            if (event.ctrlKey || event.metaKey || event.shiftKey) {
                return;
            }

            const link = event.currentTarget;
            const target = link.pathname + link.search;
            this.remember({ addresses: [...new Set([...this.addresses, target])], carriedTo: target });
        },

        // Po „zmień”, „Wstecz” i odświeżeniu tego samego adresu. Nowe wejście zaczyna od pustego formularza albo wartości z adresu.
        restore() {
            const [here] = this.addresses;
            const returned = ['back_forward', 'reload'].includes(performance.getEntriesByType('navigation')[0]?.type);
            const draft = this.drafts().findLast(({ addresses, carriedTo }) => carriedTo === here || (returned && addresses.includes(here)));
            this.token = draft?.token ?? this.$wire.token;

            if (draft) {
                this.addresses = draft.addresses;
                // O kamperze decyduje karta, a po „zmień” adres: zdjętego ze strony nie ma już na liście.
                const { camper, ...fields } = draft.fields;
                Object.entries(onCamperPage || draft.carriedTo === here ? fields : draft.fields).forEach(([field, value]) => this.$wire.$set(`fields.${field}`, value, false));
                // Karta przechowuje wybór ze strony zapytania, żeby „Naprzód” go oddało.
                this.camperElsewhere = onCamperPage ? camper : null;
                this.remember({ expired: draft.expired });
                this.failure = draft.expired ? 'expired' : null;
                // Podpowiedzi o terminie i miejscach liczy serwer.
                this.$wire.$refresh().catch(() => {});
            }

            this.showFields();
        },

        showFields() {
            Object.entries(this.$wire.fields).forEach(([field, value]) => {
                const input = document.getElementById(`pole-${field}`);

                // Na karcie nie ma listy kamperów.
                if (! input) {
                    return;
                }

                const property = input.type === 'checkbox' ? 'checked' : 'value';
                input[property] === value || (input[property] = value);
            });
        },

        startHere(field) {
            this.startField = field;
            this.$nextTick(() => field.focus());
        },

        // Chwila zwłoki: błąd przesuwa układ, a dotknięty w tym momencie przycisk nie może uciec spod palca.
        check(field) {
            setTimeout(() => this.sending || this.$wire.leave(field).catch(() => {}), 200);
        },

        left(field, element) {
            const untouched = element === this.startField && element.value === '';
            this.startField = null;
            untouched || this.check(field);
        },

        corrected(field, element) {
            element.getAttribute('aria-invalid') === 'true' && this.check(field);
        },

        // Rok w trakcie wpisywania z klawiatury (0002, 0202) to jeszcze nie data.
        dateChosen(field, element) {
            if (element.value < '2000') {
                return;
            }

            if (field === 'pickup_date') {
                // To samo minimum odda serwer. Zmieniona później, w trakcie wpisywania zwrotu, skasowałaby wpisany dzień.
                const returnDate = document.getElementById('pole-return_date');
                returnDate.min = element.value > element.min ? element.value : element.min;
            }

            this.check(field);
        },

        dateLeft(field, element) {
            element.value < '2000' && this.check(field);
        },

        async send() {
            if (this.sending) {
                return;
            }

            this.sending = true;
            this.failure = null;

            try {
                // Po zapisaniu przycisk zostaje zablokowany aż do strony potwierdzenia.
                if (await this.$wire.submit(this.token)) {
                    // Po wysłaniu nic nie wraca, także w starszych wpisach historii (s05-6).
                    this.store([]);

                    return;
                }

                this.$nextTick(() => this.$refs.summary.childElementCount && this.$refs.summary.focus());
            } catch (error) {
                // Wygasła sesja: ta sama strona już nic nie wyśle, trzeba ją wczytać od nowa.
                if (error?.status === 419) {
                    this.remember({ expired: true });
                    location.reload();

                    return;
                }

                this.failure = error?.status ? 'server' : 'network';
            }

            this.sending = false;
        },
    }));
</script>
@endscript
