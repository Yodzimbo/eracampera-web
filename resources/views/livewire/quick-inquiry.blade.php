{{-- Zwykły formularz z adresem /zapytanie: bez skryptu i przy awarii klient i tak tam trafi, a daty sprawdzi pełny formularz. --}}
@php($label = 'block text-small font-medium')
{{-- Układ zależy od szerokości karty, a nie okna: pole daty węższe niż 146 px ucina rok. --}}
<div class="@container">
    <form action="{{ route('inquiries.create') }}" method="get" novalidate aria-label="{{ __("home.inquiry.label.{$place}") }}" x-data="quickInquiry" x-on:submit.prevent="send" x-bind:aria-busy="sending"
        @class(['grid gap-3 @min-[19rem]:grid-cols-2', '@min-[56rem]:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,6rem)_auto] @min-[56rem]:items-start @min-[56rem]:gap-5' => $row])>
        {{-- Bez wire:model: odpowiedź serwera kasowałaby datę wpisaną z klawiatury do połowy. --}}
        @foreach (['pickup_date' => 'od', 'return_date' => 'do'] as $field => $name)
            <div class="min-w-0">
                <label for="{{ $place }}-{{ $name }}" class="{{ $label }}">{{ __("home.inquiry.{$field}") }}</label>
                <input id="{{ $place }}-{{ $name }}" name="{{ $name }}" type="date" min="{{ $earliest[$field] }}" class="field mt-1 min-h-12" x-ref="{{ $field }}" x-on:change="chosen('{{ $field }}')" x-on:blur="left('{{ $field }}')" aria-required="true" aria-invalid="{{ $errors->has($field) ? 'true' : 'false' }}" aria-describedby="{{ $place }}-blad-{{ $name }}">
                <div aria-live="polite"><x-field-error :field="$field" :id="$place.'-blad-'.$name" /></div>
            </div>
        @endforeach
        <div class="min-w-0">
            <label for="{{ $place }}-elastycznie" class="{{ $label }}">{{ __('inquiry.labels.flexible_days') }}</label>
            <select id="{{ $place }}-elastycznie" name="elastycznie" class="field mt-1 min-h-12">
                @foreach ($flexibleDaysOptions as $days => $option)
                    <option value="{{ $days }}">{{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div class="min-w-0">
            <label for="{{ $place }}-osoby" class="{{ $label }}">{{ __('home.inquiry.people') }}</label>
            <select id="{{ $place }}-osoby" name="osoby" class="field mt-1 min-h-12">
                @foreach ($peopleOptions as $people)
                    <option value="{{ $people }}" @selected($people === 2)>{{ $people }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" @class(['btn col-span-full', '@min-[56rem]:col-span-1 @min-[56rem]:mt-7' => $row]) x-bind:disabled="sending">{{ __('navigation.links.inquiry') }}</button>
    </form>
</div>

@script
<script>
    Alpine.data('quickInquiry', () => ({
        sending: false,

        init() {
            // Przy awarii formularz idzie zwykłą drogą, więc okienko Livewire jest zbędne.
            this.$wire.$interceptRequest(({ onError }) => onError(({ preventDefault }) => preventDefault()));

            // Po „Wstecz” przeglądarka pokazuje stronę z chwili wyjścia, czyli z zablokowanym przyciskiem.
            window.addEventListener('pageshow', () => { this.sending = false; });
        },

        // Serwer zawsze dostaje to, co widać w polach, także po tym, jak przeglądarka sama je wypełni.
        sync() {
            ['pickup_date', 'return_date'].forEach((field) => this.$wire.$set(field, this.$refs[field].value, false));
        },

        check() {
            // Chwila zwłoki: błąd przesuwa układ, a dotknięty w tym momencie przycisk nie może uciec spod palca.
            setTimeout(() => {
                if (! this.sending) {
                    this.sync();
                    this.$wire.check().catch(() => {});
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
            this.sync();

            try {
                // Gdy odpowiedź nie przychodzi, klient nie czeka dłużej niż 8 sekund.
                const timeout = new Promise((resolve, reject) => setTimeout(reject, 8000));

                if (! await Promise.race([this.$wire.submit(), timeout])) {
                    this.sending = false;
                    this.$nextTick(() => this.$root.querySelector('[aria-invalid="true"]')?.focus());

                    return;
                }
            } catch {
                // Wygasła sesja, awaria albo brak odpowiedzi: daty sprawdzi strona zapytania.
            }

            this.$root.submit();
        },
    }));
</script>
@endscript
