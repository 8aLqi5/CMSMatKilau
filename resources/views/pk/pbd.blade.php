@extends('layouts.pk.index')

@section('title', 'Pemantauan PBD - SK Mat Kilau')
@section('breadcrumb', 'Pemantauan PBD')

@section('content')
@php
    $rekodPbd = collect($pbd ?? []);
    $jumlahRekod = $rekodPbd->count();
    $jumlahMurid = $rekodPbd->pluck('student_id')->filter()->unique()->count();
    $jumlahMenguasai = $rekodPbd->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan >= 3)->count();
    $jumlahCemerlang = $rekodPbd->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan >= 5)->count();
    $jumlahIntervensi = $rekodPbd->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan <= 2)->count();
    $peratusMenguasai = $jumlahRekod ? round(($jumlahMenguasai / $jumlahRekod) * 100, 1) : 0;
    $peratusCemerlang = $jumlahRekod ? round(($jumlahCemerlang / $jumlahRekod) * 100, 1) : 0;
    $taburanTp = collect(range(1, 6))->mapWithKeys(fn ($tp) => [
        $tp => $rekodPbd->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan === $tp)->count(),
    ]);
    $rekodMengikutSubjek = $rekodPbd->groupBy(fn ($rekod) => trim((string) ($rekod->subjek ?: 'Subjek tidak dinyatakan')));
    $subjekLabels = $rekodMengikutSubjek->keys()->sort()->values();
    $purataTpMengikutSubjek = $subjekLabels->map(
        fn ($subjek) => round((float) $rekodMengikutSubjek->get($subjek)->avg('tahap_penguasaan'), 1)
    );
    $ringkasanKelas = $rekodPbd->groupBy(fn ($rekod) => $rekod->student->darjah_tingkatan ?? 'Kelas tidak diketahui');
@endphp

