@extends('layouts.pk.index')

@section('title', 'Pengurusan DSKP - SK Mat Kilau')
@section('breadcrumb', 'Pengurusan DSKP')

@section('content')
<div x-data="{ openDskpModal: false, deleteModalOpen: false, deleteUrl: '', deleteTitle: '' }"
     @keydown.escape.window="openDskpModal = false; deleteModalOpen = false">

    <!-- KANDUNGAN UTAMA PK -->
    <main class="flex-1 p-4 sm:p-8 space-y-6">

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" 
                 class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-emerald-800 text-xs font-bold transition shadow-xs">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- 1. PENAPIS, CARIAN & BUTANG TAMBAH DSKP                        -->
        <!-- ============================================================== -->
        <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">Pengurusan Dokumen DSKP</h1>
                    <p class="text-xs text-stone-500 mt-0.5">Kawal selia dokumen DSKP kurikulum bagi rujukan guru-guru SK Mat Kilau.</p>
                </div>

                <!-- Butang Buka Pop-up Borang -->
                <button type="button" 
                        @click="openDskpModal = true"
                        class="px-4 py-2.5 bg-[#7a1420] hover:bg-[#600f19] active:scale-95 text-white rounded-xl text-xs font-bold shadow-md shadow-[#7a1420]/25 transition flex items-center gap-2 self-start sm:self-auto cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah / Muat Naik DSKP</span>
                </button>
            </div>

            <form method="GET" action="{{ route('pk.dskp.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Tahun / Tingkatan</label>
                    <select name="tahun" class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-bold text-stone-800 focus:ring-2 focus:ring-[#7a1420] outline-none">
                        <option value="">-- Semua Tahun --</option>
                        @for ($i = 1; $i <= 6; $i++)
                            <option value="Tahun {{ $i }}" {{ request('tahun') == "Tahun $i" ? 'selected' : '' }}>Tahun {{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Mata Pelajaran</label>
                    <select name="mata_pelajaran" class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-bold text-stone-800 focus:ring-2 focus:ring-[#7a1420] outline-none">
                        <option value="">-- Semua Mata Pelajaran --</option>
                        <option value="Bahasa Melayu" {{ request('mata_pelajaran') == 'Bahasa Melayu' ? 'selected' : '' }}>Bahasa Melayu</option>
                        <option value="Bahasa Inggeris" {{ request('mata_pelajaran') == 'Bahasa Inggeris' ? 'selected' : '' }}>Bahasa Inggeris</option>
                        <option value="Sains" {{ request('mata_pelajaran') == 'Sains' ? 'selected' : '' }}>Sains</option>
                        <option value="Matematik" {{ request('mata_pelajaran') == 'Matematik' ? 'selected' : '' }}>Matematik</option>
                        <option value="Pendidikan Islam" {{ request('mata_pelajaran') == 'Pendidikan Islam' ? 'selected' : '' }}>Pendidikan Islam</option>
                        <option value="Sejarah" {{ request('mata_pelajaran') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                        <option value="Reka Bentuk & Teknologi" {{ request('mata_pelajaran') == 'Reka Bentuk & Teknologi' ? 'selected' : '' }}>RBT</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Versi Dokumen</label>
                    <select name="versi" class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-bold text-stone-800 focus:ring-2 focus:ring-[#7a1420] outline-none">
                        <option value="">-- Semua Versi --</option>
                        <option value="KSSR Semakan 2017" {{ request('versi') == 'KSSR Semakan 2017' ? 'selected' : '' }}>KSSR Semakan 2017</option>
                        <option value="KSSR Asal" {{ request('versi') == 'KSSR Asal' ? 'selected' : '' }}>KSSR Asal</option>
                        <option value="Edisi Khas" {{ request('versi') == 'Edisi Khas' ? 'selected' : '' }}>Edisi Penjajaran</option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs font-bold shadow-md shadow-[#7a1420]/20 transition flex items-center justify-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Cari DSKP</span>
                    </button>
                    <a href="{{ route('pk.dskp.index') }}" title="Set Semula Penapis" class="p-2.5 bg-stone-100 hover:bg-stone-200 text-stone-600 rounded-xl transition flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </a>
                </div>
            </form>
        </div>

        <!-- ============================================================== -->
        <!-- 2. JADUAL SENARAI DSKP (KINI DINAMIK DARI PANGKALAN DATA)      -->
        <!-- ============================================================== -->
        <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-stone-100 flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-sm text-stone-900">Senarai Dokumen Kurikulum Telah Dicipta</h3>
                    <p class="text-[11px] text-stone-400">Menampilkan DSKP yang boleh diakses dan dimuat turun oleh semua guru.</p>
                </div>
                <span class="text-xs font-bold text-stone-600 bg-stone-100 px-3 py-1 rounded-xl">
                    Jumlah: {{ count($dskp) }} Dokumen
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-stone-700">
                    <thead class="bg-stone-50 uppercase font-bold text-[10px] tracking-wider text-stone-500 border-b border-stone-200">
                        <tr>
                            <th class="p-4 pl-6">Tahun</th>
                            <th class="p-4">Mata Pelajaran</th>
                            <th class="p-4">Nama Dokumen</th>
                            <th class="p-4">Versi</th>
                            <th class="p-4">Tarikh Muat Naik</th>
                            <th class="p-4 text-center pr-6">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 font-medium">
                        @forelse ($dskp as $item)
                            <tr class="hover:bg-stone-50/80 transition">
                                <!-- Tahun / Tingkatan -->
                                <td class="p-4 pl-6">
                                    <span class="px-2.5 py-1 bg-rose-50 text-[#7a1420] border border-rose-200 font-extrabold text-[11px] rounded-xl whitespace-nowrap">
                                        {{ $item->tahun_tingkatan ?? '-' }}
                                    </span>
                                </td>

                                <!-- Mata Pelajaran -->
                                <td class="p-4 font-bold text-stone-900 whitespace-nowrap">
                                    {{ $item->subjek ?? '-' }}
                                </td>

                                <!-- Nama Dokumen & Link PDF -->
                                <td class="p-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-lg bg-red-100 text-red-700 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/></svg>
                                        </div>
                                        <div>
                                            @if($item->fail_path)
                                                <a href="{{ asset('storage/' . $item->fail_path) }}" target="_blank" class="font-bold text-stone-900 hover:text-[#7a1420] hover:underline transition block">
                                                    {{ $item->tajuk }}
                                                </a>
                                            @else
                                                <p class="font-bold text-stone-900">{{ $item->tajuk }}</p>
                                            @endif
                                            <p class="text-[10px] text-stone-400">
                                                {{ strtoupper(pathinfo($item->fail_path ?? '', PATHINFO_EXTENSION) ?: 'PDF') }}
                                                @if($item->kod_subjek) &bull; Kod: {{ $item->kod_subjek }} @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Versi Dokumen -->
                                <td class="p-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-full font-bold text-[10px]">
                                        {{ $item->versi ?? 'KSSR Semakan 2017' }}
                                    </span>
                                </td>

                                <!-- Tarikh Muat Naik -->
                                <td class="p-4 text-stone-500 font-medium whitespace-nowrap">
                                    {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                                </td>

                                <!-- Butang Tindakan -->
                                <td class="p-4 pr-6 text-center">
                                    <div class="flex items-center justify-center gap-1.5 whitespace-nowrap">
                                        @if($item->fail_path)
                                            <a href="{{ asset('storage/' . $item->fail_path) }}" target="_blank" download 
                                               class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-stone-100 hover:bg-[#7a1420] hover:text-white text-stone-700 rounded-xl font-bold transition shadow-xs" title="Muat Turun Fail">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                <span>Muat Turun</span>
                                            </a>
                                        @endif

                                        <button type="button"
                                                data-url="{{ route('pk.dskp.destroy', $item->id) }}"
                                                data-title="{{ $item->tajuk ?? 'dokumen ini' }}"
                                                @click="deleteUrl = $el.dataset.url; deleteTitle = $el.dataset.title; deleteModalOpen = true"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl font-bold transition shadow-xs cursor-pointer"
                                                title="Padam Dokumen">
                                            <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Padam</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-stone-400 text-xs font-semibold">
                                    Tiada dokumen DSKP dijumpai. Sila klik butang "Tambah / Muat Naik DSKP" untuk memuat naik dokumen baharu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Senarai -->
            <div class="p-4 border-t border-stone-100 flex items-center justify-between text-xs text-stone-500">
                <p>Menunjukkan {{ count($dskp) }} dokumen</p>
            </div>
        </div>

    </main>

    <!-- ============================================================== -->
    <!-- 3. MODAL POPUP: BORANG MUAT NAIK DSKP BAHARU (ALPINE.JS)       -->
    <!-- ============================================================== -->
    <div x-show="openDskpModal" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
         style="display: none;">
        
        <div @click.away="openDskpModal = false" 
             class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-stone-200 p-8 text-left my-8">
            
            <div class="mb-6 flex items-start justify-between">
                <div>
                    <h2 class="text-2xl font-extrabold text-stone-900 tracking-tight">Borang Muat Naik DSKP Baharu</h2>
                    <p class="text-xs text-stone-500 mt-1">Sila lengkapkan butiran kurikulum dan muat naik fail rasmi DSKP.</p>
                </div>
                <button type="button" @click="openDskpModal = false" class="text-stone-400 hover:text-stone-700 text-lg">✕</button>
            </div>

            <form action="{{ route('pk.dskp.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Tahun <span class="text-rose-600">*</span></label>
                        <select name="tahun" required class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-3 bg-stone-50 text-stone-700 focus:bg-white focus:ring-1 focus:ring-[#7a1420] outline-none">
                            <option value="">Pilih Tahun</option>
                            @for ($i = 1; $i <= 6; $i++)
                                <option value="Tahun {{ $i }}">Tahun {{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Mata Pelajaran <span class="text-rose-600">*</span></label>
                        <input type="text" name="mata_pelajaran" required placeholder="cth: Sains SK" 
                               class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-3 bg-stone-50 text-stone-700 focus:bg-white focus:ring-1 focus:ring-[#7a1420] outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Kod Subjek</label>
                        <input type="text" name="kod_subjek" placeholder="cth: SN01" 
                               class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-3 bg-stone-50 text-stone-700 focus:bg-white focus:ring-1 focus:ring-[#7a1420] outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Versi Dokumen <span class="text-rose-600">*</span></label>
                        <input type="text" name="versi_dokumen" required value="KSSR Semakan 2017" placeholder="cth: KSSR Semakan 2017" 
                               class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-3 bg-stone-50 text-stone-700 focus:bg-white focus:ring-1 focus:ring-[#7a1420] outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Tarikh Kemaskini</label>
                        <input type="date" name="tarikh_kemaskini" value="{{ date('Y-m-d') }}" 
                               class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-3 bg-stone-50 text-stone-700 focus:bg-white focus:ring-1 focus:ring-[#7a1420] outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5">Keterangan Dokumen</label>
                    <textarea name="keterangan" rows="3" placeholder="Nyatakan sebarang catatan mengenai standard kurikulum ini..." 
                              class="w-full text-xs rounded-xl border border-stone-200 p-3 bg-stone-50 text-stone-700 focus:bg-white focus:ring-1 focus:ring-[#7a1420] outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5">Muat Naik Dokumen (PDF Sahaja) <span class="text-rose-600">*</span></label>
                    <div class="border border-stone-200 rounded-xl p-3 bg-stone-50">
                        <input type="file" name="dokumen_dskp" accept=".pdf" required 
                               class="w-full text-xs text-stone-500 file:mr-4 file:py-1.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-rose-800 hover:file:bg-rose-100 cursor-pointer">
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3">
                    <button type="button" @click="openDskpModal = false" 
                            class="px-5 py-2.5 rounded-xl border border-stone-200 text-stone-600 hover:bg-stone-50 text-xs font-bold transition cursor-pointer">
                        Batal
                    </button>

                    <button type="submit" 
                            class="px-6 py-2.5 rounded-xl bg-[#7a1420] hover:bg-[#590e18] text-white text-xs font-bold shadow-md transition flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span>Upload DSKP</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
    
    <!-- ============================================================== -->
    <!-- 4. MODAL POPUP: PENGESAHAN PADAM DOKUMEN DSKP                  -->
    <!-- ============================================================== -->
    <div x-show="deleteModalOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="deleteModalOpen = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-stone-200 p-6 sm:p-7 text-center space-y-5">

            <!-- Ikon Tong Sampah -->
            <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>

            <!-- Mesej Pengesahan -->
            <div class="space-y-1.5">
                <h3 class="text-lg font-extrabold text-stone-900">Padam Dokumen DSKP?</h3>
                <p class="text-xs text-stone-600 leading-relaxed">
                    Adakah anda pasti ingin memadam dokumen
                    <span class="font-bold text-stone-900" x-text="`&quot;${deleteTitle}&quot;`"></span>?
                    Tindakan ini tidak boleh dikembalikan selepas dipadam.
                </p>
            </div>

            <!-- Butang Batal & Padam -->
            <div class="flex items-center justify-center gap-3 pt-2">
                <button type="button"
                        @click="deleteModalOpen = false"
                        class="flex-1 py-2.5 px-4 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-xs font-bold transition cursor-pointer">
                    Batal
                </button>

                <form :action="deleteUrl" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/20 transition cursor-pointer">
                        Padam
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection