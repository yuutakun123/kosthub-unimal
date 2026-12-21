<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    @include('partials.theme-head', [
        'title' => 'Dashboard Pemilik Kost - KostHub'
    ])
</head>
<body class="min-h-full flex flex-col bg-[#F8FAFC] dark:bg-[#090B10] text-[#0B0F19] dark:text-[#F8FAFC] antialiased">

    <!-- Navbar -->
    <header class="sticky top-0 z-30 bg-white/95 dark:bg-[#090B10]/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center" aria-label="Beranda KostHub">
                <x-brand-logo size="sm" subtitle="Manajemen Properti Pemilik" />
            </a>

            <!-- Desktop Actions -->
            <div class="hidden md:flex items-center gap-2.5">
                <a href="{{ route('kost.katalog') }}" class="min-h-[40px] inline-flex items-center px-3 py-1.5 text-xs font-bold text-blue-700 dark:text-blue-400 hover:underline">
                    Lihat Peta Katalog
                </a>
                <span class="text-xs bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 font-bold px-3 py-1.5 rounded-full border border-blue-200 dark:border-blue-800">
                    Pemilik: {{ auth()->user()->name }}
                </span>
                <x-theme-toggle />
                <a href="{{ route('profile.edit') }}" class="min-h-[40px] inline-flex items-center px-3 py-1.5 text-xs bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-bold rounded-xl border border-slate-200 dark:border-slate-700 transition">
                    Profil & Sandi
                </a>
                <form method="POST" action="{{ route('logout') }}" data-loading-form>
                    @csrf
                    <button type="submit" data-loading-text="Keluar..." class="min-h-[40px] inline-flex items-center px-3.5 py-1.5 text-xs bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900 font-bold rounded-xl border border-rose-200 dark:border-rose-800 transition">
                        Keluar
                    </button>
                </form>
            </div>

            <!-- Mobile Controls -->
            <div class="flex md:hidden items-center gap-2">
                <x-theme-toggle />
                <button
                    type="button"
                    data-mobile-menu-toggle="pemilik-mobile-menu"
                    aria-expanded="false"
                    aria-controls="pemilik-mobile-menu"
                    aria-label="Buka menu pemilik"
                    class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="pemilik-mobile-menu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-[#111622] px-4 py-4 space-y-2 text-sm">
            <div class="px-2 py-1 text-xs font-bold text-slate-600 dark:text-slate-400">
                Pemilik: {{ auth()->user()->name }}
            </div>
            <a href="{{ route('kost.katalog') }}" class="min-h-[44px] flex items-center px-3 rounded-lg font-semibold text-blue-700 dark:text-blue-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                Lihat Peta Katalog
            </a>
            <a href="{{ route('profile.edit') }}" class="min-h-[44px] flex items-center px-3 rounded-lg font-semibold text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                Profil & Kata Sandi
            </a>
            <form method="POST" action="{{ route('logout') }}" data-loading-form>
                @csrf
                <button type="submit" data-loading-text="Keluar..." class="w-full min-h-[44px] flex items-center justify-center px-3 rounded-lg font-bold bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                    Keluar dari Akun
                </button>
            </form>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        @if(session('status'))
            <div role="status" class="p-4 bg-emerald-50 dark:bg-emerald-950/70 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 rounded-xl text-sm font-semibold">
                {{ session('status') }}
            </div>
        @endif

        @if(session('error'))
            <div role="alert" class="p-4 bg-rose-50 dark:bg-rose-950/70 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 rounded-xl text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="p-4 bg-rose-50 dark:bg-rose-950/70 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 rounded-xl text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $persenTerisi = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100) : 0;
            $persenKosong = 100 - $persenTerisi;
            $circumference = 2 * 3.14159 * 40;
            $dashArrayTerisi = ($persenTerisi / 100) * $circumference;
            $dashOffsetTerisi = $circumference - $dashArrayTerisi;
        @endphp

        <!-- Occupancy Overview Banner -->
        <section class="bg-[#0B0F19] text-white rounded-2xl p-6 sm:p-8 border border-slate-800 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
            <div class="space-y-3 max-w-xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#4482EE] text-black">
                    Sistem Manajemen Properti Kost
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                    Pantau okupansi kamar, tagihan, dan tiket perbaikan dalam satu layar
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    Kelola ketersediaan kamar secara real-time, catat tagihan sewa, listrik, dan air secara digital, serta verifikasi calon penghuni sebelum menempati kamar.
                </p>
                <div class="flex items-center gap-3 flex-wrap pt-1">
                    <span class="text-xs font-bold px-3 py-1.5 rounded-lg bg-emerald-950 text-emerald-300 border border-emerald-800">
                        {{ $kamarKosong }} Kamar Kosong
                    </span>
                    <span class="text-xs font-bold px-3 py-1.5 rounded-lg bg-slate-800 text-blue-300 border border-slate-700">
                        {{ $kamarTerisi }} Kamar Terisi
                    </span>
                </div>
            </div>

            <!-- Occupancy Donut -->
            <div class="flex items-center gap-6 bg-[#111622] p-5 rounded-xl border border-slate-800">
                <div class="relative w-28 h-28 flex items-center justify-center shrink-0">
                    <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
                        <circle cx="50" cy="50" r="40" stroke="#047857" stroke-width="14" fill="transparent" class="opacity-35"/>
                        <circle cx="50" cy="50" r="40" stroke="#4482EE" stroke-width="14" fill="transparent"
                                stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $dashOffsetTerisi }}"
                                stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-xl font-extrabold">{{ $persenTerisi }}%</span>
                        <span class="text-[10px] text-slate-300 uppercase font-bold tracking-wider">Terisi</span>
                    </div>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#4482EE]"></span>
                            <span class="font-bold text-white">Kamar Terisi</span>
                        </div>
                        <p class="text-slate-300 pl-4 font-semibold">{{ $kamarTerisi }} Kamar ({{ $persenTerisi }}%)</p>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="font-bold text-white">Kamar Kosong</span>
                        </div>
                        <p class="text-slate-300 pl-4 font-semibold">{{ $kamarKosong }} Kamar ({{ $persenKosong }}%)</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick Stats -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white dark:bg-[#111622] p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Kost Saya</p>
                <p class="text-3xl font-extrabold text-[#0B0F19] dark:text-white mt-2">{{ $myKosts->count() }}</p>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Properti Terdaftar</p>
            </div>

            <div class="bg-white dark:bg-[#111622] p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Kamar Tersedia</p>
                <p class="text-3xl font-extrabold text-emerald-700 dark:text-emerald-400 mt-2">
                    {{ $kamarKosong }} <span class="text-sm font-semibold text-slate-600 dark:text-slate-400">/ {{ $totalKamar }} Total</span>
                </p>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Siap disewakan</p>
            </div>

            <div class="bg-white dark:bg-[#111622] p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Tagihan Belum Lunas</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 dark:text-amber-400 mt-2">Rp {{ number_format($totalTagihanPending, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Sewa, listrik, & air tertunda</p>
            </div>

            <div class="bg-white dark:bg-[#111622] p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Tiket Komplain</p>
                <p class="text-3xl font-extrabold text-blue-700 dark:text-blue-400 mt-2">{{ $tickets->where('status', '!=', 'selesai')->count() }}</p>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Laporan aktif perlu ditangani</p>
            </div>
        </section>

        <!-- Properti Kost & Registrasi KYC -->
        <section class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-6">
            <div class="border-b border-slate-200 dark:border-slate-800 pb-4">
                <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Properti Kost & Galeri</h2>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Kelola info properti, koordinat peta, berkas verifikasi KYC, dan foto kost.</p>
            </div>

            <!-- Form Tambah Kost Baru -->
            <details class="group bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden"
                     {{ ($errors->any() && (old('nama_kost') || old('alamat') || old('tipe_kost'))) ? 'open' : '' }}>
                <summary class="p-4 bg-white dark:bg-[#111622] hover:bg-slate-50 dark:hover:bg-slate-800/60 border-b border-slate-200 dark:border-slate-800 font-extrabold text-sm text-[#0B0F19] dark:text-white flex items-center justify-between select-none transition">
                    <span class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-blue-600 text-white flex items-center justify-center text-sm font-black">+</span>
                        <span>Daftarkan Properti Kost Baru</span>
                        <span class="text-xs font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/70 px-2.5 py-0.5 rounded-full border border-amber-200 dark:border-amber-800 hidden sm:inline">Verifikasi Admin 3 Lapis</span>
                    </span>
                    <span class="text-xs font-bold text-blue-700 dark:text-blue-400 group-open:rotate-180 transition-transform" aria-hidden="true">▼</span>
                </summary>

                <form method="POST" action="{{ route('pemilik.kosts.store') }}" enctype="multipart/form-data" data-loading-form class="p-5 sm:p-6 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="add-nama-kost" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">
                                Nama Kost <span class="text-rose-700 dark:text-rose-400">*</span>
                            </label>
                            <input id="add-nama-kost" type="text" name="nama_kost" value="{{ old('nama_kost') }}" placeholder="Contoh: Kost Barakah 2 Reuleut"
                                   class="w-full min-h-[40px] text-xs p-2.5 rounded-lg border {{ $errors->has('nama_kost') ? 'border-rose-500 bg-rose-50/30' : 'border-slate-300 dark:border-slate-700' }} bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                            @error('nama_kost')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="add-tipe-kost" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">
                                Tipe Kost (Kategori Syariah) <span class="text-rose-700 dark:text-rose-400">*</span>
                            </label>
                            <select id="add-tipe-kost" name="tipe_kost" class="w-full min-h-[40px] text-xs p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] font-semibold text-slate-900 dark:text-white" required>
                                <option value="putra" {{ old('tipe_kost') === 'putra' ? 'selected' : '' }}>Khusus Mahasiswa Putra</option>
                                <option value="putri" {{ old('tipe_kost') === 'putri' ? 'selected' : '' }}>Khusus Mahasiswi Putri</option>
                            </select>
                            @error('tipe_kost')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="add-no-hp" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">
                                Nomor WhatsApp Pemilik / Pengelola
                            </label>
                            <input id="add-no-hp" type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 628123456789"
                                   class="w-full min-h-[40px] text-xs p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white">
                            <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-1">Nomor untuk dihubungi calon penyewa & penghuni.</p>
                            @error('no_hp')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="add-foto" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">
                                Upload Foto Utama Kost
                            </label>
                            <input id="add-foto" type="file" name="foto" accept="image/jpeg,image/png,image/jpg,image/webp"
                                   class="w-full text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-800 dark:text-slate-200 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                            <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-1">JPG, PNG, WEBP maks. 10MB.</p>
                            @error('foto')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="add-lat" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">
                                Koordinat Latitude <span class="text-slate-600 dark:text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <input id="add-lat" type="text" name="latitude" value="{{ old('latitude', '5.2312') }}" placeholder="5.2312"
                                   class="w-full min-h-[40px] text-xs p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white font-mono">
                            <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-1">Default: 5.2312 (Area Kampus Unimal Reuleut).</p>
                            @error('latitude')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="add-lng" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">
                                Koordinat Longitude <span class="text-slate-600 dark:text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <input id="add-lng" type="text" name="longitude" value="{{ old('longitude', '97.0615') }}" placeholder="97.0615"
                                   class="w-full min-h-[40px] text-xs p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white font-mono">
                            <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-1">Default: 97.0615 (Area Kampus Unimal Reuleut).</p>
                            @error('longitude')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="add-ktp" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">
                                Upload Foto KTP Asli Pemilik <span class="text-rose-700 dark:text-rose-400">*</span>
                            </label>
                            <input id="add-ktp" type="file" name="foto_ktp" accept="image/jpeg,image/png,image/jpg,image/webp,application/pdf"
                                   class="w-full text-xs p-2 rounded-lg border {{ $errors->has('foto_ktp') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700' }} bg-white dark:bg-[#111622] text-slate-800 dark:text-slate-200 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-800 file:text-white" required>
                            <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-1">Disimpan privat untuk audit Admin Unimal (maks. 5MB).</p>
                            @error('foto_ktp')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="add-selfie-ktp" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">
                                Upload Foto Selfie Memegang KTP <span class="text-rose-700 dark:text-rose-400">*</span>
                            </label>
                            <input id="add-selfie-ktp" type="file" name="foto_selfie_ktp" accept="image/jpeg,image/png,image/jpg,image/webp"
                                   class="w-full text-xs p-2 rounded-lg border {{ $errors->has('foto_selfie_ktp') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700' }} bg-white dark:bg-[#111622] text-slate-800 dark:text-slate-200 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-800 file:text-white" required>
                            <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-1">Cocokkan identitas pemilik (JPG, PNG, WEBP maks. 5MB).</p>
                            @error('foto_selfie_ktp')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="add-bukti" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">
                                Upload Bukti Kepemilikan: PBB / Surat Keuchik <span class="text-rose-700 dark:text-rose-400">*</span>
                            </label>
                            <input id="add-bukti" type="file" name="bukti_kepemilikan" accept="image/jpeg,image/png,image/jpg,image/webp,application/pdf"
                                   class="w-full text-xs p-2 rounded-lg border {{ $errors->has('bukti_kepemilikan') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700' }} bg-white dark:bg-[#111622] text-slate-800 dark:text-slate-200 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-700 file:text-white" required>
                            <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-1">Disimpan privat di storage lokal (maks. 5MB).</p>
                            @error('bukti_kepemilikan')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="add-alamat" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">
                            Alamat Lengkap <span class="text-rose-700 dark:text-rose-400">*</span>
                        </label>
                        <input id="add-alamat" type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Contoh: Jl. Kampus Unimal Reuleut, Muara Batu, Aceh Utara"
                               class="w-full min-h-[40px] text-xs p-2.5 rounded-lg border {{ $errors->has('alamat') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700' }} bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                        @error('alamat')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="add-deskripsi" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Deskripsi Fasilitas & Kelebihan Kost</label>
                        <textarea id="add-deskripsi" name="deskripsi" rows="2" placeholder="Jelaskan lingkungan kost, keamanan, aturan malam, dan akses ke kampus..."
                                  class="w-full text-xs p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white">{{ old('deskripsi') }}</textarea>
                    </div>

                    @if(isset($allFacilities) && $allFacilities->count() > 0)
                        <div>
                            <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-2">Fasilitas Tersedia di Kost Ini:</span>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2">
                                @foreach($allFacilities as $fac)
                                    <label for="add-fac-{{ $fac->id }}" class="flex items-center gap-2 p-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#111622] hover:bg-slate-50 dark:hover:bg-slate-800 text-xs select-none transition">
                                        <input id="add-fac-{{ $fac->id }}" type="checkbox" name="facilities[]" value="{{ $fac->id }}"
                                               {{ in_array($fac->id, old('facilities', [])) ? 'checked' : '' }}
                                               class="rounded text-blue-600">
                                        <span class="font-medium text-slate-800 dark:text-slate-200 truncate">{{ $fac->nama }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="pt-2 flex justify-end">
                        <button type="submit" data-loading-text="Mendaftarkan kost..." class="w-full sm:w-auto min-h-[44px] px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm rounded-xl transition">
                            Daftarkan Kost untuk Verifikasi Admin
                        </button>
                    </div>
                </form>
            </details>

            <!-- Daftar Kost Pemilik -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($myKosts as $kost)
                    <article class="border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden bg-[#F8FAFC] dark:bg-[#090B10] flex flex-col">
                        <div class="relative h-44 w-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                            <img src="{{ $kost->foto_url }}" alt="Foto {{ $kost->nama_kost }}" width="640" height="360" loading="lazy" class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 text-[11px] font-bold uppercase px-2.5 py-1 rounded-full text-white {{ $kost->tipe_kost === 'putra' ? 'bg-sky-700' : 'bg-pink-700' }}">
                                Kost {{ ucfirst($kost->tipe_kost) }}
                            </span>
                            <span class="absolute top-3 right-3 text-[11px] font-bold px-2.5 py-1 rounded-full text-white {{ $kost->is_verified ? 'bg-emerald-700' : 'bg-amber-700' }}">
                                {{ $kost->is_verified ? 'Terverifikasi' : 'Menunggu Review' }}
                            </span>
                        </div>

                        <div class="p-4 space-y-2 flex-1">
                            <h3 class="font-extrabold text-[#0B0F19] dark:text-white text-base leading-tight">{{ $kost->nama_kost }}</h3>
                            <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-1">{{ $kost->alamat }}</p>
                            @if($kost->no_hp)
                                <p class="text-xs text-emerald-700 dark:text-emerald-400 font-semibold font-mono">WA: {{ $kost->no_hp }}</p>
                            @endif
                            <div class="flex items-center justify-between text-xs text-slate-700 dark:text-slate-300 pt-1">
                                <span><strong>{{ $kost->rooms->count() }}</strong> Kamar Total</span>
                                <span class="text-emerald-700 dark:text-emerald-400 font-bold">{{ $kost->rooms->where('status', 'tersedia')->count() }} Kosong</span>
                            </div>
                            @if($kost->catatan_verifikasi)
                                <div class="mt-2 p-2.5 rounded-lg border text-xs leading-relaxed {{ $kost->is_verified ? 'bg-emerald-50 dark:bg-emerald-950/60 border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200' : 'bg-amber-50 dark:bg-amber-950/60 border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-200' }}">
                                    <span class="font-bold">{{ $kost->is_verified ? 'Catatan Admin:' : 'Status Audit Admin:' }}</span>
                                    {{ $kost->catatan_verifikasi }}
                                </div>
                            @endif
                        </div>

                        <div class="px-4 pb-4">
                            <details class="group">
                                <summary class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-700 dark:text-blue-400 hover:underline py-1 select-none">
                                    <svg class="w-3.5 h-3.5 transition group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                    <span>Edit Info Kost</span>
                                </summary>
                                <form method="POST" action="{{ route('pemilik.kosts.update', $kost) }}" enctype="multipart/form-data" data-loading-form
                                      class="mt-3 p-4 bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-700 rounded-xl space-y-3 text-xs">
                                    @csrf
                                    @method('PUT')

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label for="edit-nama-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Nama Kost</label>
                                            <input id="edit-nama-{{ $kost->id }}" type="text" name="nama_kost" value="{{ old('nama_kost', $kost->nama_kost) }}"
                                                   class="w-full min-h-[38px] p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white" required>
                                        </div>
                                        <div>
                                            <label for="edit-tipe-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Tipe Kost</label>
                                            <select id="edit-tipe-{{ $kost->id }}" name="tipe_kost" class="w-full min-h-[38px] p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white" required>
                                                <option value="putra" {{ $kost->tipe_kost === 'putra' ? 'selected' : '' }}>Khusus Putra</option>
                                                <option value="putri" {{ $kost->tipe_kost === 'putri' ? 'selected' : '' }}>Khusus Putri</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="edit-hp-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">No. WhatsApp Pemilik</label>
                                            <input id="edit-hp-{{ $kost->id }}" type="text" name="no_hp" value="{{ old('no_hp', $kost->no_hp) }}" placeholder="Contoh: 628123456789"
                                                   class="w-full min-h-[38px] p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white">
                                        </div>
                                        <div>
                                            <label for="edit-foto-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Ganti Foto</label>
                                            <input id="edit-foto-{{ $kost->id }}" type="file" name="foto" accept="image/*"
                                                   class="w-full text-xs text-slate-700 dark:text-slate-300 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:font-semibold file:bg-blue-50 dark:file:bg-blue-950 file:text-blue-700 dark:file:text-blue-300">
                                        </div>
                                        <div>
                                            <label for="edit-lat-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Latitude</label>
                                            <input id="edit-lat-{{ $kost->id }}" type="text" name="latitude" value="{{ old('latitude', $kost->latitude) }}"
                                                   class="w-full min-h-[38px] p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white font-mono" required>
                                        </div>
                                        <div>
                                            <label for="edit-lng-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Longitude</label>
                                            <input id="edit-lng-{{ $kost->id }}" type="text" name="longitude" value="{{ old('longitude', $kost->longitude) }}"
                                                   class="w-full min-h-[38px] p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white font-mono" required>
                                        </div>
                                        <div>
                                            <label for="edit-ktp-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Perbarui Foto KTP</label>
                                            <input id="edit-ktp-{{ $kost->id }}" type="file" name="foto_ktp" accept="image/*,application/pdf"
                                                   class="w-full text-xs text-slate-700 dark:text-slate-300 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:font-semibold file:bg-slate-200 dark:file:bg-slate-800 file:text-slate-800 dark:file:text-slate-200">
                                        </div>
                                        <div>
                                            <label for="edit-selfie-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Perbarui Selfie KTP</label>
                                            <input id="edit-selfie-{{ $kost->id }}" type="file" name="foto_selfie_ktp" accept="image/*"
                                                   class="w-full text-xs text-slate-700 dark:text-slate-300 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:font-semibold file:bg-slate-200 dark:file:bg-slate-800 file:text-slate-800 dark:file:text-slate-200">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label for="edit-bukti-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Perbarui PBB / Surat Keuchik</label>
                                            <input id="edit-bukti-{{ $kost->id }}" type="file" name="bukti_kepemilikan" accept="image/*,application/pdf"
                                                   class="w-full text-xs text-slate-700 dark:text-slate-300 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:font-semibold file:bg-emerald-50 dark:file:bg-emerald-950 file:text-emerald-700 dark:file:text-emerald-300">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="edit-alamat-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Alamat Lengkap</label>
                                        <input id="edit-alamat-{{ $kost->id }}" type="text" name="alamat" value="{{ old('alamat', $kost->alamat) }}"
                                               class="w-full min-h-[38px] p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white" required>
                                    </div>

                                    <div>
                                        <label for="edit-deskripsi-{{ $kost->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Deskripsi</label>
                                        <textarea id="edit-deskripsi-{{ $kost->id }}" name="deskripsi" rows="2"
                                                  class="w-full p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white">{{ old('deskripsi', $kost->deskripsi) }}</textarea>
                                    </div>

                                    <button type="submit" data-loading-text="Menyimpan..." class="w-full min-h-[40px] bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-xl transition">
                                        Simpan Perubahan Info Kost
                                    </button>
                                </form>
                            </details>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-8 text-center text-slate-600 dark:text-slate-400 text-xs">
                        Anda belum mendaftarkan properti kost.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Permohonan Menempati Kamar (Verifikasi Pemilik) -->
        @if(isset($pendingApplications) && $pendingApplications->isNotEmpty())
            <section class="bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-800 rounded-2xl p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-amber-200 dark:border-amber-800/80 pb-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#0B0F19] dark:text-white flex items-center gap-2 flex-wrap">
                            <span>Permohonan Menempati Kamar</span>
                            <span class="bg-amber-100 dark:bg-amber-900 text-amber-800 dark:text-amber-200 text-xs px-2.5 py-0.5 rounded-full font-extrabold">
                                {{ $pendingApplications->count() }} Menunggu Verifikasi
                            </span>
                        </h2>
                        <p class="text-xs text-slate-700 dark:text-slate-300 mt-1">
                            Verifikasi identitas calon penyewa sebelum menyetujui permohonan masuk kamar.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($pendingApplications as $app)
                        <div class="bg-white dark:bg-[#111622] rounded-xl p-4 border border-slate-200 dark:border-slate-800 space-y-3 flex flex-col justify-between">
                            <div class="space-y-2">
                                <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase bg-amber-50 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                    Menunggu Verifikasi
                                </span>
                                <div>
                                    <h3 class="font-extrabold text-[#0B0F19] dark:text-white text-sm">{{ $app->user->name }}</h3>
                                    <p class="text-xs text-slate-600 dark:text-slate-400">{{ $app->user->email }}</p>
                                </div>
                                <div class="text-xs space-y-0.5 pt-2 border-t border-slate-100 dark:border-slate-800">
                                    <p class="font-bold text-[#0B0F19] dark:text-white">{{ $app->room->kost->nama_kost }}</p>
                                    <p class="text-blue-700 dark:text-blue-400 font-semibold">{{ $app->room->nomor_kamar }} • Rp {{ number_format($app->room->harga_bulanan, 0, ',', '.') }}/bln</p>
                                    <p class="text-[11px] text-slate-600 dark:text-slate-400">Diajukan {{ $app->created_at->diffForHumans() }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
                                <form method="POST" action="{{ route('pemilik.applications.approve', $app) }}" data-loading-form class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui {{ $app->user->name }} sebagai penyewa resmi {{ $app->room->nomor_kamar }}?')">
                                    @csrf
                                    <button type="submit" data-loading-text="Menyetujui..." class="w-full min-h-[40px] bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs py-2 rounded-lg transition">
                                        Setujui & Terima
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('pemilik.applications.reject', $app) }}" data-loading-form onsubmit="return confirm('Tolak permohonan menempati kamar dari {{ $app->user->name }}?')">
                                    @csrf
                                    <button type="submit" data-loading-text="Menolak..." class="min-h-[40px] px-3 py-2 bg-rose-50 dark:bg-rose-950/70 hover:bg-rose-100 dark:hover:bg-rose-900 text-rose-700 dark:text-rose-300 font-bold text-xs rounded-lg border border-rose-200 dark:border-rose-800 transition">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Manajemen Kamar + Upgrade F Instant Filter -->
        <section data-filter-root class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800 space-y-4">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Daftar Kamar & Ketersediaan</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Kelola status kamar kosong/terisi, tarif sewa, dan detail kamar.</p>
                    </div>

                    @if($myKosts->isNotEmpty())
                        <details class="w-full sm:w-auto">
                            <summary class="min-h-[40px] bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition inline-flex items-center">
                                + Tambah Kamar Baru
                            </summary>
                            <form method="POST" action="{{ route('pemilik.rooms.store') }}" data-loading-form class="mt-4 p-4 bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-700 rounded-xl space-y-3">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="room-kost-id" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Pilih Kost</label>
                                        <select id="room-kost-id" name="kost_id" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                            @foreach($myKosts as $k)
                                                <option value="{{ $k->id }}">{{ $k->nama_kost }} ({{ $k->tipe_kost }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="room-nomor" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Nomor/Nama Kamar</label>
                                        <input id="room-nomor" type="text" name="nomor_kamar" placeholder="Contoh: Kamar 05" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                    </div>
                                    <div>
                                        <label for="room-harga" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Harga Bulanan (Rp)</label>
                                        <input id="room-harga" type="number" name="harga_bulanan" placeholder="Contoh: 500000" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                    </div>
                                    <div>
                                        <label for="room-status" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Status Awal</label>
                                        <select id="room-status" name="status" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                            <option value="tersedia">Tersedia (Kosong)</option>
                                            <option value="terisi">Terisi</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label for="room-desc" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Keterangan Kamar</label>
                                    <input id="room-desc" type="text" name="deskripsi" placeholder="Lantai 2, dekat balkon" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white">
                                </div>
                                <button type="submit" data-loading-text="Menyimpan..." class="w-full min-h-[40px] bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs py-2 rounded-lg transition">
                                    Simpan Kamar
                                </button>
                            </form>
                        </details>
                    @endif
                </div>

                <!-- Quick Filters (Upgrade F) -->
                @if($rooms->isNotEmpty())
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <button type="button" data-filter-btn="all" aria-pressed="true" class="min-h-[36px] px-3 py-1 text-xs font-bold rounded-lg border border-blue-600 bg-blue-600 text-white">Semua</button>
                            <button type="button" data-filter-btn="tersedia" aria-pressed="false" class="min-h-[36px] px-3 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Tersedia</button>
                            <button type="button" data-filter-btn="terisi" aria-pressed="false" class="min-h-[36px] px-3 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Terisi</button>
                        </div>
                        <div class="flex items-center gap-2">
                            <label for="filter-room-search" class="sr-only">Cari kamar atau kost</label>
                            <input id="filter-room-search" type="search" data-filter-search placeholder="Cari kamar atau kost..." class="min-h-[36px] text-xs px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white">
                            <span data-filter-count class="text-xs text-slate-600 dark:text-slate-400 font-semibold whitespace-nowrap">{{ $rooms->count() }} ditampilkan</span>
                        </div>
                    </div>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm text-left">
                    <thead class="bg-[#F1F5F9] dark:bg-[#181F30] text-slate-700 dark:text-slate-300 uppercase text-xs font-bold">
                        <tr>
                            <th class="py-3 px-4">Kost</th>
                            <th class="py-3 px-4">Nomor Kamar</th>
                            <th class="py-3 px-4">Harga / Bulan</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Catatan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($rooms as $room)
                            <tr data-filter-item data-status="{{ $room->status }}" data-search="{{ $room->kost->nama_kost }} {{ $room->nomor_kamar }} {{ $room->deskripsi }}" class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                                <td class="py-3 px-4 font-bold text-[#0B0F19] dark:text-white text-xs">{{ $room->kost->nama_kost }}</td>
                                <td class="py-3 px-4 font-extrabold text-[#0B0F19] dark:text-white">{{ $room->nomor_kamar }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-700 dark:text-slate-300">Rp {{ number_format($room->harga_bulanan, 0, ',', '.') }}</td>
                                <td class="py-3 px-4">
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $room->status === 'tersedia' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/70 dark:text-emerald-300 dark:border-emerald-800' : 'bg-slate-100 text-slate-700 border border-slate-300 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700' }}">
                                        {{ $room->status === 'tersedia' ? 'Tersedia' : 'Terisi' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600 dark:text-slate-400 max-w-[160px] truncate">{{ $room->deskripsi ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                        <form method="POST" action="{{ route('pemilik.rooms.status', $room) }}" data-loading-form class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="{{ $room->status === 'tersedia' ? 'terisi' : 'tersedia' }}">
                                            <button type="submit" data-loading-text="..." class="min-h-[36px] text-xs font-bold px-2.5 py-1 rounded-lg border {{ $room->status === 'tersedia' ? 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-800 dark:bg-amber-950/60 dark:text-amber-300' : 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' }} transition whitespace-nowrap">
                                                {{ $room->status === 'tersedia' ? 'Tandai Terisi' : 'Tandai Tersedia' }}
                                            </button>
                                        </form>

                                        <button type="button"
                                                onclick="document.getElementById('edit-room-{{ $room->id }}').classList.toggle('hidden')"
                                                class="min-h-[36px] text-xs font-bold px-2.5 py-1 rounded-lg border border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 transition whitespace-nowrap">
                                            Edit
                                        </button>

                                        @if($room->status !== 'terisi')
                                            <form method="POST" action="{{ route('pemilik.rooms.destroy', $room) }}" data-loading-form class="inline"
                                                  onsubmit="return confirm('Hapus kamar {{ $room->nomor_kamar }}? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" data-loading-text="..." class="min-h-[36px] text-xs font-bold px-2.5 py-1 rounded-lg border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 transition whitespace-nowrap">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <tr id="edit-room-{{ $room->id }}" class="hidden bg-[#F8FAFC] dark:bg-[#090B10]">
                                <td colspan="6" class="px-4 py-4">
                                    <form method="POST" action="{{ route('pemilik.rooms.update', $room) }}" data-loading-form
                                          class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end text-xs">
                                        @csrf
                                        @method('PUT')
                                        <div>
                                            <label for="edit-room-no-{{ $room->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Nomor / Nama Kamar</label>
                                            <input id="edit-room-no-{{ $room->id }}" type="text" name="nomor_kamar" value="{{ old('nomor_kamar', $room->nomor_kamar) }}"
                                                   class="w-full min-h-[38px] p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                        </div>
                                        <div>
                                            <label for="edit-room-price-{{ $room->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Harga Bulanan (Rp)</label>
                                            <input id="edit-room-price-{{ $room->id }}" type="number" name="harga_bulanan" value="{{ old('harga_bulanan', $room->harga_bulanan) }}"
                                                   class="w-full min-h-[38px] p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                        </div>
                                        <div>
                                            <label for="edit-room-desc-{{ $room->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Keterangan Kamar</label>
                                            <input id="edit-room-desc-{{ $room->id }}" type="text" name="deskripsi" value="{{ old('deskripsi', $room->deskripsi) }}"
                                                   class="w-full min-h-[38px] p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white">
                                        </div>
                                        <div class="flex items-end gap-2">
                                            <button type="submit" data-loading-text="Menyimpan..." class="flex-1 min-h-[38px] bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg transition text-xs whitespace-nowrap">
                                                Simpan
                                            </button>
                                            <button type="button"
                                                    onclick="document.getElementById('edit-room-{{ $room->id }}').classList.add('hidden')"
                                                    class="min-h-[38px] px-3 py-2 bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-200 font-bold rounded-lg text-xs transition">
                                                Tutup
                                            </button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-600 dark:text-slate-400 text-sm">
                                    Belum ada data kamar terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div data-filter-empty class="hidden py-6 text-center text-xs text-slate-600 dark:text-slate-400">
                    Tidak ada kamar yang sesuai dengan filter.
                </div>
            </div>
        </section>

        <!-- Tagihan & Tiket Komplain -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Tagihan (Billings) -->
            <section data-filter-root class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 flex flex-col space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-200 dark:border-slate-800">
                    <div>
                        <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Tagihan Sewa, Listrik & Air</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Pencatatan tagihan digital terpadu</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if($billings->where('status', 'lunas')->count() > 0)
                            <form method="POST" action="{{ route('pemilik.billings.clear-paid') }}" data-loading-form class="inline" onsubmit="return confirm('Hapus seluruh ({{ $billings->where('status', 'lunas')->count() }}) riwayat tagihan yang sudah lunas?')">
                                @csrf
                                <button type="submit" data-loading-text="Menghapus..." class="min-h-[38px] text-xs font-bold bg-rose-50 dark:bg-rose-950/60 hover:bg-rose-100 dark:hover:bg-rose-900 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800 px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                                    Hapus Lunas ({{ $billings->where('status', 'lunas')->count() }})
                                </button>
                            </form>
                        @endif

                        @if($rooms->isNotEmpty())
                            <details class="relative">
                                <summary class="min-h-[38px] text-xs font-bold bg-emerald-700 hover:bg-emerald-800 text-white px-3.5 py-1.5 rounded-lg transition inline-flex items-center whitespace-nowrap">
                                    + Catat Tagihan
                                </summary>
                                <form method="POST" action="{{ route('pemilik.billings.store') }}" data-loading-form class="mt-3 p-4 bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-700 rounded-xl space-y-3">
                                    @csrf
                                    <div>
                                        <label for="bill-room-id" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Pilih Kamar</label>
                                        <select id="bill-room-id" name="room_id" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                            @foreach($rooms as $r)
                                                <option value="{{ $r->id }}">{{ $r->kost->nama_kost }} - {{ $r->nomor_kamar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                        <div>
                                            <label for="bill-jenis" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Jenis Tagihan</label>
                                            <select id="bill-jenis" name="jenis_tagihan" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                                <option value="sewa">Sewa Kamar</option>
                                                <option value="listrik">Listrik</option>
                                                <option value="air">Air</option>
                                                <option value="lainnya">Lainnya</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="bill-nominal" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Nominal (Rp)</label>
                                            <input id="bill-nominal" type="number" name="nominal" placeholder="500000" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                        </div>
                                        <div>
                                            <label for="bill-status" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Status Awal</label>
                                            <select id="bill-status" name="status" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white">
                                                <option value="belum_lunas">Belum Lunas</option>
                                                <option value="lunas">Lunas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="bill-tempo" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Jatuh Tempo</label>
                                        <input id="bill-tempo" type="date" name="jatuh_tempo" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                    </div>
                                    <div>
                                        <label for="bill-ket" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Keterangan</label>
                                        <input id="bill-ket" type="text" name="keterangan" placeholder="Periode bulan berjalan" class="w-full min-h-[38px] text-xs p-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white">
                                    </div>
                                    <button type="submit" data-loading-text="Menyimpan..." class="w-full min-h-[40px] bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs py-2 rounded-lg transition">
                                        Simpan Tagihan
                                    </button>
                                </form>
                            </details>
                        @endif
                    </div>
                </div>

                @if($billings->isNotEmpty())
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <div class="flex items-center gap-1.5">
                            <button type="button" data-filter-btn="all" aria-pressed="true" class="min-h-[34px] px-2.5 py-1 text-xs font-bold rounded-lg border border-blue-600 bg-blue-600 text-white">Semua</button>
                            <button type="button" data-filter-btn="belum_lunas" aria-pressed="false" class="min-h-[34px] px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Belum Lunas</button>
                            <button type="button" data-filter-btn="lunas" aria-pressed="false" class="min-h-[34px] px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Lunas</button>
                        </div>
                        <span data-filter-count class="text-xs text-slate-600 dark:text-slate-400 font-semibold">{{ $billings->count() }} ditampilkan</span>
                    </div>
                @endif

                <div class="overflow-y-auto max-h-96 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($billings as $bill)
                        <div data-filter-item data-status="{{ $bill->status }}" class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between text-xs gap-3">
                            <div class="space-y-0.5">
                                <div class="font-bold text-[#0B0F19] dark:text-white text-sm flex items-center gap-2 flex-wrap">
                                    <span>{{ $bill->room->kost->nama_kost }} • {{ $bill->room->nomor_kamar }}</span>
                                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full uppercase {{ $bill->status === 'lunas' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/70 dark:text-emerald-300 dark:border-emerald-800' : 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/70 dark:text-amber-300 dark:border-amber-800' }}">
                                        {{ $bill->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}
                                    </span>
                                </div>
                                <div class="text-slate-600 dark:text-slate-400 capitalize">
                                    Tagihan: <strong class="text-slate-800 dark:text-slate-200">{{ $bill->jenis_tagihan }}</strong> • Tempo: {{ $bill->jatuh_tempo->format('d M Y') }}
                                </div>
                                @if($bill->user)
                                    <div class="text-xs text-blue-700 dark:text-blue-400 font-semibold">Penyewa: {{ $bill->user->name }}</div>
                                @endif
                                @if($bill->keterangan)
                                    <div class="text-xs text-slate-600 dark:text-slate-400 italic">{{ $bill->keterangan }}</div>
                                @endif
                            </div>

                            <div class="text-left sm:text-right shrink-0 space-y-2">
                                <div class="font-extrabold text-[#0B0F19] dark:text-white text-base">Rp {{ number_format($bill->nominal, 0, ',', '.') }}</div>
                                <div class="flex items-center gap-1.5 justify-start sm:justify-end flex-wrap">
                                    <form method="POST" action="{{ route('pemilik.billings.status', $bill) }}" class="inline">
                                        @csrf
                                        <label for="bill-status-sel-{{ $bill->id }}" class="sr-only">Ubah status tagihan</label>
                                        <select id="bill-status-sel-{{ $bill->id }}" name="status" onchange="this.form.submit()" class="min-h-[34px] text-xs font-bold py-1 px-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#090B10] text-slate-900 dark:text-white">
                                            <option value="belum_lunas" {{ $bill->status === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                            <option value="lunas" {{ $bill->status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                                        </select>
                                    </form>

                                    @if($bill->status !== 'lunas')
                                        <form method="POST" action="{{ route('pemilik.billings.status', $bill) }}" data-loading-form class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="lunas">
                                            <button type="submit" data-loading-text="..." class="min-h-[34px] text-xs font-bold px-2.5 py-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white transition">
                                                Tandai Lunas
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('pemilik.billings.destroy', $bill) }}" data-loading-form class="inline" onsubmit="return confirm('Hapus riwayat tagihan lunas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" data-loading-text="..." class="min-h-[34px] text-xs font-bold px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-600 dark:text-slate-400 text-xs">Belum ada riwayat tagihan.</div>
                    @endforelse
                    <div data-filter-empty class="hidden py-6 text-center text-xs text-slate-600 dark:text-slate-400">
                        Tidak ada tagihan pada status yang dipilih.
                    </div>
                </div>
            </section>

            <!-- Tiket Komplain Kerusakan -->
            <section data-filter-root class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 flex flex-col space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                    <div>
                        <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Tiket Komplain Fasilitas</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Laporan kerusakan fasilitas dari penghuni kost</p>
                    </div>
                    <span class="text-xs bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 font-bold px-2.5 py-1 rounded-full border border-blue-200 dark:border-blue-800">
                        {{ $tickets->count() }} Laporan
                    </span>
                </div>

                @if($tickets->isNotEmpty())
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <button type="button" data-filter-btn="all" aria-pressed="true" class="min-h-[34px] px-2.5 py-1 text-xs font-bold rounded-lg border border-blue-600 bg-blue-600 text-white">Semua</button>
                            <button type="button" data-filter-btn="menunggu" aria-pressed="false" class="min-h-[34px] px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Menunggu</button>
                            <button type="button" data-filter-btn="diproses" aria-pressed="false" class="min-h-[34px] px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Diproses</button>
                            <button type="button" data-filter-btn="selesai" aria-pressed="false" class="min-h-[34px] px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Selesai</button>
                        </div>
                        <span data-filter-count class="text-xs text-slate-600 dark:text-slate-400 font-semibold">{{ $tickets->count() }} ditampilkan</span>
                    </div>
                @endif

                <div class="overflow-y-auto max-h-96 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($tickets as $t)
                        <div data-filter-item data-status="{{ $t->status }}" class="py-3.5 text-xs space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h3 class="font-bold text-[#0B0F19] dark:text-white text-sm">{{ $t->judul }}</h3>
                                    <p class="text-slate-600 dark:text-slate-400">{{ $t->room->kost->nama_kost }} • {{ $t->room->nomor_kamar }} • {{ $t->user->name ?? 'Penyewa' }}</p>
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase shrink-0 {{ $t->status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/70 dark:text-emerald-300 dark:border-emerald-800' : ($t->status === 'diproses' ? 'bg-sky-100 text-sky-700 border border-sky-200 dark:bg-sky-950/70 dark:text-sky-300 dark:border-sky-800' : 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/70 dark:text-amber-300 dark:border-amber-800') }}">
                                    {{ $t->status }}
                                </span>
                            </div>

                            <p class="text-slate-700 dark:text-slate-300 leading-relaxed">"{{ $t->deskripsi }}"</p>

                            <div class="flex items-center justify-between pt-1">
                                <span class="text-[11px] text-slate-600 dark:text-slate-400">{{ $t->created_at->diffForHumans() }}</span>
                                <form method="POST" action="{{ route('pemilik.tickets.status', $t) }}" class="flex items-center gap-1.5">
                                    @csrf
                                    <label for="ticket-status-{{ $t->id }}" class="sr-only">Ubah status tiket</label>
                                    <select id="ticket-status-{{ $t->id }}" name="status" onchange="this.form.submit()" class="min-h-[34px] text-xs px-2 py-1 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#090B10] text-slate-900 dark:text-white font-semibold">
                                        <option value="menunggu" {{ $t->status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="diproses" {{ $t->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="selesai" {{ $t->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-600 dark:text-slate-400 text-xs">Belum ada tiket komplain kerusakan.</div>
                    @endforelse
                    <div data-filter-empty class="hidden py-6 text-center text-xs text-slate-600 dark:text-slate-400">
                        Tidak ada tiket pada status yang dipilih.
                    </div>
                </div>
            </section>
        </div>
    </main>
    <x-presenter-dock />
</body>
</html>
