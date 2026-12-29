<?php

namespace Database\Factories;

use App\Models\Rpt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rpt>
 */
class RptFactory extends Factory
{
    protected $model = Rpt::class;

    public function definition(): array
    {
        $subjek = fake()->randomElement(['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains']);

        return [
            'user_id' => User::factory()->panitia($subjek),
            'tajuk' => "RPT {$subjek}",
            'subjek' => $subjek,
            'tahun_tingkatan' => fake()->randomElement(['Tahun 4', 'Tahun 5', 'Tahun 6']),
            'tahun_akademik' => '2026/2027',
            'versi' => 'V1.0',
            'fail_path' => 'rpt/'.fake()->uuid().'.pdf',
            'status' => fake()->randomElement(['Menunggu Semakan', 'Lulus', 'Perlu Pembetulan', 'Published']),
            'komen' => null,
        ];
    }
}
