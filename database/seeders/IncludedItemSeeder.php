<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\IncludedItem;
use Illuminate\Database\Seeder;

/**
 * Lista z prototypu, do potwierdzenia przez właściciela. Gdy w bazie coś już jest, nic nie dodajemy.
 */
class IncludedItemSeeder extends Seeder
{
    public function run(): void
    {
        if (IncludedItem::query()->exists()) {
            return;
        }

        foreach ([
            'Ubezpieczenie OC, AC i assistance',
            'Stolik i krzesła kempingowe',
            'Naczynia, sztućce, garnki i patelnie',
            'Markiza z zestawem do mocowania',
            'Bagażnik rowerowy',
            'Pokrowce na materace',
            'Kabel 230 V z przejściówkami i wąż do wody',
            'Kliny poziomujące',
            'Chemia i papier do toalety, płyn do naczyń, worki na śmieci',
        ] as $name) {
            IncludedItem::query()->create(['name' => $name]);
        }
    }
}
