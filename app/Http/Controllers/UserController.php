<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use App\Models\TeacherAssignment;
use App\Models\User;
use App\Notifications\AkaunBaharuNotification;

class UserController extends Controller
{
    private function normalizeRoles(array $roles): array
    {
        $order = ['guru', 'panitia', 'pk', 'ict'];
        $normalized = collect($roles)
            ->map(fn ($r) => strtolower(trim((string) $r)))
            ->filter(fn ($r) => in_array($r, $order, true))
            ->unique()
            ->values()
            ->all();

        $sorted = array_values(array_intersect($order, $normalized));

        return !empty($sorted) ? $sorted : ['guru'];
    }

    private function applyRoleFilter($query, string $role)
    {
        $role = strtolower(trim($role));

        if ($role === 'pentadbir') {
            return $query->where(function ($q) {
                $this->applyRoleFilter($q, 'pk');
                $q->orWhere(function ($sub) {
                    $this->applyRoleFilter($sub, 'ict');
                });
            });
        }

        return $query->where(function ($q) use ($role) {
            $q->whereRaw('LOWER(TRIM(role)) = ?', [$role])
              ->orWhereRaw('LOWER(role) LIKE ?', ["{$role},%"])
              ->orWhereRaw('LOWER(role) LIKE ?', ["%,{$role},%"])
              ->orWhereRaw('LOWER(role) LIKE ?', ["%,{$role}"]);

            if ($role === 'guru') {
                $q->orWhereRaw('LOWER(TRIM(role)) = ?', ['guru biasa']);
            } elseif ($role === 'panitia') {
                $q->orWhereRaw('LOWER(TRIM(role)) = ?', ['ketua panitia']);
            } elseif ($role === 'pk') {
                $q->orWhereRaw('LOWER(TRIM(role)) = ?', ['penolong kanan']);
            } elseif ($role === 'ict') {
                $q->orWhereRaw('LOWER(TRIM(role)) IN (?, ?)', ['guru ict', 'staf ict']);
            }
        });
    }

    private function syncTeacherSubjects(User $user, array $roles, array $subjekList): void
    {
        $user->assignments()->delete();

        if (!in_array('guru', $roles, true) && !in_array('panitia', $roles, true)) {
            return;
        }

        $subjects = collect($subjekList)
            ->map(fn ($s) => trim((string) $s))
            ->filter()
            ->unique()
            ->values();

        foreach ($subjects as $subjek) {
            $assignment = new TeacherAssignment();
            $assignment->user_id = $user->id;
            $assignment->subjek = $subjek;
            $assignment->tahun = 1;
            $assignment->kelas = '-';
            $assignment->sesi = '2026/2027';
            $assignment->save();
        }
    }

    public function index(Request $request)
    {
        $adaCarian = $request->filled('search')
            || $request->filled('role')
            || $request->filled('status')
            || $request->filled('show');

        $stats = [
            'total'     => User::count(),
            'guru'      => $this->applyRoleFilter(User::query(), 'guru')->count(),
            'panitia'   => $this->applyRoleFilter(User::query(), 'panitia')->count(),
            'pentadbir' => $this->applyRoleFilter(User::query(), 'pentadbir')->count(),
        ];

        $query = User::with('assignments')->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $this->applyRoleFilter($query, (string) $request->role);
        }

        if ($request->input('status') === 'tidak_aktif') {
            $query->whereRaw('1 = 0');
        }

        $users = $query->paginate(10)->appends(request()->query());

        return view('ict.users.index', compact('users', 'stats', 'adaCarian'));
    }

    public function passwordResetRequests()
    {
        $users = User::orderBy('name')->get();

        return view('ict.permintaan-reset-password', compact('users'));
    }

    public function sendPasswordResetLink(User $user)
    {
        $status = Password::sendResetLink(['email' => $user->email]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', "Pautan reset kata laluan telah dihantar ke {$user->email}.");
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->with('error', 'Pautan reset baru sahaja dihantar. Sila tunggu sebentar sebelum mencuba lagi.');
        }

        return back()->with('error', 'Pautan reset tidak dapat dihantar. Sila semak akaun dan konfigurasi e-mel.');
    }

    public function create()
    {
        return view('ict.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'       => ['required', 'string', 'min:6'],
            'gred_dg'        => ['nullable', 'string', 'max:50'],
            'roles'          => ['required', 'array', 'min:1'],
            'roles.*'        => ['in:guru,panitia,pk,ict'],
            'panitia_subjek' => ['nullable', 'string', 'max:100'],
            'subjek_diajar'  => ['nullable', 'array'],
            'subjek_diajar.*'=> ['nullable', 'string', 'max:100'],
        ]);

        $roles = $this->normalizeRoles($validated['roles']);

        $user = User::create([
            'name'           => $validated['name'],
            'email'          => $validated['email'],
            'password'       => bcrypt($validated['password']),
            'gred_dg'        => $validated['gred_dg'] ?? null,
            'role'           => implode(',', $roles),
            'panitia_subjek' => in_array('panitia', $roles, true) ? ($validated['panitia_subjek'] ?? null) : null,
        ]);

        $subjekDiajar = collect($validated['subjek_diajar'] ?? [])
            ->map(fn ($s) => trim((string) $s))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $this->syncTeacherSubjects($user, $roles, $subjekDiajar);

        try {
            $user->notify(new AkaunBaharuNotification(
                plainPassword: $validated['password'],
                roles: $roles,
                gredDg: $user->gred_dg,
                panitiaSubjek: $user->panitia_subjek,
                subjekDiajar: $subjekDiajar
            ));
        } catch (\Throwable $e) {
            Log::error('Gagal menghantar emel pendaftaran pengguna: ' . $e->getMessage());

            return redirect()
                ->route('ict.users.index')
                ->with('success', 'Pengguna berjaya didaftarkan!')
                ->with('warning', "Akaun {$user->email} telah dicipta, tetapi notifikasi emel gagal dihantar. Sila semak konfigurasi SMTP.");
        }

        return redirect()
            ->route('ict.users.index')
            ->with('success', "Pengguna berjaya ditambah dan notifikasi emel telah dihantar ke {$user->email}!");
    }

    public function show(User $user)
    {
        return view('ict.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('ict.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'gred_dg'        => ['nullable', 'string', 'max:50'],
            'roles'          => ['required', 'array', 'min:1'],
            'roles.*'        => ['in:guru,panitia,pk,ict'],
            'panitia_subjek' => ['nullable', 'string', 'max:100'],
            'subjek_diajar'  => ['nullable', 'array'],
            'subjek_diajar.*'=> ['nullable', 'string', 'max:100'],
        ]);

        $roles = $this->normalizeRoles($validated['roles']);

        $user->update([
            'name'           => $validated['name'],
            'email'          => $validated['email'],
            'gred_dg'        => $validated['gred_dg'] ?? null,
            'role'           => implode(',', $roles),
            'panitia_subjek' => in_array('panitia', $roles, true) ? ($validated['panitia_subjek'] ?? null) : null,
        ]);

        $this->syncTeacherSubjects($user, $roles, $validated['subjek_diajar'] ?? []);

        return redirect()->back()->with('success', 'Maklumat pengguna berjaya dikemaskini.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('ict.users.index')->with('success', 'Pengguna berjaya dipadam!');
    }
}