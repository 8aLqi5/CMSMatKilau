<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErphRoleRoutingTest extends TestCase
{
    use RefreshDatabase;

    public function test_erph_sidebar_routes_render_the_selected_role_for_multi_role_users(): void
    {
        $user = User::factory()->create([
            'role' => 'guru,panitia,pk',
            'panitia_subjek' => 'Matematik',
        ]);

        $this->actingAs($user)
            ->get(route('guru.erph'))
            ->assertOk()
            ->assertViewIs('guru.erph')
            ->assertSee('href="'.route('guru.erph').'"', false);

        $this->get(route('panitia.erph'))
            ->assertOk()
            ->assertViewIs('panitia.erph');

        $this->get(route('pk.erph'))
            ->assertOk()
            ->assertViewIs('pk.erph');
    }
}
