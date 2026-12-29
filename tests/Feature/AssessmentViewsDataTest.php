<?php

namespace Tests\Feature;

use App\Models\Pbd;
use App\Models\Student;
use App\Models\TeacherAssignment;
use App\Models\Uasa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AssessmentViewsDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_and_panitia_pbd_and_uasa_views_use_saved_records(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        TeacherAssignment::create([
            'user_id' => $teacher->id,
            'subjek' => 'Bahasa Melayu',
            'tahun' => 5,
            'kelas' => '5 Kilau',
            'sesi' => '2026/2027',
        ]);
        $student = Student::create([
            'nama' => 'Murid Data Sebenar',
            'mykid' => 'ASSESSMENT-TEST-001',
            'darjah_tingkatan' => 'Tahun 5 Kilau',
            'jantina' => 'Perempuan',
        ]);

        Pbd::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'subjek' => 'Bahasa Melayu',
            'sesi' => 'Pertengahan Sesi',
            'tahap_penguasaan' => 2,
            'ulasan' => 'Ulasan rekod sebenar',
        ]);

        Uasa::create([
            'student_id' => $student->id,
            'user_id' => $teacher->id,
            'subjek' => 'Bahasa Melayu',
            'sesi' => 'Akhir Sesi',
            'markah' => 74,
            'gred' => 'B',
        ]);

        foreach (['guru', 'panitia'] as $role) {
            $user = $role === 'guru'
                ? $teacher
                : User::factory()->create(['role' => 'panitia', 'panitia_subjek' => 'Bahasa Melayu']);

            $this->actingAs($user)
                ->get(route('pbd.index'))
                ->assertOk()
                ->assertSee('Murid Data Sebenar')
                ->assertSee('Ulasan rekod sebenar')
                ->assertDontSee('Ahmad Danial bin Rosli');

            $this->get(route('uasa.index'))
                ->assertOk()
                ->assertSee('Murid Data Sebenar')
                ->assertSee('74%')
                ->assertDontSee('Ahmad Danish Bin Rosli');
        }
    }

    public function test_imported_assessments_are_saved_and_used_on_teacher_dashboard(): void
    {
        $teacher = User::factory()->create(['role' => 'guru']);
        $csv = implode("\n", [
            'nama,mykid,kelas,jantina,subjek,sesi_pbd,tahap_penguasaan,ulasan,sesi_uasa,markah_uasa,gred_uasa',
            'Murid Import,IMPORT-TEST-001,Tahun 4 Kilau,Lelaki,Matematik,Pentaksiran Akhir,4,Baik,Akhir Sesi,82,B',
        ]);

        $this->actingAs($teacher)
            ->post(route('pbd.import'), [
                'fail' => UploadedFile::fake()->createWithContent('pentaksiran.csv', $csv),
            ])
            ->assertRedirect(route('pbd.index'))
            ->assertSessionHas('success');

        $student = Student::where('mykid', 'IMPORT-TEST-001')->firstOrFail();
        $this->assertDatabaseHas('pbd', [
            'student_id' => $student->id,
            'tahap_penguasaan' => 4,
            'user_id' => $teacher->id,
        ]);
        $this->assertDatabaseHas('uasa', [
            'student_id' => $student->id,
            'markah' => 82,
            'gred' => 'B',
            'user_id' => $teacher->id,
        ]);

        $this->get(route('guru.dashboard'))
            ->assertOk()
            ->assertSee('67%')
            ->assertSee('82%')
            ->assertSee('Tahun 4 Kilau')
            ->assertSee('66.7', false);
    }

    public function test_panitia_assessments_are_limited_to_registered_subject_and_assigned_teachers(): void
    {
        $panitia = User::factory()->create([
            'role' => 'panitia',
            'panitia_subjek' => 'Matematik',
        ]);
        $mathematicsTeacher = User::factory()->create(['role' => 'guru']);
        TeacherAssignment::create([
            'user_id' => $mathematicsTeacher->id,
            'subjek' => 'Matematik',
            'tahun' => 4,
            'kelas' => '4 Kilau',
            'sesi' => '2026/2027',
        ]);
        $scienceTeacher = User::factory()->create(['role' => 'guru']);
        TeacherAssignment::create([
            'user_id' => $scienceTeacher->id,
            'subjek' => 'Sains',
            'tahun' => 4,
            'kelas' => '4 Kilau',
            'sesi' => '2026/2027',
        ]);
        $unassignedTeacher = User::factory()->create(['role' => 'guru']);

        $students = collect([
            ['nama' => 'Murid Matematik Panitia', 'mykid' => 'PANITIA-MATH-001'],
            ['nama' => 'Murid Subjek Lain', 'mykid' => 'PANITIA-MATH-002'],
            ['nama' => 'Murid Guru Sains', 'mykid' => 'PANITIA-MATH-003'],
            ['nama' => 'Murid Guru Tiada Tugasan', 'mykid' => 'PANITIA-MATH-004'],
        ])->map(fn (array $student) => Student::create($student + [
            'darjah_tingkatan' => 'Tahun 4 Kilau',
            'jantina' => 'Lelaki',
        ]));

        $records = [
            [$students[0], $mathematicsTeacher, 'Matematik', 6, 95, 'A'],
            [$students[1], $mathematicsTeacher, 'Sains', 1, 10, 'E'],
            [$students[2], $scienceTeacher, 'Matematik', 2, 40, 'D'],
            [$students[3], $unassignedTeacher, 'Matematik', 1, 0, 'E'],
        ];

        foreach ($records as [$student, $teacher, $subject, $tp, $mark, $grade]) {
            Pbd::create([
                'student_id' => $student->id,
                'user_id' => $teacher->id,
                'subjek' => $subject,
                'sesi' => 'Pentaksiran Akhir',
                'tahap_penguasaan' => $tp,
            ]);
            Uasa::create([
                'student_id' => $student->id,
                'user_id' => $teacher->id,
                'subjek' => $subject,
                'sesi' => 'Akhir Sesi',
                'markah' => $mark,
                'gred' => $grade,
            ]);
        }

        $this->actingAs($panitia)
            ->get(route('pbd.index', ['subjek' => 'Sains']))
            ->assertOk()
            ->assertSee('Murid Matematik Panitia')
            ->assertDontSee('Murid Subjek Lain')
            ->assertDontSee('Murid Guru Sains')
            ->assertDontSee('Murid Guru Tiada Tugasan')
            ->assertSee('Subjek: Matematik');

        $this->get(route('uasa.index', ['subjek' => 'Sains']))
            ->assertOk()
            ->assertSee('Murid Matematik Panitia')
            ->assertDontSee('Murid Subjek Lain')
            ->assertDontSee('Murid Guru Sains')
            ->assertDontSee('Murid Guru Tiada Tugasan');

        $this->get(route('panitia.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan panitia')
            ->assertSee('Matematik')
            ->assertSee('100%')
            ->assertSee('95%')
            ->assertSee('1 rekod PBD panitia')
            ->assertSee('1 rekod UASA panitia');
    }
}
