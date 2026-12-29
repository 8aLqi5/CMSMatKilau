@extends('layouts.guru.indexguru')

@section('title', 'RPT Mata Pelajaran - SK Mat Kilau')
@section('breadcrumb', 'Rancangan Pengajaran Tahunan (RPT)')

@section('content')
<main class="flex-1 p-4 sm:p-8 space-y-6" x-data="{ viewMode: 'table' }">
    
    <!-- ============================================================== -->
    <!-- 1. SECTION CARIAN & PENAPIS                                    -->
    <!-- ============================================================== -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-stone-200 shadow-sm">
        <div class="mb-5">
            <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">Arkib Dokumen RPT Rasmi</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">Cari dan muat turun dokumen RPT panitia yang telah disahkan dan diterbitkan untuk panduan pengajaran anda.</p>
        </div>

        <form method="GET" action="{{ request()->url() }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
            <!-- 1. Kata Kunci / Tajuk -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Cari Tajuk / Kod</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Cth: RPT Sains..." 
                       class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-800 placeholder-stone-400 bg-stone-50/50">
            </div>

            <!-- 2. Tahun / Tingkatan -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Tahap / Tahun</label>
                <select name="tahun" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-700 bg-stone-50/50">
                    <option value="">-- Semua Tahun --</option>
                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" {{ request('tahun') == (string)$i ? 'selected' : '' }}>Tahun {{ $i }}</option>
                    @endfor
                </select>
            </div>

            <!-- 3. Mata Pelajaran -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Mata Pelajaran</label>
                <select name="subjek" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-700 bg-stone-50/50">
                    <option value="">-- Semua Subjek --</option>
                    <option value="Bahasa Melayu" {{ request('subjek') == 'Bahasa Melayu' ? 'selected' : '' }}>Bahasa Melayu</option>
                    <option value="Sains" {{ request('subjek') == 'Sains' ? 'selected' : '' }}>Sains</option>
                    <option value="Matematik" {{ request('subjek') == 'Matematik' ? 'selected' : '' }}>Matematik</option>
                    <option value="Bahasa Inggeris" {{ request('subjek') == 'Bahasa Inggeris' ? 'selected' : '' }}>Bahasa Inggeris</option>
                    <option value="Sejarah" {{ request('subjek') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                </select>
            </div>

            <!-- 4. Versi / Sesi -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Edisi / Sesi</label>
                <select name="versi" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-700 bg-stone-50/50">
                    <option value="">-- Semua Sesi --</option>
                    <option value="2026/2027" {{ request('versi') == '2026/2027' ? 'selected' : '' }}>Sesi 2026/2027</option>
                    <option value="2025/2026" {{ request('versi') == '2025/2026' ? 'selected' : '' }}>Sesi 2025/2026</option>
                </select>
            </div>

            <!-- 5. Butang Tapis & Reset -->
            <div class="lg:col-span-1 flex gap-1">
                <button type="submit" 
                        class="w-full py-2.5 px-3 rounded-xl bg-[#7a1420] hover:bg-[#590e18] text-white text-xs font-bold transition shadow-sm shadow-[#7a1420]/20 flex items-center justify-center">
                    <span>Tapis</span>
                </button>
                @if(request()->anyFilled(['search', 'tahun', 'subjek', 'versi']))
                    <a href="{{ request()->url() }}" class="py-2.5 px-2.5 rounded-xl border border-stone-200 text-stone-600 hover:bg-stone-50 text-xs font-bold transition flex items-center justify-center" title="Reset Penapis">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- ============================================================== -->
    <!-- 2. SUB-BAR: PENUKAR PAPARAN                                    -->
    <!-- ============================================================== -->
    <div class="flex items-center justify-between">
        <span class="text-xs text-stone-500 font-semibold">
            Senarai Dokumen Kurikulum RPT ({{ $rpt->total() ?? count($rpt) }})
        </span>

        <!-- Butang Tukar Paparan: Jadual vs Kad -->
        <div class="flex items-center gap-2">
            <span class="text-xs text-stone-400 font-medium">Paparan:</span>
            <div class="inline-flex rounded-xl border border-stone-200 bg-white p-1 shadow-sm">
                <button @click="viewMode = 'table'" 
                        :class="viewMode === 'table' ? 'bg-stone-100 text-[#7a1420]' : 'text-stone-400 hover:text-stone-700'"
                        class="p-1.5 rounded-lg transition" 
                        title="Paparan Jadual">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </button>
                <button @click="viewMode = 'grid'" 
                        :class="viewMode === 'grid' ? 'bg-stone-100 text-[#7a1420]' : 'text-stone-400 hover:text-stone-700'"
                        class="p-1.5 rounded-lg transition" 
                        title="Paparan Kad">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- 3. PAPARAN 1: JADUAL DOKUMEN RPT (DINAMIK)                     -->
    <!-- ============================================================== -->
    <div x-show="viewMode === 'table'" class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden transition">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead>
                    <tr class="bg-stone-50/80 border-b border-stone-200 text-stone-500 uppercase tracking-wider text-[10px] font-bold">
                        <th class="py-3.5 px-5">Tahun / Aliran</th>
                        <th class="py-3.5 px-5">Dokumen RPT</th>
                        <th class="py-3.5 px-4">Mata Pelajaran</th>
                        <th class="py-3.5 px-4">Edisi / Sesi</th>
                        <th class="py-3.5 px-4">Tarikh Kemaskini</th>
                        <th class="py-3.5 px-5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium text-stone-700">
                    
                    @forelse($rpt as $item)
                        @php
                            $ext = strtoupper(pathinfo($item->fail_path, PATHINFO_EXTENSION));
                            $fileUrl = asset('storage/' . $item->fail_path);
                        @endphp
                        <tr class="hover:bg-stone-50/80 transition group">
                            <!-- Tahun / Aliran -->
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-extrabold bg-stone-100 text-stone-800 border border-stone-200">
                                    Tahun {{ $item->tahun_tingkatan }}
                                </span>
                            </td>

                            <!-- Dokumen RPT (Boleh Tekan Buka Terus) -->
                            <td class="py-4 px-5">
                                <a href="{{ $fileUrl }}" target="_blank" class="flex items-center gap-3 group-hover:opacity-90">
                                    <div class="w-9 h-9 rounded-xl bg-rose-50 text-[#7a1420] border border-rose-100 flex items-center justify-center shrink-0 group-hover:bg-[#7a1420] group-hover:text-white transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <span class="font-bold text-stone-900 group-hover:text-[#7a1420] transition block text-xs sm:text-sm">
                                            {{ $item->tajuk }}
                                        </span>
                                        <span class="text-[10px] text-stone-400">{{ $ext }} Document &bull; Rasmi Panitia</span>
                                    </div>
                                </a>
                            </td>

                            <!-- Mata Pelajaran -->
                            <td class="py-4 px-4 font-semibold text-stone-800">
                                {{ $item->subjek }}
                            </td>

                            <!-- Edisi / Sesi -->
                            <td class="py-4 px-4">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200/70">
                                    {{ $item->versi ?? 'Versi ' . $item->tahun_akademik }}
                                </span>
                            </td>

                            <!-- Tarikh Kemaskini -->
                            <td class="py-4 px-4 text-stone-400 text-[11px]">
                                {{ $item->updated_at ? $item->updated_at->format('d M Y') : '-' }}
                            </td>

                            <!-- Tindakan: Papar & Muat Turun -->
                            <td class="py-4 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <!-- Papar -->
                                    <a href="{{ $fileUrl }}" target="_blank" 
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-stone-200 hover:border-[#7a1420] hover:text-[#7a1420] bg-white text-stone-700 font-bold transition shadow-sm"
                                       title="Buka Dokumen PDF">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Papar</span>
                                    </a>
                                    <!-- Muat Turun -->
                                    <a href="{{ $fileUrl }}" download="{{ $item->tajuk }}" 
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-[#7a1420] hover:text-white text-stone-800 font-bold transition shadow-sm"
                                       title="Muat Turun Fail">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Muat Turun</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-stone-400">
                                Belum ada dokumen RPT rasmi yang diterbitkan oleh Ketua Panitia buat masa ini.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if(method_exists($rpt, 'links'))
            <div class="p-4 border-t border-stone-100">
                {{ $rpt->links() }}
            </div>
        @endif
    </div>

    <!-- ============================================================== -->
    <!-- 4. PAPARAN 2: GRID KAD (DINAMIK)                               -->
    <!-- ============================================================== -->
    <div x-show="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 transition" style="display: none;">
        
        @forelse($rpt as $item)
            @php
                $fileUrl = asset('storage/' . $item->fail_path);
            @endphp
            <div class="p-5 bg-white rounded-3xl border border-stone-200 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3.5">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200/70">
                            {{ $item->versi ?? 'Versi ' . $item->tahun_akademik }}
                        </span>
                        <span class="text-xs font-bold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-lg border border-stone-200">
                            Tahun {{ $item->tahun_tingkatan }}
                        </span>
                    </div>
                    <h3 class="font-bold text-sm sm:text-base text-stone-900 leading-snug">
                        {{ $item->tajuk }}
                    </h3>
                    <p class="text-xs text-stone-500 mt-1">Mata Pelajaran: <span class="font-medium text-stone-700">{{ $item->subjek }}</span></p>
                </div>
                <div class="pt-5 mt-4 border-t border-stone-100 flex items-center justify-between">
                    <span class="text-[11px] text-stone-400">{{ $item->updated_at ? $item->updated_at->format('d M Y') : '-' }}</span>
                    <div class="flex items-center gap-1.5">
                        <a href="{{ $fileUrl }}" target="_blank" class="p-1.5 rounded-xl border border-stone-200 hover:text-[#7a1420] text-stone-600 transition" title="Lihat Fail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                        <a href="{{ $fileUrl }}" download="{{ $item->tajuk }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-[#7a1420] hover:text-white text-stone-800 text-xs font-bold transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Muat Turun</span>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-stone-400">
                Belum ada dokumen RPT rasmi yang diterbitkan buat masa ini.
            </div>
        @endforelse

    </div>

</main>
@endsection