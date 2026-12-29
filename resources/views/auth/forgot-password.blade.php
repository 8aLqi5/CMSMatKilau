<!DOCTYPE html>
<html lang="ms" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Semula Kata Laluan - SK Mat Kilau</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="h-full bg-white selection:bg-rose-900 selection:text-white">

    <!-- ================= FULL SCREEN WRAPPER ================= -->
    <div class="min-h-screen w-full flex flex-col lg:flex-row">

        <!-- ================= BAHAGIAN KIRI: FULL SCREEN HERO SEKOLAH (MAROON) ================= -->
        <div class="relative w-full lg:w-1/2 xl:w-7/12 min-h-[320px] lg:min-h-screen flex flex-col justify-between p-8 sm:p-12 lg:p-16 text-white overflow-hidden">
            
            <!-- Gambar Sekolah (Latar Belakang Penuh) -->
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-1000 scale-105 hover:scale-100"
                 style="background-image: url('{{ asset('images/latar.jpg') }}');">
            </div>
            
            <!-- Lapisan Kecerunan Maroon Mewah -->
            <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-black/95 via-[#4a0d13]/90 to-[#70151f]/80 backdrop-blur-[1.5px]"></div>

            <!-- Kandungan Atas: Logo & Pengenalan Sekolah -->
            <div class="relative z-10 flex items-center gap-4">
                <div class="p-2.5 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shadow-lg shadow-black/20">
                    <img src="{{ asset('images/logo.png') }}" 
                         alt="Logo SK Mat Kilau" 
                         class="h-12 sm:h-14 w-auto object-contain drop-shadow">
                </div>
                <div>
                    <span class="inline-block px-2.5 py-0.5 bg-rose-500/30 text-rose-200 border border-rose-300/30 text-[10px] font-bold tracking-widest uppercase rounded-full mb-1">
                        Keselamatan Akaun
                    </span>
                    <h2 class="font-extrabold text-base sm:text-lg text-white tracking-wide">
                        SK MAT KILAU
                    </h2>
                </div>
            </div>

            <!-- Kandungan Tengah / Bawah: Info Pemulihan Akaun -->
            <div class="relative z-10 mt-12 lg:mt-auto pt-8 max-w-xl">
                <div class="h-1 w-12 bg-rose-400 rounded-full mb-6 hidden lg:block"></div>
                <h1 class="text-2xl sm:text-3xl xl:text-4xl font-extrabold leading-snug tracking-tight text-white mb-4">
                    Pemulihan Akses Portal Rasmi.
                </h1>
                <p class="text-stone-300 text-sm sm:text-base leading-relaxed font-normal mb-8">
                    Jangan risau sekiranya terlupa kata laluan. Masukkan emel rasmi berdaftar anda untuk menerima pautan pengesahan dan penetapan semula kata laluan baharu.
                </p>

                <!-- Footer Kiri -->
                <div class="pt-6 border-t border-white/15 flex flex-wrap items-center justify-between gap-4 text-xs text-stone-300">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Sistem Pengesahan Selamat (SSL)</span>
                    </div>
                    <span>&copy; {{ date('Y') }} SK Mat Kilau</span>
                </div>
            </div>

        </div>

        <!-- ================= BAHAGIAN KANAN: BORANG FORGOT PASSWORD ================= -->
        <div class="w-full lg:w-1/2 xl:w-5/12 flex items-center justify-center p-8 sm:p-12 lg:p-16 xl:p-20 bg-white">
            
            <div class="w-full max-w-md">

                <!-- Pautan Pantas: Kembali Ke Log Masuk -->
                <div class="mb-6">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs font-bold text-stone-500 hover:text-[#7a1420] transition group">
                        <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>Kembali ke Log Masuk</span>
                    </a>
                </div>

                <!-- Ikon Kunci / Pemulihan Akses -->
                <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-[#7a1420] mb-5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                </div>

                <!-- Header Borang -->
                <div class="mb-8">
                    <h2 class="text-3xl font-extrabold text-stone-900 tracking-tight">Lupa Kata Laluan?</h2>
                    <p class="text-sm text-stone-500 mt-2">
                        Sila masukkan alamat emel yang berdaftar dengan portal ini. Pautan set semula kata laluan akan dihantar ke peti masuk anda.
                    </p>
                </div>

                <!-- Mesej Kejayaan (Status Laravel) -->
                @if (session('status'))
                    <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-800 rounded-r-xl text-xs shadow-sm flex items-start gap-3">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <span class="font-bold">Berjaya!</span> {{ session('status') }}
                        </div>
                    </div>
                @endif

                <!-- Paparan Ralat -->
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-[#7a1420] text-red-800 rounded-r-xl text-xs shadow-sm flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01"/>
                        </svg>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Hantar Emel Set Semula -->
                <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Input: Emel Sahaja -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                            Emel Berdaftar
                        </label>
                        <div class="relative flex items-center">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-stone-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   placeholder="nama@skmatkilau.edu.my" 
                                   value="{{ old('email') }}"
                                   required 
                                   autofocus
                                   class="w-full pl-11 pr-4 py-3.5 bg-stone-50 border border-stone-200 rounded-xl text-stone-800 placeholder-stone-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white focus:border-transparent transition-all">
                        </div>
                    </div>

                    <!-- Butang Hantar Pautan -->
                    <div>
                        <button type="submit" 
                                class="w-full py-4 px-6 bg-[#7a1420] hover:bg-[#600f19] active:scale-[0.99] text-white font-bold text-sm tracking-wide rounded-xl shadow-lg shadow-[#7a1420]/30 transition-all duration-200 flex items-center justify-center gap-2">
                            <span>Hantar Pautan Set Semula</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Footer Bantuan ICT -->
                <div class="mt-12 text-center border-t border-stone-100 pt-6">
                    <p class="text-xs text-stone-400">
                        Masih tidak menerima emel atau akaun disekat? 
                        <a href="mailto:ict@skmatkilau.edu.my" class="text-[#7a1420] font-bold hover:underline block sm:inline mt-1 sm:mt-0">
                            Hubungi Penyelaras ICT
                        </a>
                    </p>
                </div>

            </div>
        </div>

    </div>

</body>
</html>