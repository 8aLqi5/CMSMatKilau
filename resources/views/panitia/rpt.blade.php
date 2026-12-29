@extends('layouts.panitia.index')

@section('title', 'Pengurusan RPT - SK Mat Kilau')
@section('breadcrumb', 'Pengurusan RPT')

@section('content')
@php
    $subjekPanitia = trim((string) ($panitiaSubjek ?? (Auth::user()->panitia_subjek ?? (Auth::user()->subjek ?? ''))));
    $statusSemasa = request('status', 'semua');
    $senaraiSubjek = ['Bahasa Melayu', 'Sains', 'Matematik', 'Bahasa Inggeris', 'Pendidikan Islam', 'Sejarah'];
    $defaultSubjek = $subjekPanitia !== ''
        ? $subjekPanitia
        : (collect($senaraiSubjek)->first(fn ($s) => stripos((string) (Auth::user()->name ?? ''), $s) !== false) ?? 'Bahasa Melayu');

    $mapStatusKey = function ($status) {
        if (in_array($status, ['Menunggu Semakan', 'Menunggu Pengesahan'])) {
            return 'menunggu';
        }
        if (in_array($status, ['Diluluskan', 'Lulus'])) {
            return 'diluluskan';
        }
        if ($status === 'Perlu Pembetulan') {
            return 'pembetulan';
        }
        return 'lain';
    };

    $sayaCounts = [
        'semua' => count($rptSaya),
        'menunggu' => 0,
        'diluluskan' => 0,
        'pembetulan' => 0,
    ];
    foreach ($rptSaya as $r) {
        $k = $mapStatusKey($r->status);
        if (isset($sayaCounts[$k])) {
            $sayaCounts[$k]++;
        }
    }
@endphp

