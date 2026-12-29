<!DOCTYPE html>
<html lang="ms" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk - Portal Rasmi SK Mat Kilau</title>
    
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

        <!-- ================= BAHAGIAN KIRI: FULL SCREEN HERO / GAMBAR SEKOLAH (50% SKRIN) ================= -->
        <div class="relative w-full lg:w-1/2 xl:w-7/12 min-h-[320px] lg:min-h-screen flex flex-col justify-between p-8 sm:p-12 lg:p-16 text-white overflow-hidden">
            
            <!-- Gambar Sekolah (Latar Belakang Penuh) -->
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-1000 scale-105 hover:scale-100"
                 style="background-image: url('{{ asset('images/latar.jpg') }}');">
            </div>
            
            <!-- Lapisan Kecerunan Maroon Mewah (Overlay) -->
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
                        Portal Pengurusan
                    </span>
                    <h2 class="font-extrabold text-base sm:text-lg text-white tracking-wide">
                        SK MAT KILAU
                    </h2>
                </div>
            </div>

            <!-- Kandungan Tengah / Bawah: Moto & Ucapan Utama -->
            <div class="relative z-10 mt-12 lg:mt-auto pt-8 max-w-xl">
                <div class="h-1 w-12 bg-rose-400 rounded-full mb-6 hidden lg:block"></div>
                <h1 class="text-2xl sm:text-3xl xl:text-4xl font-extrabold leading-snug tracking-tight text-white mb-4">
                    Pendidikan Berkualiti, Insan Terdidik, Negara Sejahtera.
                </h1>
                <p class="text-stone-300 text-sm sm:text-base leading-relaxed font-normal mb-8">
                    Sistem pengurusan bersepadu bagi urusan harian guru, barisan pentadbir, dan staf sokongan Sekolah Kebangsaan Mat Kilau.
                </p>

                <!-- Footer Kiri (Moto & Tahun) -->
                <div class="pt-6 border-t border-white/15 flex flex-wrap items-center justify-between gap-4 text-xs text-stone-300">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Sistem Aktif & Terkawal</span>
                    </div>
                    <span>&copy; {{ date('Y') }} SK Mat Kilau</span>
                </div>
            </div>

        </div>

        <!-- ================= BAHAGIAN KANAN: BORANG LOG MASUK (50% SKRIN) ================= -->
        <div class="w-full lg:w-1/2 xl:w-5/12 flex items-center justify-center p-8 sm:p-12 lg:p-16 xl:p-20 bg-white">
            
            <!-- Wrapper Borang (Kekal Kemas Mengikut Had Lebar Ideal) -->
            <div class="w-full max-w-md">

                <!-- Header Borang -->
                <div class="mb-8 sm:mb-10">
                    <h2 class="text-3xl font-extrabold text-stone-900 tracking-tight">Selamat Datang 👋</h2>
                    <p class="text-sm text-stone-500 mt-2">
                        Sila log masuk ke akaun anda untuk mengakses modul dan rekod sekolah.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-800 rounded-r-xl text-xs">
                        {{ session('status') }}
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

                <!-- Form Log Masuk -->
                <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- 1. Input: Emel -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                            Emel Pengguna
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
                                class="w-full pl-11 pr-4 py-3.5 bg-stone-50 border border-stone-200 rounded-xl text-stone-800 placeholder-stone-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white focus:border-transparent transition-all">
                        </div>
                    </div>

                    <!-- 2. Input: Kata Laluan -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                Kata Laluan
                            </label>
                            <a href="{{ route('forgot-password.request') }}" class="text-xs font-semibold text-[#7a1420] hover:text-[#520d15] hover:underline transition">
                                Lupa kata laluan?
                            </a>
                        </div>
                        <div class="relative flex items-center">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-stone-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" stroke-width="1.8"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 11V7a5 5 0 0110 0v4"/>
                                </svg>
                            </div>
                            <input type="password" 
                                   name="password" 
                                   id="password" 
                                   placeholder="••••••••" 
                                   required
                                   class="w-full pl-11 pr-11 py-3.5 bg-stone-50 border border-stone-200 rounded-xl text-stone-800 placeholder-stone-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white focus:border-transparent transition-all">
                            
                            <!-- Toggle Show/Hide Password -->
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-stone-400 hover:text-stone-600 focus:outline-none">
                                <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- 3. Dropdown: Peranan / Jawatan -->
                    <div>
                        <label for="role" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                            Peranan Pengguna
                        </label>
                        <div class="relative flex items-center">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-stone-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <select name="role" 
                                    id="role"
                                    required
                                    class="w-full pl-11 pr-10 py-3.5 bg-stone-50 border border-stone-200 rounded-xl text-stone-700 text-sm appearance-none focus:outline-none focus:ring-2 focus:ring-[#7a1420] focus:bg-white focus:border-transparent transition-all cursor-pointer">
                                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>-- Pilih Peranan Anda --</option>
                                    <option value="ict" {{ old('role') === 'ict' ? 'selected' : '' }}>Staff ICT</option>
                                    <option value="guru" {{ old('role') === 'guru' ? 'selected' : '' }}>Guru</option>
                                    <option value="pk" {{ old('role') === 'pk' ? 'selected' : '' }}>Penolong Kanan</option>
                                    <option value="panitia" {{ old('role') === 'panitia' ? 'selected' : '' }}>Ketua Panitia</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-stone-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Butang Log Masuk -->
                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full py-4 px-6 bg-[#7a1420] hover:bg-[#600f19] active:scale-[0.99] text-white font-bold text-sm tracking-wide rounded-xl shadow-lg shadow-[#7a1420]/30 transition-all duration-200 flex items-center justify-center gap-2">
                            <span>Log Masuk</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Footer Bantuan ICT -->
                <div class="mt-10 text-center border-t border-stone-100 pt-6">
                    <p class="text-xs text-stone-400">
                        Masalah capaian atau akaun terkunci? 
                        <a href="mailto:ict@skmatkilau.edu.my" class="text-[#7a1420] font-bold hover:underline block sm:inline mt-1 sm:mt-0">
                            Hubungi Penyelaras ICT
                        </a>
                    </p>
                </div>

            </div>
        </div>

    </div>

    <!-- Toggle Password JS -->
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
            }
        }
    </script>

</body>
</html>