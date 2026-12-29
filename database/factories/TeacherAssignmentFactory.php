<?php

namespace Database\Factories;

use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TeacherAssignment>
 */
class TeacherAssignmentFactory extends Factory
{
    protected $model = TeacherAssignment::class;

    public function definition(): array
    {
        $tahun = fake()->numberBetween(1, 6);

        return [
            'user_id' => User::factory()->guru(),
            'subjek' => fake()->randomElement(['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains']),
            'tahun' => $tahun,
            'kelas' => "Tahun {$tahun} Kilau",
            'sesi' => '2026/2027',
        ];
    }
}
