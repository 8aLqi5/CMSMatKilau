<?php

namespace Database\Factories;

use App\Models\Erph;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Erph>
 */
class ErphFactory extends Factory
{
    protected $model = Erph::class;

    public function definition(): array
    {
        $tarikh = fake()->dateTimeBetween('-30 days', 'now');

        return [
            'user_id' => User::factory()->guru(),
            'tajuk' => fake()->sentence(4),
            'tarikh' => $tarikh->format('Y-m-d'),
            'hari' => fake()->randomElement(['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat']),
            'masa' => fake()->randomElement(['08:00 - 09:00', '09:00 - 10:00', '10:00 - 11:00']),
            'mata_pelajaran' => fake()->randomElement(['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains']),
            'kelas' => fake()->randomElement(['Tahun 4 Kilau', 'Tahun 5 Kilau', 'Tahun 6 Kilau']),
            'standard_kandungan' => fake()->sentence(),
            'standard_pembelajaran' => fake()->sentence(),
            'objektif' => fake()->sentence(),
            'aktiviti' => fake()->paragraph(),
            'refleksi' => fake()->sentence(),
            'catatan' => fake()->optional()->sentence(),
            'fail_path' => null,
            'status' => fake()->randomElement(['Draf', 'Menunggu Semakan', 'Lulus', 'Perlu Pembetulan']),
            'komen' => null,
        ];
    }
}
