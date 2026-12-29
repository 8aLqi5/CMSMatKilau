@extends('layouts.panitia.index')

@section('title', 'Direktori & Pemantauan Guru Panitia - SK Mat Kilau')
@section('breadcrumb', 'Pemantauan Guru Panitia')

@section('content')
@php
    $subjekPanitia = trim((string) $subjekPanitia);

    $normalizeErphStatus = function ($status) {
        if (!$status) {
            return 'belum';
        }
        if (in_array($status, ['Disahkan', 'Diluluskan', 'Lulus'])) {
            return 'disahkan';
        }
        if (in_array($status, ['Menunggu Semakan', 'Menunggu Pengesahan'])) {
            return 'menunggu';
        }
        if ($status === 'Perlu Pembetulan') {
            return 'pembetulan';
        }
        if (in_array($status, ['Draft', 'Draf'])) {
            return 'draf';
        }
        return 'menunggu';
    };

    $getInisial = function ($nama) {
        $perkataan = preg_split('/\s+/', trim((string) $nama));
        $perkataan = array_values(array_filter($perkataan, fn ($w) => !in_array(strtolower($w), ['cikgu', 'ustaz', 'ustazah', 'bin', 'binti'])));
        if (count($perkataan) >= 2) {
            return strtoupper(substr($perkataan[0], 0, 1) . substr($perkataan[1], 0, 1));
        }
        return strtoupper(substr(trim((string) $nama), 0, 2) ?: 'GR');
    };
@endphp

