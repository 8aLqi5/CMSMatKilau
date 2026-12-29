@extends('layouts.pk.index')

@section('content')
    <main class="flex-1 p-4 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-stone-200 shadow-sm">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Kemaskini Dokumen DSKP</h1>
                <p class="text-xs text-stone-500 mt-1">Kemaskini maklumat dokumen atau gantikan fail DSKP.</p>
            </div>
            <a href="{{ route('dskp.index') }}"
               class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-bold transition">
                Kembali ke Senarai DSKP
            </a>
        </div>

        @if ($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-sm" role="alert">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="bg-white rounded-3xl p-6 border border-stone-200 shadow-sm">
            <form action="{{ route('dskp.update', $dskp->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="tajuk" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Tajuk Dokumen</label>
                    <input id="tajuk" name="tajuk" type="text" maxlength="255" value="{{ old('tajuk', $dskp->tajuk) }}" required
                           class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-200 focus:border-[#7a1420]">
                </div>

                <div>
                    <label for="subjek" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Mata Pelajaran</label>
                    <input id="subjek" name="subjek" type="text" maxlength="100" value="{{ old('subjek', $dskp->subjek) }}" required
                           class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-200 focus:border-[#7a1420]">
                </div>

                <div>
                    <p class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Fail Semasa</p>
                    @if ($dskp->fail_path)
                        <a href="{{ asset('storage/'.$dskp->fail_path) }}" target="_blank" rel="noopener"
                           class="text-xs font-semibold text-[#7a1420] hover:underline">Lihat / muat turun fail semasa</a>
                    @else
                        <p class="text-xs text-stone-400">Tiada fail tersedia.</p>
                    @endif
                </div>

                <div>
                    <label for="fail_dskp" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Gantikan Fail (Pilihan)</label>
                    <input id="fail_dskp" name="fail_dskp" type="file" accept=".pdf,.doc,.docx"
                           class="w-full px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs file:mr-3 file:px-3 file:py-1 file:border-0 file:rounded-lg file:bg-stone-200 file:text-stone-700 file:text-xs file:font-bold">
                    <p class="text-[10px] text-stone-400 mt-1">Format PDF, DOC atau DOCX; maksimum 5 MB.</p>
                </div>

                <div class="pt-4 border-t border-stone-100 flex justify-end gap-2">
                    <a href="{{ route('dskp.index') }}"
                       class="px-4 py-2.5 border border-stone-300 hover:bg-stone-100 text-stone-700 rounded-xl text-xs font-bold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 bg-[#7a1420] hover:bg-[#600f19] text-white rounded-xl text-xs font-bold shadow-md transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>
    </main>
@endsection
