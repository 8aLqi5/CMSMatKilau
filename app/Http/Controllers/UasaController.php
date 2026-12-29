<?php

namespace App\Http\Controllers;

use App\Models\Uasa;
use App\Models\Student;
use App\Support\PanitiaAssessmentScope;
use App\Support\RoleContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UasaController extends Controller
{
    /**
     * 1. INDEX: Paparkan senarai keputusan UASA (Semua user boleh view)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $filters = $request->validate([
            'nama' => ['nullable', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:255'],
            'subjek' => ['nullable', 'string', 'max:100'],
            'sesi' => ['nullable', 'string', 'max:100'],
        ]);

        $activeRole = RoleContext::activeRole($request, $user);
        $isPanitia = $activeRole === 'panitia';
        $panitiaSubjek = trim((string) ($user->panitia_subjek ?? ''));
        $uasaQuery = Uasa::query();

        if ($isPanitia) {
            $uasaQuery = PanitiaAssessmentScope::apply($uasaQuery, $panitiaSubjek);
            $subjects = $panitiaSubjek !== '' ? collect([$panitiaSubjek]) : collect();
        } else {
            $subjects = Uasa::query()
                ->select('subjek')
                ->distinct()
                ->orderBy('subjek')
                ->pluck('subjek');
        }

        $classes = $isPanitia
            ? (clone $uasaQuery)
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

        $uasa = (clone $uasaQuery)->with(['student', 'user'])
            ->when($filters['nama'] ?? null, function ($query, $name) {
                $query->whereHas('student', fn ($studentQuery) => $studentQuery->where('nama', 'like', '%'.$name.'%'));
            })
            ->when($filters['kelas'] ?? null, function ($query, $class) {
                $query->whereHas('student', fn ($studentQuery) => $studentQuery->where('darjah_tingkatan', $class));
            })
            ->when(!$isPanitia && ($filters['subjek'] ?? null), fn ($query, $subject) => $query->where('subjek', $subject))
            ->when($filters['sesi'] ?? null, fn ($query, $session) => $query->where('sesi', $session))
            ->latest()
            ->get();

        return match ($activeRole) {
            'pk'      => view('pk.uasa', compact('uasa')),
            'panitia' => view('panitia.uasa', compact('uasa', 'classes', 'subjects', 'panitiaSubjek')),
            default   => view('guru.uasa', compact('uasa', 'classes', 'subjects')),
        };
    }

    /**
     * 2. CREATE: Paparkan borang masukkan markah UASA (Hanya Guru)
     */
    public function create()
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan memasukkan markah UASA.');
        }

        $students = Student::all();
        return view('uasa.create', compact('students'));
    }

    /**
     * 3. STORE: Simpan data markah UASA baharu
     */
    public function store(Request $request)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan memasukkan markah UASA.');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subjek' => 'required|string|max:100',
            'markah' => 'required|numeric|min:0|max:100',
            'gred' => 'required|string|max:5',
        ]);

        Uasa::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'subjek' => $request->subjek,
            ],
            [
                'markah' => $request->markah,
                'gred' => $request->gred,
                'user_id' => auth()->id(),
            ]
        );

        return redirect()->route('uasa.index')->with('success', 'Keputusan UASA berjaya disimpan.');
    }

    /**
     * 4. EDIT: Kemaskini markah UASA (Hanya Guru)
     */
    public function edit(string $id)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan mengedit UASA.');
        }

        $uasa = Uasa::findOrFail($id);
        $students = Student::all();
        return view('uasa.edit', compact('uasa', 'students'));
    }

    /**
     * 5. UPDATE: Simpan perubahan UASA
     */
    public function update(Request $request, string $id)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan mengemas kini UASA.');
        }

        $uasa = Uasa::findOrFail($id);

        $request->validate([
            'subjek' => 'required|string|max:100',
            'markah' => 'required|numeric|min:0|max:100',
            'gred' => 'required|string|max:5',
        ]);

        $uasa->update([
            'subjek' => $request->subjek,
            'markah' => $request->markah,
            'gred' => $request->gred,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('uasa.index')->with('success', 'Keputusan UASA berjaya dikemaskini.');
    }

    /**
     * 6. DESTROY: Padam rekod UASA (Hanya Guru)
     */
    public function destroy(string $id)
    {
        if (!RoleContext::hasRole(auth()->user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan memadam rekod UASA.');
        }

        $uasa = Uasa::findOrFail($id);
        $uasa->delete();

        return redirect()->route('uasa.index')->with('success', 'Keputusan UASA berjaya dipadam.');
    }
}