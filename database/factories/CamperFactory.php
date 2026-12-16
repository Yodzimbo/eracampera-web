<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\BodyType;
use App\Enums\PublicationStatus;
use App\Models\Camper;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Szkic z samymi polami wymaganymi. Dane potrzebne do publikacji ma stan `published`.
 *
 * @extends Factory<Camper>
 */
class CamperFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 100000);

        return [
            'brand' => 'Marka',
            'model_name' => "Model {$number}",
            'slug' => "model-{$number}",
            'class_key' => "klasa-{$number}",
            'body_type' => fake()->randomElement(BodyType::cases()),
            'units_count' => 1,
            'status' => PublicationStatus::Draft,
            'position' => 0,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (): array => [
            'status' => PublicationStatus::Published,
            'main_photo' => ['path' => 'campers/przyklad.webp', 'alt' => 'Kamper na łące', 'width' => 1600, 'height' => 900],
            'seats' => 4,
            'sleeps' => 4,
            'length_cm' => 741,
            'best_for' => ['rodzina z dziećmi', 'dwie pary'],
            'beds_summary' => 'Dwa pojedyncze łóżka z tyłu.',
        ]);
    }
}
