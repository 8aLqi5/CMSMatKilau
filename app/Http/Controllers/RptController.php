<?php

namespace App\Http\Controllers;

use App\Models\Rpt;
use App\Support\RoleContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RptController extends Controller
{
    /**
     * Helper semak sama ada pengguna mempunyai salah satu peranan (sokong role & multi-roles ICT)
     */
    private function userHasRole(array $targets): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        $userRoles = [];

        if (!empty($user->role)) {
            $userRoles = method_exists($user, 'getRoleList')
                ? $user->getRoleList()
                : preg_split('/[,;|]+/', strtolower(trim((string) $user->role)));
        }

        if (!empty($user->roles)) {
            $rawRoles = is_string($user->roles)
                ? json_decode($user->roles, true)
                : $user->roles;

            if (is_iterable($rawRoles)) {
                foreach ($rawRoles as $r) {
                    $userRoles[] = strtolower(trim((string) $r));
                }
            }
        }

        $userRoles = array_values(array_unique(array_filter($userRoles)));

        foreach ($targets as $target) {
            if (
                RoleContext::hasRole($user, strtolower(trim($target)))
                || in_array(strtolower(trim($target)), $userRoles, true)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Helper untuk semakan role panitia / admin / pk
     */
    private function canManageRpt(): bool
    {
        $user = Auth::user();

        return $user && (
            RoleContext::hasRole($user, 'panitia')
            || RoleContext::hasRole($user, 'pk')
        );
    }

    /**
     * Helper semak sama ada pengguna pemilik subjek panitia yang di-assign oleh ICT
     */
    private function ownsPanitiaSubject(?string $subjek): bool
    {
        if ($this->userHasRole(['admin', 'pk', 'penolong kanan'])) {
            return true;
        }

        if ($this->userHasRole(['panitia', 'ketua panitia'])) {
            $panitiaSubjek = strtolower(trim((string) (Auth::user()->panitia_subjek ?? '')));
            return $panitiaSubjek !== '' && $panitiaSubjek === strtolower(trim((string) $subjek));
        }

        return false;
    }

    /**
     * 1. READ (Index): Guru, Panitia, PK mengikut laluan & peranan masing-masing
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $isPkRoute      = $request->is('pk/*') && $this->userHasRole(['pk', 'penolong kanan', 'admin']);
        $isPanitiaRoute = $request->is('panitia/*') && $this->userHasRole(['panitia', 'ketua panitia', 'admin']);
        $isGuruRoute    = $request->is('guru/*');

        // ==============================================================
        // A. HALAMAN KETUA PANITIA (ASINGKAN SUBJEK SENDIRI & SUBJEK LAIN)
        // ==============================================================
        if ($isPanitiaRoute || (!$isPkRoute && !$isGuruRoute && $this->userHasRole(['panitia', 'ketua panitia']))) {
            $panitiaSubjek = trim((string) ($user->panitia_subjek ?? ''));
            $activeTab     = $request->input('tab', 'panitia');

            // 1. Tab Panitia Saya: HANYA subjek yang di-assign oleh ICT (CRUD penuh)
            $querySaya = Rpt::with('user')->latest();
            if ($panitiaSubjek !== '') {
                $querySaya->whereRaw('LOWER(TRIM(subjek)) = ?', [strtolower($panitiaSubjek)]);
            } else {
                $querySaya->whereRaw('1 = 0');
            }

            // 2. Tab RPT Panitia Lain: HANYA subjek SELAIN daripada subjek yang di-assign (Lihat & Muat Turun sahaja)
            $querySemua = Rpt::with('user')
                ->where(function ($q) {
                    $q->whereNull('status')
                      ->orWhere('status', '!=', 'Draft');
                })
                ->latest();

            if ($panitiaSubjek !== '') {
                $querySemua->whereRaw('LOWER(TRIM(subjek)) != ?', [strtolower($panitiaSubjek)]);
            }

            // Penapis digunakan pada tab yang aktif
            $targetQuery = $activeTab === 'semua' ? $querySemua : $querySaya;

            $cari = $request->input('cari') ?? $request->input('search');
            if (!empty($cari)) {
                $targetQuery->where(function ($q) use ($cari) {
                    $q->where('tajuk', 'like', "%{$cari}%")
                      ->orWhereHas('user', function ($u) use ($cari) {
                          $u->where('name', 'like', "%{$cari}%");
                      });
                });
            }

            if ($request->filled('tahun')) {
                $targetQuery->where('tahun_tingkatan', $request->tahun);
            }

            $subjek = $request->input('matapelajaran') ?? $request->input('subjek');
            if ($activeTab === 'semua' && !empty($subjek)) {
                $targetQuery->whereRaw('LOWER(TRIM(subjek)) = ?', [strtolower(trim($subjek))]);
            }

            $sesi = $request->input('sesi') ?? $request->input('versi');
            if (!empty($sesi)) {
                $targetQuery->where(function ($q) use ($sesi) {
                    $q->where('versi', 'like', "%{$sesi}%")
                      ->orWhere('tahun_akademik', 'like', "%{$sesi}%");
                });
            }

            $rptSaya  = $querySaya->paginate(15, ['*'], 'page_saya')->appends($request->query());
            $rptSemua = $querySemua->paginate(15, ['*'], 'page_semua')->appends($request->query());

            return view('panitia.rpt', compact('rptSaya', 'rptSemua', 'panitiaSubjek', 'activeTab'));
        }

        // ==============================================================
        // B. HALAMAN PENOLONG KANAN (PK) & GURU
        // ==============================================================
        $query = Rpt::with('user')->latest();

        $isPkView = $isPkRoute || (!$isGuruRoute && $this->userHasRole(['pk', 'penolong kanan']));

        if ($isPkView) {
            $query->where('status', '!=', 'Draft');
        } else {
            $query->whereIn('status', ['Published', 'Diterbitkan']);
        }

        $cari = $request->input('cari') ?? $request->input('search');
        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('tajuk', 'like', "%{$cari}%")
                  ->orWhereHas('user', function ($u) use ($cari) {
                      $u->where('name', 'like', "%{$cari}%");
                  });
            });
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_tingkatan', $request->tahun);
        }

        $subjek = $request->input('matapelajaran') ?? $request->input('subjek');
        if (!empty($subjek)) {
            $query->where('subjek', $subjek);
        }

        if ($request->filled('status') && $request->status !== 'Draft') {
            $query->where('status', $request->status);
        }

        $sesi = $request->input('sesi') ?? $request->input('versi');
        if (!empty($sesi)) {
            $query->where(function ($q) use ($sesi) {
                $q->where('versi', 'like', "%{$sesi}%")
                  ->orWhere('tahun_akademik', 'like', "%{$sesi}%");
            });
        }

        $rpt = $query->paginate(15)->appends($request->query());

        return $isPkView
            ? view('pk.rpt', compact('rpt'))
            : view('guru.rpt', compact('rpt'));
    }

    /**
     * 2. CREATE
     */
    public function create()
    {
        if (!$this->canManageRpt()) {
            abort(403, 'Hanya Ketua Panitia sahaja yang dibenarkan memuat naik RPT.');
        }

        return redirect()->route('panitia.rpt');
    }

    /**
     * 3. STORE: Simpan RPT baharu (dikuatkuasakan untuk subjek panitia sendiri sahaja)
     */
    public function store(Request $request)
    {
        if (!$this->canManageRpt()) {
            abort(403, 'Hanya Ketua Panitia dibenarkan memuat naik RPT.');
        }

        // Jika Ketua Panitia, sentiasa tetapkan subjek ikut panitia_subjek yang di-assign oleh ICT
        $subjekInput = $this->userHasRole(['admin', 'pk', 'penolong kanan'])
            ? $request->matapelajaran
            : trim((string) (Auth::user()->panitia_subjek ?? ''));

        if ($subjekInput === '') {
            return redirect()->back()->with('error', 'Subjek panitia anda belum ditetapkan oleh Staf ICT.');
        }

        $request->merge(['matapelajaran' => $subjekInput]);

        $request->validate([
            'tajuk'          => 'required|string|max:255',
            'matapelajaran'  => 'required|string',
            'tahun'          => 'required|string',
            'versi'          => 'nullable|string|max:100',
            'tahun_akademik' => 'nullable|string|max:10',
            'status'         => 'required|in:Draft,Menunggu Semakan',
            'fail_rpt'       => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:15360',
        ], [
            'tajuk.required'         => 'Sila masukkan tajuk dokumen.',
            'matapelajaran.required' => 'Sila pilih mata pelajaran.',
            'tahun.required'         => 'Sila pilih tahun.',
            'fail_rpt.required'      => 'Sila muat naik fail dokumen RPT.',
            'fail_rpt.mimes'         => 'Format fail mestilah PDF, Word (doc/docx), atau Excel (xls/xlsx).',
            'fail_rpt.max'           => 'Saiz fail tidak boleh melebihi 15MB.',
        ]);

        if (!$this->ownsPanitiaSubject($request->matapelajaran)) {
            return redirect()->back()->with('error', 'Akses disekat: Anda hanya dibenarkan memuat naik RPT bagi subjek panitia anda sendiri.');
        }

        $filePath = $request->file('fail_rpt')->store('rpt_files', 'public');

        Rpt::create([
            'user_id'         => Auth::id(),
            'tajuk'           => $request->tajuk,
            'subjek'          => $request->matapelajaran,
            'tahun_tingkatan' => $request->tahun,
            'tahun_akademik'  => $request->tahun_akademik ?? date('Y'),
            'versi'           => $request->versi ?? ('Versi ' . date('Y')),
            'fail_path'       => $filePath,
            'status'          => $request->status,
        ]);

        return redirect()->back()->with('success', "Dokumen RPT {$request->matapelajaran} berjaya dimuat naik.");
    }

    /**
     * 4. SHOW
     */
    public function show(string $id)
    {
        $rpt = Rpt::findOrFail($id);
        return view('rpt.show', compact('rpt'));
    }

    /**
     * 5. EDIT
     */
    public function edit(string $id)
    {
        if (!$this->canManageRpt()) {
            abort(403, 'Hanya Ketua Panitia sahaja yang dibenarkan mengedit RPT.');
        }

        $rpt = Rpt::findOrFail($id);

        if (!$this->ownsPanitiaSubject($rpt->subjek)) {
            return redirect()->route('panitia.rpt')->with('error', 'Akses disekat: Anda hanya boleh mengedit RPT subjek panitia anda sendiri.');
        }

        return redirect()->route('panitia.rpt');
    }

    /**
     * 6. UPDATE: Kemaskini RPT subjek panitia sendiri sahaja
     */
    public function update(Request $request, string $id)
    {
        if (!$this->canManageRpt()) {
            abort(403, 'Hanya Ketua Panitia sahaja yang dibenarkan mengemas kini RPT.');
        }

        $rpt = Rpt::findOrFail($id);

        if (!$this->ownsPanitiaSubject($rpt->subjek)) {
            return redirect()->back()->with('error', 'Akses disekat: Anda hanya boleh mengemas kini RPT subjek panitia anda sendiri.');
        }

        if (!in_array($rpt->status, ['Draft', 'Perlu Pembetulan'])) {
            $mesej = in_array($rpt->status, ['Menunggu Semakan', 'Menunggu Pengesahan'])
                ? 'Dokumen sedang dalam semakan Penolong Kanan dan tidak boleh disunting.'
                : 'Dokumen telah diluluskan dan dikunci daripada sebarang pengeditan.';

            return redirect()->back()->with('error', $mesej);
        }

        $subjekInput = $this->userHasRole(['admin', 'pk', 'penolong kanan'])
            ? $request->matapelajaran
            : trim((string) (Auth::user()->panitia_subjek ?? ''));

        $request->merge(['matapelajaran' => $subjekInput]);

        $request->validate([
            'tajuk'          => 'required|string|max:255',
            'matapelajaran'  => 'required|string',
            'tahun'          => 'required|string',
            'versi'          => 'nullable|string|max:100',
            'tahun_akademik' => 'nullable|string|max:10',
            'status'         => 'required|in:Draft,Menunggu Semakan',
            'fail_rpt'       => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:15360',
        ], [
            'tajuk.required'         => 'Sila masukkan tajuk dokumen.',
            'matapelajaran.required' => 'Sila pilih mata pelajaran.',
            'tahun.required'         => 'Sila pilih tahun.',
            'fail_rpt.mimes'         => 'Format fail mestilah PDF, Word (doc/docx), atau Excel (xls/xlsx).',
            'fail_rpt.max'           => 'Saiz fail tidak boleh melebihi 15MB.',
        ]);

        if (!$this->ownsPanitiaSubject($request->matapelajaran)) {
            return redirect()->back()->with('error', 'Akses disekat: Subjek tidak sepadan dengan subjek panitia anda.');
        }

        $data = [
            'tajuk'           => $request->tajuk,
            'subjek'          => $request->matapelajaran,
            'tahun_tingkatan' => $request->tahun,
            'versi'           => $request->versi ?? $rpt->versi,
            'tahun_akademik'  => $request->tahun_akademik ?? $rpt->tahun_akademik,
            'status'          => $request->status,
        ];

        if ($request->hasFile('fail_rpt')) {
            if ($rpt->fail_path && Storage::disk('public')->exists($rpt->fail_path)) {
                Storage::disk('public')->delete($rpt->fail_path);
            }
            $data['fail_path'] = $request->file('fail_rpt')->store('rpt_files', 'public');
        }

        $rpt->update($data);

        return redirect()->back()->with('success', 'Dokumen RPT berjaya dikemaskini.');
    }

    /**
     * 7. DESTROY: Padam RPT subjek panitia sendiri sahaja
     */
    public function destroy(string $id)
    {
        if (!$this->canManageRpt()) {
            abort(403, 'Hanya Ketua Panitia sahaja yang dibenarkan memadam dokumen RPT.');
        }

        $rpt = Rpt::findOrFail($id);

        if (!$this->ownsPanitiaSubject($rpt->subjek)) {
            return redirect()->back()->with('error', 'Akses disekat: Anda hanya boleh memadam RPT subjek panitia anda sendiri.');
        }

        if ($rpt->fail_path && Storage::disk('public')->exists($rpt->fail_path)) {
            Storage::disk('public')->delete($rpt->fail_path);
        }

        $rpt->delete();

        return redirect()->back()->with('success', 'Dokumen RPT berjaya dipadam.');
    }

    /**
     * 8. PUBLISH: Terbitkan RPT subjek panitia sendiri kepada semua guru
     */
    public function publishToTeachers($id)
    {
        if (!$this->canManageRpt()) {
            abort(403, 'Hanya Ketua Panitia sahaja dibenarkan menerbitkan dokumen ini.');
        }

        $rpt = Rpt::findOrFail($id);

        if (!$this->ownsPanitiaSubject($rpt->subjek)) {
            return redirect()->back()->with('error', 'Akses disekat: Anda hanya boleh menerbitkan RPT subjek panitia anda sendiri.');
        }

        if (!in_array($rpt->status, ['Diluluskan', 'Lulus'])) {
            return redirect()->back()->with('error', 'Dokumen perlu diluluskan oleh Penolong Kanan terlebih dahulu sebelum diterbitkan.');
        }

        $rpt->update([
            'status' => 'Published',
        ]);

        return redirect()->back()->with('success', "RPT bagi subjek {$rpt->subjek} ({$rpt->tajuk}) telah berjaya diterbitkan kepada semua guru!");
    }

    /**
     * 9. UPDATE STATUS: Khusus untuk Penolong Kanan (PK) menyemak RPT
     */
    public function updateStatus(Request $request, $id)
    {
        if (!$this->userHasRole(['pk', 'penolong kanan', 'admin'])) {
            abort(403, 'Hanya Penolong Kanan boleh mengesahkan RPT.');
        }

        $rpt = Rpt::findOrFail($id);

        if (in_array(strtolower(trim((string) ($rpt->status ?? ''))), ['published', 'diterbitkan'])) {
            return back()->with('error', 'Dokumen RPT yang telah diterbitkan tidak lagi boleh diubah status atau ulasannya.');
        }

        $validated = $request->validate([
            'status' => 'required|string|in:Diluluskan,Perlu Pembetulan',
            'komen'  => 'nullable|string',
        ]);

        $rpt->update([
            'status' => $validated['status'],
            'komen'  => $validated['komen'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Status RPT telah dikemas kini.');
    }
}