{{-- Zwykły formularz z adresem /zapytanie: bez skryptu i przy awarii klient i tak tam trafi, a daty sprawdzi pełny formularz. --}}
@php($label = 'block text-small font-medium')
<form action="{{ route('inquiries.create') }}" method="get" novalidate aria-label="{{ __('home.inquiry.label') }}" x-data="quickInquiry" x-on:submit.prevent="send" x-bind:aria-busy="sending"
    @class(['grid grid-cols-2 gap-3 max-[24rem]:grid-cols-1', 'md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,12rem)_auto] md:items-start lg:gap-5' => $row])>
    {{-- Bez wire:model: odpowiedź serwera kasowałaby datę wpisaną z klawiatury do połowy. --}}
    @foreach (['pickup_date' => 'od', 'return_date' => 'do'] as $field => $name)
        <div class="min-w-0">
            <label for="{{ $place }}-{{ $name }}" class="{{ $label }}">{{ __("home.inquiry.{$field}") }}</label>
            <input id="{{ $place }}-{{ $name }}" name="{{ $name }}" type="date" min="{{ $earliest[$field] }}" class="field mt-1 min-h-12" x-ref="{{ $field }}" x-on:change="chosen('{{ $field }}')" x-on:blur="left('{{ $field }}')" aria-required="true" aria-invalid="{{ $errors->has($field) ? 'true' : 'false' }}" aria-describedby="{{ $place }}-blad-{{ $name }}">
            <div aria-live="polite"><x-field-error :field="$field" :id="$place.'-blad-'.$name" /></div>
        </div>
    @endforeach
    <div @class(['col-span-full min-w-0', 'md:col-span-1' => $row])>
        <label for="{{ $place }}-osoby" class="{{ $label }}">{{ __('home.inquiry.people') }}</label>
        <select id="{{ $place }}-osoby" name="osoby" class="field mt-1 min-h-12">
            @foreach ($peopleOptions as $people)
                <option value="{{ $people }}" @selected($people === 2)>{{ $people }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" @class(['btn col-span-full', 'md:col-span-1 md:mt-7' => $row]) x-bind:disabled="sending">{{ __('navigation.links.inquiry') }}</button>
</form>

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
            this.sync();
            this.$wire.check().catch(() => {});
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
            const corrects = this.$refs[field].getAttribute('aria-invalid') === 'true';

            if (value < '2000' && (value !== '' || corrects)) {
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
                if (! await this.$wire.submit()) {
                    this.sending = false;
                    this.$nextTick(() => this.$root.querySelector('[aria-invalid="true"]')?.focus());

                    return;
                }
            } catch {
                // Wygasła sesja albo awaria: daty sprawdzi strona zapytania.
            }

            this.$root.submit();
        },
    }));
</script>
@endscript
