@extends('layouts.pk.index')

@section('title', 'Semakan eRPH - SK Mat Kilau')
@section('breadcrumb', 'Semakan eRPH')

@section('content')
@php
    $activeTab = strtolower(trim((string) (request('tab') ?: 'semua')));
    if (request()->filled('status')) {
        $reqStatus = strtolower(trim((string) request('status')));
        if ($reqStatus === 'menunggu semakan') {
            $activeTab = 'menunggu';
        } elseif (in_array($reqStatus, ['lulus', 'disahkan', 'telah disahkan'], true)) {
            $activeTab = 'disahkan';
        }
    }

    if (!in_array($activeTab, ['semua', 'menunggu', 'disahkan'], true)) {
        $activeTab = 'semua';
    }

    $baseTabQuery = request()->except(['tab', 'status', 'page']);

    $senaraiErph = collect($erphList ?? $erph ?? [])
        ->reject(fn ($item) => in_array(strtolower(trim($item->status ?? '')), ['draf', 'perlu pembetulan'], true));

    if ($activeTab === 'menunggu') {
        $senaraiErph = $senaraiErph->filter(fn ($item) => strtolower(trim($item->status ?? '')) === 'menunggu semakan');
    } elseif ($activeTab === 'disahkan') {
        $senaraiErph = $senaraiErph->filter(fn ($item) => in_array(strtolower(trim($item->status ?? '')), ['lulus', 'disahkan', 'telah disahkan'], true));
    }
@endphp

