<!DOCTYPE html>
<html lang="ms" class="h-full bg-stone-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Pentadbir (PK) - SK Mat Kilau')</title>
    
    <!-- Tailwind CSS & Alpine.js CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }

        /* Animasi Flash Emas 1 Saat pada Kad Profil Sidebar */
        @keyframes goldProfileFlash {
            0% {
                background-color: rgba(251, 191, 36, 0.38);
                border-color: rgba(251, 191, 36, 0.95);
                box-shadow: 0 0 22px rgba(251, 191, 36, 0.45);
                transform: scale(1.02);
            }
            40% {
                background-color: rgba(245, 158, 11, 0.22);
                border-color: rgba(251, 191, 36, 0.65);
                box-shadow: 0 0 14px rgba(251, 191, 36, 0.25);
                transform: scale(1);
            }
            100% {
                background-color: rgba(0, 0, 0, 0.25);
                border-color: rgba(255, 255, 255, 0.1);
                box-shadow: none;
                transform: scale(1);
            }
        }
        .animate-gold-flash {
            animation: goldProfileFlash 1s ease-out forwards;
        }

        /* Animasi Pulse Border Emas pada Butang Penukar Peranan (Penjuru Atas) */
        @keyframes goldButtonPulse {
            0% {
                border-color: #f59e0b;
                box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7);
            }
            50% {
                border-color: #fbbf24;
                box-shadow: 0 0 0 6px rgba(245, 158, 11, 0);
            }
            100% {
                border-color: transparent;
                box-shadow: 0 0 0 0 rgba(245, 158, 11, 0);
            }
        }
        .animate-gold-border {
            animation: goldButtonPulse 1s ease-out forwards;
        }

        /* Animasi Fade-In Lembut pada Kandungan Utama */
        @keyframes subtleContentFade {
            0% {
                opacity: 0.35;
                transform: translateY(6px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-content-fade {
            animation: subtleContentFade 0.45s ease-out forwards;
        }

        /* Bar Kemajuan 3 Saat untuk Toast */
        @keyframes toastProgress {
            0% { width: 100%; }
            100% { width: 0%; }
        }
        .animate-toast-bar {
            animation: toastProgress 3s linear forwards;
        }

        @media print {
            body { background: white !important; color: black !important; }
            #sidebar, header, #sidebarBackdrop, .no-print { display: none !important; }
            .lg\:pl-72 { padding-left: 0 !important; }
        }
    </style>
    @yield('styles')
</head>

@php
    $authUser = Auth::user();
    $namaPengguna = $authUser?->name ?? '';

    // Jana inisial nama secara dinamik daripada nama sebenar dalam database
    $inisialPengguna = collect(explode(' ', trim($namaPengguna)))
        ->filter()
        ->take(2)
        ->map(fn ($perkataan) => mb_strtoupper(mb_substr($perkataan, 0, 1)))
        ->implode('');

    if (mb_strlen($inisialPengguna) < 2 && mb_strlen($namaPengguna) >= 2) {
        $inisialPengguna = mb_strtoupper(mb_substr($namaPengguna, 0, 2));
    }

    // Semak kolum role / roles / User::hasRole()
    $attrs = $authUser ? $authUser->getAttributes() : [];
    $roleLower = strtolower(trim((string) ($authUser?->role ?? '')));

    $rolesList = [];
    if ($authUser) {
        if (method_exists($authUser, 'getRoleList')) {
            $rolesList = $authUser->getRoleList();
        } elseif (is_array($authUser->roles ?? null)) {
            $rolesList = array_map(fn ($r) => strtolower(trim((string) $r)), $authUser->roles);
        } elseif (is_string($authUser->roles ?? null)) {
            $decodedRoles = json_decode($authUser->roles, true);
            if (is_array($decodedRoles)) {
                $rolesList = array_map(fn ($r) => strtolower(trim((string) $r)), $decodedRoles);
            }
        }
    }

    $hasRoleCheck = function (array $targets) use ($authUser, $roleLower, $rolesList): bool {
        if (!$authUser) return false;
        if (in_array($roleLower, $targets, true)) return true;
        foreach ($targets as $target) {
            if (in_array($target, $rolesList, true)) return true;
            if (method_exists($authUser, 'hasRole') && $authUser->hasRole($target)) return true;
        }
        return false;
    };

    // Jawatan / peranan PK daripada database
    $jawatanDb = $authUser?->jawatan ?? null;
    $subPK = $jawatanDb ?: 'PK Pentadbiran';
    $subICT = $jawatanDb ?: 'Pentadbir Sistem ICT';
    $labelPK = 'Pentadbir (PK)';

    // Semak setiap peranan daripada database
    $hasPK = $authUser && (
        !empty($authUser->is_pk)
        || $hasRoleCheck(['pk', 'pk1', 'pk_pentadbiran'])
    );

    $panitiaSubjek = $authUser?->panitia_subjek;
    $hasPanitia = $authUser && (!empty($panitiaSubjek) || $hasRoleCheck(['panitia', 'ketua_panitia']));
    $labelPanitia = $panitiaSubjek ? 'Ketua Panitia (' . $panitiaSubjek . ')' : 'Ketua Panitia';

    $hasGuruKelas = $authUser && (!empty($authUser->guru_kelas_id) || $hasRoleCheck(['guru_kelas']));
    $namaKelas = null;
    if ($authUser && $hasGuruKelas) {
        if (method_exists($authUser, 'guruKelas') && $authUser->guruKelas) {
            $namaKelas = $authUser->guruKelas->nama ?? $authUser->guruKelas->nama_kelas ?? null;
        } elseif (method_exists($authUser, 'kelas') && $authUser->kelas) {
            $namaKelas = $authUser->kelas->nama ?? $authUser->kelas->nama_kelas ?? null;
        } elseif (!empty($authUser->nama_kelas)) {
            $namaKelas = $authUser->nama_kelas;
        }
    }
    $labelGuruKelas = $namaKelas ? 'Guru Kelas (' . $namaKelas . ')' : 'Guru Kelas';

    $hasGuruColumn = array_key_exists('is_guru', $attrs);
    $hasGuru = $authUser && (
        ($hasGuruColumn && !empty($authUser->is_guru))
        || $hasRoleCheck(['guru', 'guru_subjek', 'guru_ict'])
        || $hasGuruKelas
    );

    $hasICT = $authUser && (
        !empty($authUser->is_ict)
        || $hasRoleCheck(['ict', 'admin', 'admin_ict', 'pentadbir_ict', 'penyelaras_ict', 'guru_ict'])
        || str_contains($roleLower, 'ict')
    );

    // URL Route yang selamat (elak ralat RouteNotFoundException)
    $urlPkDashboard = \Illuminate\Support\Facades\Route::has('pk.dashboard') ? route('pk.dashboard') : url('/pk/dashboard');
    $urlErph = \Illuminate\Support\Facades\Route::has('pk.erph') ? route('pk.erph') : url('/pk/erph');
    $urlPbd = \Illuminate\Support\Facades\Route::has('pk.pbd') ? route('pk.pbd') : url('/pk/pbd');
    $urlUasa = \Illuminate\Support\Facades\Route::has('pk.uasa') ? route('pk.uasa') : url('/pk/uasa');
    $urlRpt = \Illuminate\Support\Facades\Route::has('pk.rpt') ? route('pk.rpt') : url('/pk/rpt');
    $urlDskp = \Illuminate\Support\Facades\Route::has('pk.dskp.index') ? route('pk.dskp.index') : url('/pk/dskp');
    $urlGuruDashboard = \Illuminate\Support\Facades\Route::has('guru.dashboard') ? route('guru.dashboard') : url('/guru/dashboard');
    $urlPanitiaDashboard = \Illuminate\Support\Facades\Route::has('panitia.dashboard') ? route('panitia.dashboard') : url('/panitia/dashboard');
    $urlGuruKelas = \Illuminate\Support\Facades\Route::has('guru-kelas.dashboard') ? route('guru-kelas.dashboard') : $urlGuruDashboard;
    $urlIctDashboard = \Illuminate\Support\Facades\Route::has('ict.dashboard') ? route('ict.dashboard') : url('/ict/dashboard');
    $urlProfile = \Illuminate\Support\Facades\Route::has('profile.edit') ? route('profile.edit') : url('/profile');
    $urlLogout = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');

    // Bina senarai peranan yang sah sahaja daripada database
    $availableRoles = [];

    if ($hasPK) {
        $availableRoles['pk'] = [
            'name' => $labelPK,
            'shortBadge' => 'PK',
            'sidebarBadge' => 'PK1',
            'subtitle' => $subPK,
            'icon' => '🏛️',
            'url' => $urlPkDashboard,
            'badgeCircleClass' => 'bg-[#6b0d17] text-white border-2 border-rose-300/70 shadow-lg shadow-black/50',
            'miniBadgeClass' => 'bg-amber-400 text-stone-950 border-amber-200',
            'dotClass' => 'bg-amber-400',
        ];
    }

    if ($hasGuru) {
        $availableRoles['guru'] = [
            'name' => 'Guru Subjek',
            'shortBadge' => 'GURU',
            'sidebarBadge' => 'GURU',
            'subtitle' => 'Guru Subjek',
            'icon' => '📘',
            'url' => $urlGuruDashboard,
            'badgeCircleClass' => 'bg-stone-100 text-stone-900 border-2 border-stone-300 shadow-md',
            'miniBadgeClass' => 'bg-stone-100 text-stone-800 border-stone-300',
            'dotClass' => 'bg-emerald-400',
        ];
    }

    if ($hasPanitia) {
        $availableRoles['panitia'] = [
            'name' => $labelPanitia,
            'shortBadge' => 'KP',
            'sidebarBadge' => 'KP',
            'subtitle' => $panitiaSubjek ? "Ketua Panitia • {$panitiaSubjek}" : 'Ketua Panitia',
            'icon' => '🔬',
            'url' => $urlPanitiaDashboard,
            'badgeCircleClass' => 'bg-[#7a1420] text-rose-50 border-2 border-rose-300/80 shadow-lg shadow-black/40',
            'miniBadgeClass' => 'bg-amber-400 text-stone-950 border-amber-200',
            'dotClass' => 'bg-amber-400',
        ];
    }

    if ($hasGuruKelas) {
        $availableRoles['guru_kelas'] = [
            'name' => $labelGuruKelas,
            'shortBadge' => 'GK',
            'sidebarBadge' => 'GK',
            'subtitle' => $namaKelas ? "Guru Kelas • {$namaKelas}" : 'Guru Kelas',
            'icon' => '🏫',
            'url' => $urlGuruKelas,
            'badgeCircleClass' => 'bg-amber-200 text-stone-900 border-2 border-amber-50 shadow-md',
            'miniBadgeClass' => 'bg-amber-400 text-stone-950 border-amber-200',
            'dotClass' => 'bg-amber-400',
        ];
    }

    if ($hasICT) {
        $availableRoles['ict'] = [
            'name' => 'Pentadbir Sistem (ICT)',
            'shortBadge' => 'ICT',
            'sidebarBadge' => 'ICT',
            'subtitle' => $subICT,
            'icon' => '💻',
            'url' => $urlIctDashboard,
            'badgeCircleClass' => 'bg-[#6b0d17] text-white border-2 border-amber-300/80 shadow-lg shadow-black/50',
            'miniBadgeClass' => 'bg-amber-400 text-stone-950 border-amber-200',
            'dotClass' => 'bg-amber-400',
        ];
    }

    $defaultRoleKey = array_key_exists('pk', $availableRoles)
        ? 'pk'
        : (array_key_first($availableRoles) ?? '');

    $initialRoleData = $availableRoles[$defaultRoleKey] ?? [
        'shortBadge' => '-',
        'sidebarBadge' => '-',
        'subtitle' => 'Tiada Peranan',
    ];
@endphp

<body x-data class="min-h-full flex flex-col text-stone-800 selection:bg-rose-900 selection:text-white">

    <!-- ============================================================== -->
    <!-- OVERLAY LOADING SEMASA MEMUAT NAIK PAPARAN PERANAN BAHARU      -->
    <!-- ============================================================== -->
    <div x-show="$store.roleUI.isSwitching"
         x-transition.opacity.duration.200ms
         x-cloak
         class="fixed inset-0 z-[80] bg-stone-900/35 backdrop-blur-[2px] flex items-center justify-center p-4 no-print">
        <div class="bg-white rounded-2xl shadow-2xl border border-stone-200 px-5 py-4 flex items-center gap-3.5 max-w-sm">
            <div class="w-8 h-8 rounded-full border-[3px] border-stone-200 border-t-[#7a1420] animate-spin shrink-0"></div>
            <div>
                <p class="text-xs font-extrabold text-stone-900">Menukar Peranan...</p>
                <p class="text-[11px] text-stone-500">
                    Memuatkan paparan <span class="font-bold text-[#7a1420]" x-text="$store.roleUI.switchingToName"></span>
                </p>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TOAST NOTIFICATION: BERJAYA TUKAR PERANAN (3 SAAT)             -->
    <!-- ============================================================== -->
    <div x-show="$store.roleUI.showToast"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-4 scale-95"
         x-cloak
         class="fixed top-4 left-1/2 -translate-x-1/2 z-[70] w-[92%] max-w-md pointer-events-auto no-print">
        <div class="relative overflow-hidden bg-stone-900/95 backdrop-blur-md text-white px-4 py-3 rounded-2xl shadow-2xl border border-emerald-400/50 flex items-center gap-3">
            <!-- Ikon Peranan -->
            <div class="w-9 h-9 rounded-xl bg-emerald-500/20 border border-emerald-400/40 flex items-center justify-center text-lg shrink-0"
                 x-text="$store.roleUI.current.icon">
            </div>

            <!-- Mesej Berjaya Tukar Peranan -->
            <div class="flex-1 min-w-0">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-400 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Berjaya Tukar Peranan</span>
                </p>
                <p class="text-xs sm:text-sm font-semibold text-white truncate">
                    Paparan kini ditukar kepada: <span class="text-amber-300 font-bold" x-text="$store.roleUI.current.name"></span>
                </p>
            </div>

            <!-- Butang Tutup Manual -->
            <button @click="$store.roleUI.showToast = false" class="p-1 text-stone-400 hover:text-white rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Bar Kemajuan 3 Saat -->
            <div :key="$store.roleUI.toastKey" class="absolute bottom-0 left-0 h-0.5 bg-gradient-to-r from-emerald-400 via-amber-300 to-emerald-500 animate-toast-bar"></div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- 1. SIDEBAR PENOLONG KANAN                                      -->
    <!-- ============================================================== -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-[#3d080e] via-[#4a0d13] to-[#240407] text-white flex flex-col justify-between transition-transform duration-300 -translate-x-full lg:translate-x-0 shadow-2xl border-r border-stone-800">
        
        <div class="flex-1 overflow-y-auto">
            <!-- Header Sidebar -->
            <div class="p-6 border-b border-white/10 flex items-center gap-3.5">
                <div class="p-2 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shadow-inner">
                    <img src="{{ asset('images/logo.png') }}" 
                         alt="Logo SK Mat Kilau" 
                         class="h-10 w-auto object-contain"
                         onerror="this.src='https://placehold.co/80x80/7a1420/ffffff?text=SKMK'">
                </div>
                <div>
                    <h2 class="font-extrabold text-sm tracking-wide uppercase">SK MAT KILAU</h2>
                    <span class="inline-block px-2 py-0.5 bg-amber-400/20 text-amber-200 border border-amber-300/30 text-[10px] font-bold rounded-full">
                        Portal Pentadbir (PK)
                    </span>
                </div>
            </div>

            <!-- Senarai Menu Pentadbiran Kurikulum (Dinamik Aktif) -->
            <div class="px-4 py-5 space-y-2">
                <p class="px-2 text-[10px] font-bold uppercase tracking-wider text-rose-300/70">Pengurusan Kurikulum</p>

                <!-- KAD 1: DASHBOARD -->
                @php $isDashboard = request()->routeIs('pk.dashboard*') || request()->is('pk/dashboard*'); @endphp
                <a href="{{ $urlPkDashboard }}" 
                   class="block p-3 rounded-2xl border transition group {{ $isDashboard ? 'bg-white/15 border-white/20 shadow-md' : 'bg-white/5 border-white/10 hover:bg-white/10' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isDashboard ? 'bg-[#7a1420] text-rose-200' : 'bg-black/20 text-rose-300 group-hover:bg-[#7a1420] group-hover:text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-stone-200 group-hover:text-white">Dashboard PK</h4>
                            <p class="text-[10px] text-stone-400 truncate">Ringkasan Kurikulum</p>
                        </div>
                    </div>
                </a>

                <!-- KAD 2: SEMAKAN eRPH -->
                @php $isErph = request()->routeIs('pk.erph*') || request()->routeIs('erph.*') || request()->is('*erph*'); @endphp
                <a href="{{ $urlErph }}" 
                   class="block p-3 rounded-2xl border transition group {{ $isErph ? 'bg-white/15 border-white/20 shadow-md' : 'bg-white/5 border-white/10 hover:bg-white/10' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isErph ? 'bg-[#7a1420] text-rose-200' : 'bg-black/20 text-rose-300 group-hover:bg-[#7a1420] group-hover:text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-stone-200 group-hover:text-white">Semakan eRPH</h4>
                            <p class="text-[10px] text-stone-400 truncate">Pengesahan Guru</p>
                        </div>
                    </div>
                </a>

                <!-- KAD 3: PBD -->
                @php $isPbd = request()->routeIs('pbd.*') || request()->is('*pbd*'); @endphp
                <a href="{{ $urlPbd }}" 
                   class="block p-3 rounded-2xl border transition group {{ $isPbd ? 'bg-white/15 border-white/20 shadow-md' : 'bg-white/5 border-white/10 hover:bg-white/10' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isPbd ? 'bg-[#7a1420] text-rose-200' : 'bg-black/20 text-rose-300 group-hover:bg-[#7a1420] group-hover:text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-stone-200 group-hover:text-white">Pantau PBD</h4>
                            <p class="text-[10px] text-stone-400 truncate">Analisis TP Murid</p>
                        </div>
                    </div>
                </a>

                <!-- KAD 4: UASA -->
                @php $isUasa = request()->routeIs('uasa.*') || request()->is('*uasa*'); @endphp
                <a href="{{ $urlUasa }}" 
                   class="block p-3 rounded-2xl border transition group {{ $isUasa ? 'bg-white/15 border-white/20 shadow-md' : 'bg-white/5 border-white/10 hover:bg-white/10' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isUasa ? 'bg-[#7a1420] text-rose-200' : 'bg-black/20 text-rose-300 group-hover:bg-[#7a1420] group-hover:text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-stone-200 group-hover:text-white">Analisis UASA</h4>
                            <p class="text-[10px] text-stone-400 truncate">Laporan Peperiksaan</p>
                        </div>
                    </div>
                </a>

                <!-- KAD 5: RPT -->
                @php $isRpt = request()->routeIs('pk.rpt*') || request()->routeIs('rpt.*') || request()->is('*rpt*'); @endphp
                <a href="{{ $urlRpt }}" 
                   class="block p-3 rounded-2xl border transition group {{ $isRpt ? 'bg-white/15 border-white/20 shadow-md' : 'bg-white/5 border-white/10 hover:bg-white/10' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isRpt ? 'bg-[#7a1420] text-rose-200' : 'bg-black/20 text-rose-300 group-hover:bg-[#7a1420] group-hover:text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-stone-200 group-hover:text-white">RPT</h4>
                            <p class="text-[10px] text-stone-400 truncate">Penyelarasan Tahunan</p>
                        </div>
                    </div>
                </a>

                <!-- KAD 6: PENGURUSAN DSKP -->
                @php $isDskp = request()->routeIs('pk.dskp*') || request()->routeIs('dskp.*') || request()->is('*dskp*'); @endphp
                <a href="{{ $urlDskp }}" 
                   class="block p-3 rounded-2xl border transition group {{ $isDskp ? 'bg-white/15 border-white/20 shadow-md' : 'bg-white/5 border-white/10 hover:bg-white/10' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isDskp ? 'bg-[#7a1420] text-rose-200' : 'bg-black/20 text-rose-300 group-hover:bg-[#7a1420] group-hover:text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-stone-200 group-hover:text-white">Pengurusan DSKP</h4>
                            <p class="text-[10px] text-stone-400 truncate">Muat Naik & Selenggara</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Profil Bawah Sidebar Penolong Kanan: Lencana Bulatan Kontra + Flash Emas 1 Saat (Data DB) -->
        <div class="p-3 border-t border-white/10 bg-black/20">
            <div :class="$store.roleUI.isFlashing ? 'animate-gold-flash' : 'bg-black/25 border-white/10 hover:bg-white/10 hover:border-white/20'"
                 class="p-2.5 rounded-2xl border transition-all duration-300 flex items-center justify-between gap-2">
                
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Bulatan Lencana Peranan -->
                    <div :class="$store.roleUI.current.badgeCircleClass"
                         class="w-11 h-11 rounded-full flex items-center justify-center font-extrabold text-[10px] tracking-tight shrink-0 transition-all duration-300 select-none"
                         x-text="$store.roleUI.current.sidebarBadge">
                        {{ $initialRoleData['sidebarBadge'] }}
                    </div>

                    <div class="text-left min-w-0">
                        <p class="text-xs font-bold text-white truncate max-w-[125px]">
                            {{ $namaPengguna }}
                        </p>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span :class="$store.roleUI.current.dotClass" class="w-1.5 h-1.5 rounded-full shrink-0"></span>
                            <p class="text-[10px] font-semibold text-rose-100/90 truncate max-w-[115px]" 
                               x-text="$store.roleUI.current.subtitle">
                                {{ $initialRoleData['subtitle'] }}
                            </p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ $urlLogout }}" class="shrink-0"
                      onsubmit="sessionStorage.removeItem('skmk_active_role'); sessionStorage.removeItem('skmk_pending_role_toast');">
                    @csrf
                    <button type="submit" title="Log Keluar" class="p-2 text-stone-400 hover:text-rose-300 hover:bg-white/10 rounded-xl transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Overlay Mobile Backdrop -->
    <div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm hidden lg:hidden"></div>

    <!-- ============================================================== -->
    <!-- 2. KAWASAN KANDUNGAN UTAMA (lg:pl-72)                          -->
    <!-- ============================================================== -->
    <div class="lg:pl-72 flex flex-col flex-1">

        <!-- 3. TOP STICKY NAVBAR -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-stone-200 px-4 sm:px-8 py-2.5 sm:py-3 flex items-center justify-between no-print">
            
            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Hamburger Mobile -->
                <button type="button" onclick="toggleSidebar()" class="p-2 text-stone-600 hover:bg-stone-100 rounded-xl lg:hidden focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Butang Kembali -->
                <button type="button" onclick="window.history.back()" 
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-stone-200 bg-stone-50 hover:bg-[#7a1420] hover:text-white text-stone-700 text-xs font-bold transition shadow-sm group">
                    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali</span>
                </button>

                <!-- Breadcrumbs Dinamik -->
                <div class="hidden sm:flex items-center gap-2 text-xs text-stone-400 font-medium border-l border-stone-200 pl-4">
                    <span>Pengurusan Kurikulum</span>
                    <svg class="w-3.5 h-3.5 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-[#7a1420] font-bold">@yield('breadcrumb', 'Portal Penolong Kanan')</span>
                </div>
            </div>

            <!-- Tarikh & Profil Pentadbir Dropdown (Gaya Ringkas + Data DB) -->
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-stone-100 text-stone-700 rounded-xl text-xs font-semibold">
                    <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ date('d M Y') }}</span>
                </div>

                <!-- Dropdown Profil & Penukar Peranan Alpine.js -->
                <div x-data="{ open: false }" class="relative">
                    <!-- Butang Trigger: Nama + Chevron + Bulatan Inisial & Mini Badge Emas PK -->
                    <button @click="open = !open" 
                            type="button"
                            :class="$store.roleUI.isFlashing ? 'animate-gold-border bg-amber-50/40' : 'border-transparent hover:bg-stone-100'"
                            class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-full border-2 transition-all duration-200 focus:outline-none">
                        
                        <!-- Nama Pengguna Sebenar + Arrow -->
                        <div class="hidden sm:flex items-center gap-1.5">
                            <span class="text-xs font-bold text-[#4a0d13] truncate max-w-[160px]">
                                {{ $namaPengguna }}
                            </span>
                            <svg class="w-3.5 h-3.5 text-[#4a0d13] transition-transform duration-200" 
                                 :class="{ 'rotate-180': open }" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>

                        <!-- Bulatan Inisial Nama + Mini Badge Peranan -->
                        <div class="relative shrink-0">
                            <div class="w-9 h-9 rounded-full bg-[#7a1420] text-white font-bold flex items-center justify-center text-xs shadow-sm">
                                {{ $inisialPengguna ?: 'PK' }}
                            </div>

                            <span :class="$store.roleUI.current.miniBadgeClass"
                                  class="absolute -top-1 -right-1.5 px-1.5 py-0.5 rounded-full text-[8px] font-extrabold leading-none shadow-sm border transition-all duration-300"
                                  x-text="$store.roleUI.current.shortBadge">
                                {{ $initialRoleData['shortBadge'] }}
                            </span>
                        </div>
                    </button>

                    <!-- Menu Dropdown Ringkas -->
                    <div x-show="open" 
                         @click.away="open = false" 
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                         x-cloak
                         class="absolute right-0 mt-2 w-64 sm:w-72 bg-white rounded-2xl shadow-2xl z-50 text-stone-700 border border-stone-200 p-3 overflow-hidden">
                        
                        <!-- Tajuk -->
                        <div class="flex items-center justify-between px-1.5 pb-2.5">
                            <p class="text-xs font-extrabold text-stone-900">
                                {{ count($availableRoles) > 1 ? 'Tukar Peranan' : 'Peranan Akaun' }}
                            </p>
                            <span class="text-[10px] font-semibold text-stone-400">
                                {{ count($availableRoles) }} peranan
                            </span>
                        </div>

                        <!-- Senarai Peranan Gaya Radio (Hanya Dari Database Pengguna) -->
                        <div class="space-y-1">
                            @forelse($availableRoles as $roleKey => $role)
                                <a href="{{ $role['url'] }}" 
                                   @click.prevent="open = false; $store.roleUI.switchRole('{{ $roleKey }}', '{{ $role['url'] }}');"
                                   :class="$store.roleUI.activeKey === '{{ $roleKey }}' ? 'bg-stone-100' : 'hover:bg-stone-50'"
                                   class="flex items-center justify-between px-2.5 py-2.5 rounded-xl transition group">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span x-show="$store.roleUI.activeKey === '{{ $roleKey }}'" class="w-4 h-4 rounded-full bg-[#6b0d17] text-white flex items-center justify-center shrink-0">
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </span>
                                        <span x-show="$store.roleUI.activeKey !== '{{ $roleKey }}'" class="w-4 h-4 rounded-full border-2 border-stone-300 bg-white shrink-0"></span>

                                        <div class="text-left min-w-0">
                                            <p class="text-xs font-bold text-stone-900 truncate">{{ $role['name'] }}</p>
                                            <p x-show="$store.roleUI.activeKey !== '{{ $roleKey }}'" class="text-[10px] text-stone-400">Klik untuk tukar</p>
                                        </div>
                                    </div>

                                    <span x-show="$store.roleUI.activeKey === '{{ $roleKey }}'" 
                                          class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold shrink-0">
                                        Sedang Aktif
                                    </span>
                                </a>
                            @empty
                                <p class="px-2.5 py-2 text-xs text-stone-400">Tiada peranan ditetapkan dalam pangkalan data.</p>
                            @endforelse

                            @if(count($availableRoles) === 1)
                                <p class="px-2.5 pt-1 text-[10px] text-stone-400">
                                    Tiada peranan tambahan ditetapkan untuk akaun ini.
                                </p>
                            @endif
                        </div>

                        <!-- Garis Pemisah, Log Keluar & Profil Pentadbir -->
                        <div class="mt-3 pt-3 border-t border-stone-100 space-y-2">
                            <form method="POST" action="{{ $urlLogout }}"
                                  onsubmit="sessionStorage.removeItem('skmk_active_role'); sessionStorage.removeItem('skmk_pending_role_toast');">
                                @csrf
                                <button type="submit" 
                                        class="w-full py-2 px-3 rounded-xl border border-stone-200 bg-white hover:bg-rose-50 hover:text-[#7a1420] hover:border-rose-200 text-xs font-bold text-stone-800 transition text-center">
                                    Log Keluar
                                </button>
                            </form>

                            <a href="{{ $urlProfile }}" 
                               class="block text-center text-[11px] font-medium text-stone-400 hover:text-[#7a1420] transition">
                                Profil Pentadbir
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- KANDUNGAN HALAMAN UTAMA DENGAN ANIMASI SUBTLE FADE-IN -->
        <main :class="$store.roleUI.isContentFading ? 'animate-content-fade' : ''" class="flex-1">
            @yield('content')
        </main>

    </div>

    <!-- JAVASCRIPT TOGGLE SIDEBAR MOBILE & ROLE SWITCHER -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar && backdrop) {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            }
        }

        document.addEventListener('alpine:init', () => {
            const dbRoles = @json((object) $availableRoles);
            const allowedRoleKeys = Object.keys(dbRoles);

            const isPkRoute = {{ (
                request()->routeIs('pk.*', 'pbd.*', 'uasa.*', 'erph.*', 'rpt.*', 'dskp.*')
                || request()->is('pk/*', '*pbd*', '*uasa*', '*erph*', '*rpt*', '*dskp*')
            ) ? 'true' : 'false' }};
            const isPanitiaRoute = {{ request()->routeIs('panitia.*') ? 'true' : 'false' }};
            const isGuruKelasRoute = {{ request()->routeIs('guru-kelas.*') ? 'true' : 'false' }};
            const isIctRoute = {{ (request()->routeIs('ict.*') || request()->is('ict/*')) ? 'true' : 'false' }};
            const savedRole = sessionStorage.getItem('skmk_active_role');

            const defaultRole = allowedRoleKeys.includes('pk')
                ? 'pk'
                : (allowedRoleKeys[0] || '');

            let initialRole = defaultRole;

            if (isPkRoute && allowedRoleKeys.includes('pk')) {
                initialRole = 'pk';
            } else if (isPanitiaRoute && allowedRoleKeys.includes('panitia')) {
                initialRole = 'panitia';
            } else if (isGuruKelasRoute && allowedRoleKeys.includes('guru_kelas')) {
                initialRole = 'guru_kelas';
            } else if (isIctRoute && allowedRoleKeys.includes('ict')) {
                initialRole = 'ict';
            } else if (savedRole && allowedRoleKeys.includes(savedRole)) {
                initialRole = savedRole;
            } else if (initialRole) {
                sessionStorage.setItem('skmk_active_role', initialRole);
            }

            Alpine.store('roleUI', {
                activeKey: initialRole,
                showToast: false,
                toastKey: 0,
                isFlashing: false,
                isContentFading: false,
                isSwitching: false,
                switchingToName: '',
                _flashTimer: null,
                _fadeTimer: null,
                _toastTimer: null,

                // Hanya terima peranan milik pengguna daripada database
                roles: dbRoles,

                get current() {
                    return this.roles[this.activeKey] || this.roles[defaultRole] || {
                        name: 'Tiada Peranan',
                        shortBadge: '-',
                        sidebarBadge: '-',
                        subtitle: 'Tiada Peranan',
                        icon: '👤',
                        badgeCircleClass: 'bg-stone-100 text-stone-900 border-2 border-stone-300 shadow-md',
                        miniBadgeClass: 'bg-stone-100 text-stone-800 border-stone-300',
                        dotClass: 'bg-stone-400'
                    };
                },

                switchRole(roleKey, targetUrl) {
                    if (!this.roles[roleKey]) return;
                    if (roleKey === this.activeKey) return;

                    this.switchingToName = this.roles[roleKey].name;
                    this.isSwitching = true;

                    sessionStorage.setItem('skmk_active_role', roleKey);
                    sessionStorage.setItem('skmk_pending_role_toast', JSON.stringify({
                        roleKey: roleKey,
                        timestamp: Date.now()
                    }));

                    if (!targetUrl || targetUrl === window.location.href) {
                        window.location.reload();
                    } else {
                        window.location.href = targetUrl;
                    }
                },

                checkPendingToast() {
                    const pending = sessionStorage.getItem('skmk_pending_role_toast');
                    if (!pending) return;

                    sessionStorage.removeItem('skmk_pending_role_toast');

                    try {
                        const data = JSON.parse(pending);
                        if (data && data.roleKey && this.roles[data.roleKey] && (Date.now() - data.timestamp < 15000)) {
                            this.activeKey = data.roleKey;
                            setTimeout(() => {
                                this.triggerFeedbackAnimations();
                            }, 120);
                        }
                    } catch (e) {
                        // Abaikan jika data sessionStorage tidak sah
                    }
                },

                triggerFeedbackAnimations() {
                    this.isFlashing = false;
                    this.isContentFading = false;
                    clearTimeout(this._flashTimer);
                    clearTimeout(this._fadeTimer);
                    clearTimeout(this._toastTimer);

                    requestAnimationFrame(() => {
                        this.isFlashing = true;
                        this.isContentFading = true;
                        this.toastKey++;
                        this.showToast = true;

                        this._flashTimer = setTimeout(() => {
                            this.isFlashing = false;
                        }, 1000);

                        this._fadeTimer = setTimeout(() => {
                            this.isContentFading = false;
                        }, 450);

                        this._toastTimer = setTimeout(() => {
                            this.showToast = false;
                        }, 3000);
                    });
                }
            });
        });

        document.addEventListener('alpine:initialized', () => {
            if (window.Alpine && Alpine.store('roleUI')) {
                Alpine.store('roleUI').checkPendingToast();
            }
        });

        window.addEventListener('pageshow', () => {
            if (window.Alpine && Alpine.store('roleUI')) {
                Alpine.store('roleUI').isSwitching = false;
            }
        });
    </script>

    <!-- Chart.js CDN (Wajib ada sebelum @yield('scripts')) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @yield('scripts')

</body>
</html>