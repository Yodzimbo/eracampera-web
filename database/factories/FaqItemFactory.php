<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\FaqGroup;
use App\Enums\PublicationStatus;
use App\Models\FaqItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FaqItem>
 */
class FaqItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group' => FaqGroup::Booking,
            'question' => 'Pytanie '.fake()->unique()->numberBetween(1, 100000).'?',
            'answer' => '<p>Odpowiedź.</p>',
            'status' => PublicationStatus::Published,
        ];
    }
}
