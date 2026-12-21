<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    @include('partials.theme-head', [
        'title' => 'KostHub: Cari & Kelola Kost Kampus Universitas Malikussaleh',
        'description' => 'Platform katalog kost terverifikasi di sekitar Unimal Reuleut dan Lhokseumawe dengan peta GIS Leaflet.js, pemisahan Syariah putra dan putri, serta manajemen tagihan digital.'
    ])
</head>
<body class="min-h-full flex flex-col bg-[#F8FAFC] dark:bg-[#090B10] text-[#0B0F19] dark:text-[#F8FAFC] antialiased">

    <x-brand-intro />

    <!-- Sticky Header (Backdrop-blur #1 of R-10 budget) -->
    <header class="sticky top-0 z-40 bg-white/95 dark:bg-[#090B10]/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-h-[44px]" aria-label="Beranda KostHub">
                <x-brand-logo subtitle="Hunian Kampus Unimal" />
            </a>

            <!-- Desktop Navigation -->
            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-6 text-sm font-semibold text-slate-700 dark:text-slate-300">
                <a href="#pencarian" class="hover:text-blue-700 dark:hover:text-blue-400 transition py-2">Pencarian</a>
                <a href="#keunggulan" class="hover:text-blue-700 dark:hover:text-blue-400 transition py-2">Keunggulan</a>
                <a href="#katalog" class="hover:text-blue-700 dark:hover:text-blue-400 transition py-2">Katalog Kost</a>
                @if(isset($roommates) && $roommates->isNotEmpty())
                    <a href="#komunitas" class="hover:text-blue-700 dark:hover:text-blue-400 transition py-2">Teman Sekamar</a>
                @endif
                <a href="{{ route('kost.katalog') }}" class="hover:text-blue-700 dark:hover:text-blue-400 transition py-2">Peta GIS</a>
            </nav>

            <!-- Desktop & Mobile Actions -->
            <div class="flex items-center gap-2 sm:gap-3">
                <x-theme-toggle />

                @auth
                    <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl transition">
                        Dashboard ({{ ucfirst(auth()->user()->role) }})
                    </a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-900 dark:text-white font-semibold text-sm rounded-xl transition">
                            Daftar
                        </a>
                    @endif
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl transition">
                        Masuk
                    </a>
                @endauth

                <!-- Mobile Menu Toggle -->
                <button
                    type="button"
                    data-mobile-menu-toggle="home-mobile-menu"
                    aria-expanded="false"
                    aria-controls="home-mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="home-mobile-menu" class="hidden lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-[#111622] px-4 py-4 space-y-2">
            <nav aria-label="Navigasi Mobile" class="flex flex-col space-y-1 text-sm font-semibold">
                <a href="#pencarian" class="min-h-[44px] flex items-center px-3 rounded-lg text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Pencarian Kost</a>
                <a href="#keunggulan" class="min-h-[44px] flex items-center px-3 rounded-lg text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Keunggulan Platform</a>
                <a href="#katalog" class="min-h-[44px] flex items-center px-3 rounded-lg text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Katalog Kost</a>
                @if(isset($roommates) && $roommates->isNotEmpty())
                    <a href="#komunitas" class="min-h-[44px] flex items-center px-3 rounded-lg text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Teman Sekamar</a>
                @endif
                <a href="{{ route('kost.katalog') }}" class="min-h-[44px] flex items-center px-3 rounded-lg text-blue-700 dark:text-blue-400 hover:bg-slate-100 dark:hover:bg-slate-800">Buka Peta GIS</a>
            </nav>
            <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="min-h-[44px] flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white font-bold text-sm rounded-xl">
                        Dashboard ({{ ucfirst(auth()->user()->role) }})
                    </a>
                @else
                    <a href="{{ route('login') }}" class="min-h-[44px] flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white font-bold text-sm rounded-xl">
                        Masuk ke Akun
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="min-h-[44px] flex items-center justify-center px-4 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white font-semibold text-sm rounded-xl">
                            Daftar Akun Baru
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        <!-- Asymmetric 2-Column Hero & Robot Matching Panel -->
        <section id="pencarian" class="border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-[#090B10]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <!-- Left Editorial Column -->
                <div class="lg:col-span-6 space-y-6 pt-2">
                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-[#0B0F19] dark:text-white leading-[1.12]">
                        Temukan dan kelola kost sekitar Kampus Unimal dengan data nyata.
                    </h1>
                    <p class="text-base sm:text-lg text-slate-700 dark:text-slate-300 leading-relaxed max-w-xl">
                        Katalog kamar terverifikasi untuk kawasan Reuleut dan Lhokseumawe, titik peta GIS Leaflet.js, pemisahan kategori Syariah putra dan putri, serta manajemen tagihan sewa dan keluhan fasilitas dalam satu akun.
                    </p>

                    <!-- Real Database Metrics (R-17 verified) -->
                    <dl class="grid grid-cols-3 gap-4 pt-4 border-t border-slate-200 dark:border-slate-800 max-w-lg">
                        <div>
                            <dt class="text-xs font-semibold text-slate-600 dark:text-slate-400">Kost Terverifikasi</dt>
                            <dd class="text-2xl sm:text-3xl font-extrabold text-[#0B0F19] dark:text-white mt-1">{{ $totalKosts }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-600 dark:text-slate-400">Kamar Tersedia</dt>
                            <dd class="text-2xl sm:text-3xl font-extrabold text-emerald-700 dark:text-emerald-400 mt-1">{{ $totalKamarKosong }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-600 dark:text-slate-400">Total Kamar</dt>
                            <dd class="text-2xl sm:text-3xl font-extrabold text-[#0B0F19] dark:text-white mt-1">{{ $totalRooms }}</dd>
                        </div>
                    </dl>

                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        <a href="{{ route('kost.katalog') }}" class="min-h-[44px] inline-flex items-center justify-center px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl transition">
                            Jelajahi Peta Kost
                        </a>
                        <a href="#katalog" class="min-h-[44px] inline-flex items-center justify-center px-5 py-3 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-900 dark:text-white font-semibold text-sm rounded-xl border border-slate-200 dark:border-slate-700 transition">
                            Lihat Daftar Properti
                        </a>
                    </div>
                </div>

                <!-- Right Column: Robot Matching Filter Widget -->
                <div class="lg:col-span-6">
                    <div class="bg-[#F8FAFC] dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 sm:p-7">
                        <div class="pb-4 mb-5 border-b border-slate-200 dark:border-slate-800">
                            <h2 class="text-lg font-extrabold text-[#0B0F19] dark:text-white">
                                Pencocokan Kriteria Kost (Robot Matching)
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">
                                Saring kost berdasarkan kategori Syariah, batas anggaran bulanan, area, dan fasilitas wajib.
                            </p>
                        </div>

                        <form method="GET" action="{{ route('kost.katalog') }}" data-loading-form class="space-y-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="hero-tipe" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5">
                                        Kategori Kost (Syariah)
                                    </label>
                                    <select id="hero-tipe" name="tipe" class="w-full min-h-[44px] text-sm px-3 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#090B10] text-slate-900 dark:text-white font-medium">
                                        <option value="">Semua (Putra & Putri)</option>
                                        <option value="putra">Khusus Putra</option>
                                        <option value="putri">Khusus Putri</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="hero-budget" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5">
                                        Anggaran Maksimal / Bulan
                                    </label>
                                    <select id="hero-budget" name="max_budget" class="w-full min-h-[44px] text-sm px-3 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#090B10] text-slate-900 dark:text-white font-medium">
                                        <option value="">Semua Anggaran</option>
                                        <option value="500000">Maks. Rp 500.000 / bln</option>
                                        <option value="600000">Maks. Rp 600.000 / bln</option>
                                        <option value="750000">Maks. Rp 750.000 / bln</option>
                                        <option value="1000000">Maks. Rp 1.000.000 / bln</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="hero-query" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Nama Kost atau Lokasi
                                </label>
                                <input
                                    id="hero-query"
                                    type="text"
                                    name="q"
                                    placeholder="Contoh: Reuleut, Blang Pulo, Muara Satu"
                                    class="w-full min-h-[44px] text-sm px-3.5 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#090B10] text-slate-900 dark:text-white placeholder:text-slate-500 dark:placeholder:text-slate-400"
                                >
                            </div>

                            @if($allFacilities->isNotEmpty())
                                <div>
                                    <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-2">
                                        Fasilitas Wajib
                                    </span>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($allFacilities as $fac)
                                            <label for="hero-fac-{{ $fac->id }}" class="inline-flex items-center gap-2 min-h-[38px] text-xs bg-white dark:bg-[#090B10] hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-300 dark:border-slate-700 px-3 py-1.5 rounded-lg transition select-none">
                                                <input id="hero-fac-{{ $fac->id }}" type="checkbox" name="facilities[]" value="{{ $fac->id }}" class="rounded text-blue-600">
                                                <span class="font-medium text-slate-800 dark:text-slate-200">{{ $fac->nama }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="pt-1 flex flex-col sm:flex-row gap-3">
                                <button type="submit" data-loading-text="Mencari kost..." class="flex-1 min-h-[44px] py-3 px-5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl transition flex items-center justify-center gap-2">
                                    Cari Kost Sesuai Kriteria
                                </button>
                                <a href="{{ route('kost.katalog') }}" class="min-h-[44px] py-3 px-5 bg-white dark:bg-[#090B10] hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-800 dark:text-slate-200 font-semibold text-sm rounded-xl border border-slate-300 dark:border-slate-700 transition inline-flex items-center justify-center">
                                    Lihat Semua di Peta
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Varied Capabilities + Comparison (RHYTHM 3) -->
        <section id="keunggulan" class="py-16 lg:py-20 bg-[#F8FAFC] dark:bg-[#090B10]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
                <div class="max-w-2xl space-y-2" data-reveal>
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">
                        Alur Terstruktur
                    </p>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B0F19] dark:text-white tracking-tight">
                        Dirancang untuk kebutuhan nyata mahasiswa dan pemilik kost Unimal
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400">
                        Menggantikan pencarian grup pesan yang acak dan pencatatan manual dengan data lokasi, ketersediaan kamar, dan tagihan yang terpusat.
                    </p>
                </div>

                <!-- Asymmetric Feature Split + Numbered List (avoids uniform 3-card template) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch" data-reveal>
                    <!-- Flagship GIS Feature -->
                    <div class="lg:col-span-6 bg-[#0B0F19] text-white rounded-2xl p-7 sm:p-8 flex flex-col justify-between border border-slate-800">
                        <div class="space-y-4">
                            <div class="inline-flex items-center gap-2 text-xs font-bold text-blue-300">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10Z"/>
                                    <circle cx="12" cy="11" r="2.2"/>
                                </svg>
                                <span>Pemetaan GIS Leaflet.js</span>
                            </div>
                            <h3 class="text-2xl font-extrabold tracking-tight">
                                Titik koordinat presisi hingga depan gerbang kost
                            </h3>
                            <p class="text-sm text-slate-300 leading-relaxed">
                                Setiap properti yang lolos verifikasi admin ditempatkan langsung pada peta interaktif kawasan Reuleut, Muara Batu, Blang Pulo, hingga Kota Lhokseumawe beserta estimasi jarak ke kampus utama dan tautan navigasi Google Maps.
                            </p>
                        </div>

                        <div class="mt-8 pt-5 border-t border-slate-800 space-y-2.5 text-xs">
                            <div class="flex items-center justify-between text-slate-300">
                                <span>Titik Acuan Kampus Reuleut</span>
                                <span class="font-mono text-blue-300">5.2312, 97.0615</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-300">
                                <span>Navigasi Lapangan</span>
                                <span class="font-semibold text-white">1-Klik ke Google Maps</span>
                            </div>
                        </div>
                    </div>

                    <!-- Supporting Capabilities List -->
                    <div class="lg:col-span-6 bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl divide-y divide-slate-200 dark:divide-slate-800">
                        <div class="p-6 flex items-start gap-4">
                            <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 px-2.5 py-1 rounded-lg border border-blue-200 dark:border-blue-800 shrink-0">01</span>
                            <div class="space-y-1">
                                <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Pemisahan Kategori Syariah Mutlak</h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                    Akun pencari putra hanya melihat kost dan postingan teman sekamar khusus putra, begitu pula sebaliknya untuk mahasiswi putri.
                                </p>
                            </div>
                        </div>
                        <div class="p-6 flex items-start gap-4">
                            <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 px-2.5 py-1 rounded-lg border border-blue-200 dark:border-blue-800 shrink-0">02</span>
                            <div class="space-y-1">
                                <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Verifikasi KYC Pemilik & Persetujuan Sewa</h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                    Properti diverifikasi admin melalui KTP, swafoto KTP, dan bukti kepemilikan. Pengajuan sewa kamar diverifikasi pemilik sebelum penghuni resmi masuk.
                                </p>
                            </div>
                        </div>
                        <div class="p-6 flex items-start gap-4">
                            <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 px-2.5 py-1 rounded-lg border border-blue-200 dark:border-blue-800 shrink-0">03</span>
                            <div class="space-y-1">
                                <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Tagihan Digital, Tiket Kerusakan, & Ulasan Penghuni</h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                    Catat tagihan sewa, listrik, dan air, kelola tiket perbaikan kamar dari penghuni aktif, dan baca ulasan terverifikasi sebelum memilih.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Compact Comparison Table -->
                <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden" data-reveal>
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Perbandingan Proses Pencarian & Pengelolaan</h3>
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">Cara Manual vs KostHub</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-[#F1F5F9] dark:bg-[#181F30] text-xs font-bold uppercase text-slate-700 dark:text-slate-300">
                                <tr>
                                    <th class="py-3.5 px-6">Aspek</th>
                                    <th class="py-3.5 px-6">Pencarian & Catatan Manual</th>
                                    <th class="py-3.5 px-6">Alur KostHub</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                                <tr>
                                    <td class="py-3.5 px-6 font-bold text-[#0B0F19] dark:text-white">Ketersediaan Kamar</td>
                                    <td class="py-3.5 px-6">Harus menanyakan satu per satu di grup pesan</td>
                                    <td class="py-3.5 px-6 text-emerald-700 dark:text-emerald-400 font-semibold">Tercatat langsung per kamar pada katalog & peta</td>
                                </tr>
                                <tr>
                                    <td class="py-3.5 px-6 font-bold text-[#0B0F19] dark:text-white">Lokasi Survei</td>
                                    <td class="py-3.5 px-6">Patokan lisan sering memicu salah gang</td>
                                    <td class="py-3.5 px-6 text-emerald-700 dark:text-emerald-400 font-semibold">Koordinat peta Leaflet.js & rute Google Maps</td>
                                </tr>
                                <tr>
                                    <td class="py-3.5 px-6 font-bold text-[#0B0F19] dark:text-white">Tagihan & Komplain</td>
                                    <td class="py-3.5 px-6">Nota kertas & chat pribadi mudah terlewat</td>
                                    <td class="py-3.5 px-6 text-emerald-700 dark:text-emerald-400 font-semibold">Riwayat tagihan digital & tiket status terpantau</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Verified Kost Catalog -->
        <section id="katalog" class="py-16 lg:py-20 bg-white dark:bg-[#111622] border-y border-slate-200 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-reveal>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">Katalog Properti</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B0F19] dark:text-white mt-1">
                            Pilihan Kost Terverifikasi Sekitar Unimal
                        </h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                            Menampilkan properti yang telah melewati audit dokumen pemilik dan pemisahan Syariah.
                        </p>
                    </div>
                    <a href="{{ route('kost.katalog') }}" class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl transition shrink-0">
                        Buka Peta Interaktif
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($kosts as $kost)
                        @php
                            $kamarKosong = $kost->rooms->where('status', 'tersedia');
                            $hargaTermurah = $kamarKosong->min('harga_bulanan') ?? $kost->rooms->min('harga_bulanan');
                            $avgRating = $kost->average_rating;
                            $reviewCount = $kost->reviews->count();
                            $waNumber = $kost->no_hp ? preg_replace('/\D/', '', $kost->no_hp) : null;
                            $waLink = $waNumber ? 'https://wa.me/'.$waNumber.'?text=Halo%20saya%20tertarik%20dengan%20kost%20'.urlencode($kost->nama_kost).'%20di%20KostHub' : null;
                            $distanceKm = $kost->distance_to_unimal_km;
                        @endphp
                        <article class="bg-[#F8FAFC] dark:bg-[#090B10] rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden flex flex-col group" data-reveal>
                            <a href="{{ route('kost.show', $kost) }}" class="relative h-52 w-full bg-slate-200 dark:bg-slate-800 overflow-hidden block">
                                <img
                                    src="{{ $kost->foto_url }}"
                                    alt="Foto {{ $kost->nama_kost }}"
                                    width="800"
                                    height="500"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300"
                                >
                                <span class="absolute top-3 left-3 text-[11px] font-bold uppercase tracking-wide px-2.5 py-1 rounded-full text-white {{ $kost->tipe_kost === 'putra' ? 'bg-sky-700' : 'bg-pink-700' }}">
                                    Kost {{ ucfirst($kost->tipe_kost) }}
                                </span>
                                <span class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-full {{ $kamarKosong->count() > 0 ? 'bg-emerald-700 text-white' : 'bg-slate-800 text-white' }}">
                                    {{ $kamarKosong->count() }} Kamar Kosong
                                </span>
                            </a>

                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-extrabold text-[#0B0F19] dark:text-white text-base leading-snug">
                                            <a href="{{ route('kost.show', $kost) }}" class="hover:text-blue-700 dark:hover:text-blue-400 transition">
                                                {{ $kost->nama_kost }}
                                            </a>
                                        </h3>
                                        @if($reviewCount > 0)
                                            <span class="inline-flex items-center gap-1 text-xs font-bold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/70 px-2 py-0.5 rounded-lg border border-amber-200 dark:border-amber-800 shrink-0">
                                                <span aria-hidden="true">★</span> {{ number_format($avgRating, 1) }}
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-1">
                                        {{ $kost->alamat }}
                                    </p>

                                    @if($distanceKm !== null)
                                        <p class="text-xs font-mono text-blue-700 dark:text-blue-400 font-semibold">
                                            {{ number_format($distanceKm, 1) }} km dari Kampus Unimal Reuleut
                                        </p>
                                    @endif

                                    @if($kost->facilities->isNotEmpty())
                                        <div class="flex flex-wrap gap-1.5 pt-1">
                                            @foreach($kost->facilities->take(3) as $f)
                                                <span class="text-xs bg-white dark:bg-[#111622] text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 font-medium px-2.5 py-0.5 rounded-lg">
                                                    {{ $f->nama }}
                                                </span>
                                            @endforeach
                                            @if($kost->facilities->count() > 3)
                                                <span class="text-xs text-slate-600 dark:text-slate-400 px-1 py-0.5">+{{ $kost->facilities->count() - 3 }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-2">
                                    <div>
                                        <span class="text-xs text-slate-600 dark:text-slate-400 block">Mulai dari</span>
                                        <p class="text-sm font-extrabold text-[#0B0F19] dark:text-white">
                                            {{ $hargaTermurah ? 'Rp ' . number_format($hargaTermurah, 0, ',', '.') . '/bln' : 'Hubungi Pemilik' }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if($waLink)
                                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] inline-flex items-center px-3 py-2 bg-emerald-50 dark:bg-emerald-950/70 hover:bg-emerald-100 dark:hover:bg-emerald-900 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 font-bold text-xs rounded-xl transition">
                                                WhatsApp
                                            </a>
                                        @endif
                                        <a href="{{ route('kost.show', $kost) }}" class="min-h-[44px] inline-flex items-center px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full py-12 text-center bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-800 rounded-2xl text-slate-600 dark:text-slate-400 text-sm">
                            Belum ada properti kost terverifikasi yang terdaftar.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Section: Roommate Finder Preview (only rendered when data exists) -->
        @if(isset($roommates) && $roommates->isNotEmpty())
            <section id="komunitas" class="py-16 lg:py-20 bg-[#F8FAFC] dark:bg-[#090B10]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                    <div class="max-w-2xl" data-reveal>
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">Komunitas Mahasiswa</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B0F19] dark:text-white mt-1">
                            Papan Cari Teman Sekamar (Roommate Finder)
                        </h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                            Berbagi biaya kamar dengan mahasiswa sesama gender yang sesuai jurusan dan kebiasaan belajar.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($roommates as $rm)
                            <article class="p-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#111622] space-y-3 flex flex-col justify-between" data-reveal>
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        <span class="text-xs font-bold uppercase tracking-wide px-2.5 py-0.5 rounded-full {{ $rm->tipe_gender === 'putra' ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300' : 'bg-pink-100 text-pink-800 dark:bg-pink-950/70 dark:text-pink-300' }}">
                                            {{ $rm->tipe_gender === 'putra' ? 'Khusus Putra' : 'Khusus Putri' }}
                                        </span>
                                        <span class="text-xs font-extrabold text-emerald-700 dark:text-emerald-400">
                                            Patungan: Rp {{ number_format($rm->budget_patungan, 0, ',', '.') }}/bln
                                        </span>
                                    </div>
                                    <h3 class="font-extrabold text-[#0B0F19] dark:text-white text-base">{{ $rm->judul }}</h3>
                                    <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">{{ $rm->kampus_jurusan }} • {{ $rm->lokasi_diinginkan }}</p>
                                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed pt-1">
                                        "{{ $rm->kriteria }}"
                                    </p>
                                </div>
                                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-2 text-xs">
                                    <span class="text-slate-600 dark:text-slate-400">Diposting oleh {{ $rm->user->name ?? 'Mahasiswa Unimal' }}</span>
                                    @if($rm->no_wa)
                                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $rm->no_wa) }}?text=Halo%20saya%20tertarik%20patungan%20kamar%20di%20KostHub" target="_blank" rel="noopener noreferrer" class="min-h-[44px] inline-flex items-center px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition">
                                            Hubungi via WA
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- Final CTA Section -->
        <section class="py-16 bg-[#0B0F19] text-white border-t border-slate-800">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Siap mencari kamar atau mengelola properti kost Anda?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300">
                        Buka peta interaktif untuk melihat ketersediaan kamar terbaru atau masuk ke dashboard akun Anda.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('kost.katalog') }}" class="min-h-[44px] inline-flex items-center justify-center px-5 py-3 bg-[#4482EE] hover:bg-blue-500 text-black font-extrabold text-sm rounded-xl transition">
                        Buka Peta Kost
                    </a>
                    <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center justify-center px-5 py-3 bg-slate-800 hover:bg-slate-700 text-white font-bold text-sm rounded-xl border border-slate-700 transition">
                        Masuk ke Akun
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer (honest stack & navigation) -->
    <footer class="bg-[#090B10] text-slate-300 py-12 border-t border-slate-800 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 pb-8 border-b border-slate-800">
                <div class="space-y-3">
                    <x-brand-logo variant="on-dark" />
                    <p class="text-slate-300 max-w-md leading-relaxed">
                        Platform pencarian kost berbasis peta GIS Leaflet.js dengan pemisahan kategori Syariah untuk kawasan Universitas Malikussaleh (Reuleut & Lhokseumawe).
                    </p>
                </div>

                <div class="bg-[#111622] p-4 rounded-xl border border-slate-800 space-y-1 text-slate-300">
                    <p class="font-bold text-white">Arsitektur Sistem:</p>
                    <p>Frontend: Tailwind CSS & JavaScript</p>
                    <p>Backend: PHP 8.3 & Laravel</p>
                    <p>Basis Data & Peta: PostgreSQL & Leaflet.js</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-slate-300">
                <p>&copy; {{ date('Y') }} KostHub. Platform Hunian Kampus Unimal.</p>
                <div class="flex items-center gap-4 flex-wrap">
                    <a href="{{ route('presentation') }}" class="hover:text-white underline py-1">Mode Presentasi</a>
                    <a href="{{ route('kost.katalog') }}" class="hover:text-white underline py-1">Peta GIS</a>
                    <a href="{{ route('login') }}" class="hover:text-white underline py-1">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="hover:text-white underline py-1">Daftar</a>
                    @endif
                </div>
            </div>
        </div>
    </footer>

    <x-presenter-dock />
</body>
</html>
