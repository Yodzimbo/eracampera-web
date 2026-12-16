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
            ['Sezon niski', [['11-01', '03-31']], 400_00, 3],
            ['Sezon średni', [['04-01', '04-30'], ['05-04', '06-14'], ['09-01', '10-31']], 550_00, 5],
            ['Sezon wysoki', [['06-15', '08-31'], ['05-01', '05-03']], 695_00, 7],
        ];

        foreach ($seasons as $index => [$name, $periods, $price, $minDays]) {
            $season = Season::query()->firstOrCreate(['name' => $name], [
                'price_per_day_grosze' => $price,
                'min_days' => $minDays,
                'position' => $index + 1,
            ]);

            // Także dla sezonów sprzed #19, które miały terminy tylko jako tekst.
            if ($season->periods === []) {
                $season->update(['periods' => array_map(fn (array $days): array => ['from' => $days[0], 'to' => $days[1]], $periods)]);
            }
        }
    }
}
