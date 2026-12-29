<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IctDashboardDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_ict_dashboard_counts_database_accounts_and_each_assigned_role(): void
    {
        $ict = User::factory()->create([
            'name' => 'Akaun ICT',
            'role' => 'ict',
            'email_verified_at' => now(),
        ]);
        User::factory()->create([
            'name' => 'Guru Biasa',
            'role' => 'guru',
            'email_verified_at' => now(),
        ]);
        User::factory()->create([
            'name' => 'Guru Ketua Panitia',
            'role' => 'guru,panitia',
            'email_verified_at' => null,
        ]);
        User::factory()->create([
            'name' => 'PK ICT',
            'role' => 'pk,ict',
            'email_verified_at' => null,
        ]);
        User::factory()->create([
            'name' => 'Ketua Panitia',
            'role' => 'panitia',
            'email_verified_at' => null,
        ]);

        $response = $this->actingAs($ict)
            ->get(route('ict.dashboard'))
            ->assertOk()
            ->assertSee('5 akaun berdaftar')
            ->assertSee('["Guru","Panitia","PK","ICT"]', false)
            ->assertSee('[2,2,1,2]', false);

        $this->assertSame(5, $response->viewData('jumlahAkaunBerdaftar'));
        $this->assertSame(5, $response->viewData('akaunAktif'));
        $this->assertSame(2, $response->viewData('guruMengajar'));
        $this->assertSame(2, $response->viewData('akaunPentadbir'));
        $this->assertSame(2, $response->viewData('verifiedCount'));
        $this->assertSame(3, $response->viewData('unverifiedCount'));
    }

    public function test_ict_user_management_lists_database_accounts_without_a_filter(): void
    {
        $ict = User::factory()->create(['role' => 'ict']);
        $teacher = User::factory()->create([
            'name' => 'Guru Dalam Database',
            'role' => 'guru',
        ]);

        $this->actingAs($ict)
            ->get(route('ict.users.index'))
            ->assertOk()
            ->assertSee($teacher->name)
            ->assertSee($teacher->email)
            ->assertSee('Memaparkan akaun terkini daripada pangkalan data.');
    }
}
