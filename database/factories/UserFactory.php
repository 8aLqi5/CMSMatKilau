<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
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
            'gred_dg' => fake()->randomElement(['DG9', 'DG10', 'DG12']),
            'role' => 'guru',
            'panitia_subjek' => null,
        ];
    }

    public function guru(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'guru',
            'panitia_subjek' => null,
        ]);
    }

    public function panitia(string $subjek = 'Matematik'): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'panitia',
            'panitia_subjek' => $subjek,
        ]);
    }

    public function pk(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'pk',
            'panitia_subjek' => null,
        ]);
    }

    public function ict(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'ict',
            'panitia_subjek' => null,
        ]);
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
}
