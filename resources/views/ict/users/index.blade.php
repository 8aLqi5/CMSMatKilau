@extends('layouts.ict.indexict')

@section('content')
@php
    $adaCarian = $adaCarian ?? request()->anyFilled(['search', 'role', 'status', 'show']);

    $isAllActive       = request('show') === 'all' && !request()->anyFilled(['search', 'role', 'status']);
    $isGuruActive      = request('role') === 'guru';
    $isPanitiaActive   = request('role') === 'panitia';
    $isPentadbirActive = request('role') === 'pentadbir';

    $usersCollection = $users instanceof \Illuminate\Pagination\AbstractPaginator
        ? $users->getCollection()
        : collect($users);

    $extractRoles = function ($user) {
        $roles = [];

        $rawRoles = $user->roles ?? null;
        if ($rawRoles instanceof \Illuminate\Support\Collection) {
            foreach ($rawRoles as $item) {
                $roles[] = is_object($item) ? ($item->name ?? $item->role ?? '') : $item;
            }
        } elseif (is_array($rawRoles)) {
            $roles = $rawRoles;
        } elseif (is_string($rawRoles) && str_starts_with(trim($rawRoles), '[')) {
            $decoded = json_decode($rawRoles, true);
            if (is_array($decoded)) {
                $roles = $decoded;
            }
        }

        if (empty($roles) && !empty($user->role)) {
            $rawRole = trim((string) $user->role);
            if (str_starts_with($rawRole, '[')) {
                $decoded = json_decode($rawRole, true);
                $roles = is_array($decoded) ? $decoded : [$rawRole];
            } else {
                $roles = preg_split('/\s*[,;|]\s*/', $rawRole, -1, PREG_SPLIT_NO_EMPTY);
            }
        }

        $roles = collect($roles)
            ->map(fn ($r) => strtolower(trim((string) $r)))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return !empty($roles) ? $roles : ['guru'];
    };

    $totalAkaun = $stats['total'] ?? (method_exists($users, 'total') ? $users->total() : $usersCollection->count());
    $bilGuru = $stats['guru'] ?? $usersCollection->filter(function ($u) use ($extractRoles) {
        return collect($extractRoles($u))->contains(fn ($r) => str_contains($r, 'guru'));
    })->count();
    $bilPanitia = $stats['panitia'] ?? $usersCollection->filter(function ($u) use ($extractRoles) {
        return collect($extractRoles($u))->contains(fn ($r) => str_contains($r, 'panitia'));
    })->count();
    $bilPentadbir = $stats['pentadbir'] ?? $usersCollection->filter(function ($u) use ($extractRoles) {
        return collect($extractRoles($u))->contains(fn ($r) => str_contains($r, 'pk') || str_contains($r, 'penolong') || str_contains($r, 'ict'));
    })->count();

    $senaraiSubjekSistem = ['Sains', 'Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Pendidikan Islam', 'Sejarah', 'RBT'];

    $senaraiGredDG = [
        'DG9 (DG41)',
        'DG10 (DG44)',
        'DG12 (DG48)',
        'DG13 (DG52)',
        'DG14 (DG54)',
        'DG5 (DG29)',
        'DG6 (DG32)',
        'DG7 (DG34)',
        'DG8 (DG38)',
    ];
@endphp

