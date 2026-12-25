<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Próg rezygnacji mówi teraz, ile procent ceny najmu zatrzymujemy (`retained_percent`), a nie ile zadatku wraca:
 * inaczej nie da się zapisać „połowy ceny”. Sezon może obejmować Wielkanoc.
 *
 * Dane startowe dostają też liczby ustalone 2026-12-14. Wartości zmienione w panelu zostają.
 */
return new class extends Migration
{
    private const array OLD_CHARGES = [
        ['name' => 'Spóźnienie', 'amount_grosze' => 150_00, 'unit' => 'za rozpoczętą godzinę'],
        ['name' => 'Nieopróżniona kaseta WC', 'amount_grosze' => 500_00, 'unit' => null],
        ['name' => 'Niezrzucona woda szara', 'amount_grosze' => 150_00, 'unit' => null],
        ['name' => 'Tankowanie za klienta', 'amount_grosze' => 150_00, 'unit' => 'oprócz kosztu paliwa'],
        ['name' => 'Palenie w kamperze', 'amount_grosze' => 1500_00, 'unit' => null],
    ];

    /** Terminy sezonów w danych startowych: nazwa => [było, jest]. */
    private const array PERIODS = [
        'Sezon niski' => [
            [['from' => '11-01', 'to' => '03-31']],
            [['from' => '11-01', 'to' => '12-22'], ['from' => '01-07', 'to' => '03-31']],
        ],
        'Sezon średni' => [
            [['from' => '04-01', 'to' => '04-30'], ['from' => '05-04', 'to' => '06-14'], ['from' => '09-01', 'to' => '10-31']],
            [['from' => '04-01', 'to' => '04-28'], ['from' => '05-06', 'to' => '06-14'], ['from' => '09-01', 'to' => '10-31'], ['from' => '12-23', 'to' => '01-06']],
        ],
        'Sezon wysoki' => [
            [['from' => '06-15', 'to' => '08-31'], ['from' => '05-01', 'to' => '05-03']],
            [['from' => '06-15', 'to' => '08-31'], ['from' => '04-29', 'to' => '05-05', 'name' => 'majówka', 'min_days' => 4]],
        ],
    ];

    public function up(): void
    {
        Schema::table('seasons', fn (Blueprint $table) => $table->boolean('includes_easter')->default(false));

        $terms = DB::table('rental_terms')->sole();
        $advance = $terms->advance_percent ?? 100;
        $isSeeded = $this->decode($terms->extra_charges) == self::OLD_CHARGES;

        $this->saveTiers(array_map(fn (array $tier): array => [
            'days_before' => $tier['days_before'],
            'retained_percent' => (int) round((100 - $tier['refund_percent']) * $advance / 100),
        ], $this->decode($terms->cancellation_tiers)));

        if ($isSeeded) {
            $this->applyAgreedTerms($terms);
        }

        $this->applyAgreedPeriods();
    }

    /** Wraca kształt danych. Liczby ustalone przez właścicielkę zostają, a zwrot liczy się znowu od zadatku. */
    public function down(): void
    {
        $terms = DB::table('rental_terms')->sole();
        $advance = $terms->advance_percent ?? 100;

        $this->saveTiers(array_map(fn (array $tier): array => [
            'days_before' => $tier['days_before'],
            'refund_percent' => max(0, 100 - (int) round($tier['retained_percent'] * 100 / $advance)),
        ], $this->decode($terms->cancellation_tiers)));

        Schema::table('seasons', fn (Blueprint $table) => $table->dropColumn('includes_easter'));
    }

    private function applyAgreedTerms(stdClass $terms): void
    {
        $isOldTiers = $this->decode($terms->cancellation_tiers) == [
            ['days_before' => 30, 'refund_percent' => 100], ['days_before' => 15, 'refund_percent' => 50], ['days_before' => 0, 'refund_percent' => 0],
        ];

        if ($isOldTiers) {
            $this->saveTiers([
                ['days_before' => 31, 'retained_percent' => 0], ['days_before' => 15, 'retained_percent' => 30],
                ['days_before' => 4, 'retained_percent' => 50], ['days_before' => 0, 'retained_percent' => 100],
            ]);
        }

        // Pole puste w danych startowych => wartość. Wypełnione w panelu zostaje.
        $values = array_filter([
            'balance_due_days' => 20,
            'service_fee_grosze' => 350_00,
            'mileage_limit' => '3000 km na tydzień. Przy innej długości najmu: ok. 430 km na dobę. Każdy dodatkowy kilometr: 2 zł',
            'deposit_method' => 'przelew albo blokada na karcie',
        ], fn (string $field): bool => $terms->{$field} === null, ARRAY_FILTER_USE_KEY);

        if ($terms->pet_policy === null) {
            $values += ['pet_policy' => 'with_consent', 'pet_fee_grosze' => 300_00];
        }

        if ($terms->deposit_settlement_days === 14) {
            $values['deposit_settlement_days'] = null;
        }

        if ($this->decode($terms->excluded_countries) == ['Ukraina', 'Białoruś', 'Rosja', 'Turcja', 'Mołdawia']) {
            $values['excluded_countries'] = $this->encode(['Rosja', 'Białoruś', 'Ukraina', 'Mołdawia', 'Kosowo', 'kraje poza Europą']);
        }

        DB::table('rental_terms')->update([...$values, 'extra_charges' => $this->encode([
            ['name' => 'Spóźnienie', 'amount_grosze' => 150_00, 'unit' => 'za każdą rozpoczętą godzinę', 'action' => 'Oddajesz kampera o umówionej godzinie'],
            ['name' => 'Brak paliwa, gazu lub AdBlue', 'amount_grosze' => 100_00, 'unit' => '+ koszt uzupełnienia', 'action' => 'Oddajesz tyle paliwa, gazu i AdBlue, ile było przy odbiorze'],
            ['name' => 'Nieopróżniona kaseta WC', 'amount_grosze' => 200_00, 'unit' => null, 'action' => 'Opróżniasz i myjesz kasetę z toalety'],
            ['name' => 'Niezrzucona woda szara', 'amount_grosze' => 100_00, 'unit' => null, 'action' => 'Spuszczasz brudną wodę ze zbiornika'],
            ['name' => 'Nieumyte naczynia', 'amount_grosze' => 50_00, 'unit' => null, 'action' => 'Myjesz naczynia'],
            ['name' => 'Mocne zabrudzenie wnętrza', 'amount_grosze' => 300_00, 'unit' => null, 'action' => 'Oddajesz wnętrze bez mocnych zabrudzeń'],
            ['name' => 'Palenie w kamperze', 'amount_grosze' => 1000_00, 'unit' => '+ koszt czyszczenia', 'action' => 'Palisz tylko na zewnątrz'],
        ])]);
    }

    private function applyAgreedPeriods(): void
    {
        $seasons = DB::table('seasons')->whereIn('name', array_keys(self::PERIODS))->get()->keyBy('name');

        // Terminy trzech sezonów się zazębiają, więc zmieniamy wszystkie albo żaden.
        foreach (self::PERIODS as $name => [$old]) {
            if (! $seasons->has($name) || $this->decode($seasons[$name]->periods) != $old) {
                return;
            }
        }

        foreach (self::PERIODS as $name => [, $new]) {
            DB::table('seasons')->where('name', $name)->update(['periods' => $this->encode($new), 'includes_easter' => $name === 'Sezon średni']);
        }
    }

    /** @param  list<array<string, int>>  $tiers */
    private function saveTiers(array $tiers): void
    {
        DB::table('rental_terms')->update(['cancellation_tiers' => $this->encode($tiers)]);
    }

    /** @return array<mixed> */
    private function decode(string $json): array
    {
        return json_decode($json, associative: true, flags: JSON_THROW_ON_ERROR);
    }

    /** @param  array<mixed>  $value */
    private function encode(array $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
};
