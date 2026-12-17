<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Dane do pracy lokalnej. Konto ma znane hasło, więc poza tym komputerem nie może powstać.
     */
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        if (User::query()->where('email', 'obsluga@example.com')->doesntExist()) {
            User::factory()->staff()->withoutTwoFactor()->create(['name' => 'Obsługa', 'email' => 'obsluga@example.com']);
        }

        $this->call([
            SeasonSeeder::class, IncludedItemSeeder::class, AddonSeeder::class, FaqItemSeeder::class, HandbookChapterSeeder::class,
            CompanySettingsSeeder::class, RentalTermsSeeder::class, CamperSeeder::class, PageSeeder::class,
        ]);
    }
}
