@extends('layouts.pk.index')

@section('content')
<div x-data="{ 
    openDskpModal: false,
    dskpCari: '',
    dskpSubjek: 'Semua',
    dskpTahun: 'Semua'
}">
    <!-- ========================================================== -->
    <!-- 4. KANDUNGAN UTAMA DASHBOARD PENOLONG KANAN (PK)           -->
    <!-- ========================================================== -->
    <main class="flex-1 p-4 sm:p-8 space-y-8">
        
        <!-- Notifikasi Berjaya -->
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" 
                 class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-emerald-800 text-xs font-bold transition shadow-xs">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Banner Aluan Pentadbir (PK) -->
        <div class="bg-gradient-to-r from-[#4a0d13] via-[#7a1420] to-[#590e18] rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-[#7a1420]/15 relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="relative z-10 max-w-2xl">
                <span class="inline-block px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-xs font-semibold text-rose-200 border border-white/15 mb-3">
                    Panel Pengesahan Kurikulum &bull; Sesi {{ date('Y') }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Selamat Bertugas, {{ Auth::user()->name ?? 'Penolong Kanan' }}! 📋
                </h1>
                <p class="text-stone-200 text-xs sm:text-sm mt-1 leading-relaxed">
                    Ringkasan eksekutif pematuhan kurikulum: Pantau status semakan <strong>{{ $erphMenunggu ?? 0 }} eRPH guru</strong>, ketersediaan <strong>{{ $totalDskp ?? 0 }} dokumen DSKP</strong>, serta pengesahan RPT sekolah.
                </p>
            </div>
            <div class="relative z-10 flex items-center gap-3 shrink-0">
                <a href="{{ route('dskp.index') }}" class="px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-extrabold text-xs transition flex items-center gap-2 backdrop-blur-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Lihat Semua DSKP</span>
                </a>
            </div>
        </div>

        <!-- ====================================================== -->
        <!-- 5. 6 KAD STATISTIK UTAMA                               -->
        <!-- ====================================================== -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            
            <!-- Kad 1: eRPH Disahkan -->
            <a href="{{ route('pk.erph', ['tab' => 'disahkan']) }}" 
               class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-emerald-400/60 hover:-translate-y-1.5 transition-all duration-200 cursor-pointer">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-emerald-700 transition-colors">eRPH Disahkan</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-stone-900">{{ $erphDisahkan ?? 0 }}</div>
                <p class="text-[10px] text-emerald-600 font-semibold mt-1">Telah disahkan ({{ $erphDisahkanPct ?? 0 }}%)</p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-emerald-700">
                    <span>Lihat rekod disahkan</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

            <!-- Kad 2: eRPH Tertunggak (Menunggu Semakan PK) -->
            <a href="{{ route('pk.erph', ['tab' => 'menunggu']) }}" 
               class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-rose-400/60 hover:-translate-y-1.5 transition-all duration-200 cursor-pointer">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-[#7a1420] transition-colors">eRPH Tertunggak</span>
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-[#7a1420] flex items-center justify-center group-hover:bg-[#7a1420] group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-[#7a1420]">{{ $erphMenunggu ?? 0 }}</div>
                <p class="text-[10px] text-rose-600 font-semibold mt-1">Menunggu semakan</p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-[#7a1420]">
                    <span>Tindakan segera</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

            <!-- Kad 3: Status PBD -->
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
                <div class="text-2xl font-extrabold text-stone-900">{{ ($totalPbd ?? 0) > 0 ? $purataPbd . '%' : '—' }}</div>
                <p class="text-[10px] text-purple-600 font-semibold mt-1">{{ $totalPbd ?? 0 }} rekod PBD semua subjek</p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-purple-700">
                    <span>Buka modul PBD</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

            <!-- Kad 4: Status UASA -->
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
                <div class="text-2xl font-extrabold text-stone-900">{{ ($totalUasa ?? 0) > 0 ? $purataUasa . '%' : '—' }}</div>
                <p class="text-[10px] text-blue-600 font-semibold mt-1">{{ $totalUasa ?? 0 }} rekod UASA semua subjek</p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-blue-700">
                    <span>Rekod markah UASA</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

            <!-- Kad 5: Dokumen RPT -->
            <a href="{{ route('rpt.index') }}" 
            class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-amber-400/60 hover:-translate-y-1.5 transition-all duration-200 cursor-pointer">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-amber-700 transition-colors">Dokumen RPT</span>
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center group-hover:bg-amber-600 group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-stone-900">{{ $rptMenunggu ?? 0 }}</div>
                <p class="text-[10px] text-amber-600 font-semibold mt-1">
                    Menunggu semakan ({{ $rptDisahkan ?? 0 }}/{{ $totalRpt ?? 0 }} selesai)
                </p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-amber-700">
                    <span>Semak sukatan RPT</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

            <!-- Kad 6: Dokumen DSKP -->
            <a href="{{ route('dskp.index') }}" 
               class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-teal-400/60 hover:-translate-y-1.5 transition-all duration-200 cursor-pointer">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-teal-700 transition-colors">Dokumen DSKP</span>
                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-stone-900">{{ $totalDskp ?? 0 }}</div>
                <p class="text-[10px] text-teal-700 font-semibold mt-1">Fail dimuat naik</p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-teal-700">
                    <span>Rujukan kurikulum</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

        </div>

        <!-- ====================================================== -->
        <!-- 6. BAHAGIAN ANALITIK: DONUT eRPH & GRAF PBD/UASA       -->
        <!-- ====================================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- CARTA DONUT (4 Lajur): STATUS SEMAKAN eRPH SEKOLAH -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Status Semakan eRPH Sekolah</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-[#7a1420] text-[10px] font-bold">
                            {{ $erphDihantar ?? 0 }} Rekod
                        </span>
                    </div>
                    <p class="text-xs text-stone-500 mb-6">Pecahan status tindakan eRPH guru yang telah dihantar.</p>

                    <!-- Kanvas Carta Donut eRPH (Bekas canvas diasingkan daripada flex) -->
                    <div class="relative h-56 w-full">
                        <div class="relative w-full h-full">
                            <canvas id="pkErphStatusDonut"></canvas>
                        </div>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-2xl font-extrabold text-stone-900">{{ $erphDihantar ?? 0 }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">eRPH Diterima</span>
                        </div>
                    </div>
                </div>

                <!-- Petunjuk / Breakdown Status Sebenar -->
                <div class="mt-6 pt-4 border-t border-stone-100 grid grid-cols-3 gap-2 text-center text-xs">
                    <div class="p-2.5 rounded-xl bg-stone-50">
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mb-1"></span>
                        <span class="text-[10px] text-stone-400 font-bold block">Disahkan</span>
                        <span class="font-extrabold text-emerald-700">{{ $erphDisahkanPct ?? 0 }}%</span>
                        <span class="block text-[10px] text-stone-400">({{ $erphDisahkan ?? 0 }})</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-stone-50">
                        <span class="inline-block w-2 h-2 rounded-full bg-amber-500 mb-1"></span>
                        <span class="text-[10px] text-stone-400 font-bold block">Menunggu</span>
                        <span class="font-extrabold text-amber-700">{{ $erphMenungguPct ?? 0 }}%</span>
                        <span class="block text-[10px] text-stone-400">({{ $erphMenunggu ?? 0 }})</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-stone-50">
                        <span class="inline-block w-2 h-2 rounded-full bg-rose-500 mb-1"></span>
                        <span class="text-[10px] text-stone-400 font-bold block">Pembetulan</span>
                        <span class="font-extrabold text-rose-700">{{ $erphPembetulanPct ?? 0 }}%</span>
                        <span class="block text-[10px] text-stone-400">({{ $erphPembetulan ?? 0 }})</span>
                    </div>
                </div>
            </div>

            <!-- GRAF BAR (8 Lajur): ANALISIS PENCAPAIAN GRED & TP -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div>
                            <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Analisis Pencapaian Gred Keseluruhan Sekolah</h3>
                            <p class="text-xs text-stone-500">Purata markah UASA dan tahap penguasaan PBD mengikut tahun berdasarkan rekod sebenar.</p>
                        </div>

                        <!-- Legend Gred -->
                        <div class="flex items-center gap-4 text-xs font-bold shrink-0">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded bg-[#7a1420]"></span>
                                <span class="text-stone-700">Purata markah UASA (%)</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded bg-amber-500"></span>
                                <span class="text-stone-700">Purata TP PBD (%)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kanvas Graf Gred Sekolah -->
                    <div class="h-72 relative mt-2">
                        <canvas id="pkPencapaianGredChart"></canvas>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between text-xs text-stone-400 gap-2">
                    <span>Nilai bagi tahun tanpa rekod tidak dipaparkan.</span>
                    <a href="{{ route('pbd.index') }}" class="font-bold text-[#7a1420] hover:underline">Lihat Modul Pentaksiran &rarr;</a>
                </div>
            </div>

        </div>

        <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm">
            <div class="mb-4">
                <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Perbandingan PBD & UASA Mengikut Semua Subjek</h3>
                <p class="text-xs text-stone-500">Purata TP PBD (skala %) dan purata markah UASA berdasarkan rekod sekolah bagi setiap mata pelajaran.</p>
            </div>
            @if (($totalPbd ?? 0) + ($totalUasa ?? 0) > 0)
                <div class="h-80 relative"><canvas id="pkAssessmentSubjectChart"></canvas></div>
            @else
                <p class="py-12 text-center text-sm text-stone-500">Belum ada rekod PBD atau UASA untuk dipaparkan.</p>
            @endif
        </div>

        <!-- ====================================================== -->
        <!-- SEKSYEN ANALITIK GRAF: STATUS RPT & KELENGKAPAN DSKP   -->
        <!-- ====================================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- CARTA 1: STACKED BAR CHART - STATUS RPT SETIAP PANITIA -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-stone-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Status Pengesahan RPT Panitia</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-[#7a1420] text-[10px] font-bold">
                                    {{ $totalRpt ?? 0 }} Rekod
                                </span>
                            </div>
                            <p class="text-xs text-stone-500 mt-0.5">Pecahan status dokumen RPT mengikut mata pelajaran panitia.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 text-[11px] font-bold">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded bg-emerald-500"></span>
                                <span class="text-stone-600">Disahkan</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded bg-amber-500"></span>
                                <span class="text-stone-600">Menunggu</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded bg-rose-500"></span>
                                <span class="text-stone-600">Pembetulan</span>
                            </div>
                        </div>
                    </div>

                    <div class="h-64 relative mt-4">
                        <canvas id="rptStackedBarChart"></canvas>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                    <span class="text-stone-400 text-[11px]">Tidak termasuk draf. Dikemaskini daripada modul RPT.</span>
                    <a href="{{ route('rpt.index') }}" class="font-bold text-[#7a1420] hover:underline flex items-center gap-1">
                        <span>Buka Modul RPT</span> &rarr;
                    </a>
                </div>
            </div>

            <!-- CARTA 2: DONUT CHART - JUMLAH DOKUMEN DSKP DIMUAT NAIK -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-stone-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Ketersediaan Dokumen DSKP</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-700 text-[10px] font-bold">Arkib Rasmi</span>
                            </div>
                            <p class="text-xs text-stone-500 mt-0.5">Jumlah fail dokumen kurikulum rasmi yang telah dimuat naik ke sistem.</p>
                        </div>
                    </div>

                    <!-- Kanvas Carta Donut DSKP + Jumlah Fail di Tengah -->
                    <div class="relative h-56 w-full mt-2">
                        <div class="relative w-full h-full">
                            <canvas id="dskpDonutChart"></canvas>
                        </div>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-3xl font-extrabold text-stone-900">{{ $totalDskp ?? 0 }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Fail Dimuat Naik</span>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Jumlah Fail DSKP -->
                <div class="mt-4 pt-3 border-t border-stone-100">
                    <div class="grid grid-cols-2 gap-2 text-center text-xs mb-3">
                        <div class="p-2.5 rounded-xl bg-teal-50/70 border border-teal-100">
                            <span class="text-[10px] text-teal-700 font-bold block">JUMLAH FAIL DSKP</span>
                            <span class="font-extrabold text-teal-900 text-sm">{{ $totalDskp ?? 0 }} Fail</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-200">
                            <span class="text-[10px] text-stone-400 font-bold block">STATUS RUJUKAN</span>
                            <span class="font-extrabold text-stone-800 text-sm">
                                {{ ($totalDskp ?? 0) > 0 ? 'Tersedia & Aktif' : 'Tiada Fail' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <span class="text-stone-400 text-[11px]">Dikemaskini daripada modul DSKP.</span>
                        <a href="{{ route('dskp.index') }}" class="font-bold text-[#7a1420] hover:underline flex items-center gap-1">
                            <span>Urus Dokumen DSKP</span> &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </main>

    <!-- ============================================================== -->
    <!-- 9. MODAL: CIPTA DSKP BARU                                      -->
    <!-- ============================================================== -->
    <div x-show="openDskpModal" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-stone-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         style="display: none;">
        
        <div @click.away="openDskpModal = false" 
             class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-stone-200 overflow-hidden my-8">
            
            <div class="px-6 py-5 bg-gradient-to-r from-[#4a0d13] via-[#7a1420] to-[#590e18] text-white flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold tracking-tight">Cipta & Muat Naik Dokumen DSKP Baru</h3>
                    <p class="text-[11px] text-rose-200 mt-0.5">Daftar Dokumen Standard Kurikulum dan Pentaksiran untuk kegunaan guru sekolah.</p>
                </div>
                <button @click="openDskpModal = false" class="p-1 rounded-xl text-rose-200 hover:text-white hover:bg-white/10 transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Form DSKP -->
            <form action="{{ route('pk.dskp.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-7 space-y-4 text-xs">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Tahun Persekolahan <span class="text-rose-600">*</span></label>
                        <select name="tahun" required class="w-full text-xs rounded-xl border border-stone-300 px-3 py-2.5 focus:border-[#7a1420] bg-stone-50">
                            <option value="">-- Pilih Tahun --</option>
                            @for ($i = 1; $i <= 6; $i++)
                                <option value="Tahun {{ $i }}">Tahun {{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Mata Pelajaran <span class="text-rose-600">*</span></label>
                        <input type="text" name="mata_pelajaran" required placeholder="Cth: Bahasa Melayu / Sains" 
                               class="w-full text-xs rounded-xl border border-stone-300 px-3 py-2.5 focus:border-[#7a1420] bg-stone-50">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Kod Subjek</label>
                        <input type="text" name="kod_subjek" placeholder="Cth: BM01 / SN04" 
                               class="w-full text-xs rounded-xl border border-stone-300 px-3 py-2.5 focus:border-[#7a1420] bg-stone-50">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Versi Dokumen <span class="text-rose-600">*</span></label>
                        <input type="text" name="versi_dokumen" required value="KSSR Semakan 2017" placeholder="Cth: KSSR Semakan 2017" 
                               class="w-full text-xs rounded-xl border border-stone-300 px-3 py-2.5 focus:border-[#7a1420] bg-stone-50">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Muat Naik Dokumen DSKP (PDF) <span class="text-rose-600">*</span></label>
                        <div class="border-2 border-dashed border-stone-300 rounded-2xl p-4 text-center hover:bg-stone-50 transition cursor-pointer">
                            <input type="file" name="dokumen_dskp" accept=".pdf,.doc,.docx" required class="w-full text-xs text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#7a1420] file:text-white cursor-pointer">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-2.5">
                    <button type="button" @click="openDskpModal = false" class="px-4 py-2 rounded-xl border border-stone-200 bg-white text-stone-700 hover:bg-stone-100 font-bold text-xs transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#7a1420] hover:bg-[#590e18] text-white font-extrabold text-xs shadow-md transition cursor-pointer">
                        Upload DSKP
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')

@php
    $rptLabelsData     = $rptChartLabels ?? ['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains'];
    $rptDisahkanData   = $rptChartDisahkan ?? [0, 0, 0, 0];
    $rptMenungguData   = $rptChartMenunggu ?? [0, 0, 0, 0];
    $rptPembetulanData = $rptChartPembetulan ?? [0, 0, 0, 0];
@endphp

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') {
            console.error('Chart.js belum dimuatkan di layouts.pk.index');
            return;
        }

        // ==============================================================
        // 1. CARTA DONUT: STATUS SEMAKAN eRPH (DATA SEBENAR DATABASE)
        // ==============================================================
        const erphEl = document.getElementById('pkErphStatusDonut');
        if (erphEl) {
            const erphDisahkan = {{ (int) ($erphDisahkan ?? 0) }};
            const erphMenunggu = {{ (int) ($erphMenunggu ?? 0) }};
            const erphPembetulan = {{ (int) ($erphPembetulan ?? 0) }};
            const totalErphPk = erphDisahkan + erphMenunggu + erphPembetulan;

            new Chart(erphEl.getContext('2d'), {
                type: 'doughnut',
                data: totalErphPk > 0 ? {
                    labels: ['Disahkan', 'Menunggu Semakan', 'Perlu Pembetulan'],
                    datasets: [{
                        data: [erphDisahkan, erphMenunggu, erphPembetulan],
                        backgroundColor: ['#10b981', '#f59e0b', '#e11d48'],
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                } : {
                    labels: ['Tiada eRPH Dihantar'],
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
                                    if (totalErphPk === 0) return ' Tiada rekod eRPH diterima';
                                    const pct = Math.round((context.parsed / totalErphPk) * 100);
                                    return ' ' + context.label + ': ' + context.parsed + ' rekod (' + pct + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }

        // ==============================================================
        // 2. PURATA PBD DAN UASA MENGIKUT TAHUN (DATA PANGKALAN DATA)
        // ==============================================================
        const gredEl = document.getElementById('pkPencapaianGredChart');
        if (gredEl) {
            new Chart(gredEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($tahunLabels),
                    datasets: [
                        {
                            label: 'Purata markah UASA (%)',
                            data: @json($uasaData),
                            backgroundColor: '#7a1420',
                            borderRadius: 6,
                            barPercentage: 0.55,
                            categoryPercentage: 0.7
                        },
                        {
                            label: 'Purata TP PBD (%)',
                            data: @json($pbdData),
                            backgroundColor: '#f59e0b',
                            borderRadius: 6,
                            barPercentage: 0.55,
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
                            ticks: { stepSize: 20, callback: function(val) { return val + '%'; } },
                            grid: { color: '#f1f5f9' }
                        },
                        x: { grid: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }

        const subjectAssessmentEl = document.getElementById('pkAssessmentSubjectChart');
        if (subjectAssessmentEl) {
            new Chart(subjectAssessmentEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($subjectLabels),
                    datasets: [
                        {
                            label: 'PBD (%)',
                            data: @json($pbdSubjectData),
                            backgroundColor: '#f59e0b',
                            borderRadius: 6
                        },
                        {
                            label: 'UASA (%)',
                            data: @json($uasaSubjectData),
                            backgroundColor: '#7a1420',
                            borderRadius: 6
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
                            ticks: { stepSize: 20, callback: function(val) { return val + '%'; } },
                            grid: { color: '#f1f5f9' }
                        },
                        x: { grid: { display: false } }
                    },
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ' ' + context.dataset.label + ': ' + (context.raw === null ? 'Tiada rekod' : context.raw + '%');
                                }
                            }
                        }
                    }
                }
            });
        }

        // ==============================================================
        // 3. CARTA STACKED BAR: STATUS RPT PANITIA (DATA SEBENAR DATABASE)
        // ==============================================================
        const rptEl = document.getElementById('rptStackedBarChart');
        if (rptEl) {
            const rptLabels     = @json($rptLabelsData);
            const rptDisahkan   = @json($rptDisahkanData);
            const rptMenunggu   = @json($rptMenungguData);
            const rptPembetulan = @json($rptPembetulanData);

            new Chart(rptEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: rptLabels,
                    datasets: [
                        {
                            label: 'Disahkan / Diterbitkan',
                            data: rptDisahkan,
                            backgroundColor: '#10b981',
                            borderRadius: 4
                        },
                        {
                            label: 'Menunggu Semakan',
                            data: rptMenunggu,
                            backgroundColor: '#f59e0b',
                            borderRadius: 4
                        },
                        {
                            label: 'Perlu Pembetulan',
                            data: rptPembetulan,
                            backgroundColor: '#e11d48',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            stacked: true,
                            grid: { display: false }
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            suggestedMax: 6,
                            ticks: {
                                stepSize: 1,
                                precision: 0,
                                callback: function(val) { return val + ' RPT'; }
                            },
                            grid: { color: '#f1f5f9' }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    }
                }
            });
        }

        // ==============================================================
        // 4. CARTA DONUT: JUMLAH DOKUMEN DSKP DIMUAT NAIK (DATABASE)
        // ==============================================================
        const dskpEl = document.getElementById('dskpDonutChart');
        if (dskpEl) {
            const totalFailDskp = {{ (int) ($totalDskp ?? 0) }};

            new Chart(dskpEl.getContext('2d'), {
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
        }
    });
</script>
@endsection