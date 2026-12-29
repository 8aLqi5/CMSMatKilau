<?php

namespace Tests\Feature;

use App\Models\Pbd;
use App\Models\Student;
use App\Models\Uasa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PkAssessmentViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pk_pbd_summary_uses_saved_assessment_records(): void
    {
        $pk = User::factory()->create(['role' => 'pk']);
        $teacher = User::factory()->create(['role' => 'guru']);
        $student = Student::create([
            'nama' => 'Murid Rekod PBD',
            'mykid' => 'PBD-TEST-001',
            'darjah_tingkatan' => 'Tahun 5 Kilau',
            'jantina' => 'Lelaki',
        ]);

        Pbd::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'subjek' => 'Matematik',
            'sesi' => 'Pertengahan Sesi',
            'tahap_penguasaan' => 6,
        ]);

        $this->actingAs($pk)
            ->get(route('pbd.index'))
            ->assertOk()
            ->assertSee('Tahun 5 Kilau')
            ->assertSee('data: [0,0,0,0,0,1]', false)
            ->assertSee('100%');
    }

    public function test_pk_uasa_summary_uses_saved_exam_records(): void
    {
        $pk = User::factory()->create(['role' => 'pk']);
        $teacher = User::factory()->create(['role' => 'guru']);
        $student = Student::create([
            'nama' => 'Murid Rekod UASA',
            'mykid' => 'UASA-TEST-001',
            'darjah_tingkatan' => 'Tahun 5 Kilau',
            'jantina' => 'Lelaki',
        ]);

        Uasa::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'subjek' => 'Matematik',
            'sesi' => 'Akhir Sesi',
            'markah' => 92,
            'gred' => 'A',
        ]);

        $this->actingAs($pk)
            ->get(route('uasa.index'))
            ->assertOk()
            ->assertSee('Murid Rekod UASA')
            ->assertSee('92%')
            ->assertSee('Matematik');
    }

    public function test_pk_dashboard_and_assessment_charts_include_all_subjects(): void
    {
        $pk = User::factory()->create(['role' => 'pk']);
        $teacher = User::factory()->create(['role' => 'guru']);
        $assessments = [
            ['subjek' => 'Matematik', 'kelas' => 'Tahun 4 Kilau', 'tp' => 6, 'markah' => 92],
            ['subjek' => 'Sains', 'kelas' => 'Tahun 5 Kilau', 'tp' => 3, 'markah' => 60],
        ];

        foreach ($assessments as $index => $assessment) {
            $student = Student::create([
                'nama' => 'Murid PK '.$assessment['subjek'],
                'mykid' => 'PK-SUBJECT-00'.($index + 1),
                'darjah_tingkatan' => $assessment['kelas'],
                'jantina' => 'Lelaki',
            ]);

            Pbd::create([
                'student_id' => $student->id,
                'user_id' => $teacher->id,
                'subjek' => $assessment['subjek'],
                'sesi' => 'Pentaksiran Akhir',
                'tahap_penguasaan' => $assessment['tp'],
            ]);

            Uasa::create([
                'student_id' => $student->id,
                'user_id' => $teacher->id,
                'subjek' => $assessment['subjek'],
                'sesi' => 'Akhir Sesi',
                'markah' => $assessment['markah'],
                'gred' => $assessment['markah'] >= 80 ? 'A' : 'C',
            ]);
        }

        $this->actingAs($pk)
            ->get(route('pk.dashboard'))
            ->assertOk()
            ->assertSee('2 rekod PBD semua subjek')
            ->assertSee('2 rekod UASA semua subjek')
            ->assertSee('id="pkAssessmentSubjectChart"', false)
            ->assertSee('["Matematik","Sains"]', false)
            ->assertSee('[100,50]', false)
            ->assertSee('[92,60]', false);

        $this->get(route('pbd.index'))
            ->assertOk()
            ->assertSee('id="pkPbdSubjectChart"', false)
            ->assertSee('["Matematik","Sains"]', false)
            ->assertSee('[6,3]', false);

        $this->get(route('uasa.index'))
            ->assertOk()
            ->assertSee('id="uasaSubjectAverageChart"', false)
            ->assertSee('["Matematik","Sains"]', false)
            ->assertSee('[92,60]', false);
    }

    public function test_module_routes_keep_the_selected_role_layout_for_multi_role_users(): void
    {
        $user = User::factory()->create([
            'role' => 'guru,panitia,pk',
            'panitia_subjek' => 'Matematik',
        ]);

        $this->actingAs($user)
            ->get(route('pk.dashboard'))
            ->assertOk()
            ->assertSee('href="'.route('pk.pbd').'"', false)
            ->assertSee('href="'.route('pk.uasa').'"', false);

        $roleRoutes = [
            [route('pk.pbd'), 'pk.pbd'],
            [route('pk.uasa'), 'pk.uasa'],
            [route('pk.rpt'), 'pk.rpt'],
            [route('pk.dskp.index'), 'pk.dskp'],
            [route('panitia.pbd'), 'panitia.pbd'],
            [route('panitia.uasa'), 'panitia.uasa'],
            [route('panitia.rpt'), 'panitia.rpt'],
            [route('panitia.dskp'), 'panitia.dskp'],
            [route('guru.pbd'), 'guru.pbd'],
            [route('guru.uasa'), 'guru.uasa'],
            [route('guru.rpt'), 'guru.rpt'],
            [route('guru.dskp'), 'guru.dskp'],
        ];

        foreach ($roleRoutes as [$url, $view]) {
            $this->get($url)
                ->assertOk()
                ->assertViewIs($view);
        }
    }
}
