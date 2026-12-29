<?php

namespace App\Http\Controllers;

use App\Models\Pbd;
use App\Models\Student;
use App\Models\Uasa;
use App\Support\AssessmentSpreadsheet;
use App\Support\PanitiaAssessmentScope;
use App\Support\RoleContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class PbdController extends Controller
{
    /**
     * 1. INDEX: Paparkan senarai rekod PBD (Semua user boleh view)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $filters = $request->validate([
            'nama' => ['nullable', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:255'],
            'subjek' => ['nullable', 'string', 'max:100'],
        ]);

        $activeRole = RoleContext::activeRole($request, $user);
        $isPanitia = $activeRole === 'panitia';
        $panitiaSubjek = trim((string) ($user->panitia_subjek ?? ''));
        $pbdQuery = Pbd::query();

        if ($isPanitia) {
            $pbdQuery = PanitiaAssessmentScope::apply($pbdQuery, $panitiaSubjek);
            $subjects = $panitiaSubjek !== '' ? collect([$panitiaSubjek]) : collect();
        } else {
            $subjects = Pbd::query()
                ->select('subjek')
                ->distinct()
                ->orderBy('subjek')
                ->pluck('subjek');
        }

        $classes = $isPanitia
            ? (clone $pbdQuery)
                ->with('student:id,darjah_tingkatan')
                ->get()
                ->pluck('student.darjah_tingkatan')
                ->filter()
                ->unique()
                ->sort()
                ->values()
            : Student::query()
                ->select('darjah_tingkatan')
                ->distinct()
                ->orderBy('darjah_tingkatan')
                ->pluck('darjah_tingkatan');

        $pbd = (clone $pbdQuery)->with(['student', 'user'])
            ->when($filters['nama'] ?? null, function ($query, $name) {
                $query->whereHas('student', fn ($studentQuery) => $studentQuery->where('nama', 'like', '%'.$name.'%'));
            })
            ->when($filters['kelas'] ?? null, function ($query, $class) {
                $query->whereHas('student', fn ($studentQuery) => $studentQuery->where('darjah_tingkatan', $class));
            })
            ->when(!$isPanitia && ($filters['subjek'] ?? null), fn ($query, $subject) => $query->where('subjek', $subject))
            ->latest()
            ->get();

        return match ($activeRole) {
            'pk'       => view('pk.pbd', compact('classes', 'subjects', 'pbd')),
            'panitia'  => view('panitia.pbd', compact('classes', 'subjects', 'pbd', 'panitiaSubjek')),
            default                    => view('guru.pbd', compact('classes', 'subjects', 'pbd')),
        };
    }

    /**
     * Simpan perubahan TP dan ulasan untuk beberapa rekod PBD.
     */
    public function updateBatch(Request $request)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan mengemas kini PBD.');
        }

        $data = $request->validate([
            'nama' => ['nullable', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:255'],
            'records' => ['required', 'array', 'min:1'],
            'records.*.tahap_penguasaan' => ['required', 'integer', 'between:1,6'],
            'records.*.ulasan' => ['nullable', 'string', 'max:255'],
        ]);

        $recordIds = array_keys($data['records']);
        $matchingRecords = Pbd::query()
            ->whereIn('id', $recordIds)
            ->when($data['kelas'] ?? null, fn ($query, $class) => $query->whereHas(
                'student',
                fn ($studentQuery) => $studentQuery->where('darjah_tingkatan', $class)
            ))
            ->when($data['nama'] ?? null, fn ($query, $name) => $query->whereHas(
                'student',
                fn ($studentQuery) => $studentQuery->where('nama', 'like', '%'.$name.'%')
            ))
            ->count();

        if ($matchingRecords !== count($recordIds)) {
            abort(422, 'Sebahagian rekod tidak sepadan dengan kelas yang dipilih.');
        }

        DB::transaction(function () use ($data) {
            foreach ($data['records'] as $recordId => $recordData) {
                Pbd::whereKey($recordId)->update([
                    'tahap_penguasaan' => $recordData['tahap_penguasaan'],
                    'ulasan' => $recordData['ulasan'] ?? null,
                    'user_id' => Auth::id(),
                ]);
            }
        });

        return redirect()->route('pbd.index', array_filter([
            'nama' => $data['nama'] ?? null,
            'kelas' => $data['kelas'] ?? null,
        ], fn ($value) => $value !== null && $value !== ''))
            ->with('success', 'Rekod PBD murid berjaya dikemaskini.');
    }

    public function importAssessments(Request $request)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan memuat naik data pentaksiran.');
        }

        $request->validate([
            'fail' => ['required', 'file', 'max:10240'],
        ]);

        $file = $request->file('fail');
        if (!in_array(strtolower($file->getClientOriginalExtension()), ['csv', 'xlsx'], true)) {
            throw ValidationException::withMessages([
                'fail' => 'Format fail tidak disokong. Gunakan CSV atau Excel .xlsx.',
            ]);
        }

        try {
            $rows = AssessmentSpreadsheet::read($file);
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['fail' => $exception->getMessage()]);
        }

        if ($rows === []) {
            throw ValidationException::withMessages(['fail' => 'Fail tidak mengandungi data murid untuk diimport.']);
        }

        $errors = [];
        $seenStudents = [];
        $seenAssessments = [];
        foreach ($rows as $row) {
            $rowNumber = $row['_row_number'];
            $validator = Validator::make($row, [
                'nama' => ['required', 'string', 'max:255'],
                'mykid' => ['required', 'string', 'max:255'],
                'kelas' => ['required', 'string', 'max:255'],
                'jantina' => ['required', 'in:Lelaki,Perempuan'],
                'subjek' => ['required', 'string', 'max:100'],
                'sesi_pbd' => ['nullable', 'string', 'max:100'],
                'tahap_penguasaan' => ['nullable', 'integer', 'between:1,6'],
                'ulasan' => ['nullable', 'string', 'max:255'],
                'sesi_uasa' => ['nullable', 'string', 'max:100'],
                'markah_uasa' => ['nullable', 'numeric', 'min:0', 'max:100'],
                'gred_uasa' => ['nullable', 'string', 'max:2'],
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $errors[] = "Baris {$rowNumber}: {$message}";
                }
                continue;
            }

            if ($row['tahap_penguasaan'] === null && $row['markah_uasa'] === null) {
                $errors[] = "Baris {$rowNumber}: Isi sekurang-kurangnya Tahap Penguasaan PBD atau Markah UASA.";
            }

            if ($row['markah_uasa'] !== null && $row['gred_uasa'] === null) {
                $errors[] = "Baris {$rowNumber}: Gred UASA diperlukan apabila Markah UASA diisi.";
            }

            $mykidKey = strtolower($row['mykid']);
            $studentIdentity = strtolower(implode('|', [$row['nama'], $row['kelas'], $row['jantina']]));
            if (isset($seenStudents[$mykidKey]) && $seenStudents[$mykidKey]['identity'] !== $studentIdentity) {
                $errors[] = "Baris {$rowNumber}: Maklumat nama, kelas atau jantina bagi MyKid ini bercanggah dengan baris {$seenStudents[$mykidKey]['row']}.";
            } else {
                $seenStudents[$mykidKey] = ['identity' => $studentIdentity, 'row' => $rowNumber];
            }

            if ($row['tahap_penguasaan'] !== null) {
                $assessmentKey = implode('|', [
                    'pbd',
                    $mykidKey,
                    strtolower($row['subjek']),
                    strtolower($row['sesi_pbd'] ?: 'Pentaksiran Berterusan'),
                ]);
                if (isset($seenAssessments[$assessmentKey])) {
                    $errors[] = "Baris {$rowNumber}: Rekod PBD murid, subjek dan sesi yang sama telah disenaraikan pada baris {$seenAssessments[$assessmentKey]}.";
                } else {
                    $seenAssessments[$assessmentKey] = $rowNumber;
                }
            }

            if ($row['markah_uasa'] !== null) {
                $assessmentKey = implode('|', [
                    'uasa',
                    $mykidKey,
                    strtolower($row['subjek']),
                    strtolower($row['sesi_uasa'] ?: 'Akhir Sesi'),
                ]);
                if (isset($seenAssessments[$assessmentKey])) {
                    $errors[] = "Baris {$rowNumber}: Rekod UASA murid, subjek dan sesi yang sama telah disenaraikan pada baris {$seenAssessments[$assessmentKey]}.";
                } else {
                    $seenAssessments[$assessmentKey] = $rowNumber;
                }
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['fail' => $errors]);
        }

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $student = Student::updateOrCreate(
                    ['mykid' => $row['mykid']],
                    [
                        'nama' => $row['nama'],
                        'darjah_tingkatan' => $row['kelas'],
                        'jantina' => $row['jantina'],
                    ]
                );

                if ($row['tahap_penguasaan'] !== null) {
                    Pbd::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'subjek' => $row['subjek'],
                            'sesi' => $row['sesi_pbd'] ?: 'Pentaksiran Berterusan',
                        ],
                        [
                            'user_id' => Auth::id(),
                            'tahap_penguasaan' => $row['tahap_penguasaan'],
                            'ulasan' => $row['ulasan'],
                        ]
                    );
                }

                if ($row['markah_uasa'] !== null) {
                    Uasa::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'subjek' => $row['subjek'],
                            'sesi' => $row['sesi_uasa'] ?: 'Akhir Sesi',
                        ],
                        [
                            'user_id' => Auth::id(),
                            'markah' => $row['markah_uasa'],
                            'gred' => strtoupper($row['gred_uasa']),
                        ]
                    );
                }
            }
        });

        $returnRoute = $request->routeIs('uasa.import') ? 'uasa.index' : 'pbd.index';

        return redirect()->route($returnRoute)
            ->with('success', count($rows).' baris data murid dan pentaksiran berjaya diimport.');
    }

    public function downloadImportTemplate(Request $request)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan memuat turun templat import.');
        }

        return response()->streamDownload(function () {
            $output = fopen('php://output', 'wb');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, AssessmentSpreadsheet::headers(), ',', '"', '');
            fclose($output);
        }, $request->routeIs('uasa.import-template') ? 'templat-uasa.csv' : 'templat-pbd-uasa.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * 2. CREATE: Paparkan borang masukkan TP PBD (Hanya Guru)
     */
    public function create()
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan memasukkan TP PBD.');
        }

        $students = Student::all();
        return view('pbd.create', compact('students'));
    }

    /**
     * 3. STORE: Simpan data TP PBD baharu
     */
    public function store(Request $request)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan memasukkan TP PBD.');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subjek' => 'required|string|max:100',
            'tahap_penguasaan' => 'required|integer|between:1,6', // TP 1 hingga TP 6
            'ulasan' => 'nullable|string|max:255',
        ]);

        Pbd::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'subjek' => $request->subjek,
            ],
            [
                'tahap_penguasaan' => $request->tahap_penguasaan,
                'ulasan' => $request->ulasan,
                'user_id' => auth()->id(),
            ]
        );

        return redirect()->route('pbd.index')->with('success', 'Tahap Penguasaan (TP) PBD berjaya disimpan.');
    }

    /**
     * 4. EDIT: Kemaskini TP PBD (Hanya Guru)
     */
    public function edit(string $id)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan mengedit PBD.');
        }

        $pbd = Pbd::findOrFail($id);
        $students = Student::all();
        return view('pbd.edit', compact('pbd', 'students'));
    }

    /**
     * 5. UPDATE: Simpan perubahan PBD
     */
    public function update(Request $request, string $id)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan mengemas kini PBD.');
        }

        $pbd = Pbd::findOrFail($id);

        $request->validate([
            'subjek' => 'required|string|max:100',
            'tahap_penguasaan' => 'required|integer|between:1,6',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $pbd->update([
            'subjek' => $request->subjek,
            'tahap_penguasaan' => $request->tahap_penguasaan,
            'ulasan' => $request->ulasan,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('pbd.index')->with('success', 'Rekod PBD berjaya dikemaskini.');
    }

    /**
     * 6. DESTROY: Padam rekod PBD (Hanya Guru)
     */
    public function destroy(string $id)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan memadam rekod PBD.');
        }

        $pbd = Pbd::findOrFail($id);
        $pbd->delete();

        return redirect()->route('pbd.index')->with('success', 'Rekod PBD berjaya dipadam.');
    }
}