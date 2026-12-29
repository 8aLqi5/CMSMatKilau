<?php

namespace App\Http\Controllers;

use App\Models\Dskp;
use App\Support\RoleContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DskpController extends Controller
{
    /**
     * Semakan kebenaran khusus Penolong Kanan (PK)
     */
    private function isPk(): bool
    {
        $user = Auth::user();

        return $user && RoleContext::hasRole($user, 'pk');
    }

    /**
     * 1. READ: Semua role (PK, Panitia, Guru) boleh lihat senarai DSKP
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $role = RoleContext::activeRole($request, $user);
        $isPk = $role === 'pk' && $this->isPk();

        $subjek = trim((string) ($request->input('subjek') ?? $request->input('mata_pelajaran') ?? ''));
        $adaFilter = $isPk || $request->anyFilled(['subjek', 'mata_pelajaran', 'tahun', 'q', 'search', 'edisi', 'versi']);

        if ($adaFilter) {
            $query = Dskp::latest();

            if ($request->filled('tahun')) {
                $tahunMengikutTahap = [
                    'Tahap 1' => ['Tahun 1', 'Tahun 2', 'Tahun 3', '1', '2', '3'],
                    'Tahap 2' => ['Tahun 4', 'Tahun 5', 'Tahun 6', '4', '5', '6'],
                ];

                if (isset($tahunMengikutTahap[$request->tahun])) {
                    $query->whereIn('tahun_tingkatan', $tahunMengikutTahap[$request->tahun]);
                } else {
                    $query->where('tahun_tingkatan', 'like', "%{$request->tahun}%");
                }
            }

            if ($subjek !== '') {
                $query->where('subjek', 'like', "%{$subjek}%");
            }

            $keyword = $request->input('q') ?? $request->input('search');
            if (!empty($keyword)) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('tajuk', 'like', "%{$keyword}%")
                      ->orWhere('kod_subjek', 'like', "%{$keyword}%");
                });
            }

            $versi = $request->input('edisi') ?? $request->input('versi');
            if (!empty($versi)) {
                $query->where('versi', 'like', "%{$versi}%");
            }

            $dskp = $query->get();
        } else {
            $dskp = collect();
        }

        return match ($role) {
            'pk'       => view('pk.dskp', compact('dskp', 'adaFilter')),
            'panitia'  => view('panitia.dskp', compact('dskp', 'adaFilter')),
            default                    => view('guru.dskp', compact('dskp', 'adaFilter')),
        };
    }

    /**
     * 2. CREATE: HANYA PENOLONG KANAN (PK)
     */
    public function create()
    {
        if (!$this->isPk()) {
            abort(403, 'Hanya Penolong Kanan (PK) dibenarkan menambah DSKP.');
        }

        return view('pk.dskp-create');
    }

    /**
     * 3. STORE: HANYA PENOLONG KANAN (PK)
     */
    public function store(Request $request)
    {
        if (!$this->isPk()) {
            abort(403, 'Hanya Penolong Kanan (PK) dibenarkan memuat naik DSKP.');
        }

        $request->validate([
            'mata_pelajaran' => 'required|string|max:100',
            'tahun'          => 'required|string',
            'dokumen_dskp'   => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:15360',
        ], [
            'mata_pelajaran.required' => 'Sila pilih mata pelajaran.',
            'tahun.required'          => 'Sila pilih tahun.',
            'dokumen_dskp.required'   => 'Sila muat naik fail dokumen DSKP.',
            'dokumen_dskp.max'        => 'Saiz fail tidak boleh melebihi 15MB.',
        ]);

        $filePath = $request->file('dokumen_dskp')->store('dskp_files', 'public');

        Dskp::create([
            'user_id'         => Auth::id(),
            'tajuk'           => $request->tajuk ?? ('DSKP ' . $request->mata_pelajaran . ' ' . $request->tahun),
            'subjek'          => $request->mata_pelajaran,
            'tahun_tingkatan' => $request->tahun,
            'kod_subjek'      => $request->kod_subjek,
            'versi'           => $request->versi_dokumen ?? ($request->versi ?? ($request->edisi ?? 'KSSR Semakan 2017')),
            'keterangan'      => $request->keterangan,
            'fail_path'       => $filePath,
        ]);

        return redirect()->back()->with('success', 'Dokumen DSKP berjaya dimuat naik.');
    }

    /**
     * 4. SHOW: Paparkan butiran dokumen
     */
    public function show(string $id)
    {
        $dskp = Dskp::findOrFail($id);
        return view('dskp.show', compact('dskp'));
    }

    /**
     * 5. EDIT: HANYA PENOLONG KANAN (PK)
     */
    public function edit(string $id)
    {
        if (!$this->isPk()) {
            abort(403, 'Maaf, hanya Penolong Kanan sahaja yang dibenarkan.');
        }

        $dskp = Dskp::findOrFail($id);
        return view('pk.dskp-edit', compact('dskp'));
    }

    /**
     * 6. UPDATE: HANYA PENOLONG KANAN (PK)
     */
    public function update(Request $request, string $id)
    {
        if (!$this->isPk()) {
            abort(403, 'Maaf, hanya Penolong Kanan sahaja yang dibenarkan.');
        }

        $dskp = Dskp::findOrFail($id);

        $request->validate([
            'tajuk'          => 'required|string|max:255',
            'mata_pelajaran' => 'nullable|string|max:100',
            'subjek'         => 'nullable|string|max:100',
            'dokumen_dskp'   => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:15360',
        ]);

        $data = [
            'tajuk'  => $request->tajuk,
            'subjek' => $request->mata_pelajaran ?? ($request->subjek ?? $dskp->subjek),
            'tahun_tingkatan' => $request->tahun ?? $dskp->tahun_tingkatan,
            'versi'  => $request->versi ?? ($request->edisi ?? $dskp->versi),
        ];

        // Ganti fail jika ada fail baharu dimuat naik
        $file = $request->file('dokumen_dskp') ?? $request->file('fail_dskp');
        if ($file) {
            if ($dskp->fail_path && Storage::disk('public')->exists($dskp->fail_path)) {
                Storage::disk('public')->delete($dskp->fail_path);
            }
            $data['fail_path'] = $file->store('dskp_files', 'public');
        }

        $dskp->update($data);

        return redirect()->back()->with('success', 'Dokumen DSKP berjaya dikemaskini.');
    }

    /**
     * 7. DESTROY: HANYA PENOLONG KANAN (PK)
     */
    public function destroy(string $id)
    {
        if (!$this->isPk()) {
            abort(403, 'Akses tidak dibenarkan.');
        }

        $dskp = Dskp::findOrFail($id);
        if ($dskp->fail_path && Storage::disk('public')->exists($dskp->fail_path)) {
            Storage::disk('public')->delete($dskp->fail_path);
        }
        $dskp->delete();

        return redirect()->back()->with('success', 'Dokumen DSKP berjaya dipadam.');
    }

    
}