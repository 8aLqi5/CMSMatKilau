<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Dskp;
use App\Models\Erph;
use App\Models\Rpt;
use App\Models\Pbd;
use App\Models\Uasa;
use App\Models\User;
use App\Support\PanitiaAssessmentScope;
use App\Support\RoleContext;

class DashboardController extends Controller
{
    // Laluan utama untuk menentukan dashboard mana yang pengguna layak masuk
    public function index()
    {
        $user = Auth::user();
        $role = strtolower(trim($user->role));

        // Semak peranan pengguna dan arahkan ke dashboard yang betul
        return match ($role) {
            'ict', 'guru ict' => redirect()->route('ict.dashboard'),
            'pk', 'penolong kanan' => redirect()->route('pk.dashboard'),
            'panitia', 'ketua panitia' => redirect()->route('panitia.dashboard'),
            'guru', 'guru biasa' => redirect()->route('guru.dashboard'),
            default => abort(403, 'Peranan akaun tidak dikenali. Sila hubungi pentadbir sistem.'),
        };
    }

    public function ict(Request $request)
    {
        $allUsers = User::query()->get(['role', 'email_verified_at']);
        $jumlahAkaunBerdaftar = $allUsers->count();
        $akaunAktif = $jumlahAkaunBerdaftar;

        $roleGroups = [
            'Guru' => ['guru', 'guru biasa'],
            'Panitia' => ['panitia', 'ketua panitia'],
            'PK' => ['pk', 'penolong kanan'],
            'ICT' => ['ict', 'guru ict', 'staf ict'],
        ];
        $extractRoles = static function (?string $value): array {
            $rawRoles = trim((string) $value);
            $decodedRoles = str_starts_with($rawRoles, '[') ? json_decode($rawRoles, true) : null;

            return collect(is_array($decodedRoles) ? $decodedRoles : preg_split('/\s*[,;|]\s*/', $rawRoles, -1, PREG_SPLIT_NO_EMPTY))
                ->map(fn ($role) => strtolower(trim((string) $role)))
                ->filter()
                ->unique()
                ->values()
                ->all();
        };
        $roleCounts = array_fill_keys(array_keys($roleGroups), 0);
        $verifiedCount = 0;

        foreach ($allUsers as $account) {
            $roles = collect($extractRoles($account->role));

            if ($account->email_verified_at !== null) {
                $verifiedCount++;
            }

            foreach ($roleGroups as $label => $aliases) {
                if ($roles->intersect($aliases)->isNotEmpty()) {
                    $roleCounts[$label]++;
                }
            }
        }

        $guruMengajar = $roleCounts['Guru'];
        $akaunPentadbir = $allUsers->filter(function ($account) use ($extractRoles, $roleGroups) {
            return collect($extractRoles($account->role))
                ->intersect(array_merge($roleGroups['PK'], $roleGroups['ICT']))
                ->isNotEmpty();
        })->count();

        $unverifiedCount = max($jumlahAkaunBerdaftar - $verifiedCount, 0);
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');
        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();
        $teacherUsers = User::whereRaw('LOWER(TRIM(role)) IN (?, ?)', ['guru', 'guru biasa'])
            ->withCount('erphs')
            ->orderBy('name')
            ->take(5)
            ->get();
        $roleSummary = collect($roleCounts)
            ->map(fn ($total, $label) => ['label' => $label, 'total' => $total])
            ->filter(fn ($role) => $role['total'] > 0)
            ->values();

        return view('ict.dashboard', compact(
            'jumlahAkaunBerdaftar',
            'akaunAktif',
            'guruMengajar',
            'akaunPentadbir',
            'users',
            'search',
            'teacherUsers',
            'roleSummary',
            'verifiedCount',
            'unverifiedCount'
        ));
    }

    public function ictRegisteredAccounts(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('ict.jumlah-akaun-berdaftar', compact('users', 'search'));
    }

    public function ictActiveAccounts(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('ict.jumlah-akaun-aktif', compact('users', 'search'));
    }

    public function ictTeachingStaff()
    {
        $users = User::whereRaw('LOWER(TRIM(role)) IN (?, ?)', ['guru', 'guru biasa'])
            ->withCount('erphs')
            ->orderBy('name')
            ->get();

        return view('ict.guru-mengajar', compact('users'));
    }

