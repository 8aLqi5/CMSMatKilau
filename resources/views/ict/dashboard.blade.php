@extends('layouts.ict.indexict')

@section('title', 'Dashboard ICT - SK Mat Kilau')
@section('breadcrumb', 'Dashboard ICT')

@section('content')
@php
    $usersCollection = ($users ?? collect()) instanceof \Illuminate\Pagination\AbstractPaginator
        ? $users->getCollection()
        : collect($users ?? []);

    $totalBerdaftar = $jumlahAkaunBerdaftar ?? $usersCollection->count();
    $totalAktif = $akaunAktif ?? $totalBerdaftar;
    $totalGuru = $guruMengajar ?? 0;
    $totalPentadbir = $akaunPentadbir ?? 0;

    $verifiedCount = $verifiedCount ?? $usersCollection->filter(fn ($u) => !empty($u->email_verified_at))->count();
    $unverifiedCount = $unverifiedCount ?? max($totalBerdaftar - $verifiedCount, 0);

    $roleSummaryCollection = collect($roleSummary ?? []);
    if ($roleSummaryCollection->isEmpty() && $usersCollection->isNotEmpty()) {
        $roleSummaryCollection = $usersCollection
            ->groupBy(fn ($u) => strtolower(trim($u->role ?? 'guru')))
            ->map(fn ($group, $key) => [
                'label' => in_array($key, ['pk', 'ict']) ? strtoupper($key) : ucfirst($key),
                'total' => $group->count(),
            ])
            ->values();
    }

    $roleLabels = $roleSummaryCollection->map(fn ($r) => data_get($r, 'label', 'Lain-lain'))->values();
    $roleTotals = $roleSummaryCollection->map(fn ($r) => (int) data_get($r, 'total', 0))->values();
    $recentUsers = $usersCollection->take(5);
@endphp

<main class="flex-1 p-4 sm:p-6 space-y-6 w-full">

    <!-- Notifikasi -->
    @if (session('success'))
        <div role="status" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs sm:text-sm font-semibold flex items-center justify-between shadow-sm">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 font-bold">&times;</button>
        </div>
    @endif

    <!-- 1. BANNER UTAMA DASHBOARD ICT -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#4a0d13] via-[#7a1420] to-[#590e18] p-6 sm:p-8 text-white shadow-xl shadow-[#7a1420]/15 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-xs font-semibold text-rose-200 border border-white/15 mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                Panel Pentadbir ICT • Sesi {{ date('Y') }}
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Selamat Bertugas, {{ Auth::user()->name ?? 'Staf ICT' }}!
            </h1>
            <p class="text-stone-200 text-xs sm:text-sm mt-1.5 leading-relaxed">
                Ringkasan eksekutif pengurusan pengguna portal: Pantau agihan <strong>{{ $totalBerdaftar }} akaun berdaftar</strong>, pecahan peranan warga sekolah serta status pengesahan e-mel dalam satu paparan.
            </p>
        </div>

        <div class="relative z-10 flex items-center gap-3 shrink-0">
            <a href="{{ route('ict.users.index') }}"
               class="inline-flex items-center gap-2 px-5 py-3.5 bg-white hover:bg-stone-100 text-[#7a1420] font-extrabold text-xs sm:text-sm rounded-2xl shadow-lg transition transform active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span>Buka Pengurusan Pengguna</span>
            </a>
        </div>
    </section>

    <!-- 2. 4 KAD STATISTIK RINGKASAN PENGGUNA -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- Kad 1: Jumlah Akaun -->
        <a href="{{ route('ict.users.index') }}"
           class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-rose-300 hover:-translate-y-1 transition-all duration-200">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-[#7a1420] transition-colors">Akaun Berdaftar</span>
                <div class="w-9 h-9 rounded-xl bg-rose-50 text-[#7a1420] flex items-center justify-center group-hover:bg-[#7a1420] group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-stone-900">{{ $totalBerdaftar }} <span class="text-xs font-semibold text-stone-400">Akaun</span></div>
            <p class="text-[11px] text-stone-400 mt-1">Keseluruhan pengguna sistem</p>
            <div class="mt-2.5 flex items-center gap-1 text-[11px] font-bold text-[#7a1420]">
                <span>Lihat semua pengguna</span>
                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
        </a>

        <!-- Kad 2: Akaun Aktif -->
        <a href="{{ route('ict.users.index', ['status' => 'aktif']) }}"
           class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-emerald-300 hover:-translate-y-1 transition-all duration-200">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-emerald-700 transition-colors">Akaun Aktif</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-emerald-700">{{ $totalAktif }} <span class="text-xs font-semibold text-stone-400">Akaun</span></div>
            <p class="text-[11px] text-stone-400 mt-1">Dibenarkan log masuk ke portal</p>
            <div class="mt-2.5 flex items-center gap-1 text-[11px] font-bold text-emerald-700">
                <span>Semak akaun aktif</span>
                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
        </a>

        <!-- Kad 3: Guru Mengajar -->
        <a href="{{ route('ict.users.index', ['role' => 'guru']) }}"
           class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 transition-all duration-200">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-blue-700 transition-colors">Guru Mengajar</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-stone-900">{{ $totalGuru }} <span class="text-xs font-semibold text-stone-400">Orang</span></div>
            <p class="text-[11px] text-stone-400 mt-1">Akaun berperanan guru PdP</p>
            <div class="mt-2.5 flex items-center gap-1 text-[11px] font-bold text-blue-700">
                <span>Tapis senarai guru</span>
                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
        </a>

        <!-- Kad 4: Pentadbir (PK & ICT) -->
        <a href="{{ route('ict.users.index', ['role' => 'pk']) }}"
           class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-purple-300 hover:-translate-y-1 transition-all duration-200">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-purple-700 transition-colors">Pentadbir &amp; ICT</span>
                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-purple-700">{{ $totalPentadbir }} <span class="text-xs font-semibold text-stone-400">Akaun</span></div>
            <p class="text-[11px] text-stone-400 mt-1">Akses Penolong Kanan &amp; ICT</p>
            <div class="mt-2.5 flex items-center gap-1 text-[11px] font-bold text-purple-700">
                <span>Urus akses pentadbir</span>
                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
        </a>
    </section>

    <!-- 3. ANALITIK BARIS 1: DONUT CHART (PERANAN) & BAR CHART (RINGKASAN PENGGUNA) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- CARTA DONUT (5 Lajur): TABURAN PERANAN PENGGUNA -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <h2 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Taburan Peranan Pengguna</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-[#7a1420] text-[10px] font-bold">Donut Chart</span>
                </div>
                <p class="text-xs text-stone-500 mb-5">Pecahan akaun berdaftar mengikut peranan dalam sistem.</p>

                <div class="h-56 relative flex items-center justify-center">
                    <canvas id="ictRoleDonutChart"></canvas>
                </div>
            </div>

            <!-- Breakdown Ringkas Peranan -->
            <div class="mt-5 pt-4 border-t border-stone-100 grid grid-cols-2 gap-2.5 text-xs">
                @forelse ($roleSummaryCollection as $index => $role)
                    @php
                        $dotColors = ['bg-[#7a1420]', 'bg-blue-600', 'bg-amber-500', 'bg-purple-600', 'bg-emerald-500'];
                        $dotClass = $dotColors[$index % count($dotColors)];
                    @endphp
                    <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-100 flex items-center justify-between">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $dotClass }}"></span>
                            <span class="text-[11px] font-semibold text-stone-600 truncate">{{ data_get($role, 'label') }}</span>
                        </div>
                        <span class="font-extrabold text-stone-900 ml-2">{{ data_get($role, 'total') }}</span>
                    </div>
                @empty
                    <p class="col-span-2 text-center text-stone-400 text-xs">Tiada data peranan.</p>
                @endforelse
            </div>
        </div>

        <!-- CARTA BAR (7 Lajur): RINGKASAN STATISTIK PENGGUNA -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Ringkasan Kategori Pengguna Sistem</h2>
                            <span class="px-2.5 py-0.5 rounded-full bg-stone-100 text-stone-700 text-[10px] font-bold">Bar Chart</span>
                        </div>
                        <p class="text-xs text-stone-500 mt-0.5">Perbandingan bilangan akaun mengikut kategori &amp; status semasa.</p>
                    </div>
                </div>

                <div class="h-64 relative">
                    <canvas id="ictSummaryBarChart"></canvas>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between text-xs text-stone-400 gap-2">
                <span>*Data disegerakkan terus daripada rekod Pengurusan Pengguna.</span>
                <a href="{{ route('ict.users.index') }}" class="font-bold text-[#7a1420] hover:underline">
                    Urus Pengguna &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- 4. ANALITIK BARIS 2: PIE CHART (PENGESAHAN E-MEL) & PENGGUNA TERKINI -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- CARTA PIE (5 Lajur): STATUS PENGESAHAN E-MEL -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <h2 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Status Pengesahan E-mel</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">Pie Chart</span>
                </div>
                <p class="text-xs text-stone-500 mb-5">Nisbah akaun yang telah mengesahkan alamat e-mel rasmi.</p>

                <div class="h-52 relative flex items-center justify-center">
                    <canvas id="ictVerifiedPieChart"></canvas>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-stone-100 grid grid-cols-2 gap-3 text-center text-xs">
                <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-100">
                    <span class="block text-[10px] font-bold text-emerald-700 uppercase">Disahkan</span>
                    <span class="text-base font-extrabold text-emerald-900">{{ $verifiedCount }} Akaun</span>
                </div>
                <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-100">
                    <span class="block text-[10px] font-bold text-amber-700 uppercase">Belum Disahkan</span>
                    <span class="text-base font-extrabold text-amber-900">{{ $unverifiedCount }} Akaun</span>
                </div>
            </div>
        </div>

        <!-- PRATONTON PENGGUNA TERKINI (7 Lajur) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-6 border-b border-stone-100 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-extrabold text-sm sm:text-base text-stone-900">Pengguna Berdaftar Terkini</h2>
                        <p class="text-xs text-stone-500 mt-0.5">Pratonton 5 akaun terbaru daripada halaman Pengurusan Pengguna.</p>
                    </div>
                    <a href="{{ route('ict.users.index') }}" class="text-xs font-bold text-[#7a1420] hover:underline whitespace-nowrap">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-stone-600">
                        <thead class="bg-stone-50 text-[10px] font-extrabold uppercase tracking-wider text-stone-500 border-b border-stone-100">
                            <tr>
                                <th class="py-3.5 px-6">Pengguna</th>
                                <th class="py-3.5 px-4">Peranan</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-6 text-right">Tarikh Daftar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse ($recentUsers as $user)
                                @php
                                    $r = strtolower(trim($user->role ?? 'guru'));
                                    $badgeClass = match (true) {
                                        str_contains($r, 'ict') => 'bg-rose-50 text-[#7a1420] border-rose-200',
                                        str_contains($r, 'pk') || str_contains($r, 'penolong') => 'bg-purple-50 text-purple-700 border-purple-200',
                                        str_contains($r, 'panitia') => 'bg-amber-50 text-amber-700 border-amber-200',
                                        default => 'bg-blue-50 text-blue-700 border-blue-200',
                                    };
                                @endphp
                                <tr class="hover:bg-stone-50/70 transition">
                                    <td class="py-3.5 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-xl bg-rose-50 border border-rose-100 text-[#7a1420] font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-stone-900 truncate">{{ $user->name }}</p>
                                                <p class="text-[11px] text-stone-400 font-mono truncate">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-block px-2.5 py-0.5 rounded-lg border text-[10px] font-bold {{ $badgeClass }}">
                                            {{ in_array($r, ['pk', 'ict']) ? strtoupper($r) : ucfirst($user->role ?? 'Guru') }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-6 text-right text-stone-500">
                                        {{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-stone-400">Tiada pengguna berdaftar untuk dipaparkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="px-6 py-3.5 bg-stone-50/60 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="text-stone-500 text-[11px]">Perlu tambah, edit peranan atau agih subjek?</span>
                <a href="{{ route('ict.users.index') }}" class="font-extrabold text-[#7a1420] hover:underline">
                    Pergi ke Pengurusan Pengguna &rarr;
                </a>
            </div>
        </div>
    </section>

</main>
@endsection

@section('scripts')
<script>
    function initIctCharts() {
        const roleLabels = @json($roleLabels);
        const roleTotals = @json($roleTotals);

        // 1. DONUT CHART: TABURAN PERANAN PENGGUNA
        const donutCtx = document.getElementById('ictRoleDonutChart');
        if (donutCtx) {
            new Chart(donutCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: roleLabels.length ? roleLabels : ['Tiada Data'],
                    datasets: [{
                        data: roleTotals.length ? roleTotals : [1],
                        backgroundColor: ['#7a1420', '#2563eb', '#f59e0b', '#9333ea', '#10b981'],
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return ' ' + context.label + ': ' + context.parsed + ' akaun';
                                }
                            }
                        }
                    }
                }
            });
        }

        // 2. BAR CHART: RINGKASAN KATEGORI PENGGUNA
        const barCtx = document.getElementById('ictSummaryBarChart');
        if (barCtx) {
            new Chart(barCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['Berdaftar', 'Akaun Aktif', 'Guru Mengajar', 'Pentadbir & ICT', 'E-mel Disahkan'],
                    datasets: [{
                        label: 'Bilangan Akaun',
                        data: [
                            {{ (int) $totalBerdaftar }},
                            {{ (int) $totalAktif }},
                            {{ (int) $totalGuru }},
                            {{ (int) $totalPentadbir }},
                            {{ (int) $verifiedCount }}
                        ],
                        backgroundColor: ['#7a1420', '#10b981', '#2563eb', '#9333ea', '#f59e0b'],
                        borderRadius: 8,
                        barPercentage: 0.55
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: '#f1f5f9' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return ' Jumlah: ' + context.parsed.y + ' akaun';
                                }
                            }
                        }
                    }
                }
            });
        }

        // 3. PIE CHART: STATUS PENGESAHAN E-MEL
        const pieCtx = document.getElementById('ictVerifiedPieChart');
        if (pieCtx) {
            new Chart(pieCtx.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: ['Disahkan', 'Belum Disahkan'],
                    datasets: [{
                        data: [{{ (int) $verifiedCount }}, {{ (int) $unverifiedCount }}],
                        backgroundColor: ['#10b981', '#f59e0b'],
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return ' ' + context.label + ': ' + context.parsed + ' akaun';
                                }
                            }
                        }
                    }
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart !== 'undefined') {
            initIctCharts();
        } else {
            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
            script.onload = initIctCharts;
            document.head.appendChild(script);
        }
    });
</script>
@endsection