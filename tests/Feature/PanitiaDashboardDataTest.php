<?php

namespace Tests\Feature;

use App\Models\Erph;
use App\Models\Pbd;
use App\Models\Rpt;
use App\Models\Student;
use App\Models\TeacherAssignment;
use App\Models\Uasa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanitiaDashboardDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_panitia_dashboard_and_teacher_directory_use_subject_database_records(): void
    {
        $panitia = User::factory()->create([
            'role' => 'panitia',
            'panitia_subjek' => 'Matematik',
        ]);
        $teacher = User::factory()->create([
            'name' => 'Guru Panitia Matematik',
            'role' => 'guru,panitia',
        ]);
        $otherSubjectTeacher = User::factory()->create([
            'name' => 'Guru Panitia Sains',
            'role' => 'guru',
        ]);
        $nonTeacher = User::factory()->create([
            'name' => 'Bukan Guru',
            'role' => 'panitia',
        ]);

        foreach ([
            [$teacher, 'Matematik'],
            [$otherSubjectTeacher, 'Sains'],
            [$nonTeacher, 'Matematik'],
        ] as [$assignedUser, $subject]) {
            TeacherAssignment::create([
                'user_id' => $assignedUser->id,
                'subjek' => $subject,
                'tahun' => 4,
                'kelas' => 'Tahun 4 Kilau',
                'sesi' => '2026/2027',
            ]);
        }

        $student = Student::create([
            'nama' => 'Murid Matematik',
            'mykid' => 'PANITIA-DASHBOARD-001',
            'darjah_tingkatan' => 'Tahun 4 Kilau',
            'jantina' => 'Lelaki',
        ]);

        Pbd::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'subjek' => 'Matematik',
            'sesi' => 'Pentaksiran Akhir',
            'tahap_penguasaan' => 6,
        ]);
        Uasa::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'subjek' => 'Matematik',
            'sesi' => 'Akhir Sesi',
            'markah' => 90,
            'gred' => 'A',
        ]);
        Rpt::create([
            'user_id' => $teacher->id,
            'tajuk' => 'RPT Matematik Diluluskan',
            'subjek' => 'Matematik',
            'tahun_tingkatan' => 'Tahun 4',
            'fail_path' => 'rpt/matematik.pdf',
            'status' => 'Lulus',
        ]);
        Rpt::create([
            'user_id' => $teacher->id,
            'tajuk' => 'RPT Matematik Menunggu',
            'subjek' => 'Matematik',
            'tahun_tingkatan' => 'Tahun 4',
            'fail_path' => 'rpt/matematik-menunggu.pdf',
            'status' => 'Menunggu Semakan',
        ]);
        Erph::create([
            'user_id' => $teacher->id,
            'tajuk' => 'eRPH Matematik',
            'tarikh' => '2026-11-30',
            'mata_pelajaran' => 'Matematik',
            'status' => 'Menunggu Semakan',
        ]);

        $dashboard = $this->actingAs($panitia)
            ->get(route('panitia.dashboard'))
            ->assertOk()
            ->assertViewIs('panitia.dashboard');

        $this->assertSame(1, $dashboard->viewData('totalGuruPanitia'));
        $this->assertSame(['Guru Panitia Matematik'], $dashboard->viewData('senaraiGuruPanitia'));
        $this->assertSame([100], $dashboard->viewData('pbdGuru'));
        $this->assertSame([100], $dashboard->viewData('kadarHantarErph'));
        $this->assertSame([null, null, null, 100.0, null, null], $dashboard->viewData('pbdData'));
        $this->assertSame([null, null, null, 90.0, null, null], $dashboard->viewData('uasaData'));
        $this->assertSame(1, $dashboard->viewData('totalPbdRecords'));
        $this->assertSame(1, $dashboard->viewData('totalUasaRecords'));
        $this->assertSame(1, $dashboard->viewData('rptDisahkan'));
        $this->assertSame(1, $dashboard->viewData('rptMenunggu'));

        $directory = $this->get(route('panitia.guru'))
            ->assertOk()
            ->assertViewIs('panitia.guru')
            ->assertSee('Guru Panitia Matematik')
            ->assertSee('Menunggu Semakan');

        $this->assertCount(1, $directory->viewData('senaraiGuru'));
        $this->assertSame('Menunggu Semakan', $directory->viewData('erphStatusByUser')[$teacher->id]);
    }
}