<main class="flex-1 p-4 sm:p-8 space-y-6" 
    x-data="{ 
        viewMode: 'table', 
        viewModal: false, 
        selectedErph: {},
        openReviewModal(erph) {
            this.selectedErph = erph;
            this.viewModal = true;
        }
    }">

    <!-- ============================================================== -->
    <!-- NOTIFIKASI BERJAYA                                             -->
    <!-- ============================================================== -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" 
             class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-semibold shadow-xs transition">
            <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <!-- ============================================================== -->
    <!-- 1. KAD PENAPIS (MENGIKUT FORMAT DSKP & PANGKALAN DATA)         -->
    <!-- ============================================================== -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm">
        <div class="mb-5">
            <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">Semakan & Pemantauan eRPH Guru</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">Pantau, semak dan sahkan penghantaran Rancangan Pengajaran Harian guru-guru panitia.</p>
        </div>

        <form action="{{ route('pk.erph') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
            <!-- 1. Cari Guru / Tajuk (3 Lajur) -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Cari Guru / Tajuk</label>
                <input type="text" 
                       name="q" 
                       value="{{ request('q') }}" 
                       placeholder="Cth: Cikgu Faiz / Pecahan..." 
                       class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-800 placeholder-stone-400 bg-stone-50/50">
            </div>

            <!-- 2. Mata Pelajaran (3 Lajur) -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Mata Pelajaran</label>
                <select name="subjek" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-700 bg-stone-50/50">
                    <option value="">-- Semua Subjek --</option>
                    <option value="Bahasa Melayu" {{ request('subjek') == 'Bahasa Melayu' ? 'selected' : '' }}>Bahasa Melayu</option>
                    <option value="Bahasa Inggeris" {{ request('subjek') == 'Bahasa Inggeris' ? 'selected' : '' }}>Bahasa Inggeris</option>
                    <option value="Sains" {{ request('subjek') == 'Sains' ? 'selected' : '' }}>Sains</option>
                    <option value="Matematik" {{ request('subjek') == 'Matematik' ? 'selected' : '' }}>Matematik</option>
                    <option value="Sejarah" {{ request('subjek') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                    <option value="RBT" {{ request('subjek') == 'RBT' ? 'selected' : '' }}>RBT</option>
                </select>
            </div>

            <!-- 3. Kelas / Aliran (2 Lajur) -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Kelas / Aliran</label>
                <input type="text" 
                       name="kelas" 
                       value="{{ request('kelas') }}" 
                       placeholder="Cth: 5 Kilau" 
                       class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-700 bg-stone-50/50">
            </div>

            <!-- 4. Status Semakan (3 Lajur) -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Status Semakan</label>
                <select name="status" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] focus:ring-1 focus:ring-[#7a1420] outline-none text-stone-700 bg-stone-50/50">
                    <option value="">-- Semua Status --</option>
                    <option value="Menunggu Semakan" {{ request('status') == 'Menunggu Semakan' ? 'selected' : '' }}>Menunggu Semakan</option>
                    <option value="Lulus" {{ in_array(request('status'), ['Lulus', 'Disahkan']) ? 'selected' : '' }}>Disahkan / Lulus</option>
                </select>
            </div>

            <!-- 5. Butang Tapis Maroon (1 Lajur) -->
            <div class="lg:col-span-1">
                <button type="submit" 
                        class="w-full py-2.5 px-4 rounded-xl bg-[#7a1420] hover:bg-[#590e18] text-white text-xs font-bold transition shadow-sm shadow-[#7a1420]/20 flex items-center justify-center">
                    <span>Tapis</span>
                </button>
            </div>
        </form>
    </div>

    <!-- ============================================================== -->
    <!-- 2. TAB STATUS PANTAS & BUTANG TUKAR PAPARAN                   -->
    <!-- ============================================================== -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <!-- Tab Penapis Pantas (Berpaut Terus ke URL) -->
        <div class="flex items-center gap-1.5 bg-stone-200/60 p-1 rounded-2xl w-fit overflow-x-auto max-w-full">
            <a href="{{ route('pk.erph', array_merge($baseTabQuery, ['tab' => 'semua'])) }}"
               class="px-3 py-1.5 text-xs rounded-xl transition whitespace-nowrap {{ $activeTab === 'semua' ? 'bg-white text-stone-900 shadow-sm font-bold' : 'text-stone-500 hover:text-stone-800' }}">
                Semua eRPH
            </a>
            <a href="{{ route('pk.erph', array_merge($baseTabQuery, ['tab' => 'menunggu'])) }}"
               class="px-3 py-1.5 text-xs rounded-xl transition whitespace-nowrap flex items-center gap-1.5 {{ $activeTab === 'menunggu' ? 'bg-white text-[#7a1420] shadow-sm font-bold' : 'text-stone-500 hover:text-stone-800' }}">
                <span>Perlu Semakan</span>
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            </a>
            <a href="{{ route('pk.erph', array_merge($baseTabQuery, ['tab' => 'disahkan'])) }}"
               class="px-3 py-1.5 text-xs rounded-xl transition whitespace-nowrap {{ $activeTab === 'disahkan' ? 'bg-white text-emerald-800 shadow-sm font-bold' : 'text-stone-500 hover:text-stone-800' }}">
                Disahkan
            </a>
        </div>

        <!-- Butang Tukar Paparan: Jadual vs Kad -->
        <div class="flex items-center gap-2 self-end sm:self-auto">
            <span class="text-xs text-stone-400 font-medium hidden sm:inline">Paparan:</span>
            <div class="inline-flex rounded-xl border border-stone-200 bg-white p-1 shadow-sm">
                <button type="button" @click="viewMode = 'table'" 
                        :class="viewMode === 'table' ? 'bg-stone-100 text-[#7a1420]' : 'text-stone-400 hover:text-stone-700'"
                        class="p-1.5 rounded-lg transition" 
                        title="Paparan Jadual">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </button>
                <button type="button" @click="viewMode = 'grid'" 
                        :class="viewMode === 'grid' ? 'bg-stone-100 text-[#7a1420]' : 'text-stone-400 hover:text-stone-700'"
                        class="p-1.5 rounded-lg transition" 
                        title="Paparan Kad">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- 3. PAPARAN 1: JADUAL eRPH GURU (MODERN TABLE FORMAT)           -->
    <!-- ============================================================== -->
    <div x-show="viewMode === 'table'" class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden transition">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-stone-50/80 border-b border-stone-200 text-stone-500 uppercase tracking-wider text-[10px] font-bold">
                        <th class="py-3.5 px-5">Guru & Kelas</th>
                        <th class="py-3.5 px-5">Rancangan Pengajaran (PdP)</th>
                        <th class="py-3.5 px-4">Tarikh & Masa</th>
                        <th class="py-3.5 px-4">Mata Pelajaran</th>
                        <th class="py-3.5 px-4">Status Semakan</th>
                        <th class="py-3.5 px-5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium text-stone-700">
                    @forelse ($senaraiErph as $item)
                        @php
                            $namaGuru = $item->user->name ?? 'Cikgu Panitia';
                            $inisial = collect(explode(' ', trim($namaGuru)))->filter()->map(fn($n) => mb_substr($n, 0, 1))->take(2)->join('');
                        @endphp
                        <tr class="hover:bg-stone-50/80 transition group">
                            <!-- Guru & Kelas -->
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-stone-100 text-stone-700 font-bold flex items-center justify-center shrink-0 border border-stone-200 text-xs">
                                        {{ $inisial ?: 'CG' }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-stone-900 block text-xs">
                                            {{ $namaGuru }}
                                        </span>
                                        <span class="text-[10px] text-stone-400">Kelas: <strong class="text-stone-600">{{ $item->kelas ?? '-' }}</strong></span>
                                    </div>
                                </div>
                            </td>

                            <!-- Tajuk -->
                            <td class="py-4 px-5 max-w-xs">
                                <span class="font-bold text-stone-900 group-hover:text-[#7a1420] transition block truncate">
                                    {{ $item->tajuk }}
                                </span>
                                <span class="text-[10px] text-stone-400 truncate block">
                                    SK: {{ Str::limit($item->standard_kandungan ?? '-', 45) }}
                                </span>
                            </td>

                            <!-- Tarikh & Masa -->
                            <td class="py-4 px-4 text-stone-600">
                                <span class="font-bold text-stone-900 block">{{ \Carbon\Carbon::parse($item->tarikh)->format('d M Y') }}</span>
                                <span class="text-[10px] text-stone-400">{{ $item->hari ?? '-' }} &bull; {{ $item->masa ?? '-' }}</span>
                            </td>

                            <!-- Subjek -->
                            <td class="py-4 px-4 font-semibold text-stone-800">
                                {{ $item->mata_pelajaran ?? '-' }}
                            </td>

                            <!-- Status Semakan -->
                            <td class="py-4 px-4">
                                @if($item->status == 'Lulus' || $item->status == 'Disahkan')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Disahkan
                                    </span>
                                @elseif($item->status == 'Menunggu Semakan')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> Menunggu Semakan
                                    </span>
                                @elseif($item->status == 'Perlu Pembetulan')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> Perlu Pembetulan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-stone-100 text-stone-600 border border-stone-200">
                                        {{ $item->status ?? '-' }}
                                    </span>
                                @endif
                            </td>

                            <!-- Tindakan: Semak eRPH -->
                            <td class="py-4 px-5 text-right">
                                <button type="button" 
                                        @click="openReviewModal({{ json_encode($item) }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-stone-200 hover:border-[#7a1420] hover:bg-[#7a1420] hover:text-white bg-white text-stone-700 font-bold transition shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Semak eRPH</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-stone-400 text-xs">
                                Tiada rekod eRPH dijumpai untuk paparan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- 4. PAPARAN 2: GRID KAD (KINI DINAMIK DARI PANGKALAN DATA)      -->
    <!-- ============================================================== -->
    <div x-show="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 transition" style="display: none;">
        @forelse ($senaraiErph as $item)
            @php $namaGuru = $item->user->name ?? 'Cikgu Panitia'; @endphp
            <div class="p-5 bg-white rounded-3xl border border-stone-200 shadow-xs hover:shadow-md hover:border-stone-300 transition flex flex-col justify-between">
                <div>
                    <!-- Baris Atas: Badge Status & Kelas -->
                    <div class="flex items-center justify-between mb-3.5">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold 
                            @if($item->status == 'Lulus' || $item->status == 'Disahkan') bg-emerald-50 text-emerald-700 border border-emerald-200
                            @elseif($item->status == 'Menunggu Semakan') bg-amber-50 text-amber-700 border border-amber-200
                            @elseif($item->status == 'Perlu Pembetulan') bg-rose-50 text-rose-700 border border-rose-200
                            @else bg-stone-100 text-stone-700 border border-stone-200 @endif">
                            {{ $item->status }}
                        </span>
                        <span class="text-xs font-bold text-stone-400">Kelas {{ $item->kelas ?? '-' }}</span>
                    </div>

                    <!-- Tajuk & Guru -->
                    <h3 class="font-bold text-sm sm:text-base text-stone-900 leading-snug truncate">
                        {{ $item->tajuk }}
                    </h3>
                    <p class="text-xs text-stone-500 mt-1">Guru: <span class="font-semibold text-stone-700">{{ $namaGuru }}</span></p>
                    <p class="text-xs text-stone-500">Mata Pelajaran: <span class="font-medium text-stone-700">{{ $item->mata_pelajaran ?? '-' }}</span></p>
                </div>

                <!-- Baris Bawah: Tarikh & Butang Semak -->
                <div class="pt-5 mt-4 border-t border-stone-100 flex items-center justify-between">
                    <span class="text-[11px] text-stone-400">{{ \Carbon\Carbon::parse($item->tarikh)->format('d M Y') }}</span>
                    <button type="button" 
                            @click="openReviewModal({{ json_encode($item) }})"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-[#7a1420] hover:text-white text-stone-800 text-xs font-bold transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Semak eRPH</span>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full p-8 text-center text-stone-400 text-xs bg-white rounded-3xl border border-stone-200">
                Tiada rekod eRPH dijumpai untuk paparan ini.
            </div>
        @endforelse
    </div>

    <!-- ============================================================== -->
    <!-- 5. MODAL SEMAKAN & PENGESAHAN eRPH (UNTUK PENOLONG KANAN)     -->
    <!-- ============================================================== -->
    <div x-show="viewModal" 
         x-cloak 
         class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" 
         style="display: none;">
        
        <div @click.away="viewModal = false" 
             class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl border border-stone-200 overflow-hidden my-8 max-h-[90vh] flex flex-col">
            
            <!-- Header Modal Maroon -->
            <div class="p-5 sm:p-6 bg-gradient-to-r from-[#4a0d13] to-[#7a1420] text-white flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-base sm:text-lg">Semakan Butiran eRPH Harian</h3>
                    <p class="text-xs text-rose-200 mt-0.5">Semak standard kurikulum, objektif, aktiviti dan berikan ulasan.</p>
                </div>
                <button type="button" @click="viewModal = false" class="p-2 text-white/80 hover:text-white rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Kandungan Butiran PdP -->
            <div class="p-6 space-y-5 overflow-y-auto text-xs">
                
                <!-- Baris Info Ringkas Guru & Waktu -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-2xl bg-stone-50 border border-stone-100">
                    <div>
                        <p class="font-bold text-stone-500 uppercase text-[10px]">Guru</p>
                        <p class="mt-1 font-bold text-stone-900" x-text="selectedErph.user?.name || selectedErph.nama_guru || '-'"></p>
                    </div>
                    <div>
                        <p class="font-bold text-stone-500 uppercase text-[10px]">Kelas & Subjek</p>
                        <p class="mt-1 text-stone-900 font-semibold">
                            <span x-text="selectedErph.kelas || '-'"></span> &bull; <span x-text="selectedErph.mata_pelajaran || '-'"></span>
                        </p>
                    </div>
                    <div>
                        <p class="font-bold text-stone-500 uppercase text-[10px]">Tarikh & Hari</p>
                        <p class="mt-1 text-stone-900" x-text="(selectedErph.tarikh || '-') + ' (' + (selectedErph.hari || '-') + ')'"></p>
                    </div>
                    <div>
                        <p class="font-bold text-stone-500 uppercase text-[10px]">Masa</p>
                        <p class="mt-1 text-stone-900" x-text="selectedErph.masa || '-'"></p>
                    </div>
                </div>

                <!-- Tajuk / Bidang -->
                <div>
                    <p class="font-bold text-stone-600 uppercase text-[10px]">Tajuk / Bidang Pembelajaran</p>
                    <p class="mt-1 p-3 bg-white border border-stone-200 rounded-xl font-bold text-stone-900 text-sm" x-text="selectedErph.tajuk || '-'"></p>
                </div>

                <!-- Standard Kandungan & Pembelajaran -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3 bg-stone-50/60 rounded-xl border border-stone-100">
                        <p class="font-bold text-stone-600 uppercase text-[10px] mb-1">Standard Kandungan (SK)</p>
                        <p class="whitespace-pre-line text-stone-800 leading-relaxed" x-text="selectedErph.standard_kandungan || '-'"></p>
                    </div>
                    <div class="p-3 bg-stone-50/60 rounded-xl border border-stone-100">
                        <p class="font-bold text-stone-600 uppercase text-[10px] mb-1">Standard Pembelajaran (SP)</p>
                        <p class="whitespace-pre-line text-stone-800 leading-relaxed" x-text="selectedErph.standard_pembelajaran || '-'"></p>
                    </div>
                </div>

                <!-- Objektif Pembelajaran -->
                <div>
                    <p class="font-bold text-stone-600 uppercase text-[10px]">Objektif Pembelajaran</p>
                    <p class="mt-1 p-3 bg-stone-50/60 rounded-xl border border-stone-100 whitespace-pre-line text-stone-800 leading-relaxed" x-text="selectedErph.objektif || '-'"></p>
                </div>

                <!-- Aktiviti PdP -->
                <div>
                    <p class="font-bold text-stone-600 uppercase text-[10px]">Aktiviti Pengajaran & Pembelajaran (PdP)</p>
                    <div class="mt-1 p-3 bg-stone-50/60 rounded-xl border border-stone-100 whitespace-pre-line text-stone-800 leading-relaxed" x-text="selectedErph.aktiviti || '-'"></div>
                </div>

                <!-- Refleksi & Catatan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="font-bold text-stone-600 uppercase text-[10px]">Refleksi Guru</p>
                        <p class="mt-1 p-3 bg-stone-50/60 rounded-xl border border-stone-100 whitespace-pre-line text-stone-800" x-text="selectedErph.refleksi || 'Belum diisi / belum selesai PdP'"></p>
                    </div>
                    <div>
                        <p class="font-bold text-stone-600 uppercase text-[10px]">Catatan</p>
                        <p class="mt-1 p-3 bg-stone-50/60 rounded-xl border border-stone-100 whitespace-pre-line text-stone-800" x-text="selectedErph.catatan || 'Tiada catatan'"></p>
                    </div>
                </div>

                <!-- Bahagian Tindakan & Ulasan Penolong Kanan -->
                <div class="pt-4 border-t border-stone-200">
                    <form method="POST" :action="'{{ url('/pk/erph') }}/' + selectedErph.id + '/semak'">
                        @csrf
                        @method('PATCH')
                        
                        <label class="block font-bold text-stone-700 uppercase text-[10px] mb-1">
                            Ulasan / Komen Semakan Penolong Kanan (Jika ada)
                        </label>
                        <textarea name="komen" rows="3" 
                                  placeholder="Tulis ulasan penambahbaikan atau catatan pengesahan..." 
                                  class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none"
                                  x-model="selectedErph.komen"></textarea>

                        <!-- Butang Semakan: Tutup, Minta Pembetulan, Lulus -->
                        <div class="mt-4 flex flex-wrap items-center justify-end gap-2.5">
                            <button type="button" @click="viewModal = false" class="px-4 py-2 rounded-xl border border-stone-200 text-stone-600 font-bold hover:bg-stone-50 transition">
                                Tutup
                            </button>
                            <button type="submit" name="status" value="Perlu Pembetulan" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold transition shadow-xs">
                                Mohon Pembetulan
                            </button>
                            <button type="submit" name="status" value="Lulus" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition shadow-xs">
                                Sahkan eRPH
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</main>
@endsection