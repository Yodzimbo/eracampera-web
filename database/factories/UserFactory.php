<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Konto obsługi z dostępem do panelu i z dodaną aplikacją z kodami, bez której panel nic nie pokaże (D121).
     */
    public function staff(): static
    {
        return $this->state(['is_staff' => true, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    /**
     * Konto, które przy następnym logowaniu musi dodać aplikację z kodami.
     */
    public function withoutTwoFactor(): static
    {
        return $this->state(['app_authentication_secret' => null, 'app_authentication_recovery_codes' => null]);
    }
}
