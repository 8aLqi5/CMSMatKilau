@extends('layouts.pk.index')

@section('title', 'Analisis Keseluruhan UASA - SK Mat Kilau')
@section('breadcrumb', 'Analisis Keseluruhan UASA')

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

@section('content')
@php
    $semuaRekodUasa = collect($uasa ?? []);
    $sesiTersedia = $semuaRekodUasa->pluck('sesi')->filter()->unique()->sort()->values();
    $kelasTersedia = $semuaRekodUasa->map(fn ($rekod) => $rekod->student->darjah_tingkatan ?? null)->filter()->unique()->sort()->values();
    $sesiDipilih = (string) request('sesi', '');
    $kelasDipilih = (string) request('kelas', '');

    $rekodUasa = $semuaRekodUasa
        ->when($sesiDipilih !== '', fn ($rekod) => $rekod->where('sesi', $sesiDipilih))
        ->when($kelasDipilih !== '', fn ($rekod) => $rekod->filter(
            fn ($item) => ($item->student->darjah_tingkatan ?? '') === $kelasDipilih
        ));

    $gredUasa = static function ($rekod) {
        $gred = strtoupper(trim((string) ($rekod->gred ?? '')));
        if (preg_match('/^[A-E]/', $gred, $matches)) {
            return $matches[0];
        }

        $markah = (float) ($rekod->markah ?? 0);
        return match (true) {
            $markah >= 80 => 'A',
            $markah >= 65 => 'B',
            $markah >= 50 => 'C',
            $markah >= 40 => 'D',
            default => 'E',
        };
    };

    $gredLabels = ['A', 'B', 'C', 'D', 'E'];
    $taburanGred = collect($gredLabels)->mapWithKeys(fn ($gred) => [
        $gred => $rekodUasa->filter(fn ($rekod) => $gredUasa($rekod) === $gred)->count(),
    ]);
    $jumlahRekod = $rekodUasa->count();
    $jumlahCalon = $rekodUasa->pluck('student_id')->filter()->unique()->count();
    $jumlahLulus = $rekodUasa->filter(fn ($rekod) => (float) $rekod->markah >= 40)->count();
    $jumlahBelumLulus = $jumlahRekod - $jumlahLulus;
    $purataMarkah = $jumlahRekod ? round((float) $rekodUasa->avg('markah'), 1) : null;
    $peratusLulus = $jumlahRekod ? round(($jumlahLulus / $jumlahRekod) * 100, 1) : 0;
    $rekodMengikutSubjek = $rekodUasa->groupBy(fn ($rekod) => trim((string) ($rekod->subjek ?: 'Subjek tidak dinyatakan')));
    $subjekLabels = $rekodMengikutSubjek->keys()->sort()->values();
    $purataMarkahMengikutSubjek = $subjekLabels->map(
        fn ($subjek) => round((float) $rekodMengikutSubjek->get($subjek)->avg('markah'), 1)
    );
    $rekodMarkahTinggi = $rekodUasa->sortByDesc('markah')->take(5);
    $rekodIntervensi = $rekodUasa->filter(fn ($rekod) => (float) $rekod->markah < 40)->sortBy('markah')->take(5);
@endphp

