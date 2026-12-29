<?php

namespace App\Http\Controllers;

use App\Models\Erph;
use App\Support\RoleContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\TeacherAssignment;

class ErphController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $activeRole = RoleContext::activeRole($request, $user);

        // A. GURU -> Lihat & urus eRPH sendiri sahaja
        if ($activeRole === 'guru') {
            $query = Erph::where('user_id', $user->id);

            if ($request->filled('cari')) {
                $query->where('tajuk', 'like', '%' . $request->cari . '%');
            }
            if ($request->filled('mata_pelajaran')) {
                $query->where('mata_pelajaran', $request->mata_pelajaran);
            }
            if ($request->filled('kelas')) {
                $query->where('kelas', $request->kelas);
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $erph = $query->latest('tarikh')->latest('id')->get();
            $subjekGuru = TeacherAssignment::where('user_id', $user->id)
                ->pluck('subjek')
                ->filter()
                ->unique()
                ->values();

            return view('guru.erph', compact('erph', 'subjekGuru'));
        }

        // B. PK & PANITIA -> Tidak termasuk status Draf
        $query = Erph::with('user')
            ->where(function ($q) {
                $q->whereNull('status')
                  ->orWhereNotIn('status', ['Draf', 'Draft', 'Perlu Pembetulan']);
            });

        $isPkView = $activeRole === 'pk';
        $panitiaSubjek = trim((string) ($user->panitia_subjek ?? ''));

        // Jika Ketua Panitia -> tapis KHUSUS mengikut panitia_subjek mereka sahaja
        if (!$isPkView) {
            if ($panitiaSubjek !== '') {
                $query->whereRaw('LOWER(TRIM(mata_pelajaran)) = ?', [strtolower($panitiaSubjek)]);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('tajuk', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%");
                    });
            });
        }

        if ($isPkView && $request->filled('subjek')) {
            $query->where('mata_pelajaran', $request->subjek);
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', 'like', '%' . $request->kelas . '%');
        }

        if ($request->filled('status') && strtolower(trim($request->status)) !== 'draf') {
            if (in_array(strtolower(trim($request->status)), ['lulus', 'disahkan'], true)) {
                $query->whereIn('status', ['Lulus', 'Disahkan']);
            } else {
                $query->where('status', $request->status);
            }
        }

        $erphList = $query->latest('tarikh')->latest('id')->get();
        $erph = $erphList;

        if ($isPkView) {
            return view('pk.erph', compact('erphList', 'erph'));
        }

        return view('panitia.erph', compact('erphList', 'erph', 'panitiaSubjek'));
    }

    public function create()
    {
        if (!RoleContext::hasRole(Auth::user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan menghantar eRPH.');
        }

        return view('erph.create');
    }

    public function store(Request $request)
    {
        if (!RoleContext::hasRole(Auth::user(), 'guru')) {
            abort(403, 'Hanya guru sahaja yang dibenarkan menghantar eRPH.');
        }

        $request->validate([
            'tarikh'                => ['required', 'date'],
            'hari'                  => ['required', 'string', 'max:20'],
            'masa'                  => ['required', 'string', 'max:100'],
            'mata_pelajaran'        => ['required', 'string', 'max:100'],
            'kelas'                 => ['nullable', 'string', 'max:100'],
            'tajuk'                 => ['required', 'string', 'max:255'],
            'standard_kandungan'    => ['required', 'string'],
            'standard_pembelajaran' => ['required', 'string'],
            'objektif'              => ['required', 'string'],
            'aktiviti'              => ['required', 'string'],
            'refleksi'              => ['nullable', 'string'],
            'catatan'               => ['nullable', 'string'],
            'fail_erph'             => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
            'action'                => ['required', 'in:draf,submit'],
        ]);

        $filePath = null;
        if ($request->hasFile('fail_erph')) {
            $filePath = $request->file('fail_erph')->store('erph_files', 'public');
        }

        Erph::create([
            'user_id'               => Auth::id(),
            'tajuk'                 => $request->tajuk,
            'tarikh'                => $request->tarikh,
            'hari'                  => $request->hari,
            'masa'                  => $request->masa,
            'mata_pelajaran'        => $request->mata_pelajaran,
            'kelas'                 => $request->kelas,
            'standard_kandungan'    => $request->standard_kandungan,
            'standard_pembelajaran' => $request->standard_pembelajaran,
            'objektif'              => $request->objektif,
            'aktiviti'              => $request->aktiviti,
            'refleksi'              => $request->refleksi,
            'catatan'               => $request->catatan,
            'fail_path'             => $filePath,
            'status'                => $request->action === 'draf' ? 'Draf' : 'Menunggu Semakan',
        ]);

        $message = $request->action === 'draf'
            ? 'eRPH berjaya disimpan sebagai draf.'
            : 'eRPH berjaya dihantar kepada Penolong Kanan untuk semakan.';

        return redirect()->route('guru.erph')->with('success', $message);
    }

    public function show($id)
    {
        $erph = Erph::with('user')->findOrFail($id);
        $user = Auth::user();
        $isPk = RoleContext::hasRole($user, 'pk');
        $isPanitia = RoleContext::hasRole($user, 'panitia')
            && strtolower(trim((string) ($user->panitia_subjek ?? ''))) === strtolower(trim((string) ($erph->mata_pelajaran ?? '')));

        if ($erph->user_id !== $user->id && !$isPk && !$isPanitia) {
            abort(403, 'Anda tidak dibenarkan melihat eRPH ini.');
        }

        if ($erph->user_id !== $user->id && strtolower(trim($erph->status ?? '')) === 'draf') {
            abort(403, 'eRPH berstatus Draf adalah untuk simpanan guru sahaja.');
        }

        return view('erph.show', compact('erph'));
    }

    public function edit($id)
    {
        $erph = Erph::findOrFail($id);

        if ($erph->user_id !== Auth::id()) {
            abort(403, 'Anda tidak dibenarkan mengedit eRPH orang lain.');
        }

        if (!in_array($erph->status, ['Draf', 'Perlu Pembetulan'], true)) {
            abort(403, 'eRPH hanya boleh diedit semasa berstatus Draf atau Perlu Pembetulan.');
        }

        return view('erph.edit', compact('erph'));
    }

    public function update(Request $request, $id)
    {
        $erph = Erph::findOrFail($id);

        if ($erph->user_id !== Auth::id()) {
            abort(403, 'Anda tidak dibenarkan mengemas kini eRPH orang lain.');
        }

        if (!in_array($erph->status, ['Draf', 'Perlu Pembetulan'], true)) {
            abort(403, 'eRPH hanya boleh diedit semasa berstatus Draf atau Perlu Pembetulan.');
        }

        $data = $request->validate([
            'tarikh'                => ['required', 'date'],
            'hari'                  => ['required', 'string', 'max:20'],
            'masa'                  => ['required', 'string', 'max:100'],
            'mata_pelajaran'        => ['required', 'string', 'max:100'],
            'kelas'                 => ['nullable', 'string', 'max:100'],
            'tajuk'                 => ['required', 'string', 'max:255'],
            'standard_kandungan'    => ['required', 'string'],
            'standard_pembelajaran' => ['required', 'string'],
            'objektif'              => ['required', 'string'],
            'aktiviti'              => ['required', 'string'],
            'refleksi'              => ['nullable', 'string'],
            'catatan'               => ['nullable', 'string'],
            'fail_erph'             => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
            'action'                => ['required', 'in:save,submit'],
        ]);

        $action = $data['action'];
        unset($data['action']);

        if ($request->hasFile('fail_erph')) {
            if ($erph->fail_path && Storage::disk('public')->exists($erph->fail_path)) {
                Storage::disk('public')->delete($erph->fail_path);
            }
            $data['fail_path'] = $request->file('fail_erph')->store('erph_files', 'public');
        }

        if ($action === 'submit') {
            $data['status'] = 'Menunggu Semakan';
            $data['komen'] = null;
        }

        $erph->update($data);

        $message = $action === 'submit'
            ? 'eRPH berjaya dihantar kepada Penolong Kanan untuk semakan.'
            : 'eRPH berjaya dikemaskini.';

        return redirect()->route('guru.erph')->with('success', $message);
    }

    public function destroy($id)
    {
        $erph = Erph::findOrFail($id);

        if ($erph->user_id !== Auth::id() && !RoleContext::hasRole(Auth::user(), 'pk')) {
            abort(403, 'Akses tidak dibenarkan.');
        }

        if ($erph->fail_path && Storage::disk('public')->exists($erph->fail_path)) {
            Storage::disk('public')->delete($erph->fail_path);
        }

        $erph->delete();
        return redirect()->back()->with('success', 'eRPH berjaya dipadam.');
    }

    /**
     * UPDATE STATUS: Khusus untuk Penolong Kanan (PK) sahaja
     */
    public function updateStatus(Request $request, $id)
    {
        if (!RoleContext::hasRole(Auth::user(), 'pk')) {
            abort(403, 'Hanya Penolong Kanan sahaja dibenarkan mengesahkan eRPH.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Lulus,Perlu Pembetulan'],
            'komen'  => ['nullable', 'string', 'max:2000'],
        ]);

        $erph = Erph::findOrFail($id);

        if (strtolower(trim($erph->status ?? '')) === 'draf') {
            abort(403, 'eRPH berstatus Draf belum dihantar untuk semakan.');
        }

        $erph->update($validated);

        return redirect()->back()->with('success', 'Status semakan eRPH berjaya dikemas kini.');
    }
}