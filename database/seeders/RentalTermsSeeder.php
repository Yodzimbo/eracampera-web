<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\RentalTerms;
use Illuminate\Database\Seeder;

/**
 * Wartości z prototypu, do potwierdzenia przez właściciela i prawnika. Pola bez decyzji zostają puste:
 * termin dopłaty, opłata serwisowa, próg wyceny indywidualnej, limit kilometrów, forma kaucji i zwierzęta.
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
            'deposit_return_days' => 7,
            'deposit_settlement_days' => 14,
            'damage_excess_grosze' => 5000_00,
            'advance_percent' => 30,
            'advance_due_days' => 3,
            'excluded_countries' => ['Ukraina', 'Białoruś', 'Rosja', 'Turcja', 'Mołdawia'],
            'cancellation_tiers' => [
                ['days_before' => 30, 'refund_percent' => 100],
                ['days_before' => 15, 'refund_percent' => 50],
                ['days_before' => 0, 'refund_percent' => 0],
            ],
            'extra_charges' => [
                ['name' => 'Spóźnienie', 'amount_grosze' => 150_00, 'unit' => 'za rozpoczętą godzinę'],
                ['name' => 'Nieopróżniona kaseta WC', 'amount_grosze' => 500_00, 'unit' => null],
                ['name' => 'Niezrzucona woda szara', 'amount_grosze' => 150_00, 'unit' => null],
                ['name' => 'Tankowanie za klienta', 'amount_grosze' => 150_00, 'unit' => 'oprócz kosztu paliwa'],
                ['name' => 'Palenie w kamperze', 'amount_grosze' => 1500_00, 'unit' => null],
            ],
        ]);
    }
}
