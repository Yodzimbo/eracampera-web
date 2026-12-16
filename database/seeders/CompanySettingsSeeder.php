<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CompanySettings;
use Illuminate\Database\Seeder;

/**
 * Zmyślone dane do pracy lokalnej. Prawdziwe właściciel wpisze w panelu przed publikacją.
 */
class CompanySettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = CompanySettings::current();

        // Zapis w panelu ustawia datę zmiany. Wpisanych danych nie nadpisujemy.
        if ($settings->updated_at !== null) {
            return;
        }

        $settings->update([
            'legal_name' => 'Firma Przykładowa',
            'legal_form' => 'działalność gospodarcza',
            'registered_address' => 'ul. Przykładowa 1, 00-000 Miasto',
            'nip' => '000-000-00-00',
            'regon' => '000000000',
            'pickup_address' => 'ul. Przykładowa 1, Kamieniec Wrocławski',
            'phone' => '+48 000 000 000',
            'email' => 'kontakt@example.com',
            'emergency_phone' => '+48 000 000 999',
            'contact_hours' => 'pn–pt 9:00–17:00',
            'pickup_hours' => '15:00',
            'return_hours' => '11:00',
            'response_time' => 'w ciągu 24 godzin',
        ]);
    }
}
