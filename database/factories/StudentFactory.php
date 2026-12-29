<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'mykid' => fake()->unique()->numerify('##########'),
            'darjah_tingkatan' => fake()->randomElement([
                'Tahun 1 Kilau',
                'Tahun 2 Kilau',
                'Tahun 3 Kilau',
                'Tahun 4 Kilau',
                'Tahun 5 Kilau',
                'Tahun 6 Kilau',
            ]),
            'jantina' => fake()->randomElement(['Lelaki', 'Perempuan']),
        ];
    }
}
