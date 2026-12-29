@extends('layouts.panitia.index')

@section('title', 'Pemantauan PBD - SK Mat Kilau')
@section('breadcrumb', 'Pemantauan PBD')

@php
    $totalRekod = $pbd->count();
    $totalMurid = $pbd->pluck('student_id')->filter()->unique()->count();
    $tpCounts = [
        1 => $pbd->where('tahap_penguasaan', 1)->count(),
        2 => $pbd->where('tahap_penguasaan', 2)->count(),
        3 => $pbd->where('tahap_penguasaan', 3)->count(),
        4 => $pbd->where('tahap_penguasaan', 4)->count(),
        5 => $pbd->where('tahap_penguasaan', 5)->count(),
        6 => $pbd->where('tahap_penguasaan', 6)->count(),
    ];
    $lulusMin = $totalRekod > 0 ? round((($tpCounts[3] + $tpCounts[4] + $tpCounts[5] + $tpCounts[6]) / $totalRekod) * 100, 1) : null;
    $purataTp = $totalRekod > 0 ? round($pbd->avg('tahap_penguasaan'), 2) : null;
    $perluIntervensi = $tpCounts[1] + $tpCounts[2];
    $rekodIntervensi = $pbd->filter(fn ($rekod) => (int) $rekod->tahap_penguasaan <= 2);
@endphp

