@extends('layouts.guru.indexguru')

@section('title', 'eRPH Harian - SK Mat Kilau')
@section('breadcrumb', 'eRPH Harian')

@section('content')
@php
    $reqStatus = strtolower(trim((string) (request('tab') ?: request('status'))));
    $initialTab = 'semua';
    if (in_array($reqStatus, ['menunggu', 'menunggu semakan'], true)) {
        $initialTab = 'menunggu';
    } elseif (in_array($reqStatus, ['lulus', 'disahkan', 'telah disahkan'], true)) {
        $initialTab = 'lulus';
    } elseif (in_array($reqStatus, ['pembetulan', 'perlu pembetulan'], true)) {
        $initialTab = 'pembetulan';
    } elseif ($reqStatus === 'draf') {
        $initialTab = 'draf';
    }

    $erphCollection = collect($erph ?? []);
    $countMenunggu = $erphCollection->filter(fn ($i) => strtolower(trim($i->status ?? '')) === 'menunggu semakan')->count();
    $countLulus = $erphCollection->filter(fn ($i) => in_array(strtolower(trim($i->status ?? '')), ['lulus', 'disahkan', 'telah disahkan'], true))->count();
    $countPembetulan = $erphCollection->filter(fn ($i) => strtolower(trim($i->status ?? '')) === 'perlu pembetulan')->count();
    $countDraf = $erphCollection->filter(fn ($i) => strtolower(trim($i->status ?? '')) === 'draf')->count();

    $semuaSubjek = ['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains', 'Pendidikan Islam', 'Sejarah', 'RBT'];
    $subjekGuruList = collect($subjekGuru ?? [])->filter()->unique()->values();
    $pilihanSubjek = $subjekGuruList->isNotEmpty() ? $subjekGuruList->all() : $semuaSubjek;
@endphp

<div x-data="{ 
    openModal: false, 
    editModal: false, 
    viewModal: false, 
    filterTab: '{{ $initialTab }}',
    editingErph: {}, 
    viewingErph: {}, 
    openEditModal(erph) { this.editingErph = erph; this.editModal = true; }, 
    openViewModal(erph) { this.viewingErph = erph; this.viewModal = true; },
    selectTab(tab) {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('status') && urlParams.get('status') !== '') {
            urlParams.delete('status');
            urlParams.set('tab', tab);
            window.location.search = urlParams.toString();
            return;
        }
        this.filterTab = tab;
    },
    matchesTab(status) {
        const s = (status || '').toString().trim().toLowerCase();
        if (this.filterTab === 'semua') return true;
        if (this.filterTab === 'menunggu') return s === 'menunggu semakan';
        if (this.filterTab === 'lulus') return (s === 'lulus' || s === 'disahkan' || s === 'telah disahkan');
        if (this.filterTab === 'pembetulan') return s === 'perlu pembetulan';
        if (this.filterTab === 'draf') return s === 'draf';
        return true;
    }
}"
@if ($errors->any() && old('editing_erph_id'))
    x-init="openEditModal({
        id: @js(old('editing_erph_id')),
        tarikh: @js(old('tarikh')),
        hari: @js(old('hari')),
        masa: @js(old('masa')),
        mata_pelajaran: @js(old('mata_pelajaran')),
        kelas: @js(old('kelas')),
        tajuk: @js(old('tajuk')),
        standard_kandungan: @js(old('standard_kandungan')),
        standard_pembelajaran: @js(old('standard_pembelajaran')),
        objektif: @js(old('objektif')),
        aktiviti: @js(old('aktiviti')),
        refleksi: @js(old('refleksi')),
        catatan: @js(old('catatan'))
    })"
@endif>