    public function ictRoleSecurity()
    {
        $users = User::orderBy('name')->get();
        $roleGroups = [
            'Guru' => ['guru', 'guru biasa'],
            'Penolong Kanan' => ['pk', 'penolong kanan'],
            'Panitia' => ['panitia', 'ketua panitia'],
            'ICT' => ['ict', 'guru ict'],
        ];
        $roleCounts = collect($roleGroups)->mapWithKeys(function (array $roles, string $label) {
            $placeholders = implode(', ', array_fill(0, count($roles), '?'));
            $count = User::whereRaw("LOWER(TRIM(role)) IN ({$placeholders})", $roles)->count();

            return [$label => $count];
        });

        return view('ict.status-keselamatan-peranan', compact('users', 'roleCounts'));
    }

    public function guru()
    {
        $userId = (int) Auth::id();

        $erph        = $this->getGuruErphStats($userId);
        $rpt         = $this->getGuruRptStats();
        $dskp        = $this->getGuruDskpStats();
        $pentaksiran = $this->getGuruPentaksiranStats($userId);

        return view('guru.dashboard', array_merge(
            $erph,
            $rpt,
            $dskp,
            $pentaksiran
        ));
    }

    /**
     * 1. MODUL eRPH GURU
     */
    private function getGuruErphStats(int $userId): array
    {
        $erphQuery = Erph::where('user_id', $userId);

        $erphDisahkan   = (clone $erphQuery)->whereIn('status', ['Lulus', 'Disahkan', 'Telah Disahkan'])->count();
        $erphMenunggu   = (clone $erphQuery)->where('status', 'Menunggu Semakan')->count();
        $erphPembetulan = (clone $erphQuery)->where('status', 'Perlu Pembetulan')->count();
        $erphDraf       = (clone $erphQuery)->where('status', 'Draf')->count();

        $erphDihantar      = $erphDisahkan + $erphMenunggu;
        $erphBelumDihantar = $erphDraf + $erphPembetulan;
        $totalErph         = $erphDihantar + $erphBelumDihantar;

        return compact(
            'erphDihantar',
            'erphBelumDihantar',
            'erphDisahkan',
            'erphMenunggu',
            'erphPembetulan',
            'erphDraf',
            'totalErph'
        );
    
    }

    /**
     * 2. MODUL RPT GURU (HANYA RPT YANG TELAH DITERBITKAN)
     */
    private function getGuruRptStats(): array
    {
        $rptPublishedQuery = Rpt::whereIn('status', ['Published', 'Diterbitkan']);

        $rptPublished = (clone $rptPublishedQuery)->get();
        $totalRpt     = $rptPublished->count();

        $rptSummary = (clone $rptPublishedQuery)
            ->latest()
            ->take(1)
            ->get(['id', 'tajuk', 'subjek', 'tahun_tingkatan', 'versi', 'fail_path', 'created_at']);

        // Pecahan bilangan RPT diterbitkan mengikut mata pelajaran untuk graf
        $rptBySubjek = $rptPublished->groupBy(function ($item) {
            return trim((string) ($item->subjek ?: 'Lain-lain'));
        });

        if ($rptBySubjek->isNotEmpty()) {
            $rptSubjekLabels = $rptBySubjek->keys()->values()->all();
            $rptSubjekCounts = $rptBySubjek->map(fn ($items) => $items->count())->values()->all();
        } else {
            $rptSubjekLabels = ['Tiada RPT Diterbitkan'];
            $rptSubjekCounts = [0];
        }

        return compact('totalRpt', 'rptSummary', 'rptSubjekLabels', 'rptSubjekCounts');
    }

    /**
     * 3. MODUL DSKP GURU
     */
    private function getGuruDskpStats(): array
    {
        $totalDskp = Dskp::whereNotNull('fail_path')
            ->where('fail_path', '!=', '')
            ->count();

        $dskpSummary = Dskp::whereNotNull('fail_path')
            ->where('fail_path', '!=', '')
            ->latest()
            ->take(1)
            ->get(['id', 'tajuk', 'tahun_tingkatan', 'versi', 'fail_path', 'created_at']);

        return compact('totalDskp', 'dskpSummary');
    }