@section('content')
<main class="flex-1 p-4 sm:p-8 space-y-6">

    <!-- 1. KAD PENAPIS (IKUT TEMA DSKP/eRPH) -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm">
        <div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">Pemantauan & Analisis PBD</h1>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">Pantau Tahap Penguasaan (TP) murid mengikut kelas dan mata pelajaran panitia.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 self-start sm:self-auto">
                Pentaksiran Bilik Darjah
            </span>
        </div>

        <form action="{{ route('pbd.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
            <!-- 1. Cari Nama Murid -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Nama Murid</label>
                <input type="text" name="nama" value="{{ request('nama') }}" placeholder="Cari nama murid..." class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
            </div>

            <!-- 2. Mata Pelajaran -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Mata Pelajaran</label>
                <select name="subjek" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
                    @if(($panitiaSubjek ?? '') !== '')
                        <option value="{{ $panitiaSubjek }}" selected>{{ $panitiaSubjek }}</option>
                    @else
                        <option value="" selected disabled>Subjek belum didaftarkan</option>
                    @endif
                    @foreach($subjects ?? [] as $subj)
                        @if($subj !== ($panitiaSubjek ?? ''))
                            <option value="{{ $subj }}">{{ $subj }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <!-- 3. Kelas -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Kelas / Aliran</label>
                <select name="kelas" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($classes as $c)
                        <option value="{{ $c }}" {{ request('kelas') == $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 4. Butang Jana Graf Maroon -->
            <div class="lg:col-span-3 flex gap-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#7a1420] hover:bg-[#590e18] text-white text-xs font-bold transition shadow-sm flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Jana Laporan</span>
                </button>
                <a href="{{ route('pbd.index') }}" class="px-3.5 py-2.5 rounded-xl border border-stone-200 text-stone-500 hover:bg-stone-100 text-xs font-bold">Reset</a>
            </div>
        </form>
    </div>

    <!-- 2. KAD METRIK RINGKASAN PBD -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 bg-white rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Jumlah Rekod PBD</span>
                <div class="text-2xl font-black text-stone-900 mt-1">{{ $totalRekod }} Rekod</div>
                <p class="text-[10px] text-stone-500 mt-1">{{ $totalMurid }} murid direkodkan</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center font-black border border-purple-100">
                PBD
            </div>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Purata Tahap Penguasaan</span>
                <div class="text-2xl font-black text-[#7a1420] mt-1">{{ $purataTp !== null ? 'TP ' . $purataTp : '—' }} <span class="text-xs font-semibold text-stone-400">{{ $purataTp !== null ? '/ 6.0' : '' }}</span></div>
                <p class="text-[10px] text-stone-500 mt-1">Skala 1 hingga 6</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-[#7a1420] flex items-center justify-center font-bold border border-rose-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Menguasai Tahap Min (≥ TP3)</span>
                <div class="text-2xl font-black text-emerald-600 mt-1">{{ $lulusMin !== null ? $lulusMin . '%' : '—' }}</div>
                <p class="text-[10px] text-emerald-700 font-bold mt-1">Sasaran: ≥ 90%</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold border border-emerald-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Perlu Intervensi (TP1-TP2)</span>
                <div class="text-2xl font-black text-rose-600 mt-1">{{ $perluIntervensi }} Rekod</div>
                <p class="text-[10px] text-rose-600 font-bold mt-1">Tindakan khas panitia</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold border border-amber-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
    </div>

    <!-- 3. GRAF TABURAN TP1 HINGGA TP6 -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <div>
                <h3 class="font-extrabold text-base text-stone-900">Graf Taburan Tahap Penguasaan (TP1 - TP6)</h3>
                <p class="text-xs text-stone-400">Visualisasi bilangan murid berdasarkan tahap penguasaan PBD yang dipilih.</p>
            </div>
            <span class="px-2.5 py-1 rounded-xl text-xs font-bold bg-stone-100 text-stone-700">
                Subjek: {{ $panitiaSubjek ?: 'Belum didaftarkan' }}
            </span>
        </div>
        @if ($totalRekod)
            <div class="h-64 relative mt-4"><canvas id="pbdChart"></canvas></div>
        @else
            <p class="py-12 text-center text-sm text-stone-500">Tiada rekod PBD untuk dipaparkan.</p>
        @endif
    </div>

    <!-- 4. JADUAL REKOD PBD MURID -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-stone-100 flex items-center justify-between">
            <h3 class="font-bold text-sm text-stone-900">Senarai Prestasi PBD Murid</h3>
            <span class="text-xs text-stone-400">Menunjukkan {{ $pbd->count() }} rekod</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-stone-50/80 border-b border-stone-200 text-stone-500 uppercase tracking-wider text-[10px] font-bold">
                        <th class="py-3.5 px-5">Nama Murid</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Subjek</th>
                        <th class="py-3.5 px-4 text-center">Tahap Penguasaan (TP)</th>
                        <th class="py-3.5 px-5">Ulasan Guru</th>
                        <th class="py-3.5 px-4">Guru Penilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium text-stone-700">
                    @forelse($pbd as $item)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="py-3.5 px-5 font-bold text-stone-900">{{ $item->student->nama ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-stone-600">{{ $item->student->darjah_tingkatan ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-semibold text-stone-800">{{ $item->subjek }}</td>
                            <td class="py-3.5 px-4 text-center">
                                @if($item->tahap_penguasaan <= 2)
                                    <span class="inline-block px-2.5 py-1 rounded-xl font-bold bg-rose-100 text-rose-800">TP {{ $item->tahap_penguasaan }}</span>
                                @elseif($item->tahap_penguasaan <= 4)
                                    <span class="inline-block px-2.5 py-1 rounded-xl font-bold bg-amber-100 text-amber-800">TP {{ $item->tahap_penguasaan }}</span>
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-xl font-bold bg-emerald-100 text-emerald-800">TP {{ $item->tahap_penguasaan }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-stone-500 italic max-w-xs truncate">{{ $item->ulasan ?? 'Tiada ulasan' }}</td>
                            <td class="py-3.5 px-4 text-stone-600">{{ $item->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-stone-400">Tiada rekod PBD dijumpai untuk kriteria ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-stone-100">
            <h3 class="font-extrabold text-base text-stone-900">Rekod PBD Perlu Intervensi (TP1–TP2)</h3>
            <p class="text-xs text-stone-400 mt-0.5">Senarai ini dijana daripada rekod PBD semasa; catatan program tidak tersedia dalam rekod pentaksiran.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-700">
                <thead class="bg-stone-50 uppercase font-bold text-[10px] tracking-wider text-stone-500 border-b border-stone-200">
                    <tr>
                        <th class="p-3 pl-5">Nama Murid</th>
                        <th class="p-3">Kelas</th>
                        <th class="p-3">Subjek</th>
                        <th class="p-3 text-center">Tahap</th>
                        <th class="p-3">Ulasan Guru</th>
                        <th class="p-3 pr-5">Guru Penilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($rekodIntervensi as $rekod)
                        <tr>
                            <td class="p-3 pl-5 font-bold text-stone-900">{{ $rekod->student->nama ?? '-' }}</td>
                            <td class="p-3">{{ $rekod->student->darjah_tingkatan ?? '-' }}</td>
                            <td class="p-3">{{ $rekod->subjek }}</td>
                            <td class="p-3 text-center font-bold text-rose-700">TP {{ $rekod->tahap_penguasaan }}</td>
                            <td class="p-3 text-stone-500">{{ $rekod->ulasan ?: '-' }}</td>
                            <td class="p-3 pr-5">{{ $rekod->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-stone-400">Tiada rekod TP1 atau TP2 dalam penapis ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</main>
@endsection

@section('scripts')
@if ($totalRekod)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('pbdChart')?.getContext('2d');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['TP1', 'TP2', 'TP3', 'TP4', 'TP5', 'TP6'],
                    datasets: [{
                        label: 'Bilangan Murid',
                        data: @json(array_values($tpCounts)),
                        backgroundColor: ['#f43f5e', '#fb7185', '#fbbf24', '#f59e0b', '#34d399', '#059669'],
                        borderRadius: 8,
                        barPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f5f5f4' }, ticks: { precision: 0 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    });
</script>
@endif
@endsection