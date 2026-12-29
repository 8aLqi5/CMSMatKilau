<!DOCTYPE html>
<html lang="ms" class="h-full bg-stone-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit eRPH - SK Mat Kilau</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-full text-stone-800">
    <main class="max-w-4xl mx-auto p-4 sm:p-8">
        <a href="{{ route('erph.index') }}" class="text-xs font-bold text-stone-500 hover:text-[#7a1420]">
            &larr; Kembali ke senarai eRPH
        </a>

        <section class="mt-5 bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden">
            <header class="p-6 bg-gradient-to-r from-[#4a0d13] to-[#7a1420] text-white">
                <h1 class="text-xl font-extrabold">Edit eRPH</h1>
                <p class="text-xs text-rose-100 mt-1">Kemaskini butiran rancangan pengajaran harian.</p>
            </header>

            @if ($errors->any())
                <div class="mx-6 mt-6 p-4 bg-red-50 border-l-4 border-red-600 text-red-800 rounded-r-xl text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('erph.update', $erph->id) }}" method="POST" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tarikh" class="block text-xs font-bold mb-1.5">Tarikh</label>
                        <input id="tarikh" type="date" name="tarikh" value="{{ old('tarikh', \Carbon\Carbon::parse($erph->tarikh)->format('Y-m-d')) }}" required
                               class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label for="hari" class="block text-xs font-bold mb-1.5">Hari</label>
                        <select id="hari" name="hari" required class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm">
                            @foreach (['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat'] as $hari)
                                <option value="{{ $hari }}" {{ old('hari', $erph->hari) === $hari ? 'selected' : '' }}>{{ $hari }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="masa" class="block text-xs font-bold mb-1.5">Masa</label>
                        <input id="masa" type="text" name="masa" value="{{ old('masa', $erph->masa) }}" required
                               class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label for="mata_pelajaran" class="block text-xs font-bold mb-1.5">Mata Pelajaran</label>
                        <select id="mata_pelajaran" name="mata_pelajaran" required class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm">
                            @foreach (['Bahasa Melayu', 'Sains', 'Matematik', 'Sejarah', 'RBT'] as $subjek)
                                <option value="{{ $subjek }}" {{ old('mata_pelajaran', $erph->mata_pelajaran) === $subjek ? 'selected' : '' }}>{{ $subjek }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="kelas" class="block text-xs font-bold mb-1.5">Kelas</label>
                        <input id="kelas" type="text" name="kelas" value="{{ old('kelas', $erph->kelas) }}"
                               class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label for="tajuk" class="block text-xs font-bold mb-1.5">Tajuk / Bidang</label>
                        <input id="tajuk" type="text" name="tajuk" value="{{ old('tajuk', $erph->tajuk) }}" required maxlength="255"
                               class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm">
                    </div>
                </div>

                @foreach ([
                    'standard_kandungan' => 'Standard Kandungan (SK)',
                    'standard_pembelajaran' => 'Standard Pembelajaran (SP)',
                    'objektif' => 'Objektif Pembelajaran',
                    'aktiviti' => 'Aktiviti PdP',
                    'refleksi' => 'Refleksi',
                    'catatan' => 'Catatan',
                ] as $field => $label)
                    <div>
                        <label for="{{ $field }}" class="block text-xs font-bold mb-1.5">{{ $label }}</label>
                        <textarea id="{{ $field }}" name="{{ $field }}" rows="3"
                                  @if (!in_array($field, ['refleksi', 'catatan'], true)) required @endif
                                  class="w-full px-3 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm">{{ old($field, $erph->$field) }}</textarea>
                    </div>
                @endforeach

                <div class="flex justify-end gap-3 border-t border-stone-100 pt-5">
                    <a href="{{ route('erph.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-200 text-stone-600 text-xs font-bold hover:bg-stone-50">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#7a1420] text-white text-xs font-bold hover:bg-[#600f19]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
