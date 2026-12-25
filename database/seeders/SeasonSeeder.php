<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Season;
use Illuminate\Database\Seeder;

/**
 * Ceny, terminy i minima ustalone przez właścicielkę 2026-12-14. Wielkanoc należy do sezonu średniego.
 */
class SeasonSeeder extends Seeder
{
    public function run(): void
    {
        $seasons = [
            ['Sezon niski', [['11-01', '12-22'], ['01-07', '03-31']], 400_00, 3],
            ['Sezon średni', [['04-01', '04-28'], ['05-06', '06-14'], ['09-01', '10-31'], ['12-23', '01-06']], 550_00, 5],
            ['Sezon wysoki', [['06-15', '08-31'], ['04-29', '05-05', 'majówka', 4]], 695_00, 7],
        ];

        foreach ($seasons as $index => [$name, $periods, $price, $minDays]) {
            $season = Season::query()->firstOrCreate(['name' => $name], [
                'price_per_day_grosze' => $price,
                'min_days' => $minDays,
                'includes_easter' => $name === 'Sezon średni',
                'position' => $index + 1,
            ]);

            // Także dla sezonów sprzed #19, które miały terminy tylko jako tekst.
            if ($season->periods === []) {
                $season->update(['periods' => array_map(fn (array $days): array => ['from' => $days[0], 'to' => $days[1], 'name' => $days[2] ?? null, 'min_days' => $days[3] ?? null], $periods)]);
            }
        }
    }
}