    /**
     * 4. MODUL PBD & UASA GURU
     */
    private function getGuruPentaksiranStats(int $userId): array
    {
        $pbdRecords = Pbd::with('student:id,darjah_tingkatan')
            ->where('user_id', $userId)
            ->get();
        $uasaRecords = Uasa::with('student:id,darjah_tingkatan')
            ->where('user_id', $userId)
            ->get();
        $totalPbd = $pbdRecords->count();
        $totalUasa = $uasaRecords->count();
        $pbdAverage = $pbdRecords->avg('tahap_penguasaan');
        $uasaAverage = $uasaRecords->avg('markah');
        $pbdPercentage = $pbdAverage === null ? null : (int) round(($pbdAverage / 6) * 100);
        $uasaPercentage = $uasaAverage === null ? null : (int) round($uasaAverage);

        $pbdByClass = $pbdRecords
            ->groupBy(fn ($record) => $record->student->darjah_tingkatan ?? null)
            ->filter(fn ($records, $class) => filled($class))
            ->map(fn ($records) => round(($records->avg('tahap_penguasaan') / 6) * 100, 1));

        $uasaByClass = $uasaRecords
            ->groupBy(fn ($record) => $record->student->darjah_tingkatan ?? null)
            ->filter(fn ($records, $class) => filled($class))
            ->map(fn ($records) => round($records->avg('markah'), 1));

        $kelasPentaksiran = $pbdByClass->keys()
            ->merge($uasaByClass->keys())
            ->unique()
            ->sort()
            ->values();

        $pbdData = $kelasPentaksiran->map(fn ($class) => $pbdByClass->get($class))->all();
        $uasaData = $kelasPentaksiran->map(fn ($class) => $uasaByClass->get($class))->all();
        $kelasPentaksiran = $kelasPentaksiran->all();

        return compact(
            'pbdPercentage',
            'uasaPercentage',
            'totalPbd',
            'totalUasa',
            'kelasPentaksiran',
            'pbdData',
            'uasaData'
        );
    }

