@extends('layouts.guru.indexguru')

@section('title', 'Analisis Prestasi PBD - SK Mat Kilau')
@section('breadcrumb', 'Laporan Analisis PBD')

@section('styles')
<style>
    @media print {
        body { background: white !important; color: black !important; }
        #sidebar, header, .no-print { display: none !important; }
        .lg\:pl-72 { padding-left: 0 !important; }
        .shadow-sm, .shadow-md, .shadow-xl { box-shadow: none !important; }
    }
</style>
@endsection

@php
    $rekodPbd = collect($pbd ?? []);
    $jumlahRekod = $rekodPbd->count();
    $jumlahMurid = $rekodPbd->pluck('student_id')->filter()->unique()->count();
    $tpCounts = collect(range(1, 6))->mapWithKeys(fn ($tp) => [
        $tp => $rekodPbd->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan === $tp)->count(),
    ]);
    $jumlahMenguasai = $rekodPbd->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan >= 3)->count();
    $jumlahIntervensi = $rekodPbd->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan <= 2)->count();
    $purataTp = $jumlahRekod ? round((float) $rekodPbd->avg('tahap_penguasaan'), 2) : null;
    $peratusMenguasai = $jumlahRekod ? round(($jumlahMenguasai / $jumlahRekod) * 100, 1) : null;
    $rekodIntervensi = $rekodPbd->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan <= 2);
@endphp

