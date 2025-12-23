<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 *
 * Factory used by tests and seeders to create `User` model instances.
 */
class UserFactory extends Factory
{
    /**
     * Cached hashed password used across factory instances to avoid
     * re-hashing the same password repeatedly during large test runs.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     * Returns a set of attributes used to populate new `User` instances.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            // Use a stable password for tests; hashed once and reused.
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            // Populate two-factor fields by default; tests can opt-out.
            'two_factor_secret' => Str::random(10),
            'two_factor_recovery_codes' => Str::random(10),
            'two_factor_confirmed_at' => now(),
        ];
    }

    /**
     * Helper state: mark the user's email as unverified.
     * Usage: `User::factory()->unverified()->create()`
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Helper state: indicate the user does not have two-factor configured.
     * Usage: `User::factory()->withoutTwoFactor()->create()`
     */
    public function withoutTwoFactor(): static
    {
        return $this->state(fn (array $attributes) => [
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);
    }
}