<main class="flex-1 p-4 sm:p-6 space-y-6 w-full">

    <!-- NOTIFIKASI SUKSES / RALAT -->
    @if (session('success'))
        <div role="status" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs sm:text-sm font-semibold flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="p-1 text-emerald-500 hover:text-emerald-700 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if (session('warning') || session('error'))
        <div role="alert" class="p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl text-xs sm:text-sm font-semibold flex items-center justify-between shadow-sm">
            <span>{{ session('warning') ?? session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="p-1 text-amber-500 hover:text-amber-700 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    <!-- 1. BANNER UTAMA -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#4a0d13] via-[#7a1420] to-[#590e18] p-6 sm:p-8 text-white shadow-xl shadow-[#7a1420]/15 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-[10px] font-bold uppercase tracking-wider text-rose-100 border border-white/15 mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                Kawalan Akses &amp; Direktori Pengguna
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Pengurusan Pengguna</h1>
            <p class="text-xs sm:text-sm text-stone-200 mt-1.5 leading-relaxed">
                Daftar akaun baharu, agihkan peranan serta tetapkan gred DG dan mata pelajaran pengajaran warga SK Mat Kilau.
            </p>
        </div>

        <div class="relative z-10 shrink-0">
            <button type="button" onclick="openModal()"
                    class="inline-flex items-center gap-2 px-5 py-3.5 bg-white hover:bg-stone-100 text-[#7a1420] rounded-2xl text-xs sm:text-sm font-extrabold shadow-lg transition transform active:scale-95 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Daftar Pengguna Baru</span>
            </button>
        </div>
    </section>

    <!-- 2. KAD RINGKASAN STATISTIK (BOLEH DIKLIK UNTUK TAPIS) -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Kad 1: Jumlah Akaun (Papar Semua) -->
        <a href="{{ route('ict.users.index', ['show' => 'all']) }}"
           class="group block rounded-2xl border p-4 sm:p-5 shadow-sm transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 {{ $isAllActive ? 'bg-rose-50/50 border-[#7a1420] ring-2 ring-[#7a1420]/20' : 'bg-white border-stone-200/80 hover:border-rose-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider {{ $isAllActive ? 'text-[#7a1420]' : 'text-stone-500' }}">Jumlah Akaun</span>
                <span class="w-8 h-8 rounded-xl bg-rose-50 text-[#7a1420] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
            </div>
            <p class="mt-2.5 text-2xl font-extrabold text-stone-900">{{ $totalAkaun }}</p>
            <div class="mt-1 flex items-center justify-between">
                <p class="text-[11px] text-stone-400">Rekod berdaftar</p>
                <span class="text-[10px] font-bold {{ $isAllActive ? 'text-[#7a1420]' : 'text-stone-400 group-hover:text-[#7a1420]' }} transition">
                    {{ $isAllActive ? 'Dipaparkan' : 'Papar semua →' }}
                </span>
            </div>
        </a>

        <!-- Kad 2: Guru PdP -->
        <a href="{{ route('ict.users.index', ['role' => 'guru']) }}"
           class="group block rounded-2xl border p-4 sm:p-5 shadow-sm transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 {{ $isGuruActive ? 'bg-blue-50/50 border-blue-600 ring-2 ring-blue-600/20' : 'bg-white border-stone-200/80 hover:border-blue-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider {{ $isGuruActive ? 'text-blue-700' : 'text-stone-500' }}">Guru PdP</span>
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </span>
            </div>
            <p class="mt-2.5 text-2xl font-extrabold text-stone-900">{{ $bilGuru }}</p>
            <div class="mt-1 flex items-center justify-between">
                <p class="text-[11px] text-stone-400">Akaun guru biasa</p>
                <span class="text-[10px] font-bold {{ $isGuruActive ? 'text-blue-700' : 'text-stone-400 group-hover:text-blue-700' }} transition">
                    {{ $isGuruActive ? 'Ditapis' : 'Tapis →' }}
                </span>
            </div>
        </a>

        <!-- Kad 3: Ketua Panitia -->
        <a href="{{ route('ict.users.index', ['role' => 'panitia']) }}"
           class="group block rounded-2xl border p-4 sm:p-5 shadow-sm transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 {{ $isPanitiaActive ? 'bg-amber-50/60 border-amber-600 ring-2 ring-amber-600/20' : 'bg-white border-stone-200/80 hover:border-amber-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider {{ $isPanitiaActive ? 'text-amber-700' : 'text-stone-500' }}">Ketua Panitia</span>
                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </span>
            </div>
            <p class="mt-2.5 text-2xl font-extrabold text-stone-900">{{ $bilPanitia }}</p>
            <div class="mt-1 flex items-center justify-between">
                <p class="text-[11px] text-stone-400">Penyelaras subjek</p>
                <span class="text-[10px] font-bold {{ $isPanitiaActive ? 'text-amber-700' : 'text-stone-400 group-hover:text-amber-700' }} transition">
                    {{ $isPanitiaActive ? 'Ditapis' : 'Tapis →' }}
                </span>
            </div>
        </a>

        <!-- Kad 4: Pentadbir & ICT -->
        <a href="{{ route('ict.users.index', ['role' => 'pentadbir']) }}"
           class="group block rounded-2xl border p-4 sm:p-5 shadow-sm transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 {{ $isPentadbirActive ? 'bg-purple-50/50 border-purple-600 ring-2 ring-purple-600/20' : 'bg-white border-stone-200/80 hover:border-purple-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider {{ $isPentadbirActive ? 'text-purple-700' : 'text-stone-500' }}">Pentadbir &amp; ICT</span>
                <span class="w-8 h-8 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
            </div>
            <p class="mt-2.5 text-2xl font-extrabold text-stone-900">{{ $bilPentadbir }}</p>
            <div class="mt-1 flex items-center justify-between">
                <p class="text-[11px] text-stone-400">Akses PK &amp; Staf ICT</p>
                <span class="text-[10px] font-bold {{ $isPentadbirActive ? 'text-purple-700' : 'text-stone-400 group-hover:text-purple-700' }} transition">
                    {{ $isPentadbirActive ? 'Ditapis' : 'Tapis →' }}
                </span>
            </div>
        </a>
    </section>

    <!-- 3. KAD PENAPIS -->
    <section class="bg-white p-5 sm:p-6 rounded-3xl border border-stone-200/80 shadow-sm">
        <form method="GET" action="{{ route('ict.users.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
            <div class="lg:col-span-5">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Cari Pengguna</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cth: Cikgu Faiz, azra@skmatkilau.edu.my..."
                           class="w-full pl-9 pr-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white transition">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Peranan</label>
                <select name="role" class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white transition cursor-pointer">
                    <option value="">-- Semua Peranan --</option>
                    <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="panitia" {{ request('role') == 'panitia' ? 'selected' : '' }}>Ketua Panitia</option>
                    <option value="pk" {{ request('role') == 'pk' ? 'selected' : '' }}>Penolong Kanan (PK)</option>
                    <option value="ict" {{ request('role') == 'ict' ? 'selected' : '' }}>Staf ICT</option>
                    <option value="pentadbir" {{ request('role') == 'pentadbir' ? 'selected' : '' }}>Pentadbir &amp; ICT (PK / ICT)</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Status Akaun</label>
                <select name="status" class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white transition cursor-pointer">
                    <option value="">-- Semua Status --</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ request('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs font-bold transition shadow-sm flex items-center justify-center gap-1.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Tapis</span>
                </button>
                @if($adaCarian)
                    <a href="{{ route('ict.users.index') }}"
                       class="py-2.5 px-3 border border-stone-200 bg-stone-50 hover:bg-stone-100 text-stone-600 rounded-xl text-xs font-bold transition"
                       title="Set semula penapis">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- 4. SENARAI JADUAL AKAUN PENGGUNA -->
    <section class="bg-white rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden">
        <div class="p-5 sm:px-6 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <h2 class="font-extrabold text-stone-900 text-sm sm:text-base">Senarai Akaun Berdaftar</h2>
                @if($adaCarian)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-[#7a1420] border border-rose-200">
                        {{ method_exists($users, 'total') ? $users->total() : $usersCollection->count() }} Hasil Carian
                    </span>
                @endif
            </div>
            <p class="text-[11px] text-stone-400">
                {{ $adaCarian ? 'Klik ikon pensel untuk kemaskini peranan, gred DG dan mata pelajaran pengguna.' : 'Memaparkan akaun terkini daripada pangkalan data. Gunakan penapis di atas untuk mengecilkan senarai.' }}
            </p>
        </div>

        @if ($usersCollection->isNotEmpty() || $adaCarian)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-stone-50 text-[10px] font-extrabold text-stone-500 uppercase tracking-wider border-b border-stone-100">
                            <th class="py-3.5 px-6">Nama Pengguna</th>
                            <th class="py-3.5 px-6">Emel Rasmi</th>
                            <th class="py-3.5 px-6">Peranan</th>
                            <th class="py-3.5 px-6">Status Akaun</th>
                            <th class="py-3.5 px-6">Tarikh Daftar</th>
                            <th class="py-3.5 px-6 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($users as $user)
                            @php
                                $userRoles = $extractRoles($user);

                                $editSubjects = [];
                                if ($user->relationLoaded('assignments') || method_exists($user, 'assignments')) {
                                    foreach ($user->assignments as $item) {
                                        if (!empty($item->subjek)) {
                                            $editSubjects[] = ['subjek' => $item->subjek];
                                        }
                                    }
                                }

                                $editPayload = [
                                    'id'             => $user->id,
                                    'name'           => $user->name,
                                    'email'          => $user->email,
                                    'gred_dg'        => $user->gred_dg ?? '',
                                    'roles'          => $userRoles,
                                    'panitia_subjek' => $user->panitia_subjek ?? '',
                                    'subjects'       => $editSubjects,
                                    'created_at'     => $user->created_at ? $user->created_at->format('d/m/Y') : '-',
                                ];
                            @endphp

                            <tr class="hover:bg-stone-50/80 transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-rose-50 border border-rose-100 text-[#7a1420] font-extrabold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5">
                                                <p class="font-bold text-stone-900 truncate">{{ $user->name }}</p>
                                                @if(!empty($user->gred_dg))
                                                    <span class="px-1.5 py-0.5 rounded-md bg-stone-100 border border-stone-200 text-stone-600 text-[9px] font-bold shrink-0">
                                                        {{ $user->gred_dg }}
                                                    </span>
                                                @endif
                                            </div>
                                            @if(!empty($user->panitia_subjek))
                                                <p class="text-[10px] text-amber-700 font-semibold truncate">Panitia: {{ $user->panitia_subjek }}</p>
                                            @endif
                                            @if(!empty($editSubjects))
                                                <p class="text-[10px] text-stone-400 truncate">
                                                    Subjek: {{ collect($editSubjects)->pluck('subjek')->implode(', ') }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-6 text-stone-600 font-mono text-[11px]">{{ $user->email }}</td>

                                <td class="py-4 px-6">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($userRoles as $r)
                                            @php
                                                $badgeColor = match (true) {
                                                    str_contains($r, 'ict') => 'bg-rose-50 text-[#7a1420] border-rose-200',
                                                    str_contains($r, 'pk') || str_contains($r, 'penolong') => 'bg-purple-50 text-purple-700 border-purple-200',
                                                    str_contains($r, 'panitia') => 'bg-amber-50 text-amber-700 border-amber-200',
                                                    default => 'bg-blue-50 text-blue-700 border-blue-200',
                                                };
                                                $labelPeranan = match (true) {
                                                    $r === 'pk' || str_contains($r, 'penolong') => 'PK',
                                                    str_contains($r, 'ict') => 'Staf ICT',
                                                    str_contains($r, 'panitia') => 'Ketua Panitia',
                                                    str_contains($r, 'guru') => 'Guru',
                                                    default => ucfirst($r),
                                                };
                                            @endphp
                                            <span class="inline-block px-2.5 py-0.5 font-bold text-[10px] rounded-lg border {{ $badgeColor }}">
                                                {{ $labelPeranan }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>

                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                </td>

                                <td class="py-4 px-6 text-stone-500">
                                    {{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}
                                </td>

                                <td class="py-4 px-6 text-center">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <button type="button"
                                                onclick="openViewModal(@js($editPayload))"
                                                class="p-2 text-stone-500 hover:text-[#7a1420] bg-stone-50 hover:bg-rose-50 border border-stone-200/80 hover:border-rose-200 rounded-xl transition cursor-pointer"
                                                title="Lihat Profil">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>
                                        <button type="button"
                                                onclick="openEditModal(@js($editPayload))"
                                                class="p-2 text-stone-500 hover:text-[#7a1420] bg-stone-50 hover:bg-rose-50 border border-stone-200/80 hover:border-rose-200 rounded-xl transition cursor-pointer"
                                                title="Kemas Kini">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button type="button"
                                                onclick="openDeleteModal({{ $user->id }}, @js($user->name), @js($user->email))"
                                                class="p-2 text-stone-500 hover:text-rose-700 bg-stone-50 hover:bg-rose-50 border border-stone-200/80 hover:border-rose-200 rounded-xl transition cursor-pointer"
                                                title="Padam Pengguna">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-10 text-center">
                                    <p class="text-xs font-bold text-stone-500">Tiada rekod pengguna dijumpai bagi carian ini.</p>
                                    <a href="{{ route('ict.users.index') }}" class="inline-block mt-2 text-xs font-bold text-[#7a1420] hover:underline">
                                        Set semula carian
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($users, 'hasPages') && $users->hasPages())
                <div class="p-4 sm:px-6 border-t border-stone-100 bg-stone-50/40">
                    {{ $users->links() }}
                </div>
            @endif
        @else
            <div class="p-12 text-center space-y-2">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-rose-50 border border-rose-100 text-[#7a1420] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <p class="text-xs sm:text-sm font-bold text-stone-700">Tiada data dipaparkan buat masa ini</p>
                <p class="text-[11px] text-stone-400 max-w-md mx-auto">
                    Sila masukkan nama/emel pada ruangan <strong>Cari Pengguna</strong> atau pilih <strong>Peranan / Status Akaun</strong>, kemudian tekan butang <strong>Tapis</strong> untuk memaparkan senarai pengguna.
                </p>
            </div>
        @endif
    </section>

</main>

<!-- 5. MODAL LIHAT PROFIL PENGGUNA (VIEW) -->
<div id="viewUserModal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/60 backdrop-blur-sm hidden p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-stone-200 overflow-hidden my-8">
        <div class="px-6 py-5 bg-gradient-to-r from-[#4a0d13] via-[#7a1420] to-[#590e18] text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div id="viewAvatar" class="w-10 h-10 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center font-extrabold text-sm">
                    U
                </div>
                <div>
                    <h3 id="viewName" class="text-sm font-extrabold tracking-tight">Nama Pengguna</h3>
                    <p id="viewEmail" class="text-[11px] text-rose-200 font-mono">emel@skmatkilau.edu.my</p>
                </div>
            </div>
            <button type="button" onclick="closeViewModal()" class="p-1.5 text-rose-200 hover:text-white hover:bg-white/10 rounded-xl transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-6 space-y-4 text-xs">
            <div class="grid grid-cols-3 gap-3">
                <div class="p-3 rounded-2xl bg-stone-50 border border-stone-200/80">
                    <span class="block text-[10px] font-bold uppercase text-stone-400">Status Akaun</span>
                    <span class="font-bold text-emerald-700 mt-0.5 block">Aktif</span>
                </div>
                <div class="p-3 rounded-2xl bg-stone-50 border border-stone-200/80">
                    <span class="block text-[10px] font-bold uppercase text-stone-400">Gred DG</span>
                    <span id="viewGredDg" class="font-bold text-stone-800 mt-0.5 block">-</span>
                </div>
                <div class="p-3 rounded-2xl bg-stone-50 border border-stone-200/80">
                    <span class="block text-[10px] font-bold uppercase text-stone-400">Tarikh Daftar</span>
                    <span id="viewCreatedAt" class="font-bold text-stone-800 mt-0.5 block">-</span>
                </div>
            </div>

            <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200/80">
                <span class="block text-[10px] font-bold uppercase text-stone-400 mb-2">Peranan Aktif</span>
                <div id="viewRoles" class="flex flex-wrap gap-1.5"></div>
                <p id="viewPanitiaSubjek" class="hidden mt-2 text-[11px] font-semibold text-amber-700"></p>
            </div>

            <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200/80">
                <span class="block text-[10px] font-bold uppercase text-stone-400 mb-2">Mata Pelajaran Diajar</span>
                <div id="viewSubjects" class="flex flex-wrap gap-1.5"></div>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5 border-t border-stone-100">
                <button type="button" onclick="closeViewModal()" class="px-4 py-2.5 border border-stone-200 text-stone-600 rounded-xl text-xs font-bold hover:bg-stone-100 transition cursor-pointer">
                    Tutup
                </button>
                <button type="button" onclick="switchToEditFromView()" class="px-5 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs font-bold shadow-md transition cursor-pointer">
                    Kemaskini Akaun
                </button>
            </div>
        </div>
    </div>
</div>

<!-- 6. MODAL KEMASKINI PENGGUNA (EDIT) -->
<div id="editUserModal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/60 backdrop-blur-sm hidden p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl border border-stone-200 overflow-hidden flex flex-col my-8">
        <div class="px-6 py-5 bg-gradient-to-r from-[#4a0d13] via-[#7a1420] to-[#590e18] text-white flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold tracking-tight">Kemaskini Maklumat Pengguna</h3>
                <p class="text-[11px] text-rose-200 mt-0.5">Tambah atau kemaskini gred DG, peranan serta mata pelajaran yang diajar.</p>
            </div>
            <button type="button" onclick="closeEditModal()" class="p-1.5 text-rose-200 hover:text-white hover:bg-white/10 rounded-xl transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="editUserForm" method="POST" class="p-6 sm:p-7 space-y-5 max-h-[75vh] overflow-y-auto">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="editName" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Nama Penuh</label>
                    <input id="editName" type="text" name="name" required maxlength="255"
                           class="w-full px-4 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white transition">
                </div>
                <div>
                    <label for="editEmail" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Emel Rasmi / DELIMa</label>
                    <input id="editEmail" type="email" name="email" required maxlength="255"
                           class="w-full px-4 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white transition">
                </div>
            </div>

            <div>
                <label for="editGredDg" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Gred Jawatan (DG)</label>
                <select id="editGredDg" name="gred_dg"
                        class="w-full px-4 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white transition cursor-pointer">
                    <option value="">-- Pilih Gred DG --</option>
                    @foreach($senaraiGredDG as $dg)
                        <option value="{{ $dg }}">{{ $dg }}</option>
                    @endforeach
                </select>
            </div>

            <div class="p-4 bg-stone-50/80 rounded-2xl border border-stone-200 space-y-3">
                <div>
                    <h4 class="text-xs font-bold text-[#7a1420] uppercase tracking-wider">Peranan Sistem</h4>
                    <p class="text-[11px] text-stone-500">Pilih peranan pengguna dan mata pelajaran yang berkaitan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                    <label class="flex items-center gap-2.5 p-2.5 bg-white rounded-xl border border-stone-200 text-xs font-semibold text-stone-700 cursor-pointer hover:border-stone-300 has-[:checked]:border-[#7a1420] has-[:checked]:bg-rose-50/40 transition">
                        <input type="checkbox" name="roles[]" value="guru" id="editCheckGuru" onchange="toggleEditGuruField()" class="edit-role-checkbox rounded border-stone-300 text-[#7a1420] focus:ring-[#7a1420]">
                        <span>Guru Biasa (PdP)</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 bg-white rounded-xl border border-stone-200 text-xs font-semibold text-stone-700 cursor-pointer hover:border-stone-300 has-[:checked]:border-[#7a1420] has-[:checked]:bg-rose-50/40 transition">
                        <input type="checkbox" name="roles[]" value="panitia" id="editCheckPanitia" onchange="toggleEditPanitiaField()" class="edit-role-checkbox rounded border-stone-300 text-[#7a1420] focus:ring-[#7a1420]">
                        <span>Ketua Panitia</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 bg-white rounded-xl border border-stone-200 text-xs font-semibold text-stone-700 cursor-pointer hover:border-stone-300 has-[:checked]:border-[#7a1420] has-[:checked]:bg-rose-50/40 transition">
                        <input type="checkbox" name="roles[]" value="pk" class="edit-role-checkbox rounded border-stone-300 text-[#7a1420] focus:ring-[#7a1420]">
                        <span>Penolong Kanan</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 bg-white rounded-xl border border-stone-200 text-xs font-semibold text-stone-700 cursor-pointer hover:border-stone-300 has-[:checked]:border-[#7a1420] has-[:checked]:bg-rose-50/40 transition">
                        <input type="checkbox" name="roles[]" value="ict" class="edit-role-checkbox rounded border-stone-300 text-[#7a1420] focus:ring-[#7a1420]">
                        <span>Staf ICT</span>
                    </label>
                </div>

                <!-- Mata Pelajaran Guru Biasa -->
                <div id="editGuruContainer" class="hidden pt-2 space-y-2 border-t border-stone-200/70">
                    <div class="flex items-center justify-between gap-2">
                        <label class="block text-[11px] font-bold text-stone-700">Guru Biasa Bagi Mata Pelajaran:</label>
                        <button type="button" onclick="tambahBarisSubjekEdit()" class="px-2.5 py-1 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-lg text-[10px] font-bold transition cursor-pointer">
                            + Tambah Subjek
                        </button>
                    </div>
                    <div id="editSenaraiSubjekContainer" class="space-y-2"></div>
                </div>

                <!-- Subjek Ketua Panitia -->
                <div id="editPanitiaContainer" class="hidden pt-2 border-t border-stone-200/70">
                    <label for="editPanitiaSubjek" class="block text-[11px] font-bold text-stone-700 mb-1">Ketua Panitia Bagi Subjek:</label>
                    <select id="editPanitiaSubjek" name="panitia_subjek" class="w-full px-3 py-2 bg-white border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                        <option value="">-- Pilih Panitia Matapelajaran --</option>
                        @foreach($senaraiSubjekSistem as $sub)
                            <option value="{{ $sub }}">{{ $sub }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-3 flex items-center justify-end gap-3 border-t border-stone-100">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 border border-stone-200 text-stone-600 rounded-xl text-xs font-bold hover:bg-stone-100 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs font-extrabold shadow-md shadow-[#7a1420]/30 transition cursor-pointer">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 7. MODAL PENDAFTARAN PENGGUNA (TAMBAH BARU) -->
<div id="userModal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/60 backdrop-blur-sm hidden p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl border border-stone-200 overflow-hidden flex flex-col my-8">
        <div class="px-6 py-5 bg-gradient-to-r from-[#4a0d13] via-[#7a1420] to-[#590e18] text-white flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold tracking-tight">Daftar Pengguna Baharu</h3>
                <p class="text-[11px] text-rose-200 mt-0.5">Lengkapkan maklumat profil, gred DG, peranan dan mata pelajaran pengguna.</p>
            </div>
            <button type="button" onclick="closeModal()" class="p-1.5 text-rose-200 hover:text-white hover:bg-white/10 rounded-xl transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('ict.users.store') }}" method="POST" class="p-6 sm:p-7 space-y-5 max-h-[75vh] overflow-y-auto">
            @csrf

            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Nama Penuh</label>
                        <input type="text" name="name" required placeholder="Cth: Cikgu Mohd Zulkifli bin Kassim"
                               class="w-full px-4 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Emel Rasmi / DELIMa</label>
                        <input type="email" name="email" required placeholder="nama@skmatkilau.edu.my"
                               class="w-full px-4 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 bg-stone-50 rounded-2xl border border-stone-200/80">
                        <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Gred Jawatan (DG)</label>
                        <select name="gred_dg"
                                class="w-full px-3.5 py-2 bg-white border border-stone-200 rounded-xl text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#7a1420] cursor-pointer">
                            <option value="">-- Pilih Gred DG --</option>
                            @foreach($senaraiGredDG as $dg)
                                <option value="{{ $dg }}">{{ $dg }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="p-4 bg-stone-50 rounded-2xl border border-stone-200/80">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider">Kata Laluan Sementara</label>
                            <button type="button" onclick="generateRandomPassword()" class="text-[11px] text-[#7a1420] font-bold hover:underline cursor-pointer">
                                Auto-Jana Selamat
                            </button>
                        </div>
                        <input type="text" name="password" id="tempPassword" required placeholder="Skmatkilau@2026"
                               class="w-full px-3.5 py-2 bg-white border border-stone-200 rounded-xl text-xs font-mono focus:outline-none focus:ring-2 focus:ring-[#7a1420]">
                    </div>
                </div>
            </div>

            <div class="p-4 bg-stone-50/80 rounded-2xl border border-stone-200 space-y-3">
                <div>
                    <h4 class="text-xs font-bold text-[#7a1420] uppercase tracking-wider">Peranan Sistem</h4>
                    <p class="text-[11px] text-stone-500">Pilih peranan yang dikehendaki untuk pengguna ini.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                    <label class="flex items-center gap-2.5 p-2.5 bg-white rounded-xl border border-stone-200 text-xs font-semibold text-stone-700 cursor-pointer hover:border-stone-300 has-[:checked]:border-[#7a1420] has-[:checked]:bg-rose-50/40 transition">
                        <input type="checkbox" name="roles[]" value="guru" id="checkGuru" checked onchange="toggleGuruField()" class="rounded border-stone-300 text-[#7a1420] focus:ring-[#7a1420]">
                        <span>Guru Biasa (PdP)</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 bg-white rounded-xl border border-stone-200 text-xs font-semibold text-stone-700 cursor-pointer hover:border-stone-300 has-[:checked]:border-[#7a1420] has-[:checked]:bg-rose-50/40 transition">
                        <input type="checkbox" name="roles[]" value="panitia" id="checkPanitia" onchange="togglePanitiaField()" class="rounded border-stone-300 text-[#7a1420] focus:ring-[#7a1420]">
                        <span>Ketua Panitia</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 bg-white rounded-xl border border-stone-200 text-xs font-semibold text-stone-700 cursor-pointer hover:border-stone-300 has-[:checked]:border-[#7a1420] has-[:checked]:bg-rose-50/40 transition">
                        <input type="checkbox" name="roles[]" value="pk" class="rounded border-stone-300 text-[#7a1420] focus:ring-[#7a1420]">
                        <span>Penolong Kanan</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 bg-white rounded-xl border border-stone-200 text-xs font-semibold text-stone-700 cursor-pointer hover:border-stone-300 has-[:checked]:border-[#7a1420] has-[:checked]:bg-rose-50/40 transition">
                        <input type="checkbox" name="roles[]" value="ict" class="rounded border-stone-300 text-[#7a1420] focus:ring-[#7a1420]">
                        <span>Staf ICT</span>
                    </label>
                </div>

                <!-- Mata Pelajaran Guru Biasa (Tanpa Kelas) -->
                <div id="guruContainer" class="pt-2 space-y-2 border-t border-stone-200/70">
                    <div class="flex items-center justify-between gap-2">
                        <label class="block text-[11px] font-bold text-stone-700">Guru Biasa Bagi Mata Pelajaran:</label>
                        <button type="button" onclick="tambahBarisSubjek()" class="px-2.5 py-1 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-lg text-[10px] font-bold transition cursor-pointer">
                            + Tambah Subjek
                        </button>
                    </div>

                    <div id="senaraiSubjekContainer" class="space-y-2">
                        <div class="flex items-center gap-2 baris-subjek">
                            <select name="subjek_diajar[]" class="flex-1 px-3 py-2 bg-white border border-stone-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#7a1420]">
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                @foreach($senaraiSubjekSistem as $sub)
                                    <option value="{{ $sub }}">{{ $sub }}</option>
                                @endforeach
                            </select>
                            <button type="button" onclick="padamBarisSubjek(this)" class="p-2 text-stone-400 hover:text-rose-600 bg-white border border-stone-200 rounded-xl transition cursor-pointer" title="Padam subjek">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Subjek Ketua Panitia -->
                <div id="panitiaContainer" class="hidden pt-2 border-t border-stone-200/70">
                    <label class="block text-[11px] font-bold text-stone-700 mb-1">Ketua Panitia Bagi Subjek:</label>
                    <select name="panitia_subjek" class="w-full px-3 py-2 bg-white border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                        <option value="">-- Pilih Panitia Matapelajaran --</option>
                        @foreach($senaraiSubjekSistem as $sub)
                            <option value="{{ $sub }}">{{ $sub }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-3 flex items-center justify-end gap-3 border-t border-stone-100">
                <button type="button" onclick="closeModal()" class="px-5 py-2.5 border border-stone-200 text-stone-600 rounded-xl text-xs font-bold hover:bg-stone-100 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs font-extrabold shadow-md shadow-[#7a1420]/30 transition cursor-pointer">
                    Daftar &amp; Berikan Akses
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL PENGESAHAN PADAM PENGGUNA -->
<div id="deleteUserModal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/60 backdrop-blur-sm hidden p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-stone-200/80 p-8 sm:p-9 text-center my-8">
        <!-- Ikon Tong Sampah di Tengah -->
        <div class="w-14 h-14 mx-auto mb-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </div>

        <!-- Tajuk & Mesej -->
        <h3 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">
            Padam Akaun Pengguna?
        </h3>
        <p class="mt-2.5 text-sm text-stone-500 leading-relaxed">
            Adakah anda pasti ingin memadam akaun
            <span class="font-bold text-stone-800">"<span id="deleteUserName">-</span>"</span>
            (<span id="deleteUserEmail" class="font-mono text-xs text-stone-600">-</span>)?
            <br>
            Tindakan ini tidak boleh dikembalikan selepas dipadam.
        </p>

        <!-- Butang Batal & Padam -->
        <form id="deleteUserForm" method="POST" class="mt-7 grid grid-cols-2 gap-3">
            @csrf
            @method('DELETE')

            <button type="button" onclick="closeDeleteModal()"
                    class="w-full py-3 px-4 bg-white hover:bg-stone-50 border border-stone-200 text-stone-700 rounded-2xl text-sm font-bold transition cursor-pointer">
                Batal
            </button>
            <button type="submit"
                    class="w-full py-3 px-4 bg-rose-600 hover:bg-rose-700 text-white rounded-2xl text-sm font-bold shadow-lg shadow-rose-600/25 transition cursor-pointer">
                Padam
            </button>
        </form>
    </div>
</div>

<script>
    const daftarSubjek = @json($senaraiSubjekSistem);
    let currentViewUserData = null;

    function openModal() {
        toggleGuruField();
        togglePanitiaField();
        document.getElementById('userModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('userModal').classList.add('hidden');
    }

    function openViewModal(userData) {
        currentViewUserData = userData;
        document.getElementById('viewAvatar').textContent = (userData.name || 'U').trim().charAt(0).toUpperCase();
        document.getElementById('viewName').textContent = userData.name || '-';
        document.getElementById('viewEmail').textContent = userData.email || '-';
        document.getElementById('viewGredDg').textContent = userData.gred_dg || '-';
        document.getElementById('viewCreatedAt').textContent = userData.created_at || '-';

        const rolesEl = document.getElementById('viewRoles');
        rolesEl.innerHTML = '';
        const roleLabels = {
            guru: 'Guru Biasa (PdP)',
            panitia: 'Ketua Panitia',
            pk: 'Penolong Kanan',
            ict: 'Staf ICT'
        };
        const roles = Array.isArray(userData.roles) && userData.roles.length ? userData.roles : ['guru'];
        roles.forEach(r => {
            const key = String(r).toLowerCase().trim();
            const span = document.createElement('span');
            span.className = 'px-2.5 py-1 rounded-lg bg-white border border-stone-200 text-[#7a1420] font-bold text-[10px]';
            span.textContent = roleLabels[key] || key.toUpperCase();
            rolesEl.appendChild(span);
        });

        const panitiaEl = document.getElementById('viewPanitiaSubjek');
        if (userData.panitia_subjek) {
            panitiaEl.textContent = 'Ketua Panitia Subjek: ' + userData.panitia_subjek;
            panitiaEl.classList.remove('hidden');
        } else {
            panitiaEl.classList.add('hidden');
        }

        const subjectsEl = document.getElementById('viewSubjects');
        subjectsEl.innerHTML = '';
        const subjects = Array.isArray(userData.subjects) ? userData.subjects : [];
        if (subjects.length > 0) {
            subjects.forEach(item => {
                const pill = document.createElement('span');
                pill.className = 'px-2.5 py-1 rounded-lg bg-white border border-stone-200 font-bold text-stone-800 text-[11px]';
                pill.textContent = item.subjek || '-';
                subjectsEl.appendChild(pill);
            });
        } else {
            subjectsEl.innerHTML = '<p class="text-[11px] text-stone-400">Tiada agihan mata pelajaran direkodkan.</p>';
        }

        document.getElementById('viewUserModal').classList.remove('hidden');
    }

    function closeViewModal() {
        document.getElementById('viewUserModal').classList.add('hidden');
    }

    function switchToEditFromView() {
        closeViewModal();
        if (currentViewUserData) {
            openEditModal(currentViewUserData);
        }
    }

    function openEditModal(userData) {
        const modal = document.getElementById('editUserModal');
        const form = document.getElementById('editUserForm');
        form.action = `{{ url('/ict/users') }}/${userData.id}`;

        document.getElementById('editName').value = userData.name || '';
        document.getElementById('editEmail').value = userData.email || '';

        const gredSelect = document.getElementById('editGredDg');
        const gredValue = userData.gred_dg || '';
        if (gredValue && !Array.from(gredSelect.options).some(opt => opt.value === gredValue)) {
            const opt = document.createElement('option');
            opt.value = gredValue;
            opt.textContent = gredValue;
            gredSelect.appendChild(opt);
        }
        gredSelect.value = gredValue;

        const roleMap = {
            'guru': 'guru',
            'guru biasa': 'guru',
            'guru biasa (pdp)': 'guru',
            'panitia': 'panitia',
            'ketua panitia': 'panitia',
            'pk': 'pk',
            'penolong kanan': 'pk',
            'ict': 'ict',
            'guru ict': 'ict',
            'staf ict': 'ict'
        };
        const normalizedRoles = (userData.roles || []).map(r => {
            const key = String(r).toLowerCase().trim();
            return roleMap[key] || key;
        });

        document.querySelectorAll('.edit-role-checkbox').forEach(cb => {
            cb.checked = normalizedRoles.includes(cb.value);
        });

        document.getElementById('editPanitiaSubjek').value = userData.panitia_subjek || '';

        const editContainer = document.getElementById('editSenaraiSubjekContainer');
        editContainer.innerHTML = '';

        const subjects = Array.isArray(userData.subjects) ? userData.subjects : [];
        if (subjects.length > 0) {
            subjects.forEach(item => tambahBarisSubjekEdit(item.subjek || ''));
        } else {
            tambahBarisSubjekEdit();
        }

        toggleEditGuruField();
        toggleEditPanitiaField();

        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editUserModal').classList.add('hidden');
    }

    function generateRandomPassword() {
        const chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$";
        let pass = "SKMK@";
        for (let i = 0; i < 4; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('tempPassword').value = pass;
    }

    function toggleGuruField() {
        const checkbox = document.getElementById('checkGuru');
        const container = document.getElementById('guruContainer');
        if (checkbox && container) {
            container.classList.toggle('hidden', !checkbox.checked);
            container.querySelectorAll('select').forEach(el => {
                el.disabled = !checkbox.checked;
            });
        }
    }

    function togglePanitiaField() {
        const checkbox = document.getElementById('checkPanitia');
        const container = document.getElementById('panitiaContainer');
        if (checkbox && container) {
            container.classList.toggle('hidden', !checkbox.checked);
            container.querySelectorAll('select').forEach(el => {
                el.disabled = !checkbox.checked;
            });
        }
    }

    function toggleEditGuruField() {
        const checkbox = document.getElementById('editCheckGuru');
        const container = document.getElementById('editGuruContainer');
        if (checkbox && container) {
            container.classList.toggle('hidden', !checkbox.checked);
            container.querySelectorAll('select').forEach(el => {
                el.disabled = !checkbox.checked;
            });
            if (checkbox.checked && document.querySelectorAll('.edit-baris-subjek').length === 0) {
                tambahBarisSubjekEdit();
            }
        }
    }

    function toggleEditPanitiaField() {
        const checkbox = document.getElementById('editCheckPanitia');
        const container = document.getElementById('editPanitiaContainer');
        if (checkbox && container) {
            container.classList.toggle('hidden', !checkbox.checked);
            container.querySelectorAll('select').forEach(el => {
                el.disabled = !checkbox.checked;
            });
        }
    }

    function tambahBarisSubjek() {
        const container = document.getElementById('senaraiSubjekContainer');
        const optionsHtml = daftarSubjek.map(s => `<option value="${s}">${s}</option>`).join('');
        const template = `
            <div class="flex items-center gap-2 baris-subjek">
                <select name="subjek_diajar[]" class="flex-1 px-3 py-2 bg-white border border-stone-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#7a1420]">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    ${optionsHtml}
                </select>
                <button type="button" onclick="padamBarisSubjek(this)" class="p-2 text-stone-400 hover:text-rose-600 bg-white border border-stone-200 rounded-xl transition cursor-pointer" title="Padam subjek">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', template);
    }

    function padamBarisSubjek(btn) {
        const rows = document.querySelectorAll('.baris-subjek');
        if (rows.length > 1) {
            btn.closest('.baris-subjek').remove();
        } else {
            alert('Sekurang-kurangnya satu baris mata pelajaran perlu dikekalkan.');
        }
    }

    function tambahBarisSubjekEdit(selectedSubjek = '') {
        const container = document.getElementById('editSenaraiSubjekContainer');

        const row = document.createElement('div');
        row.className = 'flex items-center gap-2 edit-baris-subjek';

        const subjekSelect = document.createElement('select');
        subjekSelect.name = 'subjek_diajar[]';
        subjekSelect.className = 'flex-1 px-3 py-2 bg-white border border-stone-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#7a1420]';
        subjekSelect.innerHTML = '<option value="">-- Pilih Mata Pelajaran --</option>';

        const subjekOptions = [...daftarSubjek];
        if (selectedSubjek && !subjekOptions.includes(selectedSubjek)) {
            subjekOptions.push(selectedSubjek);
        }
        subjekOptions.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s;
            opt.textContent = s;
            if (s === selectedSubjek) opt.selected = true;
            subjekSelect.appendChild(opt);
        });

        const deleteBtn = document.createElement('button');
        deleteBtn.type = 'button';
        deleteBtn.className = 'p-2 text-stone-400 hover:text-rose-600 bg-white border border-stone-200 rounded-xl transition cursor-pointer';
        deleteBtn.title = 'Padam subjek';
        deleteBtn.onclick = function () { padamBarisSubjekEdit(deleteBtn); };
        deleteBtn.innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        `;

        row.appendChild(subjekSelect);
        row.appendChild(deleteBtn);
        container.appendChild(row);
    }

    function padamBarisSubjekEdit(btn) {
        const rows = document.querySelectorAll('.edit-baris-subjek');
        if (rows.length > 1) {
            btn.closest('.edit-baris-subjek').remove();
        } else {
            alert('Sekurang-kurangnya satu baris mata pelajaran perlu dikekalkan.');
        }
    }

    function openDeleteModal(userId, userName, userEmail) {
        const form = document.getElementById('deleteUserForm');
        form.action = `{{ url('/ict/users') }}/${userId}`;
        document.getElementById('deleteUserName').textContent = userName || '-';
        document.getElementById('deleteUserEmail').textContent = userEmail || '-';
        document.getElementById('deleteUserModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteUserModal').classList.add('hidden');
    }

    window.onclick = function(event) {
        const addModal = document.getElementById('userModal');
        const editModal = document.getElementById('editUserModal');
        const viewModal = document.getElementById('viewUserModal');
        const deleteModal = document.getElementById('deleteUserModal');
        if (event.target === addModal) closeModal();
        if (event.target === editModal) closeEditModal();
        if (event.target === viewModal) closeViewModal();
        if (event.target === deleteModal) closeDeleteModal();
    }
</script>
@endsection