<main class="flex-1 p-4 sm:p-8 space-y-6">
    <div class="hidden print:block text-center border-b-2 border-stone-800 pb-4 mb-6">
        <h1 class="text-xl font-bold uppercase tracking-wider">SEKOLAH KEBANGSAAN MAT KILAU</h1>
        <h2 class="text-sm font-semibold uppercase text-stone-700">LAPORAN PENTAKSIRAN BILIK DARJAH (PBD)</h2>
        <p class="text-xs text-stone-500 mt-1">Tarikh Cetakan: {{ now()->format('d/m/Y') }}</p>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">Pelaporan & Pemantauan PBD Sekolah</h1>
            <p class="text-xs text-stone-500 mt-0.5">Ringkasan berdasarkan rekod pentaksiran PBD yang telah disimpan.</p>
        </div>
        <button type="button" onclick="window.print()" class="px-4 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs font-bold shadow-md transition">
            Jana PDF / Cetak Laporan
        </button>
    </div>

    <form method="GET" action="{{ route('pk.pbd') }}" class="bg-white rounded-3xl p-5 border border-stone-200 shadow-sm no-print grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
        <div>
            <label for="pbd-kelas" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Kelas</label>
            <select id="pbd-kelas" name="kelas" class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-bold text-stone-800">
                <option value="">Semua kelas</option>
                @foreach ($classes as $kelas)
                    <option value="{{ $kelas }}" @selected((string) request('kelas', '') === (string) $kelas)>{{ $kelas }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="pbd-subjek" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Subjek</label>
            <select id="pbd-subjek" name="subjek" class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-bold text-stone-800">
                <option value="">Semua subjek</option>
                @foreach ($subjects as $subjek)
                    <option value="{{ $subjek }}" @selected((string) request('subjek', '') === (string) $subjek)>{{ $subjek }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs font-bold">Tapis Rekod</button>
            <a href="{{ route('pk.pbd') }}" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-bold">Set Semula</a>
        </div>
    </form>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Rekod Dinilai</span>
            <div class="text-2xl font-extrabold text-stone-900 mt-1">{{ $jumlahRekod }}</div>
            <p class="text-[10px] text-stone-500 mt-0.5">{{ $jumlahMurid }} murid direkodkan</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Mencapai TP3–TP6</span>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $peratusMenguasai }}%</div>
            <p class="text-[10px] text-stone-500 mt-0.5">{{ $jumlahMenguasai }} daripada {{ $jumlahRekod }} rekod</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Cemerlang TP5–TP6</span>
            <div class="text-2xl font-extrabold text-[#7a1420] mt-1">{{ $peratusCemerlang }}%</div>
            <p class="text-[10px] text-stone-500 mt-0.5">{{ $jumlahCemerlang }} rekod</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Perlu Intervensi TP1–TP2</span>
            <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ $jumlahIntervensi }}</div>
            <p class="text-[10px] text-stone-500 mt-0.5">rekod pentaksiran</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-sm">
        <div class="mb-4">
            <h3 class="text-sm font-extrabold text-stone-900">Taburan Tahap Penguasaan</h3>
            <p class="text-xs text-stone-400">Bilangan rekod sebenar bagi setiap TP.</p>
        </div>
        @if ($jumlahRekod)
            <div class="h-72 relative"><canvas id="pkPbdBarChart"></canvas></div>
        @else
            <p class="py-12 text-center text-sm text-stone-500">Belum ada rekod PBD untuk dipaparkan.</p>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-sm">
        <div class="mb-4">
            <h3 class="text-sm font-extrabold text-stone-900">Purata Tahap Penguasaan Mengikut Semua Subjek</h3>
            <p class="text-xs text-stone-400">Purata TP daripada rekod PBD sekolah bagi setiap mata pelajaran.</p>
        </div>
        @if ($jumlahRekod)
            <div class="h-72 relative"><canvas id="pkPbdSubjectChart"></canvas></div>
        @else
            <p class="py-12 text-center text-sm text-stone-500">Belum ada rekod PBD untuk dipaparkan.</p>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-stone-100">
            <h3 class="font-extrabold text-sm text-stone-900">Ringkasan PBD Mengikut Kelas</h3>
            <p class="text-[11px] text-stone-400">Kiraan berdasarkan murid dan rekod pentaksiran dalam pangkalan data.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-700">
                <thead class="bg-stone-50 uppercase font-bold text-[10px] tracking-wider text-stone-500 border-b border-stone-200">
                    <tr>
                        <th class="py-3 px-4 pl-6">Kelas</th>
                        <th class="py-3 px-4">Guru Penilai</th>
                        <th class="py-3 px-4 text-center">Murid</th>
                        <th class="py-3 px-4 text-center">Rekod</th>
                        <th class="py-3 px-4 text-center">Mencapai TP3–TP6</th>
                        <th class="py-3 px-4 text-center pr-6">Intervensi TP1–TP2</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium">
                    @forelse ($ringkasanKelas as $kelas => $rekodKelas)
                        @php
                            $bilanganRekodKelas = $rekodKelas->count();
                            $menguasaiKelas = $rekodKelas->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan >= 3)->count();
                            $intervensiKelas = $rekodKelas->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan <= 2)->count();
                            $guruPenilai = $rekodKelas->pluck('user.name')->filter()->unique()->implode(', ');
                        @endphp
                        <tr class="hover:bg-stone-50/70">
                            <td class="py-3.5 px-4 pl-6 font-bold text-stone-900">{{ $kelas }}</td>
                            <td class="py-3.5 px-4 text-stone-600">{{ $guruPenilai ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-center">{{ $rekodKelas->pluck('student_id')->filter()->unique()->count() }}</td>
                            <td class="py-3.5 px-4 text-center">{{ $bilanganRekodKelas }}</td>
                            <td class="py-3.5 px-4 text-center text-emerald-700 font-bold">
                                {{ round(($menguasaiKelas / $bilanganRekodKelas) * 100, 1) }}% ({{ $menguasaiKelas }})
                            </td>
                            <td class="py-3.5 px-4 pr-6 text-center text-rose-600 font-bold">{{ $intervensiKelas }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-stone-500">Belum ada rekod PBD untuk dipaparkan.</td></tr>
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
        const canvas = document.getElementById('pkPbdBarChart');
        if (!canvas || typeof Chart === 'undefined') return;

        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['TP 1', 'TP 2', 'TP 3', 'TP 4', 'TP 5', 'TP 6'],
                datasets: [{
                    label: 'Bilangan Rekod',
                    data: @json(array_values($taburanTp->all())),
                    backgroundColor: ['#ef4444', '#f97316', '#eab308', '#0284c7', '#7a1420', '#10b981'],
                    borderRadius: 6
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

        const subjectCanvas = document.getElementById('pkPbdSubjectChart');
        if (subjectCanvas) {
            new Chart(subjectCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($subjekLabels),
                    datasets: [{
                        label: 'Purata TP',
                        data: @json($purataTpMengikutSubjek),
                        backgroundColor: '#7a1420',
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { min: 0, max: 6, ticks: { stepSize: 1 }, grid: { color: '#f5f5f4' } },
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