@section('content')
<main class="flex-1 p-4 sm:p-8 space-y-6" x-data="{ importModal: false }"
      @if ($errors->has('fail')) x-init="importModal = true" @endif>
    @if (session('success'))
        <div role="status" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div role="alert" class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="hidden print-only text-center border-b-2 border-stone-800 pb-4 mb-6">
        <h1 class="text-xl font-bold uppercase tracking-wider">SEKOLAH KEBANGSAAN MAT KILAU</h1>
        <h2 class="text-sm font-semibold uppercase text-stone-700">LAPORAN PRESTASI PENTAKSIRAN BILIK DARJAH (PBD)</h2>
        <p class="text-xs text-stone-500 mt-1">
            Kelas: {{ request('kelas', 'Semua kelas') }} &bull; Subjek: {{ request('subjek', 'Semua subjek') }} &bull; Tarikh: {{ now()->format('d/m/Y') }}
        </p>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Analisis Tahap Penguasaan Murid</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">Ringkasan daripada rekod PBD sebenar yang sepadan dengan penapis.</p>
        </div>
        <div class="flex gap-2.5">
            <button type="button" @click="importModal = true" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                Import Rekod
            </button>
            <button type="button" onclick="window.print()" class="px-5 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                Jana PDF / Cetak
            </button>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm no-print">
        <form action="{{ route('pbd.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label for="pbd-kelas" class="block text-xs font-bold uppercase tracking-wider text-stone-500 mb-1.5">Kelas</label>
                <select id="pbd-kelas" name="kelas" class="w-full px-4 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs sm:text-sm font-bold text-stone-800">
                    <option value="">Semua kelas</option>
                    @foreach ($classes ?? [] as $kelas)
                        <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="pbd-subjek" class="block text-xs font-bold uppercase tracking-wider text-stone-500 mb-1.5">Mata Pelajaran</label>
                <select id="pbd-subjek" name="subjek" class="w-full px-4 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs sm:text-sm font-bold text-stone-800">
                    <option value="">Semua mata pelajaran</option>
                    @foreach ($subjects ?? [] as $subjek)
                        <option value="{{ $subjek }}" @selected(request('subjek') === $subjek)>{{ $subjek }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs sm:text-sm font-bold transition cursor-pointer">Tapis Rekod</button>
                <a href="{{ route('pbd.index') }}" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs sm:text-sm font-bold transition flex items-center justify-center">Set Semula</a>
            </div>
        </form>
    </div>

    @if (strtolower(trim(auth()->user()->role)) === 'guru')
        <div x-cloak x-show="importModal" x-transition @keydown.escape.window="importModal = false"
             class="fixed inset-0 z-[60] bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6"
             style="display: none;" role="dialog" aria-modal="true" aria-labelledby="import-pbd-title">
            <div @click.away="importModal = false" class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl border border-stone-200 overflow-hidden max-h-[92vh] overflow-y-auto">
                <div class="p-6 sm:p-7 bg-gradient-to-r from-[#4a0d13] to-[#7a1420] text-white flex items-center justify-between gap-4">
                    <div>
                        <h2 id="import-pbd-title" class="font-extrabold text-lg sm:text-xl tracking-tight">Import Data Murid dan Pentaksiran</h2>
                        <p class="text-xs sm:text-sm text-rose-200 mt-1">Muat naik fail .xlsx atau .csv untuk menyimpan data secara pukal.</p>
                    </div>
                    <button type="button" @click="importModal = false" aria-label="Tutup" class="p-2 text-lg text-white/80 hover:text-white hover:bg-white/10 rounded-xl transition cursor-pointer">✕</button>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 bg-rose-50 border border-rose-100 rounded-2xl">
                        <div>
                            <p class="text-sm sm:text-base font-bold text-stone-900">Muat turun templat import</p>
                            <p class="text-xs sm:text-sm text-stone-600 mt-1">Fail CSV boleh dibuka dan diisi menggunakan Microsoft Excel.</p>
                        </div>
                        <a href="{{ route('pbd.import-template') }}" class="shrink-0 px-5 py-2.5 bg-white border border-rose-200 text-[#7a1420] hover:bg-rose-100 rounded-xl text-xs sm:text-sm font-bold text-center shadow-xs transition">
                            Muat Turun Templat
                        </a>
                    </div>

                    <div class="text-xs sm:text-sm text-stone-600 space-y-2.5">
                        <p class="font-bold text-stone-800">Lajur templat:</p>
                        <div class="p-3.5 rounded-xl bg-stone-50 border border-stone-200/80 text-stone-800 font-mono text-xs sm:text-sm leading-relaxed break-words">
                            nama, mykid, kelas, jantina, subjek, sesi_pbd, tahap_penguasaan, ulasan, sesi_uasa, markah_uasa, gred_uasa
                        </div>
                        <p class="leading-relaxed">
                            Isi sekurang-kurangnya satu daripada <strong>tahap_penguasaan</strong> atau <strong>markah_uasa</strong>. TP mesti 1–6, markah UASA 0–100 dan gred diperlukan jika markah diisi.
                        </p>
                    </div>

                    <form action="{{ route('pbd.import') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <div>
                            <label for="fail-pbd" class="block text-xs sm:text-sm font-bold text-stone-700 uppercase tracking-wider mb-2">Fail Excel atau CSV</label>
                            <div class="p-3.5 rounded-2xl border border-stone-200 bg-stone-50/70">
                                <input id="fail-pbd" name="fail" type="file" accept=".xlsx,.csv" required class="block w-full text-sm text-stone-700 file:mr-4 file:rounded-xl file:border-0 file:bg-white file:border file:border-stone-200 file:px-5 file:py-2.5 file:text-xs sm:file:text-sm file:font-bold file:text-stone-700 hover:file:bg-stone-100 cursor-pointer">
                            </div>
                        </div>

                        <div class="pt-5 border-t border-stone-200 flex items-center justify-end gap-3">
                            <button type="button" @click="importModal = false" class="px-5 py-2.5 border border-stone-300 text-stone-600 hover:bg-stone-50 rounded-xl text-xs sm:text-sm font-bold transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" class="px-6 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs sm:text-sm font-bold shadow-md transition cursor-pointer">
                                Muat Naik dan Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 sm:p-6 bg-white rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Rekod Dinilai</span>
            <div class="text-2xl sm:text-3xl font-black text-stone-900 mt-1.5">{{ $jumlahRekod }}</div>
            <p class="text-xs text-stone-500 mt-1">{{ $jumlahMurid }} murid direkodkan</p>
        </div>
        <div class="p-5 sm:p-6 bg-white rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Purata Tahap Penguasaan</span>
            <div class="text-2xl sm:text-3xl font-black text-[#7a1420] mt-1.5">{{ $purataTp !== null ? 'TP ' . $purataTp . ' / 6' : '—' }}</div>
            <p class="text-xs text-stone-500 mt-1">Berdasarkan rekod semasa</p>
        </div>
        <div class="p-5 sm:p-6 bg-white rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Mencapai TP3–TP6</span>
            <div class="text-2xl sm:text-3xl font-black text-emerald-600 mt-1.5">{{ $peratusMenguasai !== null ? $peratusMenguasai . '%' : '—' }}</div>
            <p class="text-xs text-stone-500 mt-1">{{ $jumlahMenguasai }} daripada {{ $jumlahRekod }} rekod</p>
        </div>
        <div class="p-5 sm:p-6 bg-white rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Perlu Intervensi TP1–TP2</span>
            <div class="text-2xl sm:text-3xl font-black text-rose-600 mt-1.5">{{ $jumlahIntervensi }}</div>
            <p class="text-xs text-stone-500 mt-1">Rekod pentaksiran</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm">
        <div class="mb-4">
            <h2 class="text-lg sm:text-xl font-bold text-stone-900">Taburan Tahap Penguasaan (TP1–TP6)</h2>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Bilangan rekod PBD mengikut TP untuk penapis semasa.</p>
        </div>
        @if ($jumlahRekod)
            <div class="h-80 relative"><canvas id="pbdBarChart"></canvas></div>
            <div class="mt-5 grid grid-cols-2 sm:grid-cols-6 gap-2.5 text-center text-xs sm:text-sm">
                @foreach ($tpCounts as $tp => $count)
                    <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-100 font-bold text-stone-700">TP {{ $tp }}: {{ $count }} rekod</div>
                @endforeach
            </div>
        @else
            <p class="py-12 text-center text-sm text-stone-500">Tiada rekod PBD untuk penapis ini.</p>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-5 sm:px-6 border-b border-stone-100 flex items-center justify-between">
            <h3 class="font-bold text-base text-stone-900">Senarai Prestasi PBD</h3>
            <span class="text-xs sm:text-sm text-stone-400">Menunjukkan {{ $jumlahRekod }} rekod</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-stone-700">
                <thead class="bg-stone-50 uppercase font-bold text-[11px] tracking-wider text-stone-500 border-b border-stone-200">
                    <tr>
                        <th class="p-3.5 pl-6">Nama Murid</th>
                        <th class="p-3.5">Kelas</th>
                        <th class="p-3.5">Subjek</th>
                        <th class="p-3.5 text-center">Tahap</th>
                        <th class="p-3.5">Ulasan</th>
                        <th class="p-3.5 pr-6">Guru Penilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($rekodPbd as $rekod)
                        <tr>
                            <td class="p-3.5 pl-6 font-bold text-stone-900">{{ $rekod->student->nama ?? '-' }}</td>
                            <td class="p-3.5">{{ $rekod->student->darjah_tingkatan ?? '-' }}</td>
                            <td class="p-3.5">{{ $rekod->subjek }}</td>
                            <td class="p-3.5 text-center font-bold {{ (int) $rekod->tahap_penguasaan <= 2 ? 'text-rose-700' : 'text-stone-800' }}">TP {{ $rekod->tahap_penguasaan }}</td>
                            <td class="p-3.5 text-stone-500">{{ $rekod->ulasan ?: '-' }}</td>
                            <td class="p-3.5 pr-6">{{ $rekod->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-stone-400">Tiada rekod PBD untuk penapis ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-5 sm:px-6 border-b border-stone-100">
            <h3 class="font-extrabold text-base text-stone-900">Rekod Perlu Intervensi (TP1–TP2)</h3>
            <p class="text-xs sm:text-sm text-stone-400 mt-1">Ulasan dan guru penilai dipaparkan sekiranya direkodkan.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-stone-700">
                <thead class="bg-stone-50 uppercase font-bold text-[11px] tracking-wider text-stone-500 border-b border-stone-200">
                    <tr><th class="p-3.5 pl-6">Nama Murid</th><th class="p-3.5">Kelas</th><th class="p-3.5">Subjek</th><th class="p-3.5 text-center">Tahap</th><th class="p-3.5 pr-6">Ulasan</th></tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($rekodIntervensi as $rekod)
                        <tr>
                            <td class="p-3.5 pl-6 font-bold">{{ $rekod->student->nama ?? '-' }}</td>
                            <td class="p-3.5">{{ $rekod->student->darjah_tingkatan ?? '-' }}</td>
                            <td class="p-3.5">{{ $rekod->subjek }}</td>
                            <td class="p-3.5 text-center font-bold text-rose-700">TP {{ $rekod->tahap_penguasaan }}</td>
                            <td class="p-3.5 pr-6">{{ $rekod->ulasan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-stone-400">Tiada rekod TP1 atau TP2.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection

@section('scripts')
@if ($jumlahRekod)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('pbdBarChart');
        if (!canvas || typeof Chart === 'undefined') return;

        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['TP 1', 'TP 2', 'TP 3', 'TP 4', 'TP 5', 'TP 6'],
                datasets: [{
                    label: 'Bilangan Rekod',
                    data: @json(array_values($tpCounts->all())),
                    backgroundColor: ['#ef4444', '#f97316', '#eab308', '#0284c7', '#7a1420', '#10b981'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f5f5f4' } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endif
@endsection