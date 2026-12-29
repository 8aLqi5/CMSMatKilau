@extends('layouts.panitia.index')

@section('title', 'Analisis UASA - SK Mat Kilau')
@section('breadcrumb', 'Analisis UASA')

@php
    $totalRekod = $uasa->count();
    $totalMurid = $uasa->pluck('student_id')->filter()->unique()->count();
    $gredCounts = [
        'A' => $uasa->filter(fn($i) => strtoupper($i->gred) == 'A')->count(),
        'B' => $uasa->filter(fn($i) => strtoupper($i->gred) == 'B')->count(),
        'C' => $uasa->filter(fn($i) => strtoupper($i->gred) == 'C')->count(),
        'D' => $uasa->filter(fn($i) => strtoupper($i->gred) == 'D')->count(),
        'E' => $uasa->filter(fn($i) => strtoupper($i->gred) == 'E')->count(),
        'F' => $uasa->filter(fn($i) => in_array(strtoupper($i->gred), ['F', 'TH']))->count(),
    ];
    $purataMarkah = $totalRekod > 0 ? round($uasa->avg('markah'), 1) : null;
    $lulusCount = $gredCounts['A'] + $gredCounts['B'] + $gredCounts['C'] + $gredCounts['D'];
    $peratusLulus = $totalRekod > 0 ? round(($lulusCount / $totalRekod) * 100, 1) : null;
@endphp

@section('content')
<main class="flex-1 p-4 sm:p-8 space-y-6">

    <!-- 1. KAD PENAPIS (TEMA DSKP/eRPH) -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm">
        <div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">Analisis Keputusan UASA</h1>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">Pantau markah dan gred Ujian Akhir Sesi Akademik murid bagi panitia anda.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 self-start sm:self-auto">
                Ujian Akhir Sesi Akademik
            </span>
        </div>

        <form action="{{ route('uasa.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Nama Murid</label>
                <input type="text" name="nama" value="{{ request('nama') }}" placeholder="Cari nama murid..." class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
            </div>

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

            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wider mb-1.5">Kelas / Aliran</label>
                <select name="kelas" class="w-full text-xs rounded-xl border border-stone-200 px-3.5 py-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($classes as $c)
                        <option value="{{ $c }}" {{ request('kelas') == $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3 flex gap-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#7a1420] hover:bg-[#590e18] text-white text-xs font-bold transition shadow-sm flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    <span>Tapis UASA</span>
                </button>
                <a href="{{ route('uasa.index') }}" class="px-3.5 py-2.5 rounded-xl border border-stone-200 text-stone-500 hover:bg-stone-100 text-xs font-bold">Reset</a>
            </div>
        </form>
    </div>

    <!-- 2. KAD METRIK RINGKASAN UASA -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 bg-white rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Calon UASA</span>
                <div class="text-2xl font-black text-stone-900 mt-1">{{ $totalMurid }} Calon</div>
                <p class="text-[10px] text-stone-500 mt-1">{{ $totalRekod }} rekod markah</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center font-black border border-blue-100">
                UASA
            </div>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Purata Markah</span>
                <div class="text-2xl font-black text-[#7a1420] mt-1">{{ $purataMarkah !== null ? $purataMarkah . '%' : '—' }}</div>
                <p class="text-[10px] text-stone-500 mt-1">Purata markah panitia</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-[#7a1420] flex items-center justify-center font-bold border border-rose-100">
                %
            </div>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Peratus Lulus (A - D)</span>
                <div class="text-2xl font-black text-emerald-600 mt-1">{{ $peratusLulus !== null ? $peratusLulus . '%' : '—' }}</div>
                <p class="text-[10px] text-emerald-700 font-bold mt-1">{{ $lulusCount }} rekod lulus</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold border border-emerald-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Calon Cemerlang (Gred A)</span>
                <div class="text-2xl font-black text-amber-500 mt-1">{{ $gredCounts['A'] }} Calon</div>
                <p class="text-[10px] text-stone-500 mt-1">Markah 80 - 100%</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold border border-amber-100">
                ★
            </div>
        </div>
    </div>

    <!-- 3. GRAF TABURAN GRED UASA -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <div>
                <h3 class="font-extrabold text-base text-stone-900">Graf Taburan Gred UASA (A - F)</h3>
                <p class="text-xs text-stone-400">Pecahan rekod mengikut gred pencapaian bagi {{ $panitiaSubjek ?: 'subjek yang belum didaftarkan' }}.</p>
            </div>
        </div>
        @if ($totalRekod)
            <div class="h-64 relative mt-4"><canvas id="uasaChart"></canvas></div>
        @else
            <p class="py-12 text-center text-sm text-stone-500">Tiada rekod UASA untuk dipaparkan.</p>
        @endif
    </div>

    <!-- 4. JADUAL KEPUTUSAN UASA -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-stone-100 flex items-center justify-between">
            <h3 class="font-bold text-sm text-stone-900">Senarai Keputusan UASA Murid</h3>
            <span class="text-xs text-stone-400">Menunjukkan {{ $totalRekod }} rekod</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-stone-50/80 border-b border-stone-200 text-stone-500 uppercase tracking-wider text-[10px] font-bold">
                        <th class="py-3.5 px-5">Nama Murid</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Mata Pelajaran</th>
                        <th class="py-3.5 px-4 text-center">Markah (%)</th>
                        <th class="py-3.5 px-4 text-center">Gred</th>
                        <th class="py-3.5 px-4">Guru Penilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium text-stone-700">
                    @forelse($uasa as $item)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="py-3.5 px-5 font-bold text-stone-900">{{ $item->student->nama ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-stone-600">{{ $item->student->darjah_tingkatan ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-semibold text-stone-800">{{ $item->subjek }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-stone-900">{{ $item->markah }}%</td>
                            <td class="py-3.5 px-4 text-center">
                                @if(in_array(strtoupper($item->gred), ['A', 'B']))
                                    <span class="inline-block px-3 py-1 rounded-xl font-bold bg-emerald-100 text-emerald-800">{{ strtoupper($item->gred) }}</span>
                                @elseif(in_array(strtoupper($item->gred), ['C', 'D']))
                                    <span class="inline-block px-3 py-1 rounded-xl font-bold bg-amber-100 text-amber-800">{{ strtoupper($item->gred) }}</span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-xl font-bold bg-rose-100 text-rose-800">{{ strtoupper($item->gred) }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-stone-600">{{ $item->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-stone-400">Tiada rekod UASA dijumpai untuk kriteria ini.</td>
                        </tr>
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
        const ctx = document.getElementById('uasaChart')?.getContext('2d');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Gred A', 'Gred B', 'Gred C', 'Gred D', 'Gred E', 'Gred F'],
                    datasets: [{
                        label: 'Bilangan Calon',
                        data: @json(array_values($gredCounts)),
                        backgroundColor: ['#059669', '#34d399', '#fbbf24', '#f59e0b', '#fb7185', '#f43f5e'],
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