<main class="flex-1 p-4 sm:p-8 space-y-6">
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

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">Analisis Keseluruhan UASA</h1>
            <p class="text-xs text-stone-500 mt-0.5">Ringkasan berdasarkan keputusan UASA yang telah direkodkan.</p>
        </div>
        <button type="button" onclick="window.print()" class="px-4 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs font-bold shadow-md transition">
            Jana PDF / Cetak Laporan
        </button>
    </div>

    <form method="GET" class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm no-print grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
        <div>
            <label for="uasa-sesi" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Sesi Peperiksaan</label>
            <select id="uasa-sesi" name="sesi" class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-bold text-stone-800">
                <option value="">Semua sesi</option>
                @foreach ($sesiTersedia as $sesi)
                    <option value="{{ $sesi }}" @selected($sesiDipilih === $sesi)>{{ $sesi }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="uasa-kelas" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Kelas</label>
            <select id="uasa-kelas" name="kelas" class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-bold text-stone-800">
                <option value="">Semua kelas</option>
                @foreach ($kelasTersedia as $kelas)
                    <option value="{{ $kelas }}" @selected($kelasDipilih === $kelas)>{{ $kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs font-bold">Tapis Rekod</button>
            <a href="{{ route('uasa.index') }}" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-bold">Set Semula</a>
        </div>
    </form>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500">Purata Markah</span>
            <div class="text-3xl font-extrabold text-stone-900 mt-2">{{ $purataMarkah !== null ? $purataMarkah . '%' : '—' }}</div>
            <p class="text-[10px] text-stone-500 mt-1">{{ $jumlahRekod }} rekod markah</p>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500">Calon Direkodkan</span>
            <div class="text-3xl font-extrabold text-stone-900 mt-2">{{ $jumlahCalon }}</div>
            <p class="text-[10px] text-stone-500 mt-1">Murid unik dalam rekod dipilih</p>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500">Mencapai Markah 40+</span>
            <div class="text-3xl font-extrabold text-emerald-700 mt-2">{{ $peratusLulus }}%</div>
            <p class="text-[10px] text-stone-500 mt-1">{{ $jumlahLulus }} daripada {{ $jumlahRekod }} rekod</p>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500">Di Bawah 40</span>
            <div class="text-3xl font-extrabold text-rose-600 mt-2">{{ $jumlahBelumLulus }}</div>
            <p class="text-[10px] text-stone-500 mt-1">rekod markah</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-3xl border border-stone-200 p-6 shadow-sm">
            <div class="mb-4">
                <h2 class="text-base font-bold text-stone-900">Taburan Gred UASA</h2>
                <p class="text-xs text-stone-500">Bilangan rekod bagi setiap gred dalam penapis semasa.</p>
            </div>
            @if ($jumlahRekod)
                <div class="h-72 relative"><canvas id="uasaGradeBarChart"></canvas></div>
            @else
                <p class="py-12 text-center text-sm text-stone-500">Tiada rekod UASA untuk penapis ini.</p>
            @endif
        </div>
        <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-sm">
            <h2 class="text-base font-bold text-stone-900">Status Markah</h2>
            <p class="text-xs text-stone-500">Pembahagian rekod pada ambang markah 40.</p>
            @if ($jumlahRekod)
                <div class="h-56 relative my-3"><canvas id="uasaMtmDonutChart"></canvas></div>
                <div class="space-y-2 pt-3 border-t border-stone-100 text-xs">
                    <div class="flex justify-between"><span>Mencapai 40+</span><strong class="text-emerald-700">{{ $jumlahLulus }}</strong></div>
                    <div class="flex justify-between"><span>Di bawah 40</span><strong class="text-rose-600">{{ $jumlahBelumLulus }}</strong></div>
                </div>
            @else
                <p class="py-12 text-center text-sm text-stone-500">Tiada rekod untuk dipaparkan.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-sm">
        <div class="mb-4">
            <h2 class="text-base font-bold text-stone-900">Purata Markah Mengikut Semua Subjek</h2>
            <p class="text-xs text-stone-500">Purata markah UASA berdasarkan subjek dan penapis semasa.</p>
        </div>
        @if ($jumlahRekod)
            <div class="h-72 relative"><canvas id="uasaSubjectAverageChart"></canvas></div>
        @else
            <p class="py-12 text-center text-sm text-stone-500">Tiada rekod UASA untuk dipaparkan.</p>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-sm">
        <div class="mb-4">
            <h2 class="text-base font-bold text-stone-900">Analisis Mengikut Mata Pelajaran</h2>
            <p class="text-xs text-stone-500">Kiraan gred dan purata markah berdasarkan rekod sebenar.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-700">
                <thead class="bg-stone-50 uppercase font-bold text-[10px] tracking-wider text-stone-500 border-b border-stone-200">
                    <tr>
                        <th class="p-3 pl-4">Mata Pelajaran</th>
                        <th class="p-3 text-center">Calon</th>
                        <th class="p-3 text-center">Rekod</th>
                        @foreach ($gredLabels as $gred)
                            <th class="p-3 text-center">{{ $gred }}</th>
                        @endforeach
                        <th class="p-3 text-center">% Markah 40+</th>
                        <th class="p-3 text-right pr-4">Purata Markah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($rekodMengikutSubjek as $subjek => $rekodSubjek)
                        @php
                            $bilangan = $rekodSubjek->count();
                            $gredSubjek = collect($gredLabels)->mapWithKeys(fn ($gred) => [
                                $gred => $rekodSubjek->filter(fn ($rekod) => $gredUasa($rekod) === $gred)->count(),
                            ]);
                            $lulusSubjek = $rekodSubjek->filter(fn ($rekod) => (float) $rekod->markah >= 40)->count();
                        @endphp
                        <tr class="hover:bg-stone-50/80">
                            <td class="p-3 pl-4 font-bold text-stone-900">{{ $subjek }}</td>
                            <td class="p-3 text-center">{{ $rekodSubjek->pluck('student_id')->filter()->unique()->count() }}</td>
                            <td class="p-3 text-center">{{ $bilangan }}</td>
                            @foreach ($gredLabels as $gred)
                                <td class="p-3 text-center">{{ $gredSubjek[$gred] }}</td>
                            @endforeach
                            <td class="p-3 text-center font-bold text-emerald-700">{{ round(($lulusSubjek / $bilangan) * 100, 1) }}%</td>
                            <td class="p-3 text-right pr-4 font-bold">{{ round((float) $rekodSubjek->avg('markah'), 1) }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="py-10 text-center text-stone-500">Tiada rekod UASA untuk dipaparkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-sm">
            <h3 class="font-extrabold text-sm text-stone-900 mb-4">Rekod Markah Tertinggi</h3>
            <div class="space-y-2.5">
                @forelse ($rekodMarkahTinggi as $rekod)
                    <div class="p-3 rounded-2xl bg-stone-50 border border-stone-100 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-bold text-xs text-stone-900 truncate">{{ $rekod->student->nama ?? 'Murid tidak diketahui' }}</p>
                            <p class="text-[10px] text-stone-500">{{ $rekod->student->darjah_tingkatan ?? '-' }} &bull; {{ $rekod->subjek }}</p>
                        </div>
                        <span class="shrink-0 font-extrabold text-emerald-700">{{ $rekod->markah }}% ({{ $gredUasa($rekod) }})</span>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-stone-500">Belum ada rekod UASA.</p>
                @endforelse
            </div>
        </div>
        <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-sm">
            <h3 class="font-extrabold text-sm text-stone-900 mb-4">Rekod Di Bawah Markah 40</h3>
            <div class="space-y-2.5">
                @forelse ($rekodIntervensi as $rekod)
                    <div class="p-3 rounded-2xl bg-rose-50/60 border border-rose-100 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-bold text-xs text-stone-900 truncate">{{ $rekod->student->nama ?? 'Murid tidak diketahui' }}</p>
                            <p class="text-[10px] text-stone-500">{{ $rekod->student->darjah_tingkatan ?? '-' }} &bull; {{ $rekod->subjek }}</p>
                        </div>
                        <span class="shrink-0 font-extrabold text-rose-700">{{ $rekod->markah }}% ({{ $gredUasa($rekod) }})</span>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-stone-500">Tiada rekod di bawah markah 40.</p>
                @endforelse
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
@if ($jumlahRekod)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') return;

        const gradeCanvas = document.getElementById('uasaGradeBarChart');
        if (gradeCanvas) {
            new Chart(gradeCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($gredLabels),
                    datasets: [{
                        label: 'Bilangan Rekod',
                        data: @json(array_values($taburanGred->all())),
                        backgroundColor: ['#10b981', '#0284c7', '#f59e0b', '#f97316', '#7a1420'],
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
        }

        const mtmCanvas = document.getElementById('uasaMtmDonutChart');
        if (mtmCanvas) {
            new Chart(mtmCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Markah 40+', 'Di bawah 40'],
                    datasets: [{
                        data: [{{ $jumlahLulus }}, {{ $jumlahBelumLulus }}],
                        backgroundColor: ['#10b981', '#e11d48'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: { legend: { display: false } }
                }
            });
        }

        const subjectCanvas = document.getElementById('uasaSubjectAverageChart');
        if (subjectCanvas) {
            new Chart(subjectCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($subjekLabels),
                    datasets: [{
                        label: 'Purata Markah (%)',
                        data: @json($purataMarkahMengikutSubjek),
                        backgroundColor: '#7a1420',
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            min: 0,
                            max: 100,
                            ticks: { stepSize: 20, callback: function(val) { return val + '%'; } },
                            grid: { color: '#f5f5f4' }
                        },
                        x: { grid: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }
    });
</script>
@endif
@endsection