<main class="flex-1 p-4 sm:p-8 space-y-6">

    <!-- 1. KAD ATAS -->
    <div class="bg-white rounded-3xl border border-stone-200/90 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Penyediaan &amp; Rekod eRPH Harian</h1>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">Bina, simpan draf dan hantar Rancangan Pengajaran Harian anda kepada Penolong Kanan untuk semakan.</p>
            </div>
            
            <button @click="openModal = true" 
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#7a1420] text-white text-xs font-bold hover:bg-[#5e0f18] shadow-md shadow-[#7a1420]/20 transition shrink-0 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Bina eRPH Baharu</span>
            </button>
        </div>

        <form action="{{ route('guru.erph') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-3">
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">CARI TAJUK</label>
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cth: Pecahan, Kata Nama..." 
                       class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 text-stone-800 placeholder-stone-400 focus:outline-none focus:border-stone-400 transition bg-white">
            </div>

            <div class="lg:col-span-3">
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">MATA PELAJARAN</label>
                <select name="mata_pelajaran" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 text-stone-700 focus:outline-none focus:border-stone-400 transition bg-white">
                    <option value="">-- Semua Subjek --</option>
                    @foreach($pilihanSubjek as $sub)
                        <option value="{{ $sub }}" {{ request('mata_pelajaran') == $sub ? 'selected' : '' }}>{{ $sub }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">KELAS / ALIRAN</label>
                <input type="text" name="kelas" value="{{ request('kelas') }}" placeholder="Cth: 5 Kilau"
                       class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 text-stone-700 focus:outline-none focus:border-stone-400 transition bg-white">
            </div>

            <div class="lg:col-span-2">
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">STATUS SEMAKAN</label>
                <select name="status" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 text-stone-700 focus:outline-none focus:border-stone-400 transition bg-white">
                    <option value="">-- Semua Status --</option>
                    <option value="Menunggu Semakan" {{ request('status') == 'Menunggu Semakan' ? 'selected' : '' }}>Menunggu Semakan</option>
                    <option value="Lulus" {{ in_array(request('status'), ['Lulus', 'Disahkan']) ? 'selected' : '' }}>Disahkan</option>
                    <option value="Perlu Pembetulan" {{ request('status') == 'Perlu Pembetulan' ? 'selected' : '' }}>Perlu Pembetulan</option>
                    <option value="Draf" {{ request('status') == 'Draf' ? 'selected' : '' }}>Draf</option>
                </select>
            </div>

            <div class="lg:col-span-2 flex gap-1.5">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-[#7a1420] text-white text-xs font-bold hover:bg-[#5e0f18] transition flex items-center justify-center cursor-pointer">
                    Tapis
                </button>
                @if(request()->anyFilled(['cari', 'mata_pelajaran', 'kelas', 'status']))
                    <a href="{{ route('guru.erph') }}" class="py-2.5 px-3 rounded-xl border border-stone-200 text-stone-600 text-xs font-bold hover:bg-stone-50 flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if (session('success'))
        <div x-data="{ visible: true }" x-show="visible" x-init="setTimeout(() => visible = false, 3000)" x-transition
             class="flex items-start gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-semibold">
            <svg class="w-4 h-4 shrink-0 text-emerald-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <!-- 2. PIL STATUS -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-1 pt-1">
        <div class="inline-flex items-center p-1 bg-stone-100 rounded-full border border-stone-200/80 text-xs text-stone-600 font-semibold overflow-x-auto max-w-full">
            <button type="button" @click="selectTab('semua')" 
                    :class="filterTab === 'semua' ? 'bg-white text-stone-900 shadow-2xs font-bold' : 'hover:text-stone-900'"
                    class="px-4 py-1.5 rounded-full transition whitespace-nowrap cursor-pointer">
                Semua eRPH
            </button>
            <button type="button" @click="selectTab('menunggu')" 
                    :class="filterTab === 'menunggu' ? 'bg-white text-stone-900 shadow-2xs font-bold' : 'hover:text-stone-900'"
                    class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full transition whitespace-nowrap cursor-pointer">
                <span>Menunggu Semakan</span>
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            </button>
            <button type="button" @click="selectTab('lulus')" 
                    :class="filterTab === 'lulus' ? 'bg-white text-stone-900 shadow-2xs font-bold' : 'hover:text-stone-900'"
                    class="px-4 py-1.5 rounded-full transition whitespace-nowrap cursor-pointer">
                Disahkan
            </button>
            <button type="button" @click="selectTab('pembetulan')" 
                    :class="filterTab === 'pembetulan' ? 'bg-white text-stone-900 shadow-2xs font-bold' : 'hover:text-stone-900'"
                    class="px-4 py-1.5 rounded-full transition whitespace-nowrap cursor-pointer">
                Perlu Pembetulan
            </button>
            <button type="button" @click="selectTab('draf')" 
                    :class="filterTab === 'draf' ? 'bg-white text-stone-900 shadow-2xs font-bold' : 'hover:text-stone-900'"
                    class="px-4 py-1.5 rounded-full transition whitespace-nowrap cursor-pointer">
                Draf
            </button>
        </div>
    </div>

    <!-- 3. JADUAL REKOD eRPH -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead>
                    <tr class="border-b border-stone-200 text-stone-500 uppercase tracking-wider text-[10px] font-extrabold">
                        <th class="py-4 px-6">GURU &amp; KELAS</th>
                        <th class="py-4 px-6">RANCANGAN PENGAJARAN (PDP)</th>
                        <th class="py-4 px-6">TARIKH &amp; MASA</th>
                        <th class="py-4 px-6">MATA PELAJARAN</th>
                        <th class="py-4 px-6">STATUS SEMAKAN</th>
                        <th class="py-4 px-6 text-center">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium text-stone-700">
                    @forelse ($erph as $item)
                        @php
                            $namaGuru = $item->user->name ?? (Auth::user()->name ?? 'Guru');
                            $inisial = collect(explode(' ', trim($namaGuru)))->filter()->map(fn($n) => mb_substr($n, 0, 1))->take(2)->join('');
                        @endphp
                        <tr x-show="matchesTab({{ json_encode($item->status ?? '') }})" class="hover:bg-stone-50/60 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-stone-100 border border-stone-200/80 flex items-center justify-center font-extrabold text-stone-700 text-xs shrink-0">
                                        {{ $inisial ?: 'G' }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-stone-900 text-xs">{{ $namaGuru }}</p>
                                        <p class="text-[11px] text-stone-400 font-normal">Kelas: <span class="text-stone-700 font-semibold">{{ $item->kelas ?? '-' }}</span></p>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6 max-w-sm">
                                <div>
                                    <p class="font-bold text-stone-900 text-xs truncate max-w-xs">{{ $item->tajuk }}</p>
                                    <p class="text-[11px] text-stone-400 font-normal truncate max-w-xs">
                                        {{ $item->standard_kandungan ? Str::limit($item->standard_kandungan, 45) : 'Standard Kandungan belum dinyatakan...' }}
                                    </p>
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <p class="font-bold text-stone-900 text-xs">{{ \Carbon\Carbon::parse($item->tarikh)->format('d M Y') }}</p>
                                <p class="text-[11px] text-stone-400 font-normal">{{ $item->hari ?? '-' }} • {{ $item->masa ?? 'Masa Belum Ditetapkan' }}</p>
                            </td>

                            <td class="py-4 px-6 font-medium text-stone-800">{{ $item->mata_pelajaran ?? '-' }}</td>

                            <td class="py-4 px-6">
                                @if($item->status == 'Lulus' || $item->status == 'Disahkan')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Disahkan
                                    </span>
                                @elseif($item->status == 'Draf')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-stone-100 text-stone-700 border border-stone-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-stone-500"></span> Draf
                                    </span>
                                @elseif($item->status == 'Menunggu Semakan')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-amber-50/70 text-amber-700 border border-amber-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu Semakan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> {{ $item->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-1.5 justify-center">
                                    <button type="button" 
                                            data-erph="{{ json_encode([
                                                'guru' => $namaGuru,
                                                'tarikh' => \Carbon\Carbon::parse($item->tarikh)->format('Y-m-d'),
                                                'hari' => $item->hari,
                                                'masa' => $item->masa,
                                                'mata_pelajaran' => $item->mata_pelajaran,
                                                'kelas' => $item->kelas,
                                                'tajuk' => $item->tajuk,
                                                'standard_kandungan' => $item->standard_kandungan,
                                                'standard_pembelajaran' => $item->standard_pembelajaran,
                                                'objektif' => $item->objektif,
                                                'aktiviti' => $item->aktiviti,
                                                'refleksi' => $item->refleksi,
                                                'catatan' => $item->catatan,
                                                'status' => $item->status,
                                                'komen' => $item->komen,
                                            ]) }}"
                                            @click="openViewModal(JSON.parse($event.currentTarget.dataset.erph))"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-xs font-semibold transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Lihat eRPH</span>
                                    </button>

                                    @if (in_array($item->status, ['Draf', 'Perlu Pembetulan'], true))
                                        <button type="button" title="Edit eRPH"
                                                data-erph="{{ json_encode([
                                                    'id' => $item->id,
                                                    'tarikh' => $item->tarikh,
                                                    'hari' => $item->hari,
                                                    'masa' => $item->masa,
                                                    'mata_pelajaran' => $item->mata_pelajaran,
                                                    'kelas' => $item->kelas,
                                                    'tajuk' => $item->tajuk,
                                                    'standard_kandungan' => $item->standard_kandungan,
                                                    'standard_pembelajaran' => $item->standard_pembelajaran,
                                                    'objektif' => $item->objektif,
                                                    'aktiviti' => $item->aktiviti,
                                                    'refleksi' => $item->refleksi,
                                                    'catatan' => $item->catatan,
                                                ]) }}"
                                                @click="openEditModal(JSON.parse($event.currentTarget.dataset.erph))"
                                                class="p-1.5 rounded-full border border-stone-200 text-stone-500 hover:text-amber-600 hover:bg-amber-50 hover:border-amber-200 transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                    @else
                                        <button type="button" disabled title="Dikunci semasa semakan / selepas pengesahan"
                                                class="p-1.5 rounded-full border border-stone-100 text-stone-300 cursor-not-allowed">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        </button>
                                    @endif

                                    <form action="{{ route('erph.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Padam eRPH ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Padam eRPH" 
                                                class="p-1.5 rounded-full border border-stone-200 text-stone-500 hover:text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-12 0h18"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>   
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-stone-400 text-xs">
                                Tiada rekod eRPH dijumpai. Sila klik butang <strong>"Bina eRPH Baharu"</strong> untuk mula.
                            </td>
                        </tr>
                    @endforelse

                    @if ($erphCollection->isNotEmpty())
                        <tr x-show="(filterTab === 'menunggu' && {{ $countMenunggu }} === 0) || (filterTab === 'lulus' && {{ $countLulus }} === 0) || (filterTab === 'pembetulan' && {{ $countPembetulan }} === 0) || (filterTab === 'draf' && {{ $countDraf }} === 0)" style="display: none;">
                            <td colspan="6" class="p-8 text-center text-stone-400 text-xs">
                                Tiada rekod eRPH bagi status ini.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- 4. MODAL LIHAT BUTIRAN eRPH -->
