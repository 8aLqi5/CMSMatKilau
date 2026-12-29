@extends('layouts.guru.indexguru')

@section('content')
<!-- ========================================================== -->
<!-- 4. KANDUNGAN DASHBOARD GURU                                -->
<!-- ========================================================== -->
<main class="flex-1 p-4 sm:p-8 space-y-8">
    
    <!-- Banner Aluan -->
    <div class="bg-gradient-to-r from-[#4a0d13] via-[#7a1420] to-[#590e18] rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-[#7a1420]/15 relative overflow-hidden">
        <div class="relative z-10">
            <span class="inline-block px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-xs font-semibold text-rose-200 border border-white/15 mb-3">
                Tahun Akademik {{ date('Y') }}
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Selamat Kembali, {{ Auth::user()->name ?? 'Cikgu Faiz Hakim' }}! 👋
            </h1>
            <p class="text-stone-200 text-xs sm:text-sm mt-1 max-w-2xl leading-relaxed">
                Berikut adalah ringkasan status penghantaran eRPH harian serta kemajuan pengisian pentaksiran PBD, UASA, RPT dan DSKP bagi kelas-kelas anda.
            </p>
        </div>
    </div>

    <!-- ====================================================== -->
    <!-- 5. 6 KAD STATISTIK UTAMA (BERWARNA-WARNI & TIMBUL)     -->
    <!-- ====================================================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        
        <!-- Kad 1: eRPH Dihantar (Disahkan + Menunggu Semakan) -->
        <a href="{{ route('erph.index', ['tab' => ($erphMenunggu ?? 0) > 0 ? 'menunggu' : 'lulus']) }}" 
           class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-emerald-400/60 hover:-translate-y-1.5 transition-all duration-200 cursor-pointer">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-emerald-700 transition-colors">eRPH Dihantar</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-stone-900">{{ $erphDihantar ?? 0 }}</div>
            <p class="text-[10px] text-emerald-600 font-semibold mt-1">
                {{ $erphDisahkan ?? 0 }} Disahkan &bull; {{ $erphMenunggu ?? 0 }} Menunggu
            </p>
            <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-emerald-700">
                <span>Semak rekod eRPH</span>
                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
        </a>

        <!-- Kad 2: Perlu Tindakan (Draf + Perlu Pembetulan) -->
        <a href="{{ route('erph.index', ['tab' => ($erphPembetulan ?? 0) > 0 ? 'pembetulan' : 'draf']) }}" 
           class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-rose-400/60 hover:-translate-y-1.5 transition-all duration-200 cursor-pointer">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-[#7a1420] transition-colors">Perlu Tindakan</span>
                <div class="w-8 h-8 rounded-lg bg-rose-50 text-[#7a1420] flex items-center justify-center group-hover:bg-[#7a1420] group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-[#7a1420]">{{ $erphBelumDihantar ?? 0 }}</div>
            <p class="text-[10px] text-rose-600 font-semibold mt-1">
                {{ $erphDraf ?? 0 }} Draf &bull; {{ $erphPembetulan ?? 0 }} Pembetulan
            </p>
            <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-[#7a1420]">
                <span>Tindakan segera</span>
                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
        </a>

        <!-- Kad 3: PBD Terkini (Tema Ungu/Purple) -->
        <a href="{{ route('pbd.index') }}" 
           class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-purple-400/60 hover:-translate-y-1.5 transition-all duration-200 cursor-pointer">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-purple-700 transition-colors">Status PBD</span>
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-stone-900">{{ ($totalPbd ?? 0) > 0 ? $pbdPercentage . '%' : '—' }}</div>
            <p class="text-[10px] text-purple-600 font-semibold mt-1">{{ $totalPbd ?? 0 }} rekod PBD</p>
            <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-purple-700">
                <span>Buka modul PBD</span>
                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
        </a>

        <!-- Kad 4: UASA Terkini (Tema Biru/Blue) -->
        <a href="{{ route('uasa.index') }}" 
           class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-blue-400/60 hover:-translate-y-1.5 transition-all duration-200 cursor-pointer">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-blue-700 transition-colors">Status UASA</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-stone-900">{{ ($totalUasa ?? 0) > 0 ? $uasaPercentage . '%' : '—' }}</div>
            <p class="text-[10px] text-blue-600 font-semibold mt-1">{{ $totalUasa ?? 0 }} rekod UASA</p>
            <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-blue-700">
                <span>Rekod markah UASA</span>
                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
        </a>

        <!-- Kad 5: RPT Dokumen (Tema Jingga/Amber) -->
        <a href="{{ route('guru.rpt') }}" 
        class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-amber-400/60 hover:-translate-y-1.5 transition-all duration-200 cursor-pointer">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-amber-700 transition-colors">Dokumen RPT</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center group-hover:bg-amber-600 group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-stone-900">{{ $totalRpt ?? 0 }} Fail</div>
            <p class="text-[10px] text-amber-600 font-semibold mt-1">RPT rasmi diterbitkan</p>
            <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-amber-700">
                <span>Lihat sukatan RPT</span>
                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
        </a>

        <!-- Kad 6: DSKP Dokumen (Tema Teal/Turquoise) -->
        <a href="{{ route('guru.dskp') }}" 
           class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-teal-400/60 hover:-translate-y-1.5 transition-all duration-200 cursor-pointer">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-teal-700 transition-colors">Dokumen DSKP</span>
                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-stone-900">{{ $totalDskp ?? 0 }} Fail</div>
            <p class="text-[10px] text-teal-700 font-semibold mt-1">Rujukan silibus</p>
            <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-teal-700">
                <span>Rujukan kurikulum</span>
                <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
            </div>
        </a>

    </div>

    <!-- ====================================================== -->
    <!-- 6. BARIS ANALITIK 1: CARTA eRPH & CARTA PBD/UASA       -->
    <!-- ====================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- CARTA 1: DONUT CHART STATUS eRPH (4 Lajur) -->
        <div class="lg:col-span-4 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Status eRPH Saya</h3>
                    <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-[#7a1420] text-[10px] font-bold">
                        {{ $totalErph ?? (($erphDihantar ?? 0) + ($erphBelumDihantar ?? 0)) }} Rekod
                    </span>
                </div>
                <p class="text-xs text-stone-500 mb-5">Pecahan status keseluruhan rancangan mengajar harian anda.</p>

                <!-- Kanvas Carta Donut eRPH -->
                <div class="h-52 relative flex items-center justify-center">
                    <canvas id="erphPieChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-2xl font-extrabold text-stone-900">
                            {{ $totalErph ?? (($erphDihantar ?? 0) + ($erphBelumDihantar ?? 0)) }}
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Jumlah eRPH</span>
                    </div>
                </div>
            </div>

            <!-- Petunjuk Ringkas 4 Status (Boleh Terus Klik ke Tab Berkaitan) -->
            <div class="mt-5 pt-4 border-t border-stone-100 grid grid-cols-2 gap-2 text-center">
                <a href="{{ route('erph.index', ['tab' => 'lulus']) }}" class="p-2.5 rounded-xl bg-stone-50 hover:bg-emerald-50 border border-stone-100 hover:border-emerald-200 transition block">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-1"></span>
                    <span class="text-[11px] font-bold text-stone-600">Disahkan</span>
                    <p class="text-sm font-extrabold text-emerald-700 mt-0.5">{{ $erphDisahkan ?? 0 }} Rekod</p>
                </a>
                <a href="{{ route('erph.index', ['tab' => 'menunggu']) }}" class="p-2.5 rounded-xl bg-stone-50 hover:bg-amber-50 border border-stone-100 hover:border-amber-200 transition block">
                    <span class="inline-block w-2 h-2 rounded-full bg-amber-500 mr-1"></span>
                    <span class="text-[11px] font-bold text-stone-600">Menunggu</span>
                    <p class="text-sm font-extrabold text-amber-700 mt-0.5">{{ $erphMenunggu ?? 0 }} Rekod</p>
                </a>
                <a href="{{ route('erph.index', ['tab' => 'pembetulan']) }}" class="p-2.5 rounded-xl bg-stone-50 hover:bg-rose-50 border border-stone-100 hover:border-rose-200 transition block">
                    <span class="inline-block w-2 h-2 rounded-full bg-rose-600 mr-1"></span>
                    <span class="text-[11px] font-bold text-stone-600">Pembetulan</span>
                    <p class="text-sm font-extrabold text-rose-700 mt-0.5">{{ $erphPembetulan ?? 0 }} Rekod</p>
                </a>
                <a href="{{ route('erph.index', ['tab' => 'draf']) }}" class="p-2.5 rounded-xl bg-stone-50 hover:bg-stone-100 border border-stone-100 hover:border-stone-300 transition block">
                    <span class="inline-block w-2 h-2 rounded-full bg-stone-500 mr-1"></span>
                    <span class="text-[11px] font-bold text-stone-600">Draf</span>
                    <p class="text-sm font-extrabold text-stone-800 mt-0.5">{{ $erphDraf ?? 0 }} Rekod</p>
                </a>
            </div>
        </div>

        <!-- CARTA 2: GRAF BAR BERKUMPUL PBD vs UASA MENGIKUT KELAS DIAJAR (8 Lajur) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Perbandingan Kemaskini PBD & UASA</h3>
                        <p class="text-xs text-stone-500">Purata TP PBD dan purata markah UASA berdasarkan rekod anda mengikut kelas.</p>
                    </div>

                    <!-- Legend Petunjuk -->
                    <div class="flex items-center gap-4 text-xs font-bold shrink-0">
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded bg-[#7a1420]"></span>
                            <span class="text-stone-700">PBD (%)</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded bg-amber-500"></span>
                            <span class="text-stone-700">UASA (%)</span>
                        </div>
                    </div>
                </div>

                <!-- Kanvas Graf Bar PBD/UASA -->
                <div class="h-72 relative mt-4">
                    <canvas id="pbdUasaBarChart"></canvas>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-stone-100 flex items-center justify-between text-xs text-stone-400">
                <span>Nilai dipaparkan hanya bagi kelas yang mempunyai rekod penilaian.</span>
                <span class="font-semibold text-[#7a1420]">Rekod sebenar</span>
            </div>
        </div>

    </div>

    <!-- ====================================================== -->
    <!-- 7. BARIS ANALITIK 2: CARTA RPT & CARTA DSKP GURU      -->
    <!-- ====================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- CARTA 3: HORIZONTAL BAR CHART - KETERSEDIAAN RPT MENGIKUT SUBJEK (7 Lajur) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-stone-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Ketersediaan RPT Rasmi Mengikut Subjek</h3>
                            <span class="px-2.5 py-0.5 rounded-full {{ ($totalRpt ?? 0) > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-stone-100 text-stone-500 border border-stone-200' }} text-[10px] font-bold">
                                {{ ($totalRpt ?? 0) > 0 ? 'Aktif & Diterbitkan' : 'Tiada Rekod' }}
                            </span>
                        </div>
                        <p class="text-xs text-stone-500 mt-0.5">Bilangan dokumen RPT rasmi yang telah disahkan dan diterbitkan mengikut mata pelajaran.</p>
                    </div>

                    <a href="{{ route('guru.rpt') }}" class="text-xs font-bold text-[#7a1420] hover:underline shrink-0">
                        Buka Modul RPT &rarr;
                    </a>
                </div>

                <!-- Kanvas Graf Horizontal Bar RPT -->
                <div class="h-64 relative mt-4">
                    <canvas id="rptKelasBarChart"></canvas>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs text-stone-400">
                <span>Hanya dokumen RPT berstatus Diterbitkan sahaja dipaparkan kepada guru.</span>
                <span class="font-semibold text-emerald-700">{{ $totalRpt ?? 0 }} Fail Tersedia</span>
            </div>
        </div>

        <!-- CARTA 4: DONUT CHART - JUMLAH FAIL RUJUKAN DSKP GURU (5 Lajur) -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-stone-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Ketersediaan Rujukan DSKP</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-700 text-[10px] font-bold">KSSR Semakan</span>
                        </div>
                        <p class="text-xs text-stone-500 mt-0.5">Jumlah fail dokumen kurikulum rasmi yang telah dimuat naik.</p>
                    </div>

                    <a href="{{ route('guru.dskp') }}" class="text-xs font-bold text-[#7a1420] hover:underline shrink-0">
                        Buka DSKP &rarr;
                    </a>
                </div>

                <!-- Kanvas Donut DSKP + Jumlah Fail di Tengah -->
                <div class="h-52 relative flex items-center justify-center mt-3">
                    <canvas id="dskpDonutChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-3xl font-extrabold text-stone-900">{{ $totalDskp ?? 0 }}</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Fail Dimuat Naik</span>
                    </div>
                </div>
            </div>

            <!-- Breakdown Status DSKP -->
            <div class="mt-4 pt-3 border-t border-stone-100">
                <div class="grid grid-cols-2 gap-2 text-center text-xs mb-3">
                    <div class="p-2.5 rounded-xl bg-teal-50/70 border border-teal-100">
                        <span class="text-[10px] text-teal-700 font-bold block">JUMLAH FAIL DSKP</span>
                        <span class="font-extrabold text-teal-900 text-sm">{{ $totalDskp ?? 0 }} Fail</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-200">
                        <span class="text-[10px] text-stone-400 font-bold block">STATUS RUJUKAN</span>
                        <span class="font-extrabold text-stone-800 text-sm">
                            {{ ($totalDskp ?? 0) > 0 ? 'Lengkap & Aktif' : 'Tiada Fail' }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-stone-400">
                    <span>Klik "Buka DSKP" untuk semak mengikut tahun.</span>
                    <a href="{{ route('guru.dskp') }}" class="font-bold text-[#7a1420] hover:underline">
                        Muat Turun Fail &rarr;
                    </a>
                </div>
            </div>
        </div>

    </div>

</main>
@endsection

@section('scripts')

@php
    $guruRptLabels = $rptSubjekLabels ?? ['Tiada RPT Diterbitkan'];
    $guruRptCounts = $rptSubjekCounts ?? [0];
    $guruTotalRpt  = (int) ($totalRpt ?? 0);
@endphp

<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // ==============================================================
        // 1. CARTA DONUT: STATUS eRPH SAYA (4 STATUS SEBENAR DATABASE)
        // ==============================================================
        const erphDisahkan = {{ (int) ($erphDisahkan ?? 0) }};
        const erphMenunggu = {{ (int) ($erphMenunggu ?? 0) }};
        const erphPembetulan = {{ (int) ($erphPembetulan ?? 0) }};
        const erphDraf = {{ (int) ($erphDraf ?? 0) }};
        const totalErphGuru = erphDisahkan + erphMenunggu + erphPembetulan + erphDraf;

        const ctxPie = document.getElementById('erphPieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: totalErphGuru > 0 ? {
                labels: ['Disahkan', 'Menunggu Semakan', 'Perlu Pembetulan', 'Draf'],
                datasets: [{
                    data: [erphDisahkan, erphMenunggu, erphPembetulan, erphDraf],
                    backgroundColor: ['#10b981', '#f59e0b', '#e11d48', '#78716c'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            } : {
                labels: ['Tiada Rekod'],
                datasets: [{
                    data: [1],
                    backgroundColor: ['#e7e5e4'],
                    borderWidth: 3,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (totalErphGuru === 0) return ' Tiada rekod eRPH lagi';
                                const pct = Math.round((context.parsed / totalErphGuru) * 100);
                                return ' ' + context.label + ': ' + context.parsed + ' rekod (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });

        // ==============================================================
        // 2. GRAF BAR BERKUMPUL: Perbandingan PBD & UASA Mengikut Kelas
        // ==============================================================
        const ctxBar = document.getElementById('pbdUasaBarChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: @json($kelasPentaksiran),
                datasets: [
                    {
                        label: 'PBD (%)',
                        data: @json($pbdData),
                        backgroundColor: '#7a1420',
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    },
                    {
                        label: 'UASA (%)',
                        data: @json($uasaData),
                        backgroundColor: '#f59e0b',
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        ticks: {
                            stepSize: 20,
                            callback: function(val) { return val + '%'; }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: { grid: { display: false } }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if(context.dataset.label.includes('UASA') && context.raw === null) {
                                    return ' UASA: Tiada rekod';
                                }
                                return ' ' + context.dataset.label + ': ' + context.parsed + ' % purata';
                            }
                        }
                    }
                }
            }
        });

         // ==============================================================
        // 3. CARTA BAR MELINTANG: KETERSEDIAAN RPT MENGIKUT SUBJEK (DATABASE)
        // ==============================================================
        const rptLabels = @json($guruRptLabels);
        const rptCounts = @json($guruRptCounts);
        const totalRptGuru = {{ $guruTotalRpt }};

        const ctxRptKelas = document.getElementById('rptKelasBarChart').getContext('2d');
        new Chart(ctxRptKelas, {
            type: 'bar',
            data: {
                labels: rptLabels,
                datasets: [{
                    label: 'Bilangan RPT Diterbitkan',
                    data: rptCounts,
                    backgroundColor: totalRptGuru > 0 ? '#4f46e5' : '#e7e5e4',
                    hoverBackgroundColor: totalRptGuru > 0 ? '#4338ca' : '#d6d3d1',
                    barThickness: 24,
                    maxBarThickness: 26,
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true,
                        suggestedMax: 6,
                        ticks: {
                            stepSize: 1,
                            precision: 0,
                            callback: function(val) { return val + ' Fail'; }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    y: { grid: { display: false } }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (totalRptGuru === 0) return ' Belum ada RPT diterbitkan';
                                return ' RPT Diterbitkan: ' + context.parsed.x + ' Fail';
                            }
                        }
                    }
                }
            }
        });

        // ==============================================================
        // 4. CARTA DONUT: JUMLAH FAIL RUJUKAN DSKP GURU (DINAMIK DATABASE)
        // ==============================================================
        const ctxDskp = document.getElementById('dskpDonutChart').getContext('2d');
        const totalFailDskp = {{ $totalDskp ?? 0 }};

        new Chart(ctxDskp, {
            type: 'doughnut',
            data: {
                labels: [totalFailDskp > 0 ? 'Fail Dimuat Naik' : 'Tiada Fail'],
                datasets: [{
                    data: [totalFailDskp > 0 ? totalFailDskp : 1],
                    backgroundColor: [totalFailDskp > 0 ? '#0d9488' : '#e7e5e4'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '74%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function() {
                                return ' Jumlah DSKP: ' + totalFailDskp + ' Fail';
                            }
                        }
                    }
                }
            }
        });

    });
</script>
@endsection