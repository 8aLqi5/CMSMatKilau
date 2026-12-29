<?php

namespace Database\Seeders;

use App\Models\Dskp;
use App\Models\Erph;
use App\Models\Pbd;
use App\Models\Rpt;
use App\Models\Student;
use App\Models\TeacherAssignment;
use App\Models\Uasa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'balqisnurul967@gmail.com'],
            [
                'name' => 'Nurul Balqis (ICT)',
                'password' => Hash::make('password123'),
                'gred_dg' => null,
                'role' => 'ict',
                'panitia_subjek' => null,
            ]
        );

        if (app()->environment('production')) {
            return;
        }

        $createFixedDemoUser = static function (array $attributes): User {
            $attributes['password'] = Hash::make('password123');

            return User::updateOrCreate(
                ['email' => $attributes['email']],
                User::factory()->raw($attributes)
            );
        };

        $createDemoUser = static function (array $attributes): User {
            $attributes['password'] = Hash::make('password123');

            return User::firstOrCreate(
                ['email' => $attributes['email']],
                User::factory()->raw($attributes)
            );
        };

        $createDemoStudent = static function (array $attributes): Student {
            return Student::firstOrCreate(
                ['mykid' => $attributes['mykid']],
                Student::factory()->raw($attributes)
            );
        };

        $panitia = $createFixedDemoUser([
            'name' => 'Ketua Panitia Matematik Demo',
            'email' => 'panitia.matematik@example.test',
            'role' => 'panitia',
            'panitia_subjek' => 'Matematik',
        ]);
        $createFixedDemoUser([
            'name' => 'Pentadbir ICT Demo',
            'email' => 'ict.demo@example.test',
            'role' => 'ict',
            'panitia_subjek' => null,
        ]);
        $guruMatematik = $createFixedDemoUser([
            'name' => 'Guru Matematik Demo',
            'email' => 'guru.matematik@example.test',
            'role' => 'guru',
            'panitia_subjek' => null,
        ]);
        $pk = $createFixedDemoUser([
            'name' => 'Penolong Kanan Demo',
            'email' => 'pk.demo@example.test',
            'role' => 'pk',
            'panitia_subjek' => null,
        ]);

        $randomTeachers = [];
        for ($number = 1; $number <= 10; $number++) {
            $email = sprintf('guru.rawak.%02d@example.test', $number);
            $randomTeachers[$number] = $createDemoUser([
                'email' => $email,
                'role' => 'guru',
                'panitia_subjek' => null,
            ]);
        }

        $muridTahun4 = $createDemoStudent([
            'nama' => 'Aina Binti Ahmad',
            'mykid' => 'DEMO-MURID-0001',
            'darjah_tingkatan' => 'Tahun 4 Kilau',
            'jantina' => 'Perempuan',
        ]);
        $muridTahun5 = $createDemoStudent([
            'nama' => 'Amir Bin Hassan',
            'mykid' => 'DEMO-MURID-0002',
            'darjah_tingkatan' => 'Tahun 5 Kilau',
            'jantina' => 'Lelaki',
        ]);
        $assignments = [
            [$guruMatematik, 'Matematik', 4, 'Tahun 4 Kilau'],
            [$guruMatematik, 'Matematik', 5, 'Tahun 5 Kilau'],
        ];

        foreach ($assignments as [$teacher, $subject, $year, $class]) {
            TeacherAssignment::firstOrCreate([
                'user_id' => $teacher->id,
                'subjek' => $subject,
                'tahun' => $year,
                'kelas' => $class,
                'sesi' => '2026/2027',
            ]);
        }

        $assessments = [
            [$guruMatematik, $muridTahun4, 'Matematik', 'Pertengahan Sesi', 6, 92, 'A'],
            [$guruMatematik, $muridTahun5, 'Matematik', 'Pertengahan Sesi', 4, 68, 'B'],
        ];

        foreach ($assessments as [$teacher, $student, $subject, $session, $tp, $mark, $grade]) {
            Pbd::firstOrCreate(
                [
                    'user_id' => $teacher->id,
                    'student_id' => $student->id,
                    'subjek' => $subject,
                    'sesi' => $session,
                ],
                ['tahap_penguasaan' => $tp]
            );

            Uasa::firstOrCreate(
                [
                    'user_id' => $teacher->id,
                    'student_id' => $student->id,
                    'subjek' => $subject,
                    'sesi' => 'Akhir Sesi',
                ],
                ['markah' => $mark, 'gred' => $grade]
            );
        }

        $subjects = ['Matematik', 'Sains', 'Bahasa Melayu', 'Bahasa Inggeris'];
        $erphStatuses = ['Lulus', 'Menunggu Semakan', 'Perlu Pembetulan', 'Draf'];

        foreach ($randomTeachers as $number => $teacher) {
            $subject = $subjects[($number - 1) % count($subjects)];
            $year = (($number - 1) % 6) + 1;
            $class = "Tahun {$year} Kilau";
            $student = $createDemoStudent([
                'nama' => 'Murid Demo '.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'mykid' => 'DEMO-GURU-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'darjah_tingkatan' => $class,
                'jantina' => $number % 2 === 0 ? 'Perempuan' : 'Lelaki',
            ]);
            $mark = min(100, 50 + ($number * 5));
            $grade = match (true) {
                $mark >= 80 => 'A',
                $mark >= 65 => 'B',
                $mark >= 50 => 'C',
                default => 'D',
            };

            TeacherAssignment::firstOrCreate([
                'user_id' => $teacher->id,
                'subjek' => $subject,
                'tahun' => $year,
                'kelas' => $class,
                'sesi' => '2026/2027',
            ]);

            Pbd::firstOrCreate(
                [
                    'user_id' => $teacher->id,
                    'student_id' => $student->id,
                    'subjek' => $subject,
                    'sesi' => 'Pertengahan Sesi',
                ],
                ['tahap_penguasaan' => (($number - 1) % 6) + 1]
            );
            Uasa::firstOrCreate(
                [
                    'user_id' => $teacher->id,
                    'student_id' => $student->id,
                    'subjek' => $subject,
                    'sesi' => 'Akhir Sesi',
                ],
                ['markah' => $mark, 'gred' => $grade]
            );

            Erph::firstOrCreate(
                [
                    'user_id' => $teacher->id,
                    'tajuk' => "RPH {$subject} Demo {$number}",
                    'tarikh' => sprintf('2026-11-%02d', $number + 10),
                    'mata_pelajaran' => $subject,
                ],
                [
                    'hari' => 'Isnin',
                    'masa' => '08:00 - 09:00',
                    'kelas' => $class,
                    'standard_kandungan' => 'Kandungan pembelajaran demo',
                    'standard_pembelajaran' => 'Standard pembelajaran demo',
                    'objektif' => 'Murid memahami hasil pembelajaran.',
                    'aktiviti' => 'Aktiviti pembelajaran dan latihan.',
                    'status' => $erphStatuses[($number - 1) % count($erphStatuses)],
                ]
            );
        }

        $erphRecords = [
            [$guruMatematik, 'RPH Matematik Minggu 1', '2026-11-16', 'Matematik', 'Tahun 4 Kilau', 'Lulus'],
            [$guruMatematik, 'RPH Matematik Minggu 2', '2026-11-23', 'Matematik', 'Tahun 5 Kilau', 'Menunggu Semakan'],
        ];

        foreach ($erphRecords as [$teacher, $title, $date, $subject, $class, $status]) {
            Erph::firstOrCreate(
                [
                    'user_id' => $teacher->id,
                    'tajuk' => $title,
                    'tarikh' => $date,
                    'mata_pelajaran' => $subject,
                ],
                [
                    'hari' => 'Isnin',
                    'masa' => '08:00 - 09:00',
                    'kelas' => $class,
                    'standard_kandungan' => 'Kandungan pembelajaran demo',
                    'standard_pembelajaran' => 'Standard pembelajaran demo',
                    'objektif' => 'Murid memahami hasil pembelajaran.',
                    'aktiviti' => 'Aktiviti pembelajaran dan latihan.',
                    'status' => $status,
                ]
            );
        }

        $rptRecords = [
            [$panitia, 'RPT Matematik Tahun 4 Demo', 'Matematik', 'Tahun 4', 'Lulus'],
            [$panitia, 'RPT Matematik Tahun 5 Demo', 'Matematik', 'Tahun 5', 'Menunggu Semakan'],
            [$randomTeachers[2], 'RPT Sains Tahun 4 Demo', 'Sains', 'Tahun 4', 'Published'],
        ];

        foreach ($rptRecords as [$owner, $title, $subject, $year, $status]) {
            Rpt::firstOrCreate(
                [
                    'user_id' => $owner->id,
                    'tajuk' => $title,
                    'subjek' => $subject,
                    'tahun_tingkatan' => $year,
                ],
                [
                    'tahun_akademik' => '2026/2027',
                    'versi' => 'V1.0',
                    'fail_path' => 'rpt/demo/'.str_replace(' ', '-', strtolower($title)).'.pdf',
                    'status' => $status,
                ]
            );
        }

        $dskpRecords = [
            ['DSKP Matematik Tahun 4 Demo', 'Matematik', 'Tahun 4', 'MT04'],
            ['DSKP Matematik Tahun 5 Demo', 'Matematik', 'Tahun 5', 'MT05'],
            ['DSKP Sains Tahun 4 Demo', 'Sains', 'Tahun 4', 'SN04'],
        ];

        foreach ($dskpRecords as [$title, $subject, $year, $code]) {
            Dskp::firstOrCreate(
                [
                    'user_id' => $pk->id,
                    'tajuk' => $title,
                    'subjek' => $subject,
                    'tahun_tingkatan' => $year,
                ],
                [
                    'kod_subjek' => $code,
                    'versi' => 'KSSR Semakan 2017',
                    'fail_path' => 'dskp/demo/'.str_replace(' ', '-', strtolower($title)).'.pdf',
                    'keterangan' => 'Rekod demo untuk pengujian paparan dan analisis.',
                ]
            );
        }
    }
}
