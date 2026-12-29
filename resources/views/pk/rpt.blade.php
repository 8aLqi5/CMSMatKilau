@extends('layouts.pk.index')

@section('title', 'Semakan RPT - SK Mat Kilau')
@section('breadcrumb', 'Semakan RPT')

@section('content')
<div x-data="{ 
    reviewModal: false, 
    formAction: '',
    selectedRpt: { id: null, kp: '', subjek: '', tahun: '', versi: '', fail: '', failUrl: '#', komen: '', status: '' },
    isPublished() {
        return ['Published', 'Diterbitkan'].includes(this.selectedRpt.status);
    },
    openReview(rpt) {
        this.selectedRpt = rpt;
        this.formAction = ['Published', 'Diterbitkan'].includes(rpt.status)
            ? '#'
            : '{{ route('rpt.status.update', ':id') }}'.replace(':id', rpt.id);
        this.reviewModal = true;
    }
}">
    <main class="flex-1 p-4 sm:p-8 space-y-6">
        
        <!-- Notifikasi Mesej Kejayaan (Auto-Hilang 2 Saat) -->
        @if(session('success'))
            <div x-data="{ show: true }" 
                 x-init="setTimeout(() => show = false, 2000)" 
                 x-show="show" 
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-emerald-500 hover:text-emerald-800 font-bold ml-2">&times;</button>
            </div>
        @endif

        <!-- Notifikasi Ralat (Jika Cuba Ubah Dokumen Diterbitkan) -->
        @if(session('error'))
            <div x-data="{ show: true }" 
                 x-init="setTimeout(() => show = false, 3000)" 
                 x-show="show"
                 class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center justify-between shadow-xs">
                <span>{{ session('error') }}</span>
                <button type="button" @click="show = false" class="text-rose-500 hover:text-rose-800 font-bold ml-2">&times;</button>
            </div>
        @endif

        <!-- 1. Kad Utama (Header & Penapis Semakan RPT) -->
        <div class="bg-white rounded-3xl border border-stone-200/90 p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Semakan & Pengesahan Dokumen RPT</h1>
                    <p class="text-xs sm:text-sm text-stone-500 mt-1">Sahkan sukatan tahunan kurikulum panitia atau kembalikan kepada Ketua Panitia untuk pembetulan.</p>
                </div>

                <!-- Petunjuk Status Ringkas (Kiraan Tanpa Draf) -->
                <div class="flex items-center gap-2">
                    @php
                        $menungguCount = $rpt->whereIn('status', ['Menunggu Pengesahan', 'Menunggu Semakan'])->count();
                    @endphp
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        {{ $menungguCount }} Menunggu Semakan
                    </span>
                </div>
            </div>

            <!-- Bar Carian & Penapis (Filter) -->
            <form action="{{ request()->url() }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <!-- Cari KP / Tajuk -->
                <div class="lg:col-span-3">
                    <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">Cari KP / Kod RPT</label>
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cth: Cikgu Faiz / Sains..." 
                           class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 text-stone-800 placeholder-stone-400 focus:outline-none focus:border-stone-400 transition bg-white">
                </div>

                <!-- Tahap / Tahun -->
                <div class="lg:col-span-2">
                    <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">Tahap / Tahun</label>
                    <select name="tahun" class="w-full text-xs rounded-xl border border-stone-200 px-3 py-2.5 text-stone-700 focus:outline-none focus:border-stone-400 transition bg-white">
                        <option value="">-- Semua Tahun --</option>
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" {{ request('tahun') == (string)$i ? 'selected' : '' }}>Tahun {{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <!-- Mata Pelajaran -->
                <div class="lg:col-span-3">
                    <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">Mata Pelajaran</label>
                    <select name="matapelajaran" class="w-full text-xs rounded-xl border border-stone-200 px-3 py-2.5 text-stone-700 focus:outline-none focus:border-stone-400 transition bg-white">
                        <option value="">-- Semua Subjek --</option>
                        <option value="Sains" {{ request('matapelajaran') == 'Sains' ? 'selected' : '' }}>Sains</option>
                        <option value="Matematik" {{ request('matapelajaran') == 'Matematik' ? 'selected' : '' }}>Matematik</option>
                        <option value="Bahasa Melayu" {{ request('matapelajaran') == 'Bahasa Melayu' ? 'selected' : '' }}>Bahasa Melayu</option>
                        <option value="Bahasa Inggeris" {{ request('matapelajaran') == 'Bahasa Inggeris' ? 'selected' : '' }}>Bahasa Inggeris</option>
                    </select>
                </div>

                <!-- Status Semakan (Hanya Status Rasmi, Tiada Draf) -->
                <div class="lg:col-span-2">
                    <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">Status Semakan</label>
                    <select name="status" class="w-full text-xs rounded-xl border border-stone-200 px-3 py-2.5 text-stone-700 focus:outline-none focus:border-stone-400 transition bg-white">
                        <option value="">-- Semua Status --</option>
                        <option value="Menunggu Semakan" {{ request('status') == 'Menunggu Semakan' ? 'selected' : '' }}>Menunggu Semakan</option>
                        <option value="Diluluskan" {{ request('status') == 'Diluluskan' ? 'selected' : '' }}>Diluluskan</option>
                        <option value="Perlu Pembetulan" {{ request('status') == 'Perlu Pembetulan' ? 'selected' : '' }}>Perlu Pembetulan</option>
                    </select>
                </div>

                <!-- Butang Tapis & Reset -->
                <div class="lg:col-span-2 flex gap-1.5">
                    <button type="submit" class="flex-1 py-2.5 px-3 rounded-xl bg-[#7a1420] text-white text-xs font-bold hover:bg-[#5e0f18] transition flex items-center justify-center">
                        Tapis
                    </button>
                    @if(request()->anyFilled(['cari', 'tahun', 'matapelajaran', 'status']))
                        <a href="{{ request()->url() }}" class="py-2.5 px-3 rounded-xl border border-stone-200 text-stone-600 text-xs font-bold hover:bg-stone-50 transition flex items-center justify-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- 2. Sub-Header Senarai Dokumen -->
        <div class="flex items-center justify-between px-2 pt-2">
            <h2 class="text-xs sm:text-sm font-semibold text-stone-600">
                Senarai Dokumen Menunggu & Selesai Pengesahan ({{ $rpt->total() ?? count($rpt) }})
            </h2>
        </div>

        <!-- 3. Jadual Semakan RPT (Bebas dari status Draf) -->
        <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs whitespace-nowrap">
                    <thead>
                        <tr class="border-b border-stone-200 text-stone-500 uppercase tracking-wider text-[10px] font-extrabold bg-stone-50/50">
                            <th class="py-4 px-6">Tahun / Aliran</th>
                            <th class="py-4 px-6">Dokumen RPT & Penyerah</th>
                            <th class="py-4 px-6">Mata Pelajaran</th>
                            <th class="py-4 px-6">Edisi / Versi</th>
                            <th class="py-4 px-6">Status Semakan</th>
                            <th class="py-4 px-6 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 font-medium text-stone-700">

                        @forelse($rpt as $item)
                            {{-- Sekatan tambahan di view sekiranya ada draf terlepas --}}
                            @if($item->status === 'Draft') @continue @endif

                            @php
                                $fileUrl = asset('storage/' . $item->fail_path);
                                $ext = strtoupper(pathinfo($item->fail_path, PATHINFO_EXTENSION));
                                $penyerahName = $item->user->name ?? 'Ketua Panitia';

                                $isPublished = in_array($item->status, ['Published', 'Diterbitkan']);
                                $isApproved  = in_array($item->status, ['Diluluskan', 'Lulus']);

                                $rptPayload = [
                                    'id'      => $item->id,
                                    'kp'      => $penyerahName,
                                    'subjek'  => $item->subjek,
                                    'tahun'   => 'Tahun ' . $item->tahun_tingkatan,
                                    'versi'   => $item->versi ?? ('Versi ' . $item->tahun_akademik),
                                    'fail'    => $item->tajuk,
                                    'failUrl' => $fileUrl,
                                    'komen'   => $item->komen ?? '',
                                    'status'  => $item->status,
                                ];
                            @endphp

                            <tr class="hover:bg-stone-50/60 transition">
                                <!-- Tahun / Aliran -->
                                <td class="py-4 px-6">
                                    <span class="inline-flex px-3.5 py-1 rounded-xl bg-stone-100/90 border border-stone-200 text-stone-900 font-bold text-xs">
                                        Tahun {{ $item->tahun_tingkatan }}
                                    </span>
                                </td>

                                <!-- Dokumen RPT & Penyerah (Boleh Ditekan Terus) -->
                                <td class="py-4 px-6">
                                    <a href="{{ $fileUrl }}" target="_blank" 
                                       class="group inline-flex items-center gap-3 hover:opacity-90 transition"
                                       title="Tekan untuk buka fail PDF">
                                        <div class="w-9 h-9 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center shrink-0 group-hover:bg-[#7a1420] group-hover:border-[#7a1420] transition duration-200">
                                            <svg class="w-5 h-5 text-rose-500 group-hover:text-white transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-stone-900 text-xs group-hover:text-[#7a1420] group-hover:underline transition flex items-center gap-1.5">
                                                <span>{{ $item->tajuk }}</span>
                                                <svg class="w-3 h-3 text-stone-400 group-hover:text-[#7a1420] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            </p>
                                            <p class="text-[11px] text-stone-400 font-normal">Dihantar oleh: <span class="text-stone-700 font-semibold">{{ $penyerahName }}</span></p>
                                        </div>
                                    </a>
                                </td>

                                <!-- Mata Pelajaran -->
                                <td class="py-4 px-6 font-medium text-stone-800">
                                    {{ $item->subjek }}
                                </td>

                                <!-- Edisi / Versi -->
                                <td class="py-4 px-6">
                                    <span class="inline-flex px-3 py-1 rounded-full text-[11px] font-semibold text-teal-800 bg-teal-50 border border-teal-300">
                                        {{ $item->versi ?? 'Versi ' . $item->tahun_akademik }}
                                    </span>
                                </td>

                                <!-- Status Semakan -->
                                <td class="py-4 px-6">
                                    @if($isPublished)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Diterbitkan
                                        </span>
                                    @elseif($isApproved)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Diluluskan
                                        </span>
                                    @elseif($item->status === 'Perlu Pembetulan')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Perlu Pembetulan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Menunggu Semakan
                                        </span>
                                    @endif
                                </td>

                                <!-- Tindakan -->
                                <td class="py-4 px-6 text-center">
                                    <div class="inline-flex items-center gap-2">
                                        @if($isPublished)
                                            <!-- Status Diterbitkan: Hanya boleh lihat rekod (dikunci) -->
                                            <button type="button" 
                                                    @click="openReview({{ json_encode($rptPayload) }})" 
                                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-stone-200 bg-stone-100 text-stone-500 hover:bg-stone-200/70 text-xs font-bold transition"
                                                    title="Dokumen telah diterbitkan. Status & ulasan dikunci.">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                </svg>
                                                <span>Dikunci (Lihat)</span>
                                            </button>
                                        @else
                                            <!-- Butang Semak / Ubah Status & Ulasan -->
                                            <button type="button" 
                                                    @click="openReview({{ json_encode($rptPayload) }})" 
                                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full {{ $isApproved ? 'border border-stone-200 bg-white hover:bg-stone-50 text-stone-700' : 'bg-[#7a1420] text-white hover:bg-[#5e0f18] shadow-xs' }} text-xs font-bold transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <span>{{ $isApproved ? 'Status & Ulasan' : 'Semak RPT' }}</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-stone-400">
                                    Tiada rekod dokumen RPT yang dihantar untuk semakan buat masa ini.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if(method_exists($rpt, 'links'))
                <div class="p-4 border-t border-stone-100">
                    {{ $rpt->links() }}
                </div>
            @endif
        </div>
    </main>

    <!-- Modal Pengesahan & Kelulusan RPT (PK) -->
    <div x-show="reviewModal" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        
        <div @click.away="reviewModal = false" 
             class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-stone-100 overflow-hidden text-left flex flex-col my-8">
            
            <!-- Modal Header -->
            <div class="px-6 py-5 bg-[#7a1420] text-white flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold tracking-tight" x-text="isPublished() ? 'Maklumat Dokumen RPT (Diterbitkan)' : 'Semakan Dokumen RPT Panitia'"></h3>
                    <p class="text-[11px] text-rose-100/90 mt-0.5">Penyerah: <span x-text="selectedRpt.kp"></span></p>
                </div>
                <button type="button" @click="reviewModal = false" class="text-rose-200 hover:text-white text-lg p-1 transition leading-none">
                    ✕
                </button>
            </div>

            <!-- Form Tindakan PK -->
            <form :action="formAction" method="POST" @submit="if (isPublished()) { $event.preventDefault(); return false; }" class="p-6 space-y-5 text-xs">
                @csrf
                @method('PATCH')

                <!-- Notis Dikunci jika Status Diterbitkan -->
                <div x-show="isPublished()" class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <span class="font-semibold">Dokumen ini telah <strong>Diterbitkan</strong>. Status dan ulasan tidak lagi boleh diubah.</span>
                </div>

                <!-- Ringkasan Info Dokumen RPT -->
                <div class="bg-stone-50 rounded-2xl p-4 border border-stone-200/80 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <span class="block text-[10px] font-bold text-stone-400 uppercase">Mata Pelajaran:</span>
                            <p class="font-bold text-stone-800 text-xs" x-text="selectedRpt.subjek"></p>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-stone-400 uppercase">Tahun / Aliran:</span>
                            <p class="font-bold text-stone-800 text-xs" x-text="selectedRpt.tahun"></p>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-stone-200">
                        <span class="block text-[10px] font-bold text-stone-400 uppercase mb-1.5">Fail RPT Dimuat Naik:</span>
                        <div class="flex items-center justify-between bg-white px-3.5 py-2.5 rounded-xl border border-stone-200">
                            <div class="flex items-center gap-2 overflow-hidden mr-2">
                                <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span class="font-bold text-stone-800 truncate" x-text="selectedRpt.fail"></span>
                            </div>
                            <a :href="selectedRpt.failUrl" target="_blank" class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:text-blue-800 font-bold shrink-0">
                                <span>Buka Fail</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Input Catatan / Ulasan PK -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5">
                        Catatan / Ulasan Penolong Kanan:
                    </label>
                    <textarea name="komen" rows="3" 
                              x-model="selectedRpt.komen"
                              :readonly="isPublished()"
                              :disabled="isPublished()"
                              :class="isPublished() ? 'bg-stone-100 text-stone-500 cursor-not-allowed' : 'bg-stone-50 focus:bg-white focus:border-[#7a1420]'"
                              :placeholder="isPublished() ? 'Tiada ulasan direkodkan.' : 'Masukkan ulasan semakan atau panduan pembetulan jika dikembalikan...'" 
                              class="w-full text-xs rounded-xl border border-stone-200 p-3 outline-none transition"></textarea>
                    <p x-show="!isPublished()" class="text-[10px] text-stone-400 mt-1">Ulasan ini akan disimpan ke pangkalan data dan boleh dilihat oleh Ketua Panitia.</p>
                </div>

                <!-- Butang Tindakan Kelulusan -->
                <div class="flex items-center justify-between pt-4 border-t border-stone-100">
                    <button type="button" @click="reviewModal = false" class="px-4 py-2 rounded-xl border border-stone-200 text-stone-600 font-bold hover:bg-stone-50 transition">
                        <span x-text="isPublished() ? 'Tutup' : 'Batal'"></span>
                    </button>

                    <!-- Hanya dipaparkan jika status BUKAN Diterbitkan -->
                    <template x-if="!isPublished()">
                        <div class="flex items-center gap-2">
                            <!-- Kembalikan untuk Pembetulan -->
                            <button type="submit" name="status" value="Perlu Pembetulan" 
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-600 hover:text-white font-bold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span>Perlu Pembetulan</span>
                            </button>

                            <!-- Sahkan & Diluluskan -->
                            <button type="submit" name="status" value="Diluluskan" 
                                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition shadow-md shadow-emerald-600/20">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Luluskan Dokumen</span>
                            </button>
                        </div>
                    </template>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection