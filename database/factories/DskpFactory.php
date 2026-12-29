<?php

namespace Database\Factories;

use App\Models\Dskp;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dskp>
 */
class DskpFactory extends Factory
{
    protected $model = Dskp::class;

    public function definition(): array
    {
        $subjek = fake()->randomElement(['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains']);
        $tahun = fake()->numberBetween(1, 6);

        return [
            'user_id' => User::factory()->pk(),
            'tajuk' => "DSKP {$subjek} Tahun {$tahun}",
            'subjek' => $subjek,
            'tahun_tingkatan' => "Tahun {$tahun}",
            'kod_subjek' => fake()->optional()->bothify('??##'),
            'versi' => 'KSSR Semakan 2017',
            'fail_path' => 'dskp/'.fake()->uuid().'.pdf',
            'keterangan' => fake()->optional()->sentence(),
        ];
    }
}