<div x-show="viewModal" x-cloak
     @keydown.escape.window="viewModal = false"
     class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
     style="display: none;">
    <div @click.away="viewModal = false"
         class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl border border-stone-200 overflow-hidden my-6 max-h-[92vh] flex flex-col text-left">
        
        <div class="px-6 sm:px-8 py-5 bg-[#7a1420] text-white flex items-start justify-between shrink-0">
            <div>
                <h3 class="font-extrabold text-base sm:text-lg tracking-tight">Butiran eRPH Harian</h3>
                <p class="text-xs text-rose-200 mt-0.5">Paparan standard kurikulum, objektif, aktiviti dan status semakan.</p>
            </div>
            <button type="button" @click="viewModal = false" class="text-rose-200 hover:text-white transition p-1 text-xl leading-none cursor-pointer">
                ✕
            </button>
        </div>

        <div class="p-6 sm:p-8 space-y-5 overflow-y-auto text-xs text-stone-800 flex-1">
            <div class="bg-stone-50 rounded-2xl p-4 sm:p-5 border border-stone-200/90 grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div>
                    <span class="block text-[10px] font-extrabold text-stone-400 uppercase tracking-wider mb-1">GURU</span>
                    <p class="font-bold text-stone-900 text-xs sm:text-sm" x-text="viewingErph.guru || 'Guru'"></p>
                </div>
                <div>
                    <span class="block text-[10px] font-extrabold text-stone-400 uppercase tracking-wider mb-1">KELAS &amp; SUBJEK</span>
                    <p class="font-bold text-stone-900 text-xs sm:text-sm">
                        <span x-text="viewingErph.kelas || '-'"></span> • <span x-text="viewingErph.mata_pelajaran || '-'"></span>
                    </p>
                </div>
                <div>
                    <span class="block text-[10px] font-extrabold text-stone-400 uppercase tracking-wider mb-1">TARIKH &amp; HARI</span>
                    <p class="font-bold text-stone-900 text-xs sm:text-sm">
                        <span x-text="viewingErph.tarikh || '-'"></span> (<span x-text="viewingErph.hari || '-'"></span>)
                    </p>
                </div>
                <div>
                    <span class="block text-[10px] font-extrabold text-stone-400 uppercase tracking-wider mb-1">MASA</span>
                    <p class="font-bold text-stone-900 text-xs sm:text-sm" x-text="viewingErph.masa || '-'"></p>
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">TAJUK / BIDANG PEMBELAJARAN</label>
                <div class="bg-white rounded-2xl p-4 border border-stone-200 font-bold text-stone-900 text-xs sm:text-sm shadow-2xs" x-text="viewingErph.tajuk || '-'"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">STANDARD KANDUNGAN (SK)</label>
                    <div class="bg-white rounded-2xl p-4 border border-stone-200 text-stone-700 leading-relaxed min-h-[90px] shadow-2xs whitespace-pre-line" x-text="viewingErph.standard_kandungan || '-'"></div>
                </div>
                <div>
                    <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">STANDARD PEMBELAJARAN (SP)</label>
                    <div class="bg-white rounded-2xl p-4 border border-stone-200 text-stone-700 leading-relaxed min-h-[90px] shadow-2xs whitespace-pre-line" x-text="viewingErph.standard_pembelajaran || '-'"></div>
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">OBJEKTIF PEMBELAJARAN</label>
                <div class="bg-white rounded-2xl p-4 border border-stone-200 text-stone-700 leading-relaxed shadow-2xs whitespace-pre-line" x-text="viewingErph.objektif || '-'"></div>
            </div>

            <div>
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">AKTIVITI PENGAJARAN &amp; PEMBELAJARAN (PDP)</label>
                <div class="bg-white rounded-2xl p-4 border border-stone-200 text-stone-700 leading-relaxed shadow-2xs whitespace-pre-line" x-text="viewingErph.aktiviti || '-'"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">REFLEKSI GURU</label>
                    <div class="bg-white rounded-2xl p-4 border border-stone-200 text-stone-700 shadow-2xs whitespace-pre-line" x-text="viewingErph.refleksi || 'Tiada catatan refleksi.'"></div>
                </div>
                <div>
                    <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">CATATAN</label>
                    <div class="bg-white rounded-2xl p-4 border border-stone-200 text-stone-700 shadow-2xs whitespace-pre-line" x-text="viewingErph.catatan || 'Tiada catatan tambahan.'"></div>
                </div>
            </div>

            <div x-show="viewingErph.komen" class="p-4 bg-amber-50 border border-amber-200 rounded-2xl">
                <span class="block text-[10px] font-extrabold text-amber-800 uppercase tracking-wider mb-1">ULASAN SEMAKAN PENOLONG KANAN:</span>
                <p class="text-xs text-amber-900 font-medium whitespace-pre-line" x-text="viewingErph.komen"></p>
            </div>
        </div>

        <div class="p-5 border-t border-stone-200 flex justify-end bg-stone-50 shrink-0">
            <button type="button" @click="viewModal = false"
                    class="px-5 py-2.5 rounded-xl bg-[#7a1420] hover:bg-[#600f19] text-white font-bold text-xs transition cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- 5. MODAL TAMBAH eRPH -->