<main class="flex-1 p-4 sm:p-6 space-y-6 w-full"
      x-data="{
          carian: '',
          pilihStatus: '',
          resetFilter() {
              this.carian = '';
              this.pilihStatus = '';
          },
          padan(item) {
              const q = this.carian.toLowerCase().trim();
              const teksPadan = !q ||
                  item.nama.toLowerCase().includes(q) ||
                  item.subjek.toLowerCase().includes(q) ||
                  item.emel.toLowerCase().includes(q) ||
                  item.gred.toLowerCase().includes(q);

              const statusPadan = !this.pilihStatus || item.status === this.pilihStatus;

              return teksPadan && statusPadan;
          }
      }">

    <!-- 1. HEADER & INFO PANITIA -->
    <div class="bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">
                    Guru Panitia {{ $subjekPanitia }}
                </h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-[#7a1420] border border-rose-200">
                    Sesi {{ date('Y') }}
                </span>
            </div>
            <p class="text-xs text-stone-500 mt-1">
                Pantau senarai guru di bawah Panitia {{ $subjekPanitia }} serta status penghantaran eRPH masing-masing.
            </p>
        </div>

        <!-- Statistik Ringkas -->
        <div class="flex items-center gap-2 shrink-0">
            <div class="px-3.5 py-1.5 bg-stone-50 border border-stone-200 rounded-2xl flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#7a1420]"></span>
                <span class="text-xs font-bold text-stone-800">{{ $senaraiGuru->count() }} Tenaga Pengajar</span>
            </div>
        </div>
    </div>

    <!-- 2. KOTAK CARIAN & PENAPIS -->
    <div class="bg-white p-4 sm:p-5 rounded-3xl border border-stone-200/80 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">

            <!-- Carian Nama Guru / Emel / Gred -->
            <div class="lg:col-span-7">
                <label class="block text-[10px] font-bold text-stone-500 uppercase tracking-wider mb-1">Cari Guru / Emel / Gred DG</label>
                <div class="relative">
                    <input type="text"
                           x-model="carian"
                           placeholder="Cth: Cikgu Faiz, faiz@skmatkilau.edu.my, DG9..."
                           class="w-full pl-8 pr-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white transition">
                    <svg class="w-3.5 h-3.5 text-stone-400 absolute left-2.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Tapis Status eRPH -->
            <div class="lg:col-span-5 flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-[10px] font-bold text-stone-500 uppercase tracking-wider mb-1">Status eRPH</label>
                    <select x-model="pilihStatus" class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white transition cursor-pointer">
                        <option value="">-- Semua Status --</option>
                        <option value="disahkan">Disahkan</option>
                        <option value="menunggu">Menunggu Semakan</option>
                        <option value="pembetulan">Perlu Pembetulan</option>
                        <option value="draf">Draf</option>
                        <option value="belum">Belum Hantar</option>
                    </select>
                </div>

                <button type="button"
                        @click="resetFilter()"
                        title="Kosongkan Tapisan"
                        class="p-2 border border-stone-200 bg-stone-50 hover:bg-stone-100 rounded-xl text-stone-500 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </button>
            </div>

        </div>
    </div>

    <!-- 3. SENARAI KAD GURU PANITIA (DATA SEBENAR) -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse($senaraiGuru as $guru)
            @php
                $rawStatus = $erphStatusByUser[$guru->id] ?? null;
                $statusKey = $normalizeErphStatus($rawStatus);

                $subjekGuru = $guru->assignments
                    ->pluck('subjek')
                    ->filter()
                    ->unique()
                    ->values();

                $subjekGuruText = $subjekGuru->implode(', ');
                $inisial = $getInisial($guru->name);
            @endphp

            <div x-show="padan(@js([
                    'nama' => $guru->name ?? '',
                    'subjek' => $subjekGuruText,
                    'emel' => $guru->email ?? '',
                    'gred' => $guru->gred_dg ?? '',
                    'status' => $statusKey,
                 ]))"
                 class="bg-white rounded-3xl border border-stone-200/90 p-4 sm:p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <!-- Info Guru & Status eRPH -->
                    <div class="flex items-start justify-between gap-2 pb-3 border-b border-stone-100">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#4a0d13] to-[#7a1420] text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
                                {{ $inisial }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-xs text-stone-900 truncate">{{ $guru->name }}</h3>
                                <p class="text-[10px] text-stone-400 truncate">
                                    {{ $guru->gred_dg ?: 'DG Belum Ditetapkan' }} &bull; ID #{{ $guru->id }}
                                </p>
                            </div>
                        </div>

                        @if($statusKey === 'disahkan')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Disahkan
                            </span>
                        @elseif($statusKey === 'menunggu')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Menunggu Semakan
                            </span>
                        @elseif($statusKey === 'pembetulan')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-200 shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Perlu Pembetulan
                            </span>
                        @elseif($statusKey === 'draf')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold bg-stone-100 text-stone-600 border border-stone-200 shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span> Draf
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold bg-stone-100 text-stone-500 border border-stone-200 shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span> Belum Hantar
                            </span>
                        @endif
                    </div>

                    <!-- Mata Pelajaran Yang Diajar -->
                    <div class="mt-3">
                        <span class="text-[9px] font-bold uppercase tracking-wider text-stone-400 block mb-1.5">Subjek Diajar:</span>
                        <div class="flex flex-wrap gap-1">
                            @forelse($subjekGuru as $sub)
                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-semibold border {{ strcasecmp($sub, $subjekPanitia) === 0 ? 'bg-rose-50 text-[#7a1420] border-rose-200' : 'bg-stone-100 text-stone-700 border-stone-200' }}">
                                    {{ $sub }}
                                </span>
                            @empty
                                <span class="text-[10px] text-stone-400">Tiada subjek ditetapkan</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- Ringkasan Status eRPH Terkini -->
                    <div class="mt-3.5 p-2.5 rounded-2xl bg-stone-50 border border-stone-100 flex items-center justify-between">
                        <span class="text-[10px] font-bold text-stone-500">Status eRPH Terkini</span>
                        <span class="text-[11px] font-bold {{ $statusKey === 'disahkan' ? 'text-emerald-700' : ($statusKey === 'pembetulan' ? 'text-rose-700' : ($statusKey === 'menunggu' ? 'text-amber-700' : 'text-stone-600')) }}">
                            {{ $rawStatus ?: 'Belum Hantar' }}
                        </span>
                    </div>
                </div>

                <!-- Tindakan Kad -->
                <div class="pt-3 mt-3 border-t border-stone-100 flex items-center justify-between gap-2">
                    <span class="text-[10px] text-stone-400 truncate max-w-[140px]" title="{{ $guru->email }}">
                        {{ $guru->email }}
                    </span>
                    <div class="flex items-center gap-1.5 shrink-0">
                        @if($statusKey === 'belum')
                            <button type="button"
                                    onclick="alert(@js('Peringatan eRPH telah dihantar kepada ' . $guru->name . '!'))"
                                    class="px-2.5 py-1 rounded-xl border border-amber-300 bg-amber-50 text-amber-800 text-[11px] font-bold hover:bg-amber-100 transition cursor-pointer">
                                Ingatkan
                            </button>
                        @else
                            <a href="{{ route('panitia.erph') }}?cari={{ urlencode($guru->name) }}"
                               class="px-2.5 py-1 rounded-xl border border-stone-200 hover:border-[#7a1420] text-stone-700 text-[11px] font-bold transition">
                                eRPH
                            </a>
                        @endif

                        <a href="{{ route('panitia.pbd') }}?nama={{ urlencode($guru->name) }}"
                           class="px-2.5 py-1 rounded-xl bg-[#7a1420] text-white text-[11px] font-bold hover:bg-[#590e18] transition shadow-sm">
                            PBD
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-3xl border border-stone-200/80 p-10 text-center shadow-sm">
                <p class="text-xs sm:text-sm font-bold text-stone-700">Tiada guru didaftarkan di bawah Panitia {{ $subjekPanitia }} buat masa ini.</p>
                <p class="text-[11px] text-stone-400 mt-1">Sila pastikan Staf ICT telah mengagihkan mata pelajaran {{ $subjekPanitia }} kepada guru berkaitan.</p>
            </div>
        @endforelse
    </div>

</main>
@endsection