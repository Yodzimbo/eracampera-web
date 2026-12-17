<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\InquirySource;
use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'external_ref' => fake()->uuid(),
            'source' => InquirySource::InquiryPage,
            'pickup_date' => '2027-07-10',
            'return_date' => '2027-07-17',
            'flexible_days' => 0,
            'people' => 2,
            'name' => 'Anna Przykładowa',
            'email' => 'anna@example.com',
            'consented_at' => now(),
            'utm' => [],
            'vanyard_status' => InquiryStatus::Pending,
        ];
    }

    /** Zapytanie, z którego usunięto już dane osobowe. */
    public function anonymized(): static
    {
        return $this->state(['name' => null, 'email' => null, 'anonymized_at' => now()]);
    }
}
