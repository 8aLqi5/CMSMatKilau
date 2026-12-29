<?php

namespace Database\Factories;

use App\Models\Pbd;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pbd>
 */
class PbdFactory extends Factory
{
    protected $model = Pbd::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'user_id' => User::factory()->guru(),
            'subjek' => fake()->randomElement(['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains']),
            'sesi' => fake()->randomElement(['Pertengahan Sesi', 'Pentaksiran Akhir']),
            'tahap_penguasaan' => fake()->numberBetween(1, 6),
            'ulasan' => fake()->optional()->sentence(),
        ];
    }
}
