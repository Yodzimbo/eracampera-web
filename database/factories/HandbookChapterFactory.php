<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\HandbookBlockType;
use App\Enums\PublicationStatus;
use App\Models\HandbookChapter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HandbookChapter>
 */
class HandbookChapterFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 100000);

        return [
            'title' => "Rozdział o sprzęcie {$number}",
            'short_title' => "Sprzęt {$number}",
            'blocks' => [['type' => HandbookBlockType::Text->value, 'title' => 'Włączenie', 'text' => 'Wciśnij przycisk.']],
            'checklist' => [],
            'status' => PublicationStatus::Published,
        ];
    }
}