    public function pk()
    {
        // ==============================================================
        // 1. DATA SEBENAR eRPH UNTUK PK (TIDAK TERMASUK STATUS DRAF)
        // ==============================================================
        $erphBaseQuery = Erph::where(function ($q) {
            $q->whereNull('status')
            ->orWhere('status', '!=', 'Draf');
        });

        $erphDihantar   = (clone $erphBaseQuery)->count();
        $erphDisahkan   = (clone $erphBaseQuery)->whereIn('status', ['Lulus', 'Disahkan'])->count();
        $erphMenunggu   = (clone $erphBaseQuery)->where('status', 'Menunggu Semakan')->count();
        $erphPembetulan = (clone $erphBaseQuery)->where('status', 'Perlu Pembetulan')->count();

        $erphDisahkanPct   = $erphDihantar > 0 ? (int) round(($erphDisahkan / $erphDihantar) * 100) : 0;
        $erphMenungguPct   = $erphDihantar > 0 ? (int) round(($erphMenunggu / $erphDihantar) * 100) : 0;
        $erphPembetulanPct = $erphDihantar > 0 ? (int) round(($erphPembetulan / $erphDihantar) * 100) : 0;

        $erphs = (clone $erphBaseQuery)
            ->with('user')
            ->latest('tarikh')
            ->latest('id')
            ->take(10)
            ->get();

        // ==============================================================
        // 2. DATA SEBENAR DSKP UNTUK KAD & CARTA DONUT PK
        // ==============================================================
        $dskps = Dskp::latest()->get();
        $dskpDenganFail = $dskps->filter(fn ($item) => !empty($item->fail_path));
        $totalDskp = $dskpDenganFail->count();

        $aliranDskp = [];
        $totalDskpTersedia = 0;

        foreach (range(1, 6) as $year) {
            $bilanganFail = $dskpDenganFail->filter(function ($item) use ($year) {
                $tahun = strtolower(trim((string) ($item->tahun_tingkatan ?? '')));
                return $tahun === (string) $year
                    || $tahun === "tahun {$year}"
                    || (bool) preg_match("/\btahun\s*{$year}\b/i", $tahun);
            })->count();

            $aliranDskp["Tahun {$year}"] = $bilanganFail;

            if ($bilanganFail > 0) {
                $totalDskpTersedia++;
            }
        }

        $dskpBelumTersedia = max(0, 6 - $totalDskpTersedia);
        $dskpCoveragePercentage = (int) round(($totalDskpTersedia / 6) * 100);

        // ==============================================================
        // 3. DATA SEBENAR RPT UNTUK PK (KAD & GRAF, KECUALI DRAFT/DRAF)
        // ==============================================================
        $rptBaseQuery = Rpt::where(function ($q) {
            $q->whereNull('status')
            ->orWhereRaw('LOWER(TRIM(status)) NOT IN (?, ?)', ['draft', 'draf']);
        });

        $rptRasmi = (clone $rptBaseQuery)->get();

        $rptDisahkan = $rptRasmi->filter(function ($item) {
            return in_array(strtolower(trim((string) ($item->status ?? ''))), [
                'diluluskan', 'lulus', 'published', 'diterbitkan'
            ]);
        })->count();

        $rptPembetulan = $rptRasmi->filter(function ($item) {
            return strtolower(trim((string) ($item->status ?? ''))) === 'perlu pembetulan';
        })->count();

        $rptMenunggu = $rptRasmi->count() - $rptDisahkan - $rptPembetulan;
        $totalRpt    = $rptRasmi->count();

        // Pecahan RPT mengikut subjek untuk Graf Stacked Bar
        $rptGrouped = $rptRasmi->groupBy(function ($item) {
            return trim((string) ($item->subjek ?: 'Lain-lain'));
        });

        $rptChartLabels     = [];
        $rptChartDisahkan   = [];
        $rptChartMenunggu   = [];
        $rptChartPembetulan = [];

        if ($rptGrouped->isNotEmpty()) {
            foreach ($rptGrouped as $subjek => $items) {
                $disahkan = $items->filter(fn ($i) => in_array(
                    strtolower(trim((string) ($i->status ?? ''))),
                    ['diluluskan', 'lulus', 'published', 'diterbitkan']
                ))->count();

                $pembetulan = $items->filter(fn ($i) =>
                    strtolower(trim((string) ($i->status ?? ''))) === 'perlu pembetulan'
                )->count();

                $menunggu = $items->count() - $disahkan - $pembetulan;

                $rptChartLabels[]     = $subjek;
                $rptChartDisahkan[]   = $disahkan;
                $rptChartMenunggu[]   = $menunggu;
                $rptChartPembetulan[] = $pembetulan;
            }
        } else {
            $rptChartLabels     = ['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains'];
            $rptChartDisahkan   = [0, 0, 0, 0];
            $rptChartMenunggu   = [0, 0, 0, 0];
            $rptChartPembetulan = [0, 0, 0, 0];
        }

        $rpts = (clone $rptBaseQuery)->with('user')->latest()->take(10)->get();

        // ==============================================================
        // 4. DATA PBD, UASA & GURU
        // ==============================================================
        $pbdRecords = Pbd::with('student:id,darjah_tingkatan')->get();
        $uasaRecords = Uasa::with('student:id,darjah_tingkatan')->get();
        $totalPbd = $pbdRecords->count();
        $totalUasa = $uasaRecords->count();
        $purataPbd = $totalPbd ? (int) round(($pbdRecords->avg('tahap_penguasaan') / 6) * 100) : null;
        $purataUasa = $totalUasa ? (int) round($uasaRecords->avg('markah')) : null;
        $jumlahGuru = User::whereRaw('LOWER(TRIM(role)) IN (?, ?)', ['guru', 'guru biasa'])->count();

        $tahunLabels = collect(range(1, 6))->map(fn ($year) => "Tahun {$year}");
        $gradeOf = static function ($class) {
            return preg_match('/(?:Tahun\s*)?([1-6])\b/i', (string) $class, $matches)
                ? (int) $matches[1]
                : null;
        };

        $pbdByYear = $pbdRecords
            ->groupBy(fn ($record) => $gradeOf($record->student->darjah_tingkatan ?? null));
        $uasaByYear = $uasaRecords
            ->groupBy(fn ($record) => $gradeOf($record->student->darjah_tingkatan ?? null));

        $pbdData = $tahunLabels->map(function ($label) use ($pbdByYear) {
            $year = (int) str_replace('Tahun ', '', $label);
            $records = $pbdByYear->get($year, collect());

            return $records->isEmpty() ? null : round(($records->avg('tahap_penguasaan') / 6) * 100, 1);
        })->all();

        $uasaData = $tahunLabels->map(function ($label) use ($uasaByYear) {
            $year = (int) str_replace('Tahun ', '', $label);
            $records = $uasaByYear->get($year, collect());

            return $records->isEmpty() ? null : round($records->avg('markah'), 1);
        })->all();

        $pbdBySubject = $pbdRecords->groupBy(fn ($record) => trim((string) ($record->subjek ?: 'Subjek tidak dinyatakan')));
        $uasaBySubject = $uasaRecords->groupBy(fn ($record) => trim((string) ($record->subjek ?: 'Subjek tidak dinyatakan')));
        $subjectLabels = $pbdBySubject->keys()
            ->merge($uasaBySubject->keys())
            ->unique()
            ->sort()
            ->values();

        $pbdSubjectData = $subjectLabels->map(function ($subject) use ($pbdBySubject) {
            $records = $pbdBySubject->get($subject, collect());

            return $records->isEmpty() ? null : round(($records->avg('tahap_penguasaan') / 6) * 100, 1);
        })->all();

        $uasaSubjectData = $subjectLabels->map(function ($subject) use ($uasaBySubject) {
            $records = $uasaBySubject->get($subject, collect());

            return $records->isEmpty() ? null : round($records->avg('markah'), 1);
        })->all();

        return view('pk.dashboard', compact(
            'erphDihantar',
            'erphDisahkan',
            'erphMenunggu',
            'erphPembetulan',
            'erphDisahkanPct',
            'erphMenungguPct',
            'erphPembetulanPct',
            'rptMenunggu',
            'rptDisahkan',
            'rptPembetulan',
            'totalRpt',
            'rptChartLabels',
            'rptChartDisahkan',
            'rptChartMenunggu',
            'rptChartPembetulan',
            'purataPbd',
            'purataUasa',
            'totalPbd',
            'totalUasa',
            'tahunLabels',
            'totalDskp',
            'totalDskpTersedia',
            'dskpBelumTersedia',
            'dskpCoveragePercentage',
            'aliranDskp',
            'erphs',
            'rpts',
            'jumlahGuru',
            'pbdData',
            'uasaData',
            'subjectLabels',
            'pbdSubjectData',
            'uasaSubjectData'
        ));
    }

