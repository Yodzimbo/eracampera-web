<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Season;
use Illuminate\Database\Seeder;

/**
 * Dane przykładowe z prototypu: kwoty szacunkowe, terminy i minima do potwierdzenia przez właściciela.
 */
class SeasonSeeder extends Seeder
{
    public function run(): void
    {
        $seasons = [
            ['Sezon niski', 'listopad–marzec', 400_00, 3],
            ['Sezon średni', 'kwiecień–połowa czerwca, wrzesień–październik', 550_00, 5],
            ['Sezon wysoki', 'połowa czerwca–sierpień, majówka', 695_00, 7],
        ];

        foreach ($seasons as $index => [$name, $datesLabel, $price, $minDays]) {
            Season::query()->firstOrCreate(['name' => $name], [
                'dates_label' => $datesLabel,
                'price_per_day_grosze' => $price,
                'min_days' => $minDays,
                'position' => $index + 1,
            ]);
        }
    }
}
