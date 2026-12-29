@extends('layouts.panitia.index')

@section('content')
@php
    $subjekPanitiaRpt = trim((string) $panitiaSubjek);
@endphp

<div x-data="{ rptModal: false, isEditing: false, modalTitle: 'Muat Naik RPT Baharu' }">
    <!-- ========================================================== -->
    <!-- 4. KANDUNGAN DASHBOARD KETUA PANITIA                      -->
    <!-- ========================================================== -->
    <main class="flex-1 p-4 sm:p-8 space-y-8" id="dashboard">
        
        <!-- Banner Aluan Ketua Panitia -->
        <div class="bg-gradient-to-r from-[#4a0d13] via-[#7a1420] to-[#590e18] rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-[#7a1420]/15 relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="relative z-10 max-w-2xl">
                <span class="inline-block px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-xs font-semibold text-rose-200 border border-white/15 mb-3">
                    Portal Pengurusan Kurikulum &bull; Sesi {{ date('Y') }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Selamat Bertugas, {{ Auth::user()->name ?? 'Ketua Panitia' }}! 📋
                </h1>
                <p class="text-stone-200 text-xs sm:text-sm mt-1 leading-relaxed">
                    Ringkasan panitia <strong>{{ $subjekPanitiaRpt ?: 'belum didaftarkan' }}</strong>: Pantau prestasi penghantaran <strong>eRPH</strong> guru, semak kelulusan <strong>RPT</strong>, pengisian <strong>PBD/UASA</strong> dan ketersediaan <strong>DSKP</strong> bagi subjek ini.
                </p>
            </div>
            <div class="relative z-10 shrink-0">
                <a href="{{ route('panitia.guru') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 rounded-2xl text-xs font-bold text-white transition backdrop-blur-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Direktori Guru Panitia</span>
                </a>
            </div>
        </div>

        <!-- ====================================================== -->
        <!-- 5. KAD STATISTIK UTAMA                                 -->
        <!-- ====================================================== -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            
            <!-- Kad 1: Guru Panitia -->
            <a href="{{ route('panitia.guru') }}" 
               class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-[#7a1420]/40 hover:-translate-y-1 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-[#7a1420] transition-colors">Guru Panitia</span>
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-[#7a1420] flex items-center justify-center group-hover:bg-[#7a1420] group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-stone-900">{{ $totalGuruPanitia ?? 0 }} Orang</div>
                <p class="text-[10px] text-amber-600 font-semibold mt-1">{{ $guruBelumHantarCount ?? 0 }} Perlu semakan</p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-[#7a1420]">
                    <span>Pantau guru panitia</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

            <!-- Kad 2: Dokumen RPT Panitia (DATA SEBENAR DATABASE) -->
            <a href="{{ route('panitia.rpt') }}" 
               class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-amber-400/50 hover:-translate-y-1 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-amber-800 transition-colors">RPT Panitia</span>
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center group-hover:bg-amber-600 group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-stone-900">{{ $totalRpt ?? 0 }} / 6</div>
                <p class="text-[10px] text-amber-600 font-semibold mt-1">
                    {{ $rptDisahkan ?? 0 }} Diluluskan &bull; {{ $rptMenunggu ?? 0 }} Menunggu
                </p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-[#7a1420]">
                    <span>Urus dokumen RPT</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

            <!-- Kad 3: Kemajuan PBD Panitia -->
            <a href="{{ route('panitia.pbd') }}" 
               class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-purple-400/50 hover:-translate-y-1 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-purple-800 transition-colors">Kemajuan PBD</span>
                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-stone-900">{{ ($totalPbdRecords ?? 0) > 0 ? $pbdPercentage . '%' : '—' }}</div>
                <p class="text-[10px] text-emerald-600 font-semibold mt-1">{{ $totalPbdRecords ?? 0 }} rekod PBD panitia</p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-[#7a1420]">
                    <span>Buka modul PBD</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

            <!-- Kad 4: Pengisian UASA Panitia -->
            <a href="{{ route('panitia.uasa') }}" 
               class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-blue-400/50 hover:-translate-y-1 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-blue-800 transition-colors">Pengisian UASA</span>
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-stone-900">{{ ($totalUasaRecords ?? 0) > 0 ? $uasaPercentage . '%' : '—' }}</div>
                <p class="text-[10px] text-stone-500 mt-1">{{ $totalUasaRecords ?? 0 }} rekod UASA panitia</p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-[#7a1420]">
                    <span>Buka analisis UASA</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

            <!-- Kad 5: Rujukan DSKP (DATA SEBENAR DATABASE) -->
            <a href="{{ route('panitia.dskp') }}" 
               class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-teal-400/50 hover:-translate-y-1 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-teal-800 transition-colors">Dokumen DSKP</span>
                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-stone-900">{{ $totalDskp ?? 0 }} Fail</div>
                <p class="text-[10px] text-teal-700 font-semibold mt-1">{{ $totalDskpTersedia ?? 0 }}/6 Aliran Lengkap</p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-[#7a1420]">
                    <span>Buka rujukan DSKP</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

            <!-- Kad 6: eRPH Panitia (DATA SEBENAR DATABASE) -->
            <a href="{{ route('panitia.erph', ['tab' => 'semua']) }}" 
               class="group block p-5 bg-white rounded-2xl border border-stone-200 shadow-sm hover:shadow-lg hover:border-[#7a1420]/40 hover:-translate-y-1 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 group-hover:text-[#7a1420] transition-colors">eRPH Panitia</span>
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-[#7a1420] flex items-center justify-center group-hover:bg-[#7a1420] group-hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-stone-900">{{ $erphDihantar ?? 0 }} Rekod</div>
                <p class="text-[10px] text-emerald-600 font-semibold mt-1">
                    {{ $erphDisahkan ?? 0 }} Disahkan &bull; {{ $erphMenunggu ?? 0 }} Menunggu
                </p>
                <div class="mt-2.5 flex items-center gap-1 text-[10px] font-bold text-[#7a1420]">
                    <span>Semak eRPH guru</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </div>
            </a>

        </div>

        <!-- ============================================================== -->
        <!-- SEKSYEN PEMANTAUAN GURU PANITIA (CARTA PAI & BAR)              -->
        <!-- ============================================================== -->
        <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm space-y-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-stone-100">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-base sm:text-lg text-stone-900 tracking-tight">Ringkasan Pemantauan Guru Panitia</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-[#7a1420] border border-rose-200 text-[10px] font-bold">{{ $totalGuruPanitia ?? 0 }} Guru Berdaftar</span>
                    </div>
                    <p class="text-xs text-stone-500 mt-0.5">Analisis status penghantaran eRPH dan kadar pengisian PBD bagi setiap guru di bawah panitia.</p>
                </div>
                <a href="{{ route('panitia.guru') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-100 hover:bg-[#7a1420] hover:text-white text-stone-700 text-xs font-bold transition">
                    <span>Urus Direktori Guru</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- CARTA PAI: STATUS SEMAKAN eRPH PANITIA -->
                <div class="lg:col-span-5 flex flex-col justify-between h-full bg-stone-50/60 p-5 rounded-2xl border border-stone-100">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-stone-700">Status Semakan eRPH Panitia</h3>
                            <span class="text-[10px] text-stone-400 font-semibold">{{ $erphDihantar ?? 0 }} Rekod</span>
                        </div>
                        <div class="h-52 relative flex items-center justify-center my-2">
                            <canvas id="guruErphStatusDonutChart"></canvas>
                        </div>
                    </div>

                    <!-- Breakdown Mini (Boleh Terus Klik ke Tab Berkaitan) -->
                    <div class="grid grid-cols-2 gap-2 pt-3 border-t border-stone-200/60">
                        <a href="{{ route('panitia.erph', ['tab' => 'disahkan']) }}" 
                           class="p-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100/80 border border-emerald-100 text-center transition block">
                            <span class="text-[10px] font-bold text-emerald-700 block uppercase">Disahkan</span>
                            <span class="text-base font-extrabold text-emerald-900">{{ $erphDisahkan ?? 0 }} Rekod ({{ $erphDisahkanPct ?? 0 }}%)</span>
                        </a>
                        <a href="{{ route('panitia.erph', ['tab' => 'menunggu']) }}" 
                           class="p-2.5 rounded-xl bg-amber-50 hover:bg-amber-100/80 border border-amber-100 text-center transition block">
                            <span class="text-[10px] font-bold text-amber-700 block uppercase">Menunggu Semakan</span>
                            <span class="text-base font-extrabold text-amber-900">{{ $erphMenunggu ?? 0 }} Rekod</span>
                        </a>
                    </div>
                </div>

                <!-- CARTA BAR MENDATAR: KEMAJUAN PENGISIAN PBD GURU -->
                <div class="lg:col-span-7 flex flex-col justify-between h-full bg-stone-50/60 p-5 rounded-2xl border border-stone-100">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-700">Purata Tahap Penguasaan PBD Mengikut Guru</h3>
                                <p class="text-[11px] text-stone-400">Purata TP daripada rekod PBD yang disimpan bagi setiap guru.</p>
                            </div>
                            <span class="text-[11px] font-bold text-[#7a1420]">Sasaran: 100%</span>
                        </div>
                        
                        <div class="h-56 relative mt-1">
                            <canvas id="guruPbdHorizontalBarChart"></canvas>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-stone-200/60 flex items-center justify-between text-[11px] text-stone-500">
                        <span>Purata PBD Panitia: <strong class="text-stone-800 font-bold">{{ ($totalPbdRecords ?? 0) > 0 ? $pbdPercentage . '%' : '—' }}</strong></span>
                        <a href="{{ route('panitia.guru') }}" class="font-bold text-[#7a1420] hover:underline">Hantar Peringatan Guru &rarr;</a>
                    </div>
                </div>

            </div>
        </div>

        <!-- ====================================================== -->
        <!-- 6. BARIS ANALITIK 1: CARTA eRPH & CARTA RPT            -->
        <!-- ====================================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- CARTA 1: BAR CHART PENGHANTARAN eRPH GURU PANITIA -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-stone-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Kadar Penghantaran eRPH Guru Panitia</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-[#7a1420] text-[10px] font-bold">Semasa</span>
                            </div>
                            <p class="text-xs text-stone-500 mt-0.5">Status penghantaran eRPH setiap guru di bawah panitia.</p>
                        </div>
                        <span class="text-xs text-stone-400 font-medium self-start sm:self-auto">Sasaran: <strong class="text-emerald-700">100%</strong></span>
                    </div>

                    <!-- Kanvas Graf Bar eRPH -->
                    <div class="h-64 relative mt-4">
                        <canvas id="erphGuruBarChart"></canvas>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                    <span class="text-stone-400 text-[11px]">Guru mencapai 100% telah melengkapkan penghantaran eRPH.</span>
                    <a href="{{ route('panitia.erph', ['tab' => 'semua']) }}" class="font-bold text-[#7a1420] hover:underline">Semak Semua &rarr;</a>
                </div>
            </div>

            <!-- CARTA 2: DONUT CHART STATUS KELULUSAN RPT PANITIA (DATA SEBENAR) -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-stone-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Status Pengesahan RPT (Tahun 1–6)</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[10px] font-bold">{{ $totalRpt ?? 0 }} Rekod</span>
                            </div>
                            <p class="text-xs text-stone-500 mt-0.5">Status dokumen sukatan tahunan panitia yang disahkan oleh PK.</p>
                        </div>
                    </div>

                    <!-- Kanvas Donut RPT + Jumlah di Tengah -->
                    <div class="h-48 relative flex items-center justify-center mt-3">
                        <canvas id="rptStatusDonutChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-2xl font-extrabold text-stone-900">{{ $totalRpt ?? 0 }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Dokumen RPT</span>
                        </div>
                    </div>

                    <!-- Ringkasan Status RPT Sebenar -->
                    <div class="grid grid-cols-3 gap-2 text-center text-xs mt-3">
                        <div class="p-2 rounded-xl bg-emerald-50 border border-emerald-100">
                            <span class="text-[10px] text-emerald-700 font-bold block">Diluluskan</span>
                            <span class="font-extrabold text-emerald-900 text-sm">{{ $rptDisahkan ?? 0 }}</span>
                        </div>
                        <div class="p-2 rounded-xl bg-amber-50 border border-amber-100">
                            <span class="text-[10px] text-amber-700 font-bold block">Menunggu</span>
                            <span class="font-extrabold text-amber-900 text-sm">{{ $rptMenunggu ?? 0 }}</span>
                        </div>
                        <div class="p-2 rounded-xl bg-rose-50 border border-rose-100">
                            <span class="text-[10px] text-rose-700 font-bold block">Pembetulan</span>
                            <span class="font-extrabold text-rose-900 text-sm">{{ $rptPembetulan ?? 0 }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                    <span class="text-stone-400 text-[11px]">Liputan Sesi {{ date('Y') }}</span>
                    <a href="{{ route('panitia.rpt') }}" class="font-bold text-[#7a1420] hover:underline">Urus Dokumen RPT &rarr;</a>
                </div>
            </div>

        </div>

        <!-- ====================================================== -->
        <!-- 7. BARIS ANALITIK 2: CARTA PBD/UASA & CARTA DSKP       -->
        <!-- ====================================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- CARTA 3: GROUPED COLUMN BAR CHART - PBD & SKOR UASA KELAS -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between" id="analisis-uasa">
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-stone-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-extrabold text-sm sm:text-base text-stone-900 tracking-tight">Prestasi PBD vs Markah UASA Mengikut Tahun</h3>
                                <span class="px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-700 text-[10px] font-bold">Panitia</span>
                            </div>
                            <p class="text-xs text-stone-500 mt-0.5">Perbandingan purata penguasaan PBD (%) dan skor UASA murid Tahun 1 hingga 6.</p>
                        </div>

                        <!-- Legend Gred -->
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

                    <!-- Kanvas Graf PBD vs UASA -->
                    <div class="h-64 relative mt-4">
                        <canvas id="pbdUasaBarChart"></canvas>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                    <span class="text-stone-400 text-[11px]">*UASA hanya dinilai bagi murid Tahap 2 (Tahun 4–6).</span>
                    <a href="{{ route('panitia.pbd') }}" class="font-bold text-[#7a1420] hover:underline">Analisis Terperinci &rarr;</a>
                </div>
            </div>

            <!-- CARTA 4: DONUT CHART - JUMLAH FAIL DSKP DIMUAT NAIK (5 Lajur) -->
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

                        <a href="{{ route('dskp.index') }}" class="text-xs font-bold text-[#7a1420] hover:underline shrink-0">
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
                                {{ ($totalDskp ?? 0) > 0 ? 'Tersedia & Aktif' : 'Tiada Fail' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-stone-400">
                        <span>Klik "Buka DSKP" untuk semak mengikut tahun.</span>
                        <a href="{{ route('dskp.index') }}" class="font-bold text-[#7a1420] hover:underline">
                            Muat Turun Fail &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </main>

    <!-- Modal RPT Ringkas -->
    <div x-show="rptModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         style="display: none;">
        <div @click.away="rptModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-stone-100 my-8">
            <h3 class="font-extrabold text-base text-stone-900" x-text="modalTitle"></h3>
            <!-- Form body -->
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // ==============================================================
        // A. CARTA PAI: STATUS SEMAKAN eRPH PANITIA (DINAMIK DARI DATABASE)
        // ==============================================================
        const erphPanitiaDisahkan = {{ (int) ($erphDisahkan ?? 0) }};
        const erphPanitiaMenunggu = {{ (int) ($erphMenunggu ?? 0) }};
        const totalErphPanitia = erphPanitiaDisahkan + erphPanitiaMenunggu;

        const ctxGuruErph = document.getElementById('guruErphStatusDonutChart').getContext('2d');
        new Chart(ctxGuruErph, {
            type: 'doughnut',
            data: totalErphPanitia > 0 ? {
                labels: ['Disahkan', 'Menunggu Semakan'],
                datasets: [{
                    data: [erphPanitiaDisahkan, erphPanitiaMenunggu],
                    backgroundColor: ['#10b981', '#f59e0b'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            } : {
                labels: ['Tiada Rekod eRPH'],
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
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: { size: 10, family: "'Plus Jakarta Sans', sans-serif", weight: 'bold' },
                            padding: 14
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (totalErphPanitia === 0) return ' Tiada rekod eRPH diterima';
                                const pct = Math.round((context.parsed / totalErphPanitia) * 100);
                                return ' ' + context.label + ': ' + context.parsed + ' Rekod (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });

        // ==============================================================
        // B. CARTA BAR MENDATAR: KEMAJUAN PBD MENGIKUT GURU
        // ==============================================================
        const ctxGuruPbd = document.getElementById('guruPbdHorizontalBarChart').getContext('2d');
        new Chart(ctxGuruPbd, {
            type: 'bar',
            data: {
                labels: @json($senaraiGuruPanitia),
                datasets: [{
                    label: 'Purata TP PBD (%)',
                    data: @json($pbdGuru),
                    backgroundColor: function(context) {
                        const val = context.raw;
                        if (val === null) return '#d6d3d1';
                        if(val >= 80) return '#10b981';
                        if(val >= 60) return '#f59e0b';
                        return '#e11d48';
                    },
                    borderRadius: 6,
                    barPercentage: 0.55
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        min: 0,
                        max: 100,
                        ticks: { stepSize: 20, callback: function(val) { return val + '%'; }, font: { size: 10 } },
                        grid: { color: '#f1f5f9' }
                    },
                    y: { ticks: { font: { size: 11, weight: '600' } }, grid: { display: false } }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.raw === null
                                    ? ' Tiada rekod PBD'
                                    : ' Purata TP PBD: ' + context.raw + '%';
                            }
                        }
                    }
                }
            }
        });

        // ==============================================================
        // 1. CARTA BAR: KADAR PENGHANTARAN eRPH SETIAP GURU (DINAMIK)
        // ==============================================================
        const ctxErphGuru = document.getElementById('erphGuruBarChart').getContext('2d');
        new Chart(ctxErphGuru, {
            type: 'bar',
            data: {
                labels: @json($senaraiGuruPanitia),
                datasets: [{
                    label: 'Kadar Penghantaran eRPH (%)',
                    data: @json($kadarHantarErph ?? [0, 0]),
                    backgroundColor: '#7a1420',
                    borderRadius: 8,
                    barPercentage: 0.45,
                    categoryPercentage: 0.7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        ticks: { stepSize: 25, callback: function(val) { return val + '%'; } },
                        grid: { color: '#f1f5f9' }
                    },
                    x: { grid: { display: false } }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Kadar Siap: ' + context.parsed.y + '%';
                            }
                        }
                    }
                }
            }
        });

        // ==============================================================
        // 2. CARTA DONUT: STATUS KELULUSAN RPT (DINAMIK DARI DATABASE)
        // ==============================================================
        const rptDisahkanCount = {{ (int) ($rptDisahkan ?? 0) }};
        const rptMenungguCount = {{ (int) ($rptMenunggu ?? 0) }};
        const rptPembetulanCount = {{ (int) ($rptPembetulan ?? 0) }};
        const totalRptStatus = rptDisahkanCount + rptMenungguCount + rptPembetulanCount;

        const ctxRptDonut = document.getElementById('rptStatusDonutChart').getContext('2d');
        new Chart(ctxRptDonut, {
            type: 'doughnut',
            data: totalRptStatus > 0 ? {
                labels: ['Diluluskan', 'Menunggu Semakan PK', 'Perlu Pembetulan'],
                datasets: [{
                    data: [rptDisahkanCount, rptMenungguCount, rptPembetulanCount],
                    backgroundColor: ['#10b981', '#f59e0b', '#e11d48'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            } : {
                labels: ['Tiada Rekod RPT'],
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
                                if (totalRptStatus === 0) return ' Tiada rekod RPT dimuat naik';
                                const pct = Math.round((context.parsed / totalRptStatus) * 100);
                                return ' ' + context.label + ': ' + context.parsed + ' Rekod (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });

        // ==============================================================
        // 3. GRAF BAR BERKUMPUL: PERBANDINGAN PBD & UASA
        // ==============================================================
        const ctxBar = document.getElementById('pbdUasaBarChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: @json($tahunLabels),
                datasets: [
                    {
                        label: 'PBD (TP %)',
                        data: @json($pbdData),
                        backgroundColor: '#7a1420',
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    },
                    {
                        label: 'UASA (Markah %)',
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
                        ticks: { stepSize: 20, callback: function(val) { return val + '%'; } },
                        grid: { color: '#f1f5f9' }
                    },
                    x: { grid: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });

        // ==============================================================
        // CARTA DONUT: JUMLAH FAIL DSKP (DINAMIK DARI DATABASE)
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