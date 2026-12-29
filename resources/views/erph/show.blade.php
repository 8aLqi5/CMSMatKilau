<!DOCTYPE html>
<html lang="ms" class="h-full bg-stone-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Butiran eRPH - SK Mat Kilau</title>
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
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-extrabold">{{ $erph->tajuk }}</h1>
                        <p class="text-xs text-rose-100 mt-2">
                            {{ $erph->mata_pelajaran }} · {{ $erph->kelas }} ·
                            {{ \Carbon\Carbon::parse($erph->tarikh)->format('d M Y') }}
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-bold">{{ $erph->status }}</span>
                </div>
            </header>

            <dl class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                <div>
                    <dt class="text-xs font-bold text-stone-500">Hari</dt>
                    <dd class="mt-1">{{ $erph->hari ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold text-stone-500">Masa</dt>
                    <dd class="mt-1">{{ $erph->masa ?: '—' }}</dd>
                </div>
                @foreach ([
                    'standard_kandungan' => 'Standard Kandungan (SK)',
                    'standard_pembelajaran' => 'Standard Pembelajaran (SP)',
                    'objektif' => 'Objektif Pembelajaran',
                    'aktiviti' => 'Aktiviti PdP',
                    'refleksi' => 'Refleksi',
                    'catatan' => 'Catatan',
                    'komen' => 'Komen Semakan',
                ] as $field => $label)
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-bold text-stone-500">{{ $label }}</dt>
                        <dd class="mt-1 whitespace-pre-line">{{ $erph->$field ?: '—' }}</dd>
                    </div>
                @endforeach
            </dl>

            <div class="p-6 border-t border-stone-100 flex justify-end">
                <a href="{{ route('erph.edit', $erph->id) }}" class="px-5 py-2.5 rounded-xl bg-[#7a1420] text-white text-xs font-bold hover:bg-[#600f19]">
                    Edit eRPH
                </a>
            </div>
        </section>
    </main>
</body>
</html>
