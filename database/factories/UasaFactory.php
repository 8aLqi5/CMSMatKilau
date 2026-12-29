<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\Uasa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Uasa>
 */
class UasaFactory extends Factory
{
    protected $model = Uasa::class;

    public function definition(): array
    {
        $markah = fake()->randomFloat(2, 0, 100);
        $gred = match (true) {
            $markah >= 80 => 'A',
            $markah >= 65 => 'B',
            $markah >= 50 => 'C',
            $markah >= 40 => 'D',
            default => 'E',
        };

        return [
            'student_id' => Student::factory(),
            'user_id' => User::factory()->guru(),
            'subjek' => fake()->randomElement(['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains']),
            'sesi' => fake()->randomElement(['Pertengahan Sesi', 'Akhir Sesi']),
            'markah' => $markah,
            'gred' => $gred,
        ];
    }
}
