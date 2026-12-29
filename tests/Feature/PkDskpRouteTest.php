<?php

namespace Tests\Feature;

use App\Models\Dskp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PkDskpRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_pk_dskp_list_uses_the_registered_delete_route(): void
    {
        $user = User::factory()->create(['role' => 'pk']);
        $dskp = Dskp::create([
            'user_id' => $user->id,
            'tajuk' => 'DSKP Matematik Tahun 1',
            'subjek' => 'Matematik',
            'tahun_tingkatan' => 'Tahun 1',
            'fail_path' => 'dskp/matematik.pdf',
        ]);

        $this->withoutExceptionHandling()
            ->actingAs($user)
            ->get('/pk/dskp')
            ->assertOk()
            ->assertSee('data-url="' . route('pk.dskp.destroy', $dskp->id) . '"', false);
    }
}
