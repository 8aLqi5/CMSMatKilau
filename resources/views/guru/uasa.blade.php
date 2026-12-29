@extends('layouts.guru.indexguru')

@section('title', 'Analisis UASA - SK Mat Kilau')
@section('breadcrumb', 'Analisis UASA')

@php
    $rekodUasa = collect($uasa ?? []);
    $gredUasa = static function ($rekod) {
        $gred = strtoupper(trim((string) ($rekod->gred ?? '')));
        return in_array($gred, ['A', 'B', 'C', 'D', 'E'], true) ? $gred : 'Lain-lain';
    };
    $gredLabels = ['A', 'B', 'C', 'D', 'E', 'Lain-lain'];
    $taburanGred = collect($gredLabels)->mapWithKeys(fn ($gred) => [
        $gred => $rekodUasa->filter(fn ($rekod) => $gredUasa($rekod) === $gred)->count(),
    ]);
    $jumlahRekod = $rekodUasa->count();
    $jumlahMurid = $rekodUasa->pluck('student_id')->filter()->unique()->count();
    $lulusCount = $rekodUasa->filter(fn ($rekod) => in_array($gredUasa($rekod), ['A', 'B', 'C', 'D'], true))->count();
    $peratusLulus = $jumlahRekod ? round(($lulusCount / $jumlahRekod) * 100, 1) : 0;
    $purataMarkah = $jumlahRekod ? round((float) $rekodUasa->avg('markah'), 1) : null;

    $isGuru = str_contains(strtolower((string) (auth()->user()->role ?? '')), 'guru');
    $uasaImportUrl = \Illuminate\Support\Facades\Route::has('uasa.import')
        ? route('uasa.import')
        : url('/uasa/import');
    $uasaTemplateUrl = \Illuminate\Support\Facades\Route::has('uasa.import-template')
        ? route('uasa.import-template')
        : url('/uasa/import-template');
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

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Analisis Ujian Akhir Sesi Akademik (UASA)</h1>
            <p class="text-xs text-stone-500 mt-1">Keputusan dan taburan gred daripada rekod UASA sebenar.</p>
        </div>
        @if ($isGuru)
            <div class="flex gap-2">
                <button type="button" @click="importModal = true"
                        class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                    Import Rekod
                </button>
            </div>
        @endif
    </div>

    @if ($isGuru)
        <div x-cloak x-show="importModal" x-transition @keydown.escape.window="importModal = false"
             class="fixed inset-0 z-[60] bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6"
             style="display: none;" role="dialog" aria-modal="true" aria-labelledby="import-uasa-title">
            <div @click.away="importModal = false" class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl border border-stone-200 overflow-hidden max-h-[92vh] overflow-y-auto">
                <div class="p-6 sm:p-7 bg-gradient-to-r from-[#4a0d13] to-[#7a1420] text-white flex items-center justify-between gap-4">
                    <div>
                        <h2 id="import-uasa-title" class="font-extrabold text-lg sm:text-xl tracking-tight">Import Data UASA dan Pentaksiran</h2>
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
                        <a href="{{ $uasaTemplateUrl }}" class="shrink-0 px-5 py-2.5 bg-white border border-rose-200 text-[#7a1420] hover:bg-rose-100 rounded-xl text-xs sm:text-sm font-bold text-center shadow-xs transition">
                            Muat Turun Templat
                        </a>
                    </div>

                    <div class="text-xs sm:text-sm text-stone-600 space-y-2.5">
                        <p class="font-bold text-stone-800">Lajur templat:</p>
                        <div class="p-3.5 rounded-xl bg-stone-50 border border-stone-200/80 text-stone-800 font-mono text-xs sm:text-sm leading-relaxed break-words">
                            nama_murid, kelas, jantina, subjek, tahun, markah, gred, tahun_akademik, catatan
                        </div>
                        <p class="leading-relaxed">
                            Isi sekurang-kurangnya satu daripada <strong>markah</strong> dan <strong>gred</strong>. Pastikan format data mengikut templat yang disediakan.
                        </p>
                    </div>

                    <form action="{{ $uasaImportUrl }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <div>
                            <label for="fail-uasa" class="block text-xs sm:text-sm font-bold text-stone-700 uppercase tracking-wider mb-2">Fail Excel atau CSV</label>
                            <div class="p-3.5 rounded-2xl border border-stone-200 bg-stone-50/70">
                                <input id="fail-uasa" name="fail" type="file" accept=".xlsx,.csv" required class="block w-full text-sm text-stone-700 file:mr-4 file:rounded-xl file:border-0 file:bg-white file:border file:border-stone-200 file:px-5 file:py-2.5 file:text-xs sm:file:text-sm file:font-bold file:text-stone-700 hover:file:bg-stone-100 cursor-pointer">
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

    <form action="{{ route('uasa.index') }}" method="GET" class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
        <div>
            <label for="uasa-kelas" class="block text-xs font-bold text-stone-700 mb-1.5">Kelas</label>
            <select id="uasa-kelas" name="kelas" class="w-full text-xs rounded-xl border border-stone-200 p-2.5 bg-stone-50">
                <option value="">Semua kelas</option>
                @foreach ($classes ?? [] as $kelas)
                    <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="uasa-subjek" class="block text-xs font-bold text-stone-700 mb-1.5">Mata Pelajaran</label>
            <select id="uasa-subjek" name="subjek" class="w-full text-xs rounded-xl border border-stone-200 p-2.5 bg-stone-50">
                <option value="">Semua mata pelajaran</option>
                @foreach ($subjects ?? [] as $subjek)
                    <option value="{{ $subjek }}" @selected(request('subjek') === $subjek)>{{ $subjek }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="uasa-nama" class="block text-xs font-bold text-stone-700 mb-1.5">Nama Murid</label>
            <input id="uasa-nama" type="text" name="nama" value="{{ request('nama') }}" placeholder="Cari nama murid..." class="w-full text-xs rounded-xl border border-stone-200 p-2.5 bg-stone-50">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-[#7a1420] text-white text-xs font-bold hover:bg-[#590e18] cursor-pointer">Tapis Rekod</button>
            <a href="{{ route('uasa.index') }}" class="px-4 py-2.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-bold">Reset</a>
        </div>
    </form>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Murid Direkodkan</span>
            <div class="text-2xl font-extrabold text-stone-900 mt-1">{{ $jumlahMurid }}</div>
            <p class="text-[10px] text-stone-500 mt-1">{{ $jumlahRekod }} rekod markah</p>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Purata Markah</span>
            <div class="text-2xl font-extrabold text-[#7a1420] mt-1">{{ $purataMarkah !== null ? $purataMarkah . '%' : '—' }}</div>
            <p class="text-[10px] text-stone-500 mt-1">Daripada rekod semasa</p>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Gred A–D</span>
            <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $peratusLulus }}%</div>
            <p class="text-[10px] text-stone-500 mt-1">{{ $lulusCount }} daripada {{ $jumlahRekod }} rekod</p>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Gred E / Lain-lain</span>
            <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ $taburanGred['E'] + $taburanGred['Lain-lain'] }}</div>
            <p class="text-[10px] text-stone-500 mt-1">Rekod markah</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-sm">
            <h2 class="text-sm font-extrabold text-stone-900 mb-1">Taburan Gred UASA</h2>
            <p class="text-xs text-stone-400 mb-4">Bilangan rekod bagi setiap gred dalam penapis semasa.</p>
            @if ($jumlahRekod)
                <div class="h-64 relative"><canvas id="guruUasaPieChart"></canvas></div>
            @else
                <p class="py-12 text-center text-sm text-stone-500">Tiada rekod UASA untuk penapis ini.</p>
            @endif
        </div>
        <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-sm">
            <h2 class="text-sm font-extrabold text-stone-900 mb-1">Bilangan Rekod Mengikut Gred</h2>
            <p class="text-xs text-stone-400 mb-4">Taburan berdasarkan data yang telah dimasukkan.</p>
            @if ($jumlahRekod)
                <div class="h-64 relative"><canvas id="guruUasaBarChart"></canvas></div>
            @else
                <p class="py-12 text-center text-sm text-stone-500">Tiada rekod UASA untuk dipaparkan.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-stone-100 flex items-center justify-between">
            <h3 class="font-extrabold text-sm text-stone-900">Senarai Keputusan UASA</h3>
            <span class="text-xs text-stone-400">{{ $jumlahRekod }} rekod</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-700">
                <thead class="bg-stone-50 uppercase font-bold text-[10px] tracking-wider text-stone-500 border-b border-stone-200">
                    <tr>
                        <th class="p-3 pl-5">Bil.</th>
                        <th class="p-3">Nama Murid</th>
                        <th class="p-3">Kelas</th>
                        <th class="p-3">Subjek</th>
                        <th class="p-3 text-center">Markah</th>
                        <th class="p-3 text-center">Gred</th>
                        <th class="p-3 pr-5">Guru Penilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($rekodUasa as $rekod)
                        @php $gred = $gredUasa($rekod); @endphp
                        <tr>
                            <td class="p-3 pl-5 text-stone-400">{{ $loop->iteration }}</td>
                            <td class="p-3 font-bold text-stone-900">{{ $rekod->student->nama ?? '-' }}</td>
                            <td class="p-3">{{ $rekod->student->darjah_tingkatan ?? '-' }}</td>
                            <td class="p-3">{{ $rekod->subjek }}</td>
                            <td class="p-3 text-center font-bold">{{ $rekod->markah }}%</td>
                            <td class="p-3 text-center font-bold {{ in_array($gred, ['A', 'B'], true) ? 'text-emerald-700' : (in_array($gred, ['C', 'D'], true) ? 'text-amber-700' : 'text-rose-700') }}">{{ $gred }}</td>
                            <td class="p-3 pr-5">{{ $rekod->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-stone-400">Tiada rekod UASA untuk penapis ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection

@section('scripts')
@if ($jumlahRekod)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') return;

        const labels = @json($gredLabels);
        const counts = @json(array_values($taburanGred->all()));
        const colors = ['#10b981', '#0284c7', '#f59e0b', '#f97316', '#7a1420', '#78716c'];

        const pie = document.getElementById('guruUasaPieChart');
        if (pie) {
            new Chart(pie.getContext('2d'), {
                type: 'doughnut',
                data: { labels, datasets: [{ data: counts, backgroundColor: colors, borderWidth: 0 }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '65%' }
            });
        }

        const bar = document.getElementById('guruUasaBarChart');
        if (bar) {
            new Chart(bar.getContext('2d'), {
                type: 'bar',
                data: { labels, datasets: [{ label: 'Bilangan Rekod', data: counts, backgroundColor: colors, borderRadius: 8 }] },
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
        }
    });
</script>
@endif
@endsection