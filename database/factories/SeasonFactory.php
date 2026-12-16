<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Season;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Season>
 */
class SeasonFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Sezon '.fake()->unique()->numberBetween(1, 100000),
            'dates_label' => 'listopad–marzec',
            'price_per_day_grosze' => fake()->numberBetween(300, 900) * 100,
            'min_days' => fake()->numberBetween(2, 7),
            'position' => 0,
        ];
    }
}