<main class="flex-1 p-4 sm:p-8 space-y-5"
      x-data="{
          statusFilter: @js($statusSemasa),
          sayaCounts: @js($sayaCounts),
          rptModal: false,
          isEditing: false,
          modalTitle: 'Muat Naik RPT Baharu',
          panitiaSubjek: @js($subjekPanitia),
          formAction: '{{ route('panitia.rpt.store') }}',
          formData: {
              id: '',
              tajuk: '',
              matapelajaran: @js($defaultSubjek),
              tahun: '1',
              versi: 'Versi 2026/2027',
              tahun_akademik: '{{ date('Y') }}',
              status: 'Menunggu Semakan'
          },
          openCreate() {
              this.isEditing = false;
              this.modalTitle = 'Muat Naik RPT Baharu';
              this.formAction = '{{ route('panitia.rpt.store') }}';
              this.formData = {
                  id: '',
                  tajuk: '',
                  matapelajaran: this.panitiaSubjek || @js($defaultSubjek),
                  tahun: '1',
                  versi: 'Versi 2026/2027',
                  tahun_akademik: '{{ date('Y') }}',
                  status: 'Menunggu Semakan'
              };
              this.rptModal = true;
          },
          openEdit(item) {
              this.isEditing = true;
              this.modalTitle = 'Kemaskini Fail RPT (' + item.subjek + ')';
              this.formAction = '{{ url('panitia/rpt') }}/' + item.id;
              this.formData = {
                  id: item.id,
                  tajuk: item.tajuk,
                  matapelajaran: item.subjek,
                  tahun: String(item.tahun_tingkatan),
                  versi: item.versi,
                  tahun_akademik: item.tahun_akademik,
                  status: 'Menunggu Semakan'
              };
              this.rptModal = true;
          }
      }">

    <!-- 1. Notifikasi Kejayaan & Ralat -->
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

    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center justify-between shadow-xs">
            <span>{{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 font-bold ml-2">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            <p class="font-bold">Sila periksa ralat berikut:</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 2. Kad Utama: Header & Bar Penapis (Gaya eRPH) -->
    <div class="bg-white rounded-3xl border border-stone-200/90 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Pengurusan &amp; Arkib RPT</h1>
                    @if($subjekPanitia !== '')
                        <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-bold">
                            Panitia Anda: {{ $subjekPanitia }}
                        </span>
                    @endif
                </div>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">
                    Muat naik dan hantar Rancangan Pengajaran Tahunan kepada Penolong Kanan untuk semakan.
                </p>
            </div>

            <button @click="openCreate()"
                    type="button"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#7a1420] text-white text-xs font-bold hover:bg-[#5e0f18] shadow-md shadow-[#7a1420]/20 transition shrink-0 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Muat Naik RPT</span>
            </button>
        </div>

        @if($subjekPanitia === '')
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium flex items-center gap-2.5">
                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Subjek panitia anda belum ditetapkan oleh Staf ICT. Sila pilih mata pelajaran secara manual semasa memuat naik RPT.</span>
            </div>
        @endif

        <!-- Bar Penapis 4 Ruangan + Butang Tapis -->
        <form action="{{ route('panitia.rpt') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
            <div class="lg:col-span-3">
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">Cari Tajuk / Kod</label>
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cth: RPT {{ $subjekPanitia ?: $defaultSubjek }}..."
                       class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 text-stone-800 placeholder-stone-400 focus:outline-none focus:border-stone-400 transition bg-white">
            </div>

            <div class="lg:col-span-3">
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">Mata Pelajaran</label>
                <select name="matapelajaran" class="w-full text-xs rounded-xl border border-stone-200 px-3 py-2.5 text-stone-700 focus:outline-none focus:border-stone-400 transition bg-white">
                    <option value="">-- Semua Subjek --</option>
                    @foreach($senaraiSubjek as $sub)
                        <option value="{{ $sub }}" {{ request('matapelajaran') == $sub ? 'selected' : '' }}>
                            {{ $sub }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">Tahap / Tahun</label>
                <select name="tahun" class="w-full text-xs rounded-xl border border-stone-200 px-3 py-2.5 text-stone-700 focus:outline-none focus:border-stone-400 transition bg-white">
                    <option value="">-- Semua Tahun --</option>
                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" {{ request('tahun') == (string)$i ? 'selected' : '' }}>Tahun {{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block text-[10px] font-extrabold text-stone-600 uppercase tracking-wider mb-1.5">Edisi / Sesi</label>
                <select name="sesi" class="w-full text-xs rounded-xl border border-stone-200 px-3 py-2.5 text-stone-700 focus:outline-none focus:border-stone-400 transition bg-white">
                    <option value="">-- Semua Sesi --</option>
                    <option value="2026/2027" {{ request('sesi') == '2026/2027' ? 'selected' : '' }}>2026/2027</option>
                    <option value="2025/2026" {{ request('sesi') == '2025/2026' ? 'selected' : '' }}>2025/2026</option>
                </select>
            </div>

            <div class="lg:col-span-2 flex gap-1.5">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-[#7a1420] text-white text-xs font-bold hover:bg-[#5e0f18] transition flex items-center justify-center cursor-pointer">
                    Tapis
                </button>
                @if(request()->anyFilled(['cari', 'matapelajaran', 'tahun', 'sesi']))
                    <a href="{{ route('panitia.rpt') }}" class="py-2.5 px-3 rounded-xl border border-stone-200 text-stone-600 text-xs font-bold hover:bg-stone-50 transition flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 3. Bar Penapis Status Terapung (Gaya Pill eRPH) -->
    <div>
        <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-full bg-stone-50/90 border border-stone-200/90 shadow-2xs w-fit">
            <button type="button"
                    @click="statusFilter = 'semua'"
                    :class="statusFilter === 'semua' ? 'bg-white text-stone-900 font-bold shadow-xs border border-stone-200/80' : 'text-stone-600 hover:text-stone-900 font-medium border border-transparent'"
                    class="px-4 py-1.5 rounded-full text-xs transition cursor-pointer">
                Semua RPT
            </button>

            <button type="button"
                    @click="statusFilter = 'menunggu'"
                    :class="statusFilter === 'menunggu' ? 'bg-white text-stone-900 font-bold shadow-xs border border-stone-200/80' : 'text-stone-600 hover:text-stone-900 font-medium border border-transparent'"
                    class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs transition cursor-pointer">
                <span>Menunggu Semakan</span>
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
            </button>

            <button type="button"
                    @click="statusFilter = 'diluluskan'"
                    :class="statusFilter === 'diluluskan' ? 'bg-white text-stone-900 font-bold shadow-xs border border-stone-200/80' : 'text-stone-600 hover:text-stone-900 font-medium border border-transparent'"
                    class="px-4 py-1.5 rounded-full text-xs transition cursor-pointer">
                Diluluskan
            </button>

            <button type="button"
                    @click="statusFilter = 'pembetulan'"
                    :class="statusFilter === 'pembetulan' ? 'bg-white text-stone-900 font-bold shadow-xs border border-stone-200/80' : 'text-stone-600 hover:text-stone-900 font-medium border border-transparent'"
                    class="px-4 py-1.5 rounded-full text-xs transition cursor-pointer">
                Perlu Pembetulan
            </button>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- 4. JADUAL PENGURUSAN RPT (CRUD PENUH)                          -->
    <!-- ============================================================== -->
    <section>
        <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs whitespace-nowrap">
                    <thead>
                        <tr class="border-b border-stone-100 text-stone-500 uppercase tracking-wider text-[10px] font-extrabold bg-white">
                            <th class="py-4 px-6">Tahun / Aliran</th>
                            <th class="py-4 px-6">Dokumen RPT</th>
                            <th class="py-4 px-6">Mata Pelajaran</th>
                            <th class="py-4 px-6">Edisi / Sesi</th>
                            <th class="py-4 px-6 text-center">Status Semakan</th>
                            <th class="py-4 px-6">Tarikh Kemaskini</th>
                            <th class="py-4 px-6 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 font-medium text-stone-700">
                        @forelse($rptSaya as $item)
                            @php
                                $ext = strtoupper(pathinfo($item->fail_path, PATHINFO_EXTENSION));
                                $fileUrl = asset('storage/' . $item->fail_path);
                                $canEdit = in_array($item->status, ['Draft', 'Perlu Pembetulan']);
                                $statusKey = $mapStatusKey($item->status);
                            @endphp
                            <tr x-show="statusFilter === 'semua' || statusFilter === '{{ $statusKey }}'"
                                class="hover:bg-stone-50/60 transition">
                                <td class="py-4 px-6">
                                    <span class="inline-flex px-3.5 py-1 rounded-xl bg-stone-100/90 border border-stone-200 text-stone-900 font-bold text-xs">
                                        Tahun {{ $item->tahun_tingkatan }}
                                    </span>
                                </td>

                                <td class="py-4 px-6">
                                    <a href="{{ $fileUrl }}" target="_blank"
                                       class="group inline-flex items-center gap-3 hover:opacity-90 transition"
                                       title="Tekan untuk buka fail PDF: {{ $item->tajuk }}">
                                        <div class="w-9 h-9 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center shrink-0 group-hover:bg-[#7a1420] group-hover:border-[#7a1420] transition duration-200">
                                            <svg class="w-5 h-5 text-rose-500 group-hover:text-white transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-stone-900 text-xs group-hover:text-[#7a1420] group-hover:underline transition flex items-center gap-1.5">
                                                <span>{{ $item->tajuk }}</span>
                                                <svg class="w-3 h-3 text-stone-400 group-hover:text-[#7a1420] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                </svg>
                                            </p>
                                            <p class="text-[11px] text-stone-400 font-normal">{{ $ext }} Document • Tekan untuk lihat</p>
                                        </div>
                                    </a>
                                </td>

                                <td class="py-4 px-6 font-medium text-stone-800">{{ $item->subjek }}</td>

                                <td class="py-4 px-6">
                                    <span class="inline-flex px-3 py-1 rounded-full text-[11px] font-semibold text-teal-800 bg-teal-50 border border-teal-300">
                                        {{ $item->versi ?? 'Versi ' . $item->tahun_akademik }}
                                    </span>
                                </td>

                                <td class="py-4 px-6 text-center">
                                    @if(in_array($item->status, ['Diluluskan', 'Lulus']))
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Diluluskan
                                        </span>
                                    @elseif($item->status === 'Perlu Pembetulan')
                                        <div class="inline-flex flex-col items-center gap-1">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Perlu Pembetulan
                                            </span>
                                            @if($item->komen)
                                                <span class="text-[10px] text-rose-600 max-w-[170px] truncate" title="Ulasan PK: {{ $item->komen }}">
                                                    Nota: "{{ $item->komen }}"
                                                </span>
                                            @endif
                                        </div>
                                    @elseif(in_array($item->status, ['Menunggu Semakan', 'Menunggu Pengesahan']))
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Menunggu Semakan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-stone-100 text-stone-600 border border-stone-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>
                                            {{ $item->status }}
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-6 text-stone-500 text-xs">
                                    {{ $item->updated_at ? $item->updated_at->format('d M Y') : '-' }}
                                </td>

                                <td class="py-4 px-6 text-center">
                                    <div class="inline-flex items-center justify-center gap-2">
                                        @if($canEdit)
                                            <button type="button"
                                                    @click="openEdit({{ json_encode($item) }})"
                                                    class="p-1.5 rounded-full border border-stone-200 text-stone-500 hover:text-amber-600 hover:bg-amber-50 hover:border-amber-200 transition cursor-pointer"
                                                    title="Edit Dokumen">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>
                                        @else
                                            <button type="button"
                                                    disabled
                                                    class="p-1.5 rounded-full border border-stone-200 bg-stone-100 text-stone-300 cursor-not-allowed"
                                                    title="{{ in_array($item->status, ['Menunggu Semakan', 'Menunggu Pengesahan']) ? 'Dokumen sedang dalam semakan Penolong Kanan dan dikunci.' : 'Dokumen telah diluluskan dan dikunci.' }}">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                </svg>
                                            </button>
                                        @endif

                                        <form action="{{ route('panitia.rpt.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Adakah anda pasti ingin memadamkan dokumen RPT ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-full border border-stone-200 text-stone-500 hover:text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition cursor-pointer" title="Padam Dokumen">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-12 text-xs text-stone-400 font-normal">
                                    Tiada rekod RPT dijumpai. Sila klik butang <strong class="text-stone-600">"Muat Naik RPT"</strong> untuk mula.
                                </td>
                            </tr>
                        @endforelse

                        @if(count($rptSaya) > 0)
                            <tr x-show="statusFilter !== 'semua' && sayaCounts[statusFilter] === 0" x-cloak>
                                <td colspan="7" class="text-center py-12 text-xs text-stone-400 font-normal">
                                    Tiada rekod RPT yang sepadan dengan status pilihan anda.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            @if(method_exists($rptSaya, 'links'))
                <div class="p-4 border-t border-stone-100">
                    {{ $rptSaya->links() }}
                </div>
            @endif
        </div>
    </section>

    <!-- 5. Modal CRUD RPT -->
    <div x-show="rptModal"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div @click.away="rptModal = false"
             x-show="rptModal"
             x-transition
             class="bg-white rounded-3xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl border border-stone-100 my-8">

            <div class="flex items-center justify-between pb-4 border-b border-stone-100">
                <h3 class="font-extrabold text-base text-stone-900" x-text="modalTitle"></h3>
                <button type="button" @click="rptModal = false" class="text-stone-400 hover:text-stone-700 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-6">
                <div class="lg:col-span-7">
                    <form :action="formAction" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_method" :value="isEditing ? 'PUT' : 'POST'">
                        <input type="hidden" name="status" :value="formData.status">

                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Tajuk / Nama Dokumen <span class="text-red-500">*</span></label>
                            <input type="text" name="tajuk" x-model="formData.tajuk" required placeholder="cth: RPT {{ $defaultSubjek }} Tahun 4 Mat Kilau" class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1">Mata Pelajaran Panitia <span class="text-red-500">*</span></label>
                                @if($subjekPanitia !== '')
                                    <input type="hidden" name="matapelajaran" :value="formData.matapelajaran">
                                    <input type="text" :value="formData.matapelajaran" readonly class="w-full text-xs rounded-xl border border-stone-200 p-2.5 bg-stone-100 text-stone-600 font-bold cursor-not-allowed outline-none">
                                @else
                                    <select name="matapelajaran" x-model="formData.matapelajaran" required class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none bg-stone-50">
                                        @foreach($senaraiSubjek as $sub)
                                            <option value="{{ $sub }}">{{ $sub }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                                <select name="tahun" x-model="formData.tahun" required class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none bg-stone-50">
                                    <option value="1">Tahun 1</option>
                                    <option value="2">Tahun 2</option>
                                    <option value="3">Tahun 3</option>
                                    <option value="4">Tahun 4</option>
                                    <option value="5">Tahun 5</option>
                                    <option value="6">Tahun 6</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1">Versi / Edisi <span class="text-red-500">*</span></label>
                                <input type="text" name="versi" x-model="formData.versi" required placeholder="cth: Versi 2026/2027" class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1">Tahun Akademik <span class="text-red-500">*</span></label>
                                <input type="number" name="tahun_akademik" x-model="formData.tahun_akademik" required class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">
                                Muat Naik Fail RPT
                                <span class="text-red-500" x-show="!isEditing">*</span>
                                <span class="text-stone-400 font-normal text-[11px]" x-show="isEditing">(Biarkan kosong jika tidak mahu tukar fail sedia ada)</span>
                            </label>
                            <input type="file" name="fail_rpt" :required="!isEditing" class="w-full text-xs rounded-xl border border-stone-200 p-2 text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-[#7a1420] hover:file:bg-rose-100">
                        </div>

                        <div class="p-3 rounded-xl border border-amber-200 bg-amber-50/70 text-amber-800 text-xs">
                            Dokumen yang dimuat naik akan dihantar terus kepada Penolong Kanan untuk semakan dan pengesahan.
                        </div>

                        <div class="pt-5 flex items-center justify-end gap-2 border-t border-stone-100">
                            <button type="button" @click="rptModal = false" class="px-4 py-2 rounded-xl border border-stone-200 text-stone-600 text-xs font-bold hover:bg-stone-50 cursor-pointer">Batal</button>
                            <button type="submit" class="px-5 py-2 rounded-xl bg-[#7a1420] text-white text-xs font-bold hover:bg-[#590e18] shadow-md transition cursor-pointer">
                                <span x-text="isEditing ? 'Simpan Perubahan' : 'Muat Naik & Hantar Semakan'"></span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Panduan -->
                <div class="lg:col-span-5 bg-white rounded-2xl border border-stone-100 p-4 sm:p-5 shadow-sm space-y-4">
                    <div class="flex items-center gap-2 text-blue-600 font-bold text-base">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Aliran Kerja Pengesahan RPT</span>
                    </div>
                    <div class="text-xs text-stone-600 space-y-3">
                        <p><strong>1. Subjek Panitia:</strong> Dokumen yang dimuat naik akan disimpan di bawah mata pelajaran panitia anda (<strong>{{ $subjekPanitia ?: $defaultSubjek }}</strong>).</p>
                        <p><strong>2. Semakan PK:</strong> Selepas dimuat naik, dokumen berstatus <em>Menunggu Semakan</em> untuk disahkan oleh Penolong Kanan.</p>
                        <p><strong>3. Pembetulan:</strong> Jika terdapat ulasan daripada Penolong Kanan (<em>Perlu Pembetulan</em>), anda boleh kemaskini fail semula melalui butang edit.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection