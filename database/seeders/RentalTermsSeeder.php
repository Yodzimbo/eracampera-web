<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PetPolicy;
use App\Models\RentalTerms;
use Illuminate\Database\Seeder;

/**
 * Zasady ustalone przez właścicielkę 2026-12-14; przed publikacją przegląda je prawnik.
 * Próg wyceny indywidualnej czeka na decyzję, więc zostaje pusty.
 */
class RentalTermsSeeder extends Seeder
{
    public function run(): void
    {
        $terms = RentalTerms::current();

        // Zapis w panelu ustawia datę zmiany. Wpisanych danych nie nadpisujemy.
        if ($terms->updated_at !== null) {
            return;
        }

        $terms->update([
            'min_driver_age' => 25,
            'min_license_years' => 3,
            // Jeden czy dwa dokumenty tożsamości: czeka na decyzję (s08-2).
            'pickup_documents' => ['prawo jazdy', 'dwa dokumenty tożsamości ze zdjęciem'],
            'deposit_grosze' => 5000_00,
            'deposit_method' => 'przelew albo blokada na karcie',
            'deposit_return_days' => 7,
            'damage_excess_grosze' => 5000_00,
            'advance_percent' => 30,
            'advance_due_days' => 3,
            'balance_due_days' => 20,
            'service_fee_grosze' => 350_00,
            'mileage_limit' => '3000 km na tydzień. Przy innej długości najmu: ok. 430 km na dobę. Każdy dodatkowy kilometr: 2 zł',
            'pet_policy' => PetPolicy::WithConsent,
            'pet_fee_grosze' => 300_00,
            'excluded_countries' => ['Rosja', 'Białoruś', 'Ukraina', 'Mołdawia', 'Kosowo', 'kraje poza Europą'],
            'cancellation_tiers' => [
                ['days_before' => 31, 'retained_percent' => 0],
                ['days_before' => 15, 'retained_percent' => 30],
                ['days_before' => 4, 'retained_percent' => 50],
                ['days_before' => 0, 'retained_percent' => 100],
            ],
            'extra_charges' => [
                ['name' => 'Spóźnienie', 'amount_grosze' => 150_00, 'unit' => 'za każdą rozpoczętą godzinę', 'action' => 'Oddajesz kampera o umówionej godzinie'],
                ['name' => 'Brak paliwa, gazu lub AdBlue', 'amount_grosze' => 100_00, 'unit' => '+ koszt uzupełnienia', 'action' => 'Oddajesz tyle paliwa, gazu i AdBlue, ile było przy odbiorze'],
                ['name' => 'Nieopróżniona kaseta WC', 'amount_grosze' => 200_00, 'unit' => null, 'action' => 'Opróżniasz i myjesz kasetę z toalety'],
                ['name' => 'Niezrzucona woda szara', 'amount_grosze' => 100_00, 'unit' => null, 'action' => 'Spuszczasz brudną wodę ze zbiornika'],
                ['name' => 'Nieumyte naczynia', 'amount_grosze' => 50_00, 'unit' => null, 'action' => 'Myjesz naczynia'],
                ['name' => 'Mocne zabrudzenie wnętrza', 'amount_grosze' => 300_00, 'unit' => null, 'action' => 'Oddajesz wnętrze bez mocnych zabrudzeń'],
                ['name' => 'Palenie w kamperze', 'amount_grosze' => 1000_00, 'unit' => '+ koszt czyszczenia', 'action' => 'Palisz tylko na zewnątrz'],
            ],
        ]);
    }
}
