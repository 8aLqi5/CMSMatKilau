<!DOCTYPE html>
<html lang="ms" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tetapkan Kata Laluan Baharu - SK Mat Kilau</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-full bg-stone-50 text-stone-800 selection:bg-rose-900 selection:text-white">
    <main class="min-h-screen flex items-center justify-center p-4 sm:p-8">
        <section class="w-full max-w-md bg-white rounded-3xl border border-stone-200 shadow-xl p-6 sm:p-8">
            <a href="{{ route('login') }}" class="text-xs font-bold text-stone-500 hover:text-[#7a1420] transition">
                &larr; Kembali ke log masuk
            </a>

            <div class="mt-8 mb-6">
                <h1 class="text-2xl font-extrabold text-stone-900">Tetapkan Kata Laluan Baharu</h1>
                <p class="text-sm text-stone-500 mt-2">Masukkan emel berdaftar dan kata laluan baharu anda (minimum 8 aksara).</p>
            </div>

            @if (session('status'))
                <div class="mb-5 p-4 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-800 rounded-r-xl text-xs font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-4 bg-red-50 border-l-4 border-[#7a1420] text-red-800 rounded-r-xl text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-xs font-bold text-stone-700 mb-2">Emel Berdaftar</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autofocus
                           class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#7a1420]">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-stone-700 mb-2">Kata Laluan Baharu</label>
                    <input id="password" name="password" type="password" minlength="8" required autocomplete="new-password"
                           placeholder="Minimum 8 aksara"
                           class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#7a1420]">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-stone-700 mb-2">Sahkan Kata Laluan Baharu</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password"
                           placeholder="Ulang kata laluan baharu"
                           class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#7a1420]">
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-6 bg-[#7a1420] hover:bg-[#600f19] text-white font-bold text-sm rounded-xl shadow-lg shadow-[#7a1420]/20 transition">
                    Simpan Kata Laluan Baharu
                </button>
            </form>
        </section>
    </main>
</body>
</html>