    public function panitia()
    {
        $user = Auth::user();
        $panitiaSubjek = trim((string) ($user->panitia_subjek ?? ''));
        $hasSubjek = $panitiaSubjek !== '';

        $totalRpt = $hasSubjek
            ? Rpt::whereRaw('LOWER(TRIM(subjek)) = ?', [strtolower($panitiaSubjek)])->count()
            : 0;

        // 1. DSKP mengikut subjek panitia
        $dskps = $hasSubjek
            ? Dskp::whereRaw('LOWER(TRIM(subjek)) = ?', [strtolower($panitiaSubjek)])->latest()->get()
            : collect();
        $dskpDenganFail = $dskps->filter(fn ($item) => !empty($item->fail_path));
        $totalDskp = $dskpDenganFail->count();

        $aliranDskp = [];
        $totalDskpTersedia = 0;

        foreach (range(1, 6) as $year) {
            $bilanganFail = $dskpDenganFail->filter(function ($item) use ($year) {
                $tahun = strtolower(trim((string) ($item->tahun_tingkatan ?? '')));
                return $tahun === (string) $year
                    || $tahun === "tahun {$year}"
                    || (bool) preg_match("/\btahun\s*{$year}\b/i", $tahun);
            })->count();

            $aliranDskp["Tahun {$year}"] = $bilanganFail;

            if ($bilanganFail > 0) {
                $totalDskpTersedia++;
            }
        }

        $dskpBelumTersedia = max(0, 6 - $totalDskpTersedia);
        $dskpCoveragePercentage = (int) round(($totalDskpTersedia / 6) * 100);

        // 2. PBD & UASA mengikut subjek panitia
        $pbdBase = PanitiaAssessmentScope::apply(Pbd::query(), $panitiaSubjek);
        $uasaBase = PanitiaAssessmentScope::apply(Uasa::query(), $panitiaSubjek);

        $pbdRecords = (clone $pbdBase)->with('student:id,darjah_tingkatan')->get();
        $uasaRecords = (clone $uasaBase)->with('student:id,darjah_tingkatan')->get();
        $totalPbdRecords = $pbdRecords->count();
        $totalUasaRecords = $uasaRecords->count();
        $pbdAverage = $pbdRecords->avg('tahap_penguasaan');
        $uasaAverage = $uasaRecords->avg('markah');
        $pbdPercentage = $pbdAverage === null ? null : (int) round(($pbdAverage / 6) * 100);
        $uasaPercentage = $uasaAverage === null ? null : (int) round($uasaAverage);

        $tahunLabels = collect(range(1, 6))->map(fn ($year) => "Tahun {$year}");
        $gradeOf = static function ($class) {
            return preg_match('/(?:Tahun\s*)?([1-6])\b/i', (string) $class, $matches)
                ? (int) $matches[1]
                : null;
        };

        $pbdByYear = $pbdRecords->groupBy(fn ($record) => $gradeOf($record->student->darjah_tingkatan ?? null));
        $uasaByYear = $uasaRecords->groupBy(fn ($record) => $gradeOf($record->student->darjah_tingkatan ?? null));

        $pbdData = $tahunLabels->map(function ($label) use ($pbdByYear) {
            $year = (int) str_replace('Tahun ', '', $label);
            $records = $pbdByYear->get($year, collect());
            return $records->isEmpty() ? null : round(($records->avg('tahap_penguasaan') / 6) * 100, 1);
        })->all();

        $uasaData = $tahunLabels->map(function ($label) use ($uasaByYear) {
            $year = (int) str_replace('Tahun ', '', $label);
            $records = $uasaByYear->get($year, collect());
            return $records->isEmpty() ? null : round($records->avg('markah'), 1);
        })->all();

        $tpCounts = (clone $pbdBase)->selectRaw('tahap_penguasaan, COUNT(*) as total')
            ->groupBy('tahap_penguasaan')
            ->pluck('total', 'tahap_penguasaan');

        $pbdTpCounts = [
            (int) $tpCounts->get(1, 0) + (int) $tpCounts->get(2, 0),
            (int) $tpCounts->get(3, 0) + (int) $tpCounts->get(4, 0),
            (int) $tpCounts->get(5, 0) + (int) $tpCounts->get(6, 0),
        ];

        $totalPbdRecords = array_sum($pbdTpCounts);
        $pbdTpDistribution = array_map(
            fn ($count) => $totalPbdRecords > 0 ? round(($count / $totalPbdRecords) * 100, 1) : 0,
            $pbdTpCounts
        );

        $rpts = $hasSubjek
            ? Rpt::whereRaw('LOWER(TRIM(subjek)) = ?', [strtolower($panitiaSubjek)])->latest()->get()
            : collect();
        $rptDisahkan = $rpts->whereIn('status', ['Diluluskan', 'Lulus', 'Disahkan', 'Published', 'Diterbitkan'])->count();
        $rptMenunggu = $rpts->whereIn('status', ['Menunggu Semakan', 'Menunggu Pengesahan'])->count();
        $rptPembetulan = $rpts->where('status', 'Perlu Pembetulan')->count();

        // 3. eRPH & Pemantauan Guru mengikut subjek panitia
        $erphPanitiaQuery = Erph::where(function ($q) {
            $q->whereNull('status')
              ->orWhereNotIn('status', ['Draf', 'Draft', 'Perlu Pembetulan']);
        });

        if ($hasSubjek) {
            $erphPanitiaQuery->whereRaw('LOWER(TRIM(mata_pelajaran)) = ?', [strtolower($panitiaSubjek)]);
        } else {
            $erphPanitiaQuery->whereRaw('1 = 0');
        }

        $erphDihantar    = (clone $erphPanitiaQuery)->count();
        $erphDisahkan    = (clone $erphPanitiaQuery)->whereIn('status', ['Lulus', 'Disahkan', 'Telah Disahkan'])->count();
        $erphMenunggu    = (clone $erphPanitiaQuery)->where('status', 'Menunggu Semakan')->count();
        $erphDisahkanPct = $erphDihantar > 0 ? (int) round(($erphDisahkan / $erphDihantar) * 100) : 0;

        $guruPanitia = $hasSubjek
            ? User::query()
                ->whereHas('assignments', function ($q) use ($panitiaSubjek) {
                    $q->whereRaw('LOWER(TRIM(subjek)) = ?', [strtolower($panitiaSubjek)]);
                })
                ->orderBy('name')
                ->get(['id', 'name', 'role'])
                ->filter(fn (User $guru) => RoleContext::hasRole($guru, 'guru'))
                ->values()
            : collect();

        $totalGuruPanitia = $guruPanitia->count();
        $erphSubmittedByGuru = (clone $erphPanitiaQuery)->get()->groupBy('user_id');
        $erphAllByGuru = $hasSubjek
            ? Erph::whereIn('user_id', $guruPanitia->pluck('id'))
                ->whereRaw('LOWER(TRIM(mata_pelajaran)) = ?', [strtolower($panitiaSubjek)])
                ->get()
                ->groupBy('user_id')
            : collect();
        $pbdByGuru = $pbdRecords->groupBy('user_id');

        $guruHantarCount = $guruPanitia->filter(
            fn ($guru) => $erphSubmittedByGuru->get($guru->id, collect())->isNotEmpty()
        )->count();
        $guruBelumHantarCount = max(0, $totalGuruPanitia - $guruHantarCount);
        $erphCompliancePercentage = $totalGuruPanitia > 0
            ? (int) round(($guruHantarCount / $totalGuruPanitia) * 100)
            : 0;

        $senaraiGuruPanitia = $guruPanitia->pluck('name')->values()->all();

        $kadarHantarErph = $guruPanitia->map(function ($guru) use ($erphSubmittedByGuru, $erphAllByGuru) {
            $totalSemua = $erphAllByGuru->get($guru->id, collect())->count();
            $dihantar   = $erphSubmittedByGuru->get($guru->id, collect())->count();
            return $totalSemua > 0 ? (int) round(($dihantar / $totalSemua) * 100) : 0;
        })->values()->all();

        $pbdGuru = $guruPanitia->map(function ($guru) use ($pbdByGuru) {
            $avg = $pbdByGuru->get($guru->id, collect())->avg('tahap_penguasaan');
            return $avg === null ? null : (int) round(($avg / 6) * 100);
        })->values()->all();

        return view('panitia.dashboard', compact(
            'panitiaSubjek',
            'totalRpt',
            'rptDisahkan',
            'rptMenunggu',
            'rptPembetulan',
            'totalDskp',
            'totalDskpTersedia',
            'dskpBelumTersedia',
            'dskpCoveragePercentage',
            'aliranDskp',
            'pbdPercentage',
            'uasaPercentage',
            'totalPbdRecords',
            'totalUasaRecords',
            'rpts',
            'dskps',
            'tahunLabels',
            'pbdData',
            'uasaData',
            'pbdTpDistribution',
            'erphDihantar',
            'erphDisahkan',
            'erphMenunggu',
            'erphDisahkanPct',
            'totalGuruPanitia',
            'guruHantarCount',
            'guruBelumHantarCount',
            'erphCompliancePercentage',
            'senaraiGuruPanitia',
            'kadarHantarErph',
            'pbdGuru'
        ));
    }