<div x-show="openModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" style="display: none;">
    <div @click.away="openModal = false" class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl border border-stone-200 overflow-hidden my-8 max-h-[90vh] flex flex-col text-left">
        <div class="p-5 sm:p-6 bg-[#7a1420] text-white flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-base sm:text-lg">Borang Penyediaan eRPH Harian</h3>
                <p class="text-xs text-rose-200 mt-0.5">Sila lengkapkan butiran pengajaran dan pembelajaran (PdP).</p>
            </div>
            <button @click="openModal = false" class="p-2 text-white/80 hover:text-white rounded-xl cursor-pointer"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>

        <form action="{{ route('erph.store') }}" method="POST" class="p-6 space-y-5 overflow-y-auto text-xs">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Tarikh</label>
                    <input type="date" name="tarikh" required class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Hari</label>
                    <select name="hari" required class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                        <option value="Isnin">Isnin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Khamis">Khamis</option>
                        <option value="Jumaat">Jumaat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Masa</label>
                    <input type="text" name="masa" placeholder="Cth: 08:00 - 09:00" required class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Mata Pelajaran</label>
                    <select name="mata_pelajaran" required class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                        @foreach($pilihanSubjek as $sub)
                            <option value="{{ $sub }}">{{ $sub }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Kelas</label>
                    <input type="text" name="kelas" placeholder="Cth: 5 Kilau" class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Tajuk / Bidang Pembelajaran</label>
                <input type="text" name="tajuk" placeholder="Cth: Tema 1: Kekeluargaan (Mendengar & Bertutur)" required class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Standard Kandungan (SK)</label>
                    <textarea name="standard_kandungan" rows="2" placeholder="Cth: 1.1 Mendengar dan memberikan respons..." required class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Standard Pembelajaran (SP)</label>
                    <textarea name="standard_pembelajaran" rows="2" placeholder="Cth: 1.1.1 Menyebut dan memahami..." required class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Objektif Pembelajaran</label>
                <textarea name="objektif" rows="2" placeholder="Pada akhir PdP, murid dapat..." required class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Aktiviti PdP (Set Induksi, Aktiviti Utama, Penutup)</label>
                <textarea name="aktiviti" rows="3" placeholder="1. Set Induksi: Tayangan video pendek.&#10;2. Aktiviti Utama: Perbincangan berkumpulan.&#10;3. Penutup: Kuiz lisan dan rumusan." required class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Refleksi</label>
                    <textarea name="refleksi" rows="2" placeholder="Cth: 30/34 murid mencapai objektif PdP..." class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Catatan</label>
                    <textarea name="catatan" rows="2" placeholder="Catatan PdP ditangguhkan / aktiviti kokurikulum..." class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-stone-200 flex items-center justify-end gap-3">
                <button type="submit" name="action" value="draf" class="px-5 py-2.5 rounded-xl border border-stone-300 text-stone-700 font-bold text-xs hover:bg-stone-100 transition cursor-pointer">
                    Simpan sebagai Draf
                </button>
                <button type="submit" name="action" value="submit" class="px-6 py-2.5 rounded-xl bg-[#7a1420] hover:bg-[#600f19] text-white font-bold text-xs shadow-md shadow-[#7a1420]/30 transition cursor-pointer">
                    Hantar ke PK untuk Semakan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 6. MODAL EDIT eRPH -->
<div x-show="editModal" x-cloak
     @keydown.escape.window="editModal = false"
     class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
     style="display: none;">
    <div @click.away="editModal = false"
         class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl border border-stone-200 overflow-hidden my-8 max-h-[90vh] flex flex-col text-left">
        
        <div class="p-5 sm:p-6 bg-[#7a1420] text-white flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-base sm:text-lg">Edit eRPH Harian</h3>
                <p class="text-xs text-rose-200 mt-0.5">Kemaskini butiran rancangan pengajaran dan pembelajaran.</p>
            </div>
            <button type="button" @click="editModal = false" class="p-2 text-white/80 hover:text-white rounded-xl cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        @if ($errors->any() && old('editing_erph_id'))
            <div class="mx-6 mt-5 p-4 bg-red-50 border-l-4 border-red-600 text-red-800 rounded-r-xl text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" class="p-6 space-y-5 overflow-y-auto text-xs"
              x-bind:action="`{{ url('/erph') }}/${editingErph.id}`">
            @csrf
            @method('PUT')
            <input type="hidden" name="editing_erph_id" :value="editingErph.id">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Tarikh</label>
                    <input type="date" name="tarikh" x-model="editingErph.tarikh" required
                           class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Hari</label>
                    <select name="hari" x-model="editingErph.hari" required
                            class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                        <option value="Isnin">Isnin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Khamis">Khamis</option>
                        <option value="Jumaat">Jumaat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Masa</label>
                    <input type="text" name="masa" x-model="editingErph.masa" required
                           class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Mata Pelajaran</label>
                    <select name="mata_pelajaran" x-model="editingErph.mata_pelajaran" required
                            class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                        @foreach($pilihanSubjek as $sub)
                            <option value="{{ $sub }}">{{ $sub }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Kelas</label>
                    <input type="text" name="kelas" x-model="editingErph.kelas"
                           class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Tajuk / Bidang Pembelajaran</label>
                    <input type="text" name="tajuk" x-model="editingErph.tajuk" required maxlength="255"
                           class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Standard Kandungan (SK)</label>
                    <textarea name="standard_kandungan" x-model="editingErph.standard_kandungan" rows="2" required
                              class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Standard Pembelajaran (SP)</label>
                    <textarea name="standard_pembelajaran" x-model="editingErph.standard_pembelajaran" rows="2" required
                              class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Objektif Pembelajaran</label>
                <textarea name="objektif" x-model="editingErph.objektif" rows="2" required
                          class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Aktiviti PdP (Set Induksi, Aktiviti Utama, Penutup)</label>
                <textarea name="aktiviti" x-model="editingErph.aktiviti" rows="3" required
                          class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Refleksi</label>
                    <textarea name="refleksi" x-model="editingErph.refleksi" rows="2"
                              class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Catatan</label>
                    <textarea name="catatan" x-model="editingErph.catatan" rows="2"
                              class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-[#7a1420]"></textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-stone-200 flex items-center justify-end gap-3">
                <button type="button" @click="editModal = false"
                        class="px-5 py-2.5 rounded-xl border border-stone-300 text-stone-700 font-bold text-xs hover:bg-stone-100 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" name="action" value="save"
                        class="px-6 py-2.5 rounded-xl bg-[#7a1420] hover:bg-[#600f19] text-white font-bold text-xs shadow-md shadow-[#7a1420]/30 transition cursor-pointer">
                    Simpan Perubahan
                </button>
                <button type="submit" name="action" value="submit"
                        class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition cursor-pointer">
                    Hantar ke PK untuk Semakan
                </button>
            </div>
        </form>
    </div>
</div>

</div>
@endsection