<!DOCTYPE html>
<html lang="ms" class="h-full bg-stone-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muat Naik DSKP Baharu - Penolong Kanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="min-h-full flex flex-col text-stone-800">

    <!-- SIDEBAR -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-[#3d080e] via-[#4a0d13] to-[#240407] text-white flex flex-col justify-between transition-transform duration-300 -translate-x-full lg:translate-x-0 shadow-2xl border-r border-stone-800">
        <div class="flex-1 overflow-y-auto">
            <div class="p-6 border-b border-white/10 flex items-center gap-3.5">
                <div class="p-2 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shrink-0">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto object-contain">
                </div>
                <div>
                    <h2 class="font-extrabold text-sm tracking-wide text-white uppercase">SK MAT KILAU</h2>
                    <span class="inline-block px-2.5 py-0.5 bg-rose-500/20 text-rose-200 border border-rose-300/20 text-[10px] font-bold rounded-full">Portal Penolong Kanan</span>
                </div>
            </div>
            <div class="px-4 py-4 space-y-1.5">
                <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-rose-300/70">Menu Pengurusan & Semakan</p>
                <a href="{{ url('/pk/dashboard') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-rose-100/80 hover:text-white hover:bg-white/10 transition font-medium">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="text-sm">Dashboard Utama</span>
                </a>
                <a href="{{ route('erph.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-rose-100/80 hover:text-white hover:bg-white/10 transition font-medium">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="text-sm">Semakan e-RPH</span>
                </a>
                <a href="{{ url('/pk/rpt') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-rose-100/80 hover:text-white hover:bg-white/10 transition font-medium">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2"/></svg>
                    <span class="text-sm">Semakan RPT</span>
                </a>
                <a href="{{ url('/pk/pbd') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-rose-100/80 hover:text-white hover:bg-white/10 transition font-medium">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span class="text-sm">Rekod PBD</span>
                </a>
                <a href="{{ url('/pk/uasa') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-rose-100/80 hover:text-white hover:bg-white/10 transition font-medium">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    <span class="text-sm">Rekod UASA</span>
                </a>
                <a href="{{ url('/pk/dskp') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl bg-white/15 text-white font-semibold transition border border-white/10 shadow-sm">
                    <svg class="w-5 h-5 shrink-0 text-rose-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span class="text-sm">Rujukan DSKP</span>
                </a>
            </div>
        </div>
        <div class="p-4 border-t border-white/10 bg-black/20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#7a1420] border border-rose-300/30 flex items-center justify-center font-bold text-white text-sm">PK</div>
                <div>
                    <p class="text-xs font-bold text-white truncate max-w-[120px]">{{ Auth::user()->name ?? 'Penolong Kanan' }}</p>
                    <p class="text-[10px] text-rose-200/80">Pentadbiran</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="p-2 text-stone-400 hover:text-rose-300"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg></button>
            </form>
        </div>
    </aside>

    <!-- CONTENT -->
    <div class="lg:pl-72 flex flex-col flex-1">
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-stone-200 px-4 sm:px-8 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3 sm:gap-4">
                <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="p-2 text-stone-600 rounded-xl lg:hidden"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
                <a href="{{ url('/pk/dskp') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-stone-200 bg-stone-50 hover:bg-[#7a1420] hover:text-white text-stone-700 text-xs font-bold transition shadow-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg><span>Kembali</span></a>
                <div class="hidden sm:flex items-center gap-2 text-xs text-stone-400 font-medium border-l border-stone-200 pl-4">
                    <span>Portal Penolong Kanan</span>
                    <svg class="w-3.5 h-3.5 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span>DSKP</span>
                    <svg class="w-3.5 h-3.5 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-[#7a1420] font-bold">Muat Naik Baharu</span>
                </div>
            </div>
            <span class="text-xs font-semibold px-3 py-1.5 bg-stone-100 rounded-xl text-stone-700">{{ date('d M Y') }}</span>
        </header>

        <main class="flex-1 p-4 sm:p-8 max-w-4xl mx-auto w-full space-y-6">
            <div class="border-b border-stone-200 pb-4">
                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900">Borang Muat Naik DSKP Baharu</h1>
                <p class="text-xs text-stone-500 mt-1">Sila lengkapkan butiran kurikulum dan muat naik fail rasmi DSKP.</p>
            </div>

            <!-- BORANG UPLOAD DSKP (PAGE BERASINGAN) -->
            <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-8">
                <form action="#" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Tahun -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Tahun <span class="text-red-500">*</span></label>
                            <select name="tahun" required class="w-full text-xs rounded-xl border border-stone-200 p-3 focus:border-[#7a1420] outline-none bg-stone-50">
                                <option value="">Pilih Tahun</option>
                                <option value="1">Tahun 1</option>
                                <option value="2">Tahun 2</option>
                                <option value="3">Tahun 3</option>
                                <option value="4">Tahun 4</option>
                                <option value="5">Tahun 5</option>
                                <option value="6">Tahun 6</option>
                            </select>
                        </div>

                        <!-- Mata Pelajaran -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Mata Pelajaran <span class="text-red-500">*</span></label>
                            <input type="text" name="matapelajaran" placeholder="cth: Sains SK" required class="w-full text-xs rounded-xl border border-stone-200 p-3 focus:border-[#7a1420] outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <!-- Kod Subjek -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Kod Subjek <span class="text-red-500">*</span></label>
                            <input type="text" name="kod_subjek" placeholder="cth: SN01" required class="w-full text-xs rounded-xl border border-stone-200 p-3 focus:border-[#7a1420] outline-none">
                        </div>

                        <!-- Versi Dokumen -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Versi Dokumen <span class="text-red-500">*</span></label>
                            <input type="text" name="versi" placeholder="cth: KSSR Semakan 2017" required class="w-full text-xs rounded-xl border border-stone-200 p-3 focus:border-[#7a1420] outline-none">
                        </div>

                        <!-- Tarikh Kemaskini -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Tarikh Kemaskini <span class="text-red-500">*</span></label>
                            <input type="date" name="tarikh_kemaskini" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border border-stone-200 p-3 focus:border-[#7a1420] outline-none">
                        </div>
                    </div>

                    <!-- Keterangan -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Keterangan Dokumen</label>
                        <textarea name="keterangan" rows="3" placeholder="Nyatakan sebarang catatan mengenai standard kurikulum ini..." class="w-full text-xs rounded-xl border border-stone-200 p-3 focus:border-[#7a1420] outline-none"></textarea>
                    </div>

                    <!-- Muat Naik Dokumen -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Muat Naik Dokumen (PDF Sahaja) <span class="text-red-500">*</span></label>
                        <input type="file" name="dokumen_dskp" accept=".pdf" required class="w-full text-xs rounded-xl border border-stone-200 p-2.5 text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-[#7a1420] hover:file:bg-rose-100">
                    </div>

                    <!-- BUTANG: UPLOAD, RESET, BATAL -->
                    <div class="pt-6 border-t border-stone-100 flex items-center justify-end gap-3">
                        <!-- Batal -->
                        <a href="{{ url('/pk/dskp') }}" class="px-5 py-2.5 rounded-xl border border-stone-200 text-stone-600 text-xs font-bold hover:bg-stone-100 transition">
                            Batal
                        </a>
                        <!-- Reset -->
                        <button type="reset" class="px-5 py-2.5 rounded-xl border border-stone-200 text-stone-600 text-xs font-bold hover:bg-stone-100 transition">
                            Reset
                        </button>
                        <!-- Upload -->
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#7a1420] text-white text-xs font-bold hover:bg-[#590e18] shadow-md shadow-[#7a1420]/20 transition flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Upload DSKP</span>
                        </button>
                    </div>

                </form>
            </div>
        </main>
    </div>

</body>
</html>