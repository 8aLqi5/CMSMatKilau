@extends('layouts.guru.indexguru')

@section('title', 'DSKP Kurikulum - SK Mat Kilau')
@section('breadcrumb', 'Dokumen Standard Kurikulum & Pentaksiran (DSKP)')

@section('content')
@php
    $adaFilter = $adaFilter ?? request()->anyFilled(['subjek', 'mata_pelajaran', 'tahun', 'q', 'search', 'edisi', 'versi']);
@endphp

<main class="flex-1 p-4 sm:p-8 space-y-6"
    x-data="{
        viewMode: 'table',
        activeTahap: 'semua',
        matchesTahap(tahun) {
            if (this.activeTahap === 'semua') return true;
            let t = (tahun || '').toString().toLowerCase();
            if (this.activeTahap === 'tahap1') return t.includes('1') || t.includes('2') || t.includes('3');
            if (this.activeTahap === 'tahap2') return t.includes('4') || t.includes('5') || t.includes('6');
            return true;
        }
    }">

    <!-- 1. KAD PENAPIS -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">Rujukan Kurikulum DSKP</h1>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">Pilih mata pelajaran untuk menyemak dan memuat turun dokumen rasmi DSKP daripada Penolong Kanan.</p>
            </div>
            @if($adaFilter)
                <a href="{{ route('guru.dskp') }}" class="text-xs font-bold text-[#7a1420] hover:underline self-start sm:self-auto">
                    Set Semula Tapisan
                </a>
            @endif
        </div>

        <form action="{{ route('guru.dskp') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Cari Tajuk / Kod</label>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cth: DSKP Sains..."
                       class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-800 placeholder-stone-400 bg-stone-50/50">
            </div>

            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Tahap / Tahun</label>
                <select name="tahun" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-700 bg-stone-50/50">
                    <option value="">-- Semua Tahap --</option>
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" {{ request('tahun') == (string)$i ? 'selected' : '' }}>Tahun {{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Mata Pelajaran</label>
                <select name="subjek" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-700 bg-stone-50/50">
                    <option value="">-- Pilih Subjek --</option>
                    <option value="Bahasa Melayu" {{ request('subjek') == 'Bahasa Melayu' ? 'selected' : '' }}>Bahasa Melayu</option>
                    <option value="Bahasa Inggeris" {{ request('subjek') == 'Bahasa Inggeris' ? 'selected' : '' }}>Bahasa Inggeris</option>
                    <option value="Matematik" {{ request('subjek') == 'Matematik' ? 'selected' : '' }}>Matematik</option>
                    <option value="Sains" {{ request('subjek') == 'Sains' ? 'selected' : '' }}>Sains</option>
                    <option value="Pendidikan Islam" {{ request('subjek') == 'Pendidikan Islam' ? 'selected' : '' }}>Pendidikan Islam</option>
                    <option value="Sejarah" {{ request('subjek') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                    <option value="Reka Bentuk & Teknologi" {{ request('subjek') == 'Reka Bentuk & Teknologi' ? 'selected' : '' }}>RBT</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Edisi / Semakan</label>
                <select name="edisi" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-700 bg-stone-50/50">
                    <option value="">-- Semua Edisi --</option>
                    <option value="KSSR Semakan 2017" {{ request('edisi') == 'KSSR Semakan 2017' ? 'selected' : '' }}>KSSR Semakan 2017</option>
                    <option value="KSSR Asal" {{ request('edisi') == 'KSSR Asal' ? 'selected' : '' }}>KSSR Asal</option>
                    <option value="KSSR 2011" {{ request('edisi') == 'KSSR 2011' ? 'selected' : '' }}>KSSR 2011</option>
                </select>
            </div>

            <div class="lg:col-span-1">
                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-[#7a1420] hover:bg-[#590e18] text-white text-xs font-bold transition shadow-sm shadow-[#7a1420]/20 flex items-center justify-center cursor-pointer">
                    <span>Tapis</span>
                </button>
            </div>
        </form>
    </div>

    @if(!$adaFilter)
        <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-12 text-center space-y-2">
            <div class="w-12 h-12 mx-auto rounded-2xl bg-rose-50 border border-rose-100 text-[#7a1420] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
            </div>
            <p class="text-sm font-bold text-stone-700">Sila tapis mata pelajaran terlebih dahulu</p>
            <p class="text-xs text-stone-400 max-w-md mx-auto">
                Pilih <strong>Mata Pelajaran</strong> (atau tahun/tajuk) di atas kemudian tekan butang <strong>Tapis</strong> untuk melihat fail DSKP yang telah dimuat naik oleh Penolong Kanan.
            </p>
        </div>
    @else
        <!-- 2. BAR SUB-NAVIGASI & PENUKAR PAPARAN -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-1.5 bg-stone-200/60 p-1 rounded-2xl w-fit">
                <button @click="activeTahap = 'semua'"
                        :class="activeTahap === 'semua' ? 'bg-white text-stone-900 shadow-sm font-bold' : 'text-stone-500 hover:text-stone-800'"
                        class="px-3 py-1.5 text-xs rounded-xl transition cursor-pointer">
                    Semua Tahap
                </button>
                <button @click="activeTahap = 'tahap1'"
                        :class="activeTahap === 'tahap1' ? 'bg-white text-stone-900 shadow-sm font-bold' : 'text-stone-500 hover:text-stone-800'"
                        class="px-3 py-1.5 text-xs rounded-xl transition cursor-pointer">
                    Tahap 1 (Thn 1 - 3)
                </button>
                <button @click="activeTahap = 'tahap2'"
                        :class="activeTahap === 'tahap2' ? 'bg-white text-stone-900 shadow-sm font-bold' : 'text-stone-500 hover:text-stone-800'"
                        class="px-3 py-1.5 text-xs rounded-xl transition cursor-pointer">
                    Tahap 2 (Thn 4 - 6)
                </button>
            </div>

            <div class="flex items-center gap-2 self-end sm:self-auto">
                <span class="text-xs text-stone-400 font-medium hidden sm:inline">Paparan:</span>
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
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- 3. PAPARAN JADUAL -->
        <div x-show="viewMode === 'table'" class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden transition">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs whitespace-nowrap">
                    <thead>
                        <tr class="bg-stone-50/80 border-b border-stone-200 text-stone-500 uppercase tracking-wider text-[10px] font-bold">
                            <th class="py-3.5 px-5">Tahun / Aliran</th>
                            <th class="py-3.5 px-5">Dokumen Kurikulum</th>
                            <th class="py-3.5 px-4">Mata Pelajaran</th>
                            <th class="py-3.5 px-4">Edisi / Semakan</th>
                            <th class="py-3.5 px-4">Tarikh Muat Naik</th>
                            <th class="py-3.5 px-5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 font-medium text-stone-700">
                        @forelse ($dskp as $item)
                            <tr x-show="matchesTahap('{{ $item->tahun_tingkatan }}')" class="hover:bg-stone-50/80 transition group">
                                <td class="py-4 px-5">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-extrabold bg-stone-100 text-stone-800 border border-stone-200">
                                        {{ $item->tahun_tingkatan }}
                                    </span>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-[#7a1420] border border-rose-100 flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            @if($item->fail_path)
                                                <a href="{{ asset('storage/' . $item->fail_path) }}" target="_blank"
                                                   class="font-bold text-stone-900 group-hover:text-[#7a1420] hover:underline transition block text-xs sm:text-sm">
                                                    {{ $item->tajuk }}
                                                </a>
                                            @else
                                                <span class="font-bold text-stone-900 block text-xs sm:text-sm">{{ $item->tajuk }}</span>
                                            @endif
                                            <span class="text-[10px] text-stone-400">
                                                {{ $item->fail_path ? strtoupper(pathinfo($item->fail_path, PATHINFO_EXTENSION)) : '-' }}
                                                @if($item->kod_subjek) &bull; Kod: {{ $item->kod_subjek }} @endif
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 font-semibold text-stone-800">{{ $item->subjek }}</td>
                                <td class="py-4 px-4">
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200/70">
                                        {{ $item->versi ?: '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-stone-400 text-[11px]">
                                    {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @if($item->fail_path)
                                            <a href="{{ asset('storage/' . $item->fail_path) }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-stone-200 hover:border-[#7a1420] hover:text-[#7a1420] bg-white text-stone-700 font-bold transition shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                <span>Papar</span>
                                            </a>
                                            <a href="{{ asset('storage/' . $item->fail_path) }}" download
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-[#7a1420] hover:text-white text-stone-800 font-bold transition shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                <span>Muat Turun</span>
                                            </a>
                                        @else
                                            <span class="text-stone-400 text-xs italic">Tiada fail</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-10 text-center text-stone-400 text-xs">
                                    <p class="font-bold text-stone-600 text-sm mb-1">Tiada fail DSKP yang dimuat naik</p>
                                    <p>Belum ada dokumen DSKP bagi tapisan ini dimuat naik oleh Penolong Kanan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 4. PAPARAN GRID KAD -->
        <div x-show="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 transition" style="display: none;">
            @forelse ($dskp as $item)
                <div x-show="matchesTahap('{{ $item->tahun_tingkatan }}')"
                     class="p-5 bg-white rounded-3xl border border-stone-200 shadow-sm hover:shadow-md hover:border-stone-300 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3.5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200/70">
                                {{ $item->versi ?: '-' }}
                            </span>
                            <span class="text-xs font-bold text-stone-400">{{ $item->tahun_tingkatan }}</span>
                        </div>
                        @if($item->fail_path)
                            <a href="{{ asset('storage/' . $item->fail_path) }}" target="_blank" class="block group">
                                <h3 class="font-bold text-sm sm:text-base text-stone-900 group-hover:text-[#7a1420] group-hover:underline leading-snug transition">
                                    {{ $item->tajuk }}
                                </h3>
                            </a>
                        @else
                            <h3 class="font-bold text-sm sm:text-base text-stone-900 leading-snug">{{ $item->tajuk }}</h3>
                        @endif
                        <p class="text-xs text-stone-500 mt-1">Mata Pelajaran: <span class="font-medium text-stone-700">{{ $item->subjek }}</span></p>
                    </div>
                    <div class="pt-5 mt-4 border-t border-stone-100 flex items-center justify-between">
                        <span class="text-[11px] text-stone-400">{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</span>
                        @if($item->fail_path)
                            <div class="flex items-center gap-1.5">
                                <a href="{{ asset('storage/' . $item->fail_path) }}" target="_blank"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-stone-200 hover:border-[#7a1420] hover:text-[#7a1420] text-stone-700 text-xs font-bold transition">
                                    Papar
                                </a>
                                <a href="{{ asset('storage/' . $item->fail_path) }}" download
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-[#7a1420] hover:text-white text-stone-800 text-xs font-bold transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>Muat Turun</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full p-10 text-center text-stone-400 text-xs bg-white rounded-3xl border border-stone-200">
                    <p class="font-bold text-stone-600 text-sm mb-1">Tiada fail DSKP yang dimuat naik</p>
                    <p>Belum ada dokumen DSKP bagi tapisan ini dimuat naik oleh Penolong Kanan.</p>
                </div>
            @endforelse
        </div>
    @endif

</main>
@endsection