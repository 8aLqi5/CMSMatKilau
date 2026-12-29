<?php

namespace App\Http\Controllers;

use App\Models\Dskp;
use App\Models\Pbd;
use App\Models\PbdStandard;
use App\Models\PbdStandardScore;
use App\Models\Student;
use App\Models\Uasa;
use App\Support\AssessmentSpreadsheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class PentaksiranController extends Controller
{
    /**
     * 1. INDEX: Paparkan senarai murid berserta rekod pentaksiran (Semua user boleh view)
     */
    public function index(Request $request)
    {
        $classes = Student::query()
            ->select('darjah_tingkatan')
            ->distinct()
            ->orderBy('darjah_tingkatan')
            ->pluck('darjah_tingkatan');

        $classYears = $classes->mapWithKeys(fn ($class) => [$class => $this->yearForClass($class)]);
        $years = $classYears->filter()->values()
            ->merge(Dskp::query()->select('tahun_tingkatan')->distinct()->pluck('tahun_tingkatan'))
            ->merge(PbdStandard::query()->select('tahun_tingkatan')->distinct()->pluck('tahun_tingkatan'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $subjects = Pbd::query()->select('subjek')->distinct()->pluck('subjek')
            ->merge(Uasa::query()->select('subjek')->distinct()->pluck('subjek'))
            ->merge(Dskp::query()->select('subjek')->distinct()->pluck('subjek'))
            ->merge(PbdStandard::query()->select('subjek')->distinct()->pluck('subjek'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($subjects->isEmpty()) {
            $subjects->push('Bahasa Melayu');
        }

        $assessments = collect(['Pentaksiran Berterusan', 'Pertengahan Sesi', 'Akhir Sesi'])
            ->merge(Pbd::query()->select('sesi')->distinct()->pluck('sesi'))
            ->merge(PbdStandardScore::query()->select('pentaksiran')->distinct()->pluck('pentaksiran'))
            ->filter()
            ->unique()
            ->values();

        $filters = $request->validate([
            'kelas' => ['nullable', 'string', Rule::in($classes)],
            'subjek' => ['nullable', 'string', Rule::in($subjects)],
            'tahun' => ['nullable', 'string', Rule::in($years)],
            'pentaksiran' => ['nullable', 'string', Rule::in($assessments)],
            'sesi' => ['nullable', 'string', Rule::in($assessments)],
        ]);

        $kelasFilter = $filters['kelas'] ?? null;
        $tahun = $filters['tahun']
            ?? ($kelasFilter ? $classYears->get($kelasFilter) : null)
            ?? $years->first();
        $kelasForYear = $classYears->search(fn ($classYear) => $classYear === $tahun);
        $kelas = $filters['kelas'] ?? ($kelasForYear !== false ? $kelasForYear : $classes->first());
        $subjek = $filters['subjek'] ?? $subjects->first();
        $pentaksiran = $filters['pentaksiran'] ?? $filters['sesi'] ?? 'Pentaksiran Berterusan';

        $students = Student::query()
            ->when($kelas, fn ($query) => $query->where('darjah_tingkatan', $kelas))
            ->orderBy('nama')
            ->get();

        $standards = PbdStandard::query()
            ->where('subjek', $subjek)
            ->where('tahun_tingkatan', $tahun)
            ->orderBy('id')
            ->get();
        $scores = PbdStandardScore::query()
            ->whereIn('student_id', $students->pluck('id'))
            ->whereIn('pbd_standard_id', $standards->pluck('id'))
            ->where('pentaksiran', $pentaksiran)
            ->get()
            ->keyBy(fn ($score) => $score->student_id.':'.$score->pbd_standard_id);
        $sesi = $pentaksiran;

        return view('guru.pentaksiran', compact(
            'students',
            'classes',
            'classYears',
            'subjects',
            'years',
            'assessments',
            'standards',
            'scores',
            'kelas',
            'subjek',
            'tahun',
            'pentaksiran',
            'sesi'
        ));
    }

    public function storeStandard(Request $request)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'subjek' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'string', 'max:50'],
            'standard_pembelajaran' => ['required', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:255'],
            'pentaksiran' => ['nullable', 'string', 'max:100'],
        ]);

        PbdStandard::firstOrCreate([
            'subjek' => $data['subjek'],
            'tahun_tingkatan' => $data['tahun'],
            'standard_pembelajaran' => trim($data['standard_pembelajaran']),
        ]);

        return $this->redirectToPbd($data)->with('success', 'Standard pembelajaran berjaya ditambah.');
    }

    public function saveStandardScores(Request $request)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'kelas' => ['required', 'string', 'max:255'],
            'subjek' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'string', 'max:50'],
            'pentaksiran' => ['required', 'string', 'max:100'],
            'scores' => ['nullable', 'array'],
            'scores.*' => ['array'],
            'scores.*.*' => ['nullable', 'integer', 'between:1,6'],
        ]);

        $studentIds = collect($data['scores'] ?? [])->flatMap(fn ($row) => array_keys($row))->unique();
        $matchingStudents = Student::query()
            ->where('darjah_tingkatan', $data['kelas'])
            ->whereIn('id', $studentIds)
            ->count();
        $standardIds = array_keys($data['scores'] ?? []);
        $matchingStandards = PbdStandard::query()
            ->whereIn('id', $standardIds)
            ->where('subjek', $data['subjek'])
            ->where('tahun_tingkatan', $data['tahun'])
            ->count();

        if ($matchingStudents !== $studentIds->count() || $matchingStandards !== count($standardIds)) {
            abort(422, 'Rekod murid atau standard pembelajaran tidak sepadan dengan pilihan semasa.');
        }

        DB::transaction(function () use ($data) {
            foreach ($data['scores'] ?? [] as $standardId => $studentScores) {
                foreach ($studentScores as $studentId => $level) {
                    $key = [
                        'student_id' => $studentId,
                        'pbd_standard_id' => $standardId,
                        'pentaksiran' => $data['pentaksiran'],
                    ];

                    if ($level === null || $level === '') {
                        PbdStandardScore::where($key)->delete();

                        continue;
                    }

                    PbdStandardScore::updateOrCreate($key, [
                        'user_id' => Auth::id(),
                        'tahap_penguasaan' => $level,
                    ]);
                }
            }
        });

        return $this->redirectToPbd($data)->with('success', 'Markah PBD semua murid berjaya disimpan.');
    }

    public function importStandardScores(Request $request)
    {
        $this->ensureGuru();

        $data = $request->validate([
            'fail' => ['required', 'file', 'max:10240'],
            'kelas' => ['required', 'string', 'max:255'],
            'subjek' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'string', 'max:50'],
            'pentaksiran' => ['required', 'string', 'max:100'],
        ]);

        $file = $request->file('fail');
        if (! in_array(strtolower($file->getClientOriginalExtension()), ['csv', 'xlsx'], true)) {
            throw ValidationException::withMessages([
                'fail' => 'Format fail tidak disokong. Gunakan CSV atau Excel .xlsx.',
            ]);
        }

        $headers = ['mykid', 'nama', 'kelas', 'subjek', 'tahun', 'pentaksiran', 'standard_pembelajaran', 'tahap_penguasaan'];
        try {
            $rows = AssessmentSpreadsheet::read($file, $headers);
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['fail' => $exception->getMessage()]);
        }

        $studentsByMyKid = Student::query()
            ->where('darjah_tingkatan', $data['kelas'])
            ->whereIn('mykid', collect($rows)->pluck('mykid')->filter()->unique())
            ->get()
            ->keyBy('mykid');
        $standardsByName = PbdStandard::query()
            ->where('subjek', $data['subjek'])
            ->where('tahun_tingkatan', $data['tahun'])
            ->whereIn('standard_pembelajaran', collect($rows)->pluck('standard_pembelajaran')->filter()->unique())
            ->get()
            ->keyBy('standard_pembelajaran');

        $errors = [];
        $seen = [];
        $prepared = [];
        foreach ($rows as $row) {
            $rowNumber = $row['_row_number'];
            $validator = Validator::make($row, [
                'mykid' => ['required', 'string', 'max:255'],
                'nama' => ['required', 'string', 'max:255'],
                'kelas' => ['required', 'string', 'max:255'],
                'subjek' => ['required', 'string', 'max:100'],
                'tahun' => ['required', 'string', 'max:50'],
                'pentaksiran' => ['required', 'string', 'max:100'],
                'standard_pembelajaran' => ['required', 'string', 'max:255'],
                'tahap_penguasaan' => ['required', 'integer', 'between:1,6'],
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $errors[] = "Baris {$rowNumber}: {$message}";
                }

                continue;
            }

            foreach (['kelas', 'subjek', 'tahun', 'pentaksiran'] as $filter) {
                $expected = $filter === 'tahun' ? $data['tahun'] : $data[$filter];
                if ($row[$filter] !== $expected) {
                    $errors[] = "Baris {$rowNumber}: Nilai {$filter} tidak sepadan dengan penapis yang dipilih.";
                }
            }

            $student = $studentsByMyKid->get($row['mykid']);
            $standard = $standardsByName->get($row['standard_pembelajaran']);

            if (! $student || $student->nama !== $row['nama']) {
                $errors[] = "Baris {$rowNumber}: Murid tidak dijumpai atau tidak sepadan dengan kelas.";

                continue;
            }
            if (! $standard) {
                $errors[] = "Baris {$rowNumber}: Standard pembelajaran tidak berdaftar bagi subjek dan tahun ini.";

                continue;
            }

            $key = $student->id.':'.$standard->id;
            if (isset($seen[$key])) {
                $errors[] = "Baris {$rowNumber}: Rekod murid dan standard yang sama berulang pada baris {$seen[$key]}.";

                continue;
            }
            $seen[$key] = $rowNumber;
            $prepared[] = [
                'student_id' => $student->id,
                'pbd_standard_id' => $standard->id,
                'tahap_penguasaan' => (int) $row['tahap_penguasaan'],
            ];
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['fail' => $errors]);
        }
        if ($prepared === []) {
            throw ValidationException::withMessages(['fail' => 'Fail tidak mengandungi rekod markah untuk diimport.']);
        }

        DB::transaction(function () use ($prepared, $data) {
            foreach ($prepared as $score) {
                PbdStandardScore::updateOrCreate(
                    [
                        'student_id' => $score['student_id'],
                        'pbd_standard_id' => $score['pbd_standard_id'],
                        'pentaksiran' => $data['pentaksiran'],
                    ],
                    [
                        'user_id' => Auth::id(),
                        'tahap_penguasaan' => $score['tahap_penguasaan'],
                    ]
                );
            }
        });

        return $this->redirectToPbd($data)->with('success', count($prepared).' rekod markah berjaya diimport.');
    }

    public function downloadStandardTemplate(Request $request)
    {
        $this->ensureGuru();
        $filters = $request->validate([
            'kelas' => ['required', 'string', 'max:255'],
            'subjek' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'string', 'max:50'],
            'pentaksiran' => ['required', 'string', 'max:100'],
        ]);

        $students = Student::where('darjah_tingkatan', $filters['kelas'])->orderBy('nama')->get();
        $standards = PbdStandard::where('subjek', $filters['subjek'])
            ->where('tahun_tingkatan', $filters['tahun'])
            ->orderBy('id')
            ->get();

        return response()->streamDownload(function () use ($students, $standards, $filters) {
            $output = fopen('php://output', 'wb');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['mykid', 'nama', 'kelas', 'subjek', 'tahun', 'pentaksiran', 'standard_pembelajaran', 'tahap_penguasaan'], ',', '"', '');
            foreach ($students as $student) {
                foreach ($standards as $standard) {
                    fputcsv($output, [
                        $student->mykid,
                        $student->nama,
                        $filters['kelas'],
                        $filters['subjek'],
                        $filters['tahun'],
                        $filters['pentaksiran'],
                        $standard->standard_pembelajaran,
                        '',
                    ], ',', '"', '');
                }
            }
            fclose($output);
        }, 'templat-kemasukan-markah-pbd.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function ensureGuru(): void
    {
        if (strtolower(trim(auth()->user()->role)) !== 'guru') {
            abort(403, 'Hanya guru sahaja yang dibenarkan mengurus markah PBD.');
        }
    }

    private function redirectToPbd(array $data)
    {
        return redirect()->route('pentaksiran.index', [
            'kelas' => $data['kelas'] ?? null,
            'subjek' => $data['subjek'] ?? null,
            'tahun' => $data['tahun'] ?? null,
            'pentaksiran' => $data['pentaksiran'] ?? null,
        ]);
    }

    private function yearForClass(string $class): ?string
    {
        if (preg_match('/\b(tingkatan|tahun)\s+\d+\b/i', $class, $matches)) {
            return ucwords(strtolower($matches[0]));
        }
        if (preg_match('/\d+/', $class, $matches)) {
            return 'Tahun '.$matches[0];
        }

        return null;
    }

    /**
     * 2. EDIT PBD: Paparkan borang kemaskini Tahap Penguasaan (TP) PBD (Khusus untuk Guru)
     */
    public function editPbd($studentId)
    {
        if (auth()->user()->role !== 'guru') {
            abort(403, 'Hanya guru sahaja yang dibenarkan mengemas kini TP PBD.');
        }

        $student = Student::with('pbds')->findOrFail($studentId);

        return view('pentaksiran.edit-pbd', compact('student'));
    }

    /**
     * 3. UPDATE PBD: Simpan atau kemaskini TP PBD murid
     */
    public function updatePbdBatch(Request $request)
    {
        if (strtolower(trim(auth()->user()->role)) !== 'guru') {
            abort(403, 'Hanya guru sahaja yang dibenarkan mengemas kini TP PBD.');
        }

        $data = $request->validate([
            'kelas' => ['required', 'string', 'max:255'],
            'subjek' => ['required', 'string', 'max:100'],
            'sesi' => ['required', 'string', 'max:100'],
            'students' => ['nullable', 'array'],
            'students.*.tahap_penguasaan' => ['required', 'integer', 'between:1,6'],
        ]);

        $studentIds = array_keys($data['students'] ?? []);
        $matchingStudents = Student::query()
            ->where('darjah_tingkatan', $data['kelas'])
            ->whereIn('id', $studentIds)
            ->count();

        if ($matchingStudents !== count($studentIds)) {
            abort(422, 'Rekod murid tidak sepadan dengan kelas yang dipilih.');
        }

        DB::transaction(function () use ($data) {
            foreach ($data['students'] ?? [] as $studentId => $studentData) {
                Pbd::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'subjek' => $data['subjek'],
                        'sesi' => $data['sesi'],
                    ],
                    [
                        'user_id' => Auth::id(),
                        'tahap_penguasaan' => $studentData['tahap_penguasaan'],
                    ]
                );
            }
        });

        return redirect()->route('pentaksiran.index', [
            'kelas' => $data['kelas'],
            'subjek' => $data['subjek'],
            'sesi' => $data['sesi'],
        ])->with('success', 'Semua perubahan Tahap Penguasaan (TP) PBD berjaya disimpan.');
    }

    /**
     * 4. EDIT UASA: Paparkan borang kemaskini keputusan UASA (Khusus untuk Guru)
     */
    public function editUasa($studentId)
    {
        if (auth()->user()->role !== 'guru') {
            abort(403, 'Hanya guru sahaja yang dibenarkan mengemas kini keputusan UASA.');
        }

        $student = Student::with('uasas')->findOrFail($studentId);

        return view('pentaksiran.edit-uasa', compact('student'));
    }

    /**
     * 5. UPDATE UASA: Simpan atau kemaskini markah dan gred UASA murid
     */
    public function updateUasa(Request $request, $studentId)
    {
        if (auth()->user()->role !== 'guru') {
            abort(403, 'Hanya guru sahaja yang dibenarkan mengemas kini keputusan UASA.');
        }

        $request->validate([
            'subjek' => 'required|string|max:100',
            'markah' => 'required|numeric|min:0|max:100',
            'gred' => 'required|string|max:5',
        ]);

        Uasa::updateOrCreate(
            [
                'student_id' => $studentId,
                'subjek' => $request->subjek,
            ],
            [
                'markah' => $request->markah,
                'gred' => $request->gred,
                'user_id' => auth()->id(),
            ]
        );

        return redirect()->route('pentaksiran.index')->with('success', 'Keputusan UASA berjaya dikemaskini.');
    }

    public function storeStudent(Request $request)
    {
        if (strtolower(trim(auth()->user()->role)) !== 'guru') {
            abort(403, 'Hanya guru sahaja yang dibenarkan mendaftarkan murid.');
        }

        $request->validate([
            'nama_murid' => 'required|string|max:255',
            'mykid' => 'required|unique:students,mykid',
            'kelas' => 'required|string|max:255',
            'jantina' => 'required|in:Lelaki,Perempuan',
        ]);

        Student::create([
            'nama' => $request->nama_murid,
            'mykid' => $request->mykid,
            'darjah_tingkatan' => $request->kelas,
            'jantina' => $request->jantina,
        ]);

        return redirect()->back()->with('success', 'Murid berjaya didaftarkan.');
    }
}