    public function panitiaGuru()
    {
        $user = Auth::user();
        $subjekPanitia = trim((string) ($user->panitia_subjek ?? ''));

        $senaraiGuru = $subjekPanitia !== ''
            ? User::with('assignments')
                ->whereHas('assignments', function ($query) use ($subjekPanitia) {
                    $query->whereRaw('LOWER(TRIM(subjek)) = ?', [strtolower($subjekPanitia)]);
                })
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'gred_dg', 'role'])
                ->filter(fn (User $guru) => RoleContext::hasRole($guru, 'guru'))
                ->values()
            : collect();

        $erphStatusByUser = [];
        if ($senaraiGuru->isNotEmpty()) {
            $erphRecords = Erph::query()
                ->select('user_id', 'status')
                ->whereIn('user_id', $senaraiGuru->pluck('id'))
                ->whereRaw('LOWER(TRIM(mata_pelajaran)) = ?', [strtolower($subjekPanitia)])
                ->orderByDesc('id')
                ->get();

            foreach ($erphRecords as $record) {
                if (!isset($erphStatusByUser[$record->user_id])) {
                    $erphStatusByUser[$record->user_id] = $record->status;
                }
            }
        }

        return view('panitia.guru', compact('subjekPanitia', 'senaraiGuru', 'erphStatusByUser'));
    }
}
