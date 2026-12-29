@php
    $role = strtolower(trim(Auth::user()->role ?? 'guru'));
    $layout = match($role) {
        'pk', 'penolong kanan'     => 'layouts.pk.index',
        'panitia', 'ketua panitia' => 'layouts.panitia.index',
        'ict', 'admin'             => 'layouts.ict.indexict',
        default                    => 'layouts.guru.indexguru',
    };
@endphp

@extends($layout)

@section('title', 'Profil Pengguna - SK Mat Kilau')
@section('breadcrumb', 'Pengurusan Profil')

@section('content')
<main class="flex-1 p-4 sm:p-8 space-y-6">

    <!-- Notifikasi Berjaya Kemaskini Profil -->
    @if (session('status') === 'profile-updated' || session('success'))
        <div role="status"
             class="flex items-center justify-between p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold shadow-sm transition">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') ?? 'Maklumat profil anda telah berjaya dikemas kini.' }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-base leading-none">&times;</button>
        </div>
    @endif

    <!-- Notifikasi Berjaya Tukar Kata Laluan -->
    @if (session('status') === 'password-updated')
        <div role="status"
             class="flex items-center justify-between p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold shadow-sm transition">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Kata laluan anda telah berjaya ditukar!</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-base leading-none">&times;</button>
        </div>
    @endif

    <!-- ============================================================== -->
    <!-- 1. KAD BANNER HEADER PROFIL (IDENTITI RASMI)                   -->
    <!-- ============================================================== -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-8 shadow-sm relative overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center gap-6">
            <!-- Avatar / Inisial Pengguna -->
            <div class="relative shrink-0">
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-3xl bg-gradient-to-br from-[#4a0d13] to-[#7a1420] text-white flex items-center justify-center font-black text-2xl sm:text-3xl shadow-lg shadow-[#7a1420]/20 border-2 border-white">
                    {{ strtoupper(substr(Auth::user()->name ?? 'CG', 0, 2)) }}
                </div>
            </div>

            <!-- Butiran Ringkas Guru -->
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 truncate">
                        {{ Auth::user()->name ?? 'Pengguna' }}
                    </h1>
                    
                    <!-- Lencana Peranan Dinamik -->
                    @if(in_array($role, ['panitia', 'ketua panitia']))
                        <span class="px-3 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                            Ketua Panitia
                        </span>
                    @elseif(in_array($role, ['pk', 'penolong kanan']))
                        <span class="px-3 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 border border-purple-300">
                            Penolong Kanan
                        </span>
                    @elseif(in_array($role, ['ict', 'admin']))
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-300">
                            Penyelaras ICT / Admin
                        </span>
                    @else
                        <span class="px-3 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-[#7a1420] border border-rose-300">
                            Guru Akademik
                        </span>
                    @endif
                </div>

                <p class="text-xs text-stone-500">
                    {{ Auth::user()->email ?? 'emel@moe.edu.my' }} &bull; SK Mat Kilau, Kuantan
                </p>

                <!-- Maklumat Pantas Bertugas -->
                <div class="flex flex-wrap items-center gap-4 mt-4 text-[11px] text-stone-600 font-medium">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Gred Jawatan: <strong class="text-stone-900">{{ Auth::user()->gred_dg ?? Auth::user()->gred ?? '-' }}</strong></span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Status Akaun: <strong class="text-emerald-700">Aktif &amp; Sah</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- 2. GRID DUA LAJUR: MAKLUMAT PERIBADI (KIRI) & KESELAMATAN (KANAN)-->
    <!-- ============================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- BORANG 1: KEMASKINI MAKLUMAT PERIBADI (7 LAJUR) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm">
            <div class="pb-4 mb-5 border-b border-stone-100">
                <h3 class="font-extrabold text-base text-stone-900">Maklumat Peribadi &amp; Perkhidmatan</h3>
                <p class="text-xs text-stone-400 mt-0.5">Kemaskini butiran peribadi untuk rekod perhubungan portal akademik.</p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <!-- Nama Penuh -->
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Nama Penuh Seperti Kad Pengenalan</label>
                    <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required
                           class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
                    @error('name')
                        <p class="text-[10px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Emel & No Telefon -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Alamat Emel Rasmi</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required
                               class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
                        @error('email')
                            <p class="text-[10px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Nombor Telefon Bimbit</label>
                        <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone ?? '') }}" placeholder="Cth: 012-3456789"
                               class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
                    </div>
                </div>

                <!-- Peranan & Mata Pelajaran (Read-only Info) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-stone-50 border border-stone-100">
                    <div>
                        <span class="block text-[10px] font-bold text-stone-400 uppercase">Peranan Utama</span>
                        <span class="text-xs font-bold text-stone-800 capitalize">{{ Auth::user()->role ?? 'Guru' }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-stone-400 uppercase">Sekolah / Lokasi</span>
                        <span class="text-xs font-bold text-stone-800">SK Mat Kilau (CBA4092)</span>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#7a1420] hover:bg-[#590e18] text-white text-xs font-bold transition shadow-md shadow-[#7a1420]/20 cursor-pointer">
                        Simpan Maklumat
                    </button>
                </div>
            </form>
        </div>

        <!-- BORANG 2: KESELAMATAN & TUKAR KATA LALUAN (5 LAJUR) -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-stone-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
            <div>
                <div class="pb-4 mb-5 border-b border-stone-100">
                    <h3 class="font-extrabold text-base text-stone-900">Keselamatan Kata Laluan</h3>
                    <p class="text-xs text-stone-400 mt-0.5">Pastikan kata laluan anda kukuh dan tidak dikongsi dengan sesiapa.</p>
                </div>

                @if (session('status') === 'password-updated')
                    <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold">
                        Kata laluan anda berjaya ditukar.
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Kata Laluan Semasa -->
                    <div>
                        <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Kata Laluan Semasa</label>
                        <input type="password" name="current_password" required placeholder="••••••••"
                               class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
                        @error('current_password', 'updatePassword')
                            <p class="text-[10px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kata Laluan Baharu -->
                    <div>
                        <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Kata Laluan Baharu</label>
                        <input type="password" name="password" minlength="8" required placeholder="Minimum 8 aksara"
                               class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
                        @error('password', 'updatePassword')
                            <p class="text-[10px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sahkan Kata Laluan Baharu -->
                    <div>
                        <label class="block text-[11px] font-bold text-stone-700 uppercase mb-1">Ulang Kata Laluan Baharu</label>
                        <input type="password" name="password_confirmation" minlength="8" required placeholder="Ulang kata laluan"
                               class="w-full text-xs rounded-xl border border-stone-200 p-2.5 focus:border-[#7a1420] outline-none bg-stone-50/50">
                    </div>

                    <div class="p-3 rounded-xl bg-amber-50/60 border border-amber-200/60 text-[10px] text-amber-900 leading-relaxed">
                        💡 <strong>Tip Keselamatan:</strong> Gunakan gabungan huruf besar, huruf kecil, nombor, dan simbol untuk keselamatan akaun yang maksimum.
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-stone-900 hover:bg-black text-white text-xs font-bold transition shadow-sm cursor-pointer">
                            Kemas Kini Kata Laluan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</main>
@endsection