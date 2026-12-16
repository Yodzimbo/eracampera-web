<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\IncludedItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IncludedItem>
 */
class IncludedItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Pozycja '.fake()->unique()->numberBetween(1, 100000),
        ];
    }
}
