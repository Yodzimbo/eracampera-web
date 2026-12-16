<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PublicationStatus;
use App\Models\Addon;
use Illuminate\Database\Seeder;

/**
 * Dodatki z prototypu. Cen właściciel jeszcze nie podał, więc zostają puste.
 * Gdy w bazie coś już jest, nic nie dodajemy.
 */
class AddonSeeder extends Seeder
{
    public function run(): void
    {
        if (Addon::query()->exists()) {
            return;
        }

        foreach ([
            'Pościel i ręczniki' => 'Świeżo uprana pościel i ręczniki, pakowane próżniowo.',
            'Rowery' => 'Rowery do wypożyczenia razem z kamperem.',
        ] as $name => $description) {
            Addon::query()->create(['name' => $name, 'description' => $description, 'status' => PublicationStatus::Published]);
        }
    }
}
