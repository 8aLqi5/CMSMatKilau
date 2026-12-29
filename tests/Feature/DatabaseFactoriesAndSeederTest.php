<?php

namespace Tests\Feature;

use App\Models\Dskp;
use App\Models\Erph;
use App\Models\Pbd;
use App\Models\Rpt;
use App\Models\Student;
use App\Models\TeacherAssignment;
use App\Models\Uasa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseFactoriesAndSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_factories_create_records_with_required_relations(): void
    {
        $teacherAssignment = TeacherAssignment::factory()->create();
        $erph = Erph::factory()->create();
        $pbd = Pbd::factory()->create();
        $uasa = Uasa::factory()->create();
        $rpt = Rpt::factory()->create();
        $dskp = Dskp::factory()->create();

        $this->assertNotNull($teacherAssignment->user);
        $this->assertNotNull($erph->user);
        $this->assertNotNull($pbd->student);
        $this->assertNotNull($pbd->user);
        $this->assertNotNull($uasa->student);
        $this->assertNotNull($uasa->user);
        $this->assertSame($rpt->subjek, $rpt->user->panitia_subjek);
        $this->assertSame('pk', $dskp->user->role);
    }

    public function test_database_seeder_is_repeatable_and_creates_dashboard_demo_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 15);
        $this->assertDatabaseCount('students', 12);
        $this->assertDatabaseCount('teacher_assignments', 12);
        $this->assertDatabaseCount('erph', 12);
        $this->assertDatabaseCount('pbd', 12);
        $this->assertDatabaseCount('uasa', 12);
        $this->assertDatabaseCount('rpt', 3);
        $this->assertDatabaseCount('dskp', 3);

        $this->assertSame(10, User::query()
            ->where('email', 'like', 'guru.rawak.%@example.test')
            ->where('role', 'guru')
            ->count());

        foreach ([
            'ict.demo@example.test',
            'guru.matematik@example.test',
            'panitia.matematik@example.test',
            'pk.demo@example.test',
        ] as $email) {
            $user = User::where('email', $email)->firstOrFail();
            $this->assertTrue(Hash::check('password123', $user->password));
        }

    }
}
