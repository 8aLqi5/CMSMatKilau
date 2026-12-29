<?php

namespace Tests\Feature;

use App\Models\Dskp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PkLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_pk_login_opens_the_pk_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'pk@example.com',
            'password' => 'password',
            'role' => 'pk',
        ]);

        Dskp::create([
            'user_id' => $user->id,
            'tajuk' => 'DSKP Matematik Tahun 1',
            'subjek' => 'Matematik',
            'tahun_tingkatan' => 'Tahun 1',
            'fail_path' => 'dskp/matematik.pdf',
        ]);

        $response = $this->followingRedirects()->post(route('login.submit'), [
            'email' => 'pk@example.com',
            'password' => 'password',
            'role' => 'pk',
        ]);

        $response->assertOk()
            ->assertSee('Selamat Bertugas')
            ->assertSee('ketersediaan <strong>1 dokumen DSKP</strong>', false);
    }
}
