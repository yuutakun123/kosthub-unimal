<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    @include('partials.theme-head', [
        'title' => 'Mode Presentasi Interaktif - KostHub Unimal',
        'description' => 'Presentasi langsung aplikasi KostHub: Peta GIS Leaflet.js, Pemisahan Syariah, Dual-Mode Penghuni, Manajemen Pemilik, dan Verifikasi KYC Admin.'
    ])
    <style>
        .slide-stage {
            height: calc(100dvh - 7.5rem);
        }
        .slide-panel {
            transition: opacity 0.28s cubic-bezier(0.22, 1, 0.36, 1), transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .slide-panel.is-hidden {
            display: none;
            opacity: 0;
            transform: translateY(10px);
        }
        .slide-panel.is-active {
            display: flex;
            opacity: 1;
            transform: translateY(0);
        }
        @media (prefers-reduced-motion: reduce) {
            .slide-panel {
                transition: none !important;
            }
        }
    </style>
</head>
<body class="h-full flex flex-col bg-[#F8FAFC] dark:bg-[#090B10] text-[#0B0F19] dark:text-[#F8FAFC] antialiased overflow-hidden select-none sm:select-auto">

    @php
        $occupancyPct = $totalRooms > 0 ? round(($totalKamarTerisi / $totalRooms) * 100) : 0;
        $circumference = 2 * 3.14159 * 40;
        $dashOffset = $circumference - (($occupancyPct / 100) * $circumference);
        $slideTitles = [
            1 => 'Sampul & Ringkasan Sistem',
            2 => 'Masalah Nyata di Lapangan',
            3 => 'Ekosistem 4 Peran KostHub',
            4 => 'Peta GIS & Jarak Unimal',
            5 => 'Robot Matching & Syariah',
            6 => 'Alur Dual-Mode Penghuni',
            7 => 'Dashboard Pemilik (PMS)',
            8 => 'Verifikasi KYC 3 Lapis',
            9 => 'Arsitektur & Pengujian',
            10 => 'Demo Hub & Tanya Jawab',
        ];
        $speakerNotes = [
            1 => 'Buka presentasi dengan memperkenalkan KostHub sebagai platform pencarian dan manajemen kost kampus Universitas Malikussaleh (Reuleut dan Lhokseumawe). Tunjukkan bahwa seluruh angka di layar ditarik langsung dari database aplikasi saat ini.',
            2 => 'Jelaskan empat masalah nyata yang dialami mahasiswa dan pemilik kost: informasi kost acak di grup chat, survei alamat sering tersesat, pencatatan tagihan dan komplain masih manual, serta iklan kost putra dan putri yang sering bercampur.',
            3 => 'Paparkan bagaimana KostHub membagi ekosistem menjadi empat peran terhubung: Pencari Kost, Penghuni Aktif (otomatis berubah setelah disetujui pemilik), Pemilik Kost, dan Admin Verifikator.',
            4 => 'Demonstrasikan fitur pemetaan GIS berbasis Leaflet.js. Klik tombol Muat Pratinjau Peta Langsung di sebelah kanan, atau buka /katalog layar penuh untuk mencoba lompat cepat ke Unimal Reuleut, Bukit Indah, dan jarak Haversine.',
            5 => 'Tekankan prinsip Syariah By Design: isolasi gender mutlak berlaku di katalog, detail properti, ulasan, dan papan Roommate Finder. Tunjukkan data properti terverifikasi beserta jarak nyata ke kampus.',
            6 => 'Jelaskan siklus hidup Dual-Mode dari Pencari hingga Penghuni Aktif. Anda dapat masuk melalui halaman login dengan akun Pencari atau Penghuni untuk memperlihatkan perpindahan mode dan simulator QRIS aksesibel.',
            7 => 'Sorot nilai guna bagi pemilik kost (Property Management System): grafik okupansi real-time, pengelolaan kamar, pencatatan tagihan sewa/listrik/air, persetujuan calon penyewa, dan penanganan tiket komplain.',
            8 => 'Jelaskan aspek keamanan dan kepercayaan: pemilik wajib mengunggah KTP, swafoto memegang KTP, serta bukti kepemilikan (PBB/Surat Keuchik) ke storage lokal privat yang hanya dapat diaudit Admin sebelum kost tampil publik.',
            9 => 'Tutup bagian teknis dengan arsitektur PHP 8.3 Laravel, PostgreSQL, Tailwind CSS, Livewire/Flux, Leaflet.js, standar aksesibilitas DESIGN.md (WCAG AA & 375px mobile), serta hasil uji otomatis Pest.',
            10 => 'Gunakan layar ini sebagai pusat demo interaktif selama sesi tanya jawab. Setiap tombol langsung membawa audiens ke fitur asli dan dock presentasi memudahkan kembali ke slide.',
        ];
    @endphp

    <!-- Top HUD Bar -->
    <header class="h-14 bg-white dark:bg-[#111622] border-b border-slate-200 dark:border-slate-800 px-3 sm:px-6 flex items-center justify-between gap-2 shrink-0 relative z-30">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="inline-flex items-center min-h-[40px]" aria-label="Beranda KostHub">
                <x-brand-logo size="sm" />
            </a>
            <span class="hidden sm:inline-block w-px h-5 bg-slate-200 dark:bg-slate-800"></span>
            <span id="slide-counter" class="text-xs font-mono font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700">
                01 / 10
            </span>
        </div>

        <div class="flex items-center gap-1.5 sm:gap-2">
            <button
                type="button"
                id="btn-toggle-notes"
                aria-expanded="false"
                aria-controls="speaker-notes-drawer"
                class="min-h-[40px] px-3 py-1.5 text-xs font-bold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition hidden sm:inline-flex items-center gap-1.5"
            >
                <span>Catatan</span>
                <kbd class="text-[10px] font-mono text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-1.5 py-0.5 rounded">N</kbd>
            </button>

            <button
                type="button"
                id="btn-toggle-grid"
                aria-haspopup="dialog"
                aria-controls="slide-grid-modal"
                class="min-h-[40px] px-3 py-1.5 text-xs font-bold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition inline-flex items-center gap-1.5"
            >
                <span>Slide</span>
                <kbd class="hidden sm:inline text-[10px] font-mono text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-1.5 py-0.5 rounded">G</kbd>
            </button>

            <x-theme-toggle class="!min-w-[40px] !min-h-[40px]" />

            <button
                type="button"
                id="btn-fullscreen"
                aria-label="Masuk atau keluar mode layar penuh"
                class="hidden md:inline-flex min-h-[40px] px-3 py-1.5 text-xs font-bold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition items-center gap-1.5"
            >
                <span id="fullscreen-label">Layar Penuh</span>
                <kbd class="text-[10px] font-mono text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-1.5 py-0.5 rounded">F</kbd>
            </button>

            <a
                href="{{ route('home') }}"
                class="min-h-[40px] px-3 py-1.5 text-xs font-bold rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-700 transition inline-flex items-center"
            >
                Keluar
            </a>
        </div>

        <!-- Top Slim Progress Line -->
        <div class="absolute bottom-0 left-0 right-0 h-[3px] bg-slate-200 dark:bg-slate-800" aria-hidden="true">
            <div id="slide-progress" class="h-full bg-[#4482EE] transition-all duration-300" style="width: 10%"></div>
        </div>
    </header>

    <!-- Main Slide Stage -->
    <main id="presentation-stage" class="slide-stage flex-1 overflow-y-auto relative">

        <!-- SLIDE 1: COVER (OBSIDIAN HERO) -->
        <section data-slide="1" class="slide-panel is-active min-h-full bg-[#090B10] text-white p-6 sm:p-10 lg:p-14 flex-col justify-between">
            <div class="max-w-6xl w-full mx-auto flex items-center justify-between gap-4 text-xs text-slate-300 border-b border-slate-800 pb-4">
                <span class="font-bold uppercase tracking-wider text-blue-400">Product Showcase • Mode Presentasi Web</span>
                <span class="font-mono">Universitas Malikussaleh • Reuleut & Lhokseumawe</span>
            </div>

            <div class="max-w-6xl w-full mx-auto my-auto py-8 space-y-8">
                <div class="space-y-5">
                    <x-brand-logo variant="on-dark" size="lg" />
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.08] max-w-4xl">
                        Platform pencarian dan manajemen kost kampus berbasis peta GIS dan pemisahan Syariah.
                    </h1>
                    <p class="text-sm sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                        Menyatukan pencarian lokasi presisi, penyaringan kriteria kamar, pemisahan putra dan putri mutlak, serta pengelolaan sewa, tagihan, dan aduan kerusakan dalam satu aplikasi web.
                    </p>
                </div>

                <!-- Live DB Strip (R-17 Real Data) -->
                <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-4xl pt-4 border-t border-slate-800">
                    <div class="bg-[#111622] border border-slate-800 rounded-xl p-4">
                        <dt class="text-xs font-semibold text-slate-300">Kost Terverifikasi</dt>
                        <dd class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $totalKosts }}</dd>
                    </div>
                    <div class="bg-[#111622] border border-slate-800 rounded-xl p-4">
                        <dt class="text-xs font-semibold text-slate-300">Kamar Siap Huni</dt>
                        <dd class="text-2xl sm:text-3xl font-extrabold text-emerald-400 mt-1">{{ $totalKamarKosong }}</dd>
                    </div>
                    <div class="bg-[#111622] border border-slate-800 rounded-xl p-4">
                        <dt class="text-xs font-semibold text-slate-300">Total Pengguna</dt>
                        <dd class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $totalUsers }}</dd>
                    </div>
                    <div class="bg-[#111622] border border-slate-800 rounded-xl p-4">
                        <dt class="text-xs font-semibold text-slate-300">Ulasan Penghuni</dt>
                        <dd class="text-2xl sm:text-3xl font-extrabold text-blue-400 mt-1">{{ $totalReviews }}</dd>
                    </div>
                </dl>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="button" onclick="goToSlide(2)" class="min-h-[44px] px-6 py-3 bg-[#4482EE] hover:bg-blue-500 text-black font-extrabold text-sm rounded-xl transition">
                        Mulai Presentasi
                    </button>
                    <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center px-5 py-3 bg-slate-800 hover:bg-slate-700 text-white font-bold text-sm rounded-xl border border-slate-700 transition">
                        Lihat Beranda Publik
                    </a>
                </div>
            </div>

            <div class="max-w-6xl w-full mx-auto flex items-center justify-between text-xs text-slate-300 border-t border-slate-800 pt-4">
                <span>Kelompok 9 • Teknik Informatika • Fakultas Teknik Unimal</span>
                <span class="font-mono">Tekan → atau Space untuk lanjut</span>
            </div>
        </section>

        <!-- SLIDE 2: MASALAH DI LAPANGAN -->
        <section data-slide="2" class="slide-panel is-hidden min-h-full p-6 sm:p-10 lg:p-14 flex-col justify-center">
            <div class="max-w-6xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <div class="lg:col-span-5 space-y-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">01 • Latar Belakang</p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0B0F19] dark:text-white leading-tight">
                        Empat hambatan klasik mencari dan mengelola kost di sekitar Unimal
                    </h2>
                    <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                        Tanpa sistem terpusat, mahasiswa menghabiskan waktu menelusuri pesan berantai yang cepat tenggelam sementara pemilik kost kesulitan menertibkan catatan tagihan bulanan.
                    </p>
                    <div class="p-4 rounded-xl bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 text-xs text-slate-700 dark:text-slate-300 space-y-1">
                        <p class="font-extrabold text-[#0B0F19] dark:text-white">Fokus Wilayah Penerapan</p>
                        <p>Reuleut, Muara Satu, Blang Pulo, Bukit Indah, dan Kota Lhokseumawe.</p>
                    </div>
                </div>

                <div class="lg:col-span-7 bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl divide-y divide-slate-200 dark:divide-slate-800">
                    <div class="p-5 sm:p-6 flex items-start gap-4">
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 px-2.5 py-1 rounded-lg shrink-0">01</span>
                        <div>
                            <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Informasi Ketersediaan Kamar Tidak Terstruktur</h3>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">Pencari harus bertanya berulang kali di grup pesan untuk mengetahui kamar mana yang masih kosong dan berapa tarif terbarunya.</p>
                        </div>
                    </div>
                    <div class="p-5 sm:p-6 flex items-start gap-4">
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 px-2.5 py-1 rounded-lg shrink-0">02</span>
                        <div>
                            <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Survei Lokasi Sering Tersesat</h3>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">Patokan alamat lisan sering membuat mahasiswa baru keliling gang di Reuleut tanpa kepastian jarak ke gerbang kampus.</p>
                        </div>
                    </div>
                    <div class="p-5 sm:p-6 flex items-start gap-4">
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 px-2.5 py-1 rounded-lg shrink-0">03</span>
                        <div>
                            <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Pencatatan Tagihan & Komplain Manual</h3>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">Pembayaran sewa, listrik, air, serta laporan kerusakan fasilitas rawan tercecer bila hanya mengandalkan buku catatan atau chat pribadi.</p>
                        </div>
                    </div>
                    <div class="p-5 sm:p-6 flex items-start gap-4">
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 px-2.5 py-1 rounded-lg shrink-0">04</span>
                        <div>
                            <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Kepatuhan Pemisahan Syariah Putra & Putri</h3>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">Iklan umum sering mencampur kategori kost putra dan putri sehingga menyulitkan penyaringan sesuai ketentuan lokal Aceh.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SLIDE 3: EKOSISTEM 4 PERAN KOSTHUB -->
        <section data-slide="3" class="slide-panel is-hidden min-h-full p-6 sm:p-10 lg:p-14 flex-col justify-center">
            <div class="max-w-6xl w-full mx-auto space-y-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="space-y-2 max-w-2xl">
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">02 • Arsitektur Peran</p>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0B0F19] dark:text-white">
                            Satu platform melayani empat peran yang saling terhubung
                        </h2>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap text-xs font-bold">
                        <span class="px-3 py-1.5 rounded-lg bg-sky-100 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300">{{ $kostPutra }} Kost Putra</span>
                        <span class="px-3 py-1.5 rounded-lg bg-pink-100 text-pink-800 dark:bg-pink-950/70 dark:text-pink-300">{{ $kostPutri }} Kost Putri</span>
                        <span class="px-3 py-1.5 rounded-lg bg-slate-200 text-slate-800 dark:bg-slate-800 dark:text-slate-200">{{ $totalFacilities }} Fasilitas</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-2">
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400">PERAN 01</span>
                        <h3 class="text-lg font-extrabold text-[#0B0F19] dark:text-white">Pencari Kost (Mode Pencarian)</h3>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Mencari kost lewat peta GIS dan Robot Matching sesuai anggaran serta fasilitas wajib, melihat ulasan penghuni, memasang iklan Roommate Finder ({{ $totalRoommates }} postingan aktif), lalu mengajukan sewa kamar.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-2">
                        <span class="text-xs font-mono font-bold text-emerald-700 dark:text-emerald-400">PERAN 02</span>
                        <h3 class="text-lg font-extrabold text-[#0B0F19] dark:text-white">Penghuni Aktif (Mode Hunian)</h3>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Setelah pengajuan sewa disetujui pemilik, dashboard otomatis beralih ke portal penghuni: memantau tagihan sewa/listrik/air, bayar via Simulator QRIS, dan mengirim tiket perbaikan fasilitas.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-2">
                        <span class="text-xs font-mono font-bold text-amber-700 dark:text-amber-400">PERAN 03</span>
                        <h3 class="text-lg font-extrabold text-[#0B0F19] dark:text-white">Pemilik Kost (Property Management)</h3>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Mendaftarkan properti beserta berkas KYC, mengatur kamar & harga, menyetujui atau menolak calon penyewa, mencatat tagihan digital, serta memperbarui status tiket komplain ({{ $totalTickets }} total tiket).
                        </p>
                    </div>

                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-2">
                        <span class="text-xs font-mono font-bold text-slate-700 dark:text-slate-300">PERAN 04</span>
                        <h3 class="text-lg font-extrabold text-[#0B0F19] dark:text-white">Admin KostHub (Audit & KYC)</h3>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Memeriksa keaslian KTP, swafoto KTP, dan bukti kepemilikan (PBB/Keuchik) di storage privat sebelum menyetujui properti ({{ $totalKosts }} terverifikasi dari {{ $totalKostsAll }} terdaftar).
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SLIDE 4: PETA GIS LEAFLET & JARAK NYATA -->
        <section data-slide="4" class="slide-panel is-hidden min-h-full p-6 sm:p-10 lg:p-14 flex-col justify-center">
            <div class="max-w-6xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 space-y-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">03 • Pemetaan Geografis</p>
                    <h2 class="text-3xl font-extrabold text-[#0B0F19] dark:text-white leading-tight">
                        Peta GIS Leaflet.js dengan fokus kampus dan jarak Haversine nyata
                    </h2>
                    <ul class="space-y-3 text-xs sm:text-sm text-slate-700 dark:text-slate-300">
                        <li class="flex items-start gap-2.5">
                            <span class="font-mono font-bold text-blue-700 dark:text-blue-400">01</span>
                            <span>Penanda warna terpisah untuk <strong>Kost Putra</strong> dan <strong>Kost Putri</strong> beserta jumlah kamar kosong langsung di popup.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-mono font-bold text-blue-700 dark:text-blue-400">02</span>
                            <span>Tombol lompat cepat ke <strong>Unimal Reuleut</strong> dan <strong>Unimal Bukit Indah</strong> untuk orientasi langsung saat presentasi.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-mono font-bold text-blue-700 dark:text-blue-400">03</span>
                            <span>Perhitungan jarak otomatis (km) ke Kampus Unimal Reuleut serta tombol rute sekali klik ke Google Maps.</span>
                        </li>
                    </ul>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <button type="button" id="btn-load-map-preview" class="min-h-[44px] px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm rounded-xl transition">
                            Muat Pratinjau Peta Langsung
                        </button>
                        <a href="{{ route('kost.katalog') }}" data-demo-launch data-slide-origin="4" class="min-h-[44px] inline-flex items-center px-4 py-2.5 bg-slate-900 dark:bg-slate-800 hover:bg-slate-800 dark:hover:bg-slate-700 text-white font-bold text-xs sm:text-sm rounded-xl transition">
                            Buka Peta Layar Penuh
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div id="map-preview-shell" class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden h-[360px] sm:h-[430px] flex flex-col">
                        <div class="px-4 py-2.5 bg-[#F1F5F9] dark:bg-[#181F30] border-b border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs">
                            <span class="font-mono font-semibold text-slate-700 dark:text-slate-300">{{ route('kost.katalog') }}</span>
                            <span class="text-emerald-700 dark:text-emerald-400 font-bold">Live Interactive</span>
                        </div>
                        <div id="map-preview-placeholder" class="flex-1 flex flex-col items-center justify-center p-6 text-center space-y-3">
                            <p class="text-sm font-extrabold text-[#0B0F19] dark:text-white">Pratinjau Peta Interaktif Siap Dijalankan</p>
                            <p class="text-xs text-slate-600 dark:text-slate-400 max-w-sm">
                                Klik tombol di bawah untuk memuat kanvas peta Leaflet asli langsung di dalam slide ini tanpa berpindah halaman.
                            </p>
                            <button type="button" onclick="mountMapPreview()" class="min-h-[44px] px-5 py-2.5 bg-[#4482EE] hover:bg-blue-500 text-black font-extrabold text-xs rounded-xl transition">
                                Jalankan Peta di Slide Ini
                            </button>
                        </div>
                        <div id="map-preview-frame-wrap" class="hidden flex-1 w-full h-full"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SLIDE 5: ROBOT MATCHING & SYARIAH BY DESIGN -->
        <section data-slide="5" class="slide-panel is-hidden min-h-full p-6 sm:p-10 lg:p-14 flex-col justify-center">
            <div class="max-w-6xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-5 space-y-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">04 • Isolasi Syariah & Pencocokan</p>
                    <h2 class="text-3xl font-extrabold text-[#0B0F19] dark:text-white leading-tight">
                        Pemisahan Syariah Mutlak dan Filter Robot Matching
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                        Sistem tidak hanya memfilter tampilan UI, tetapi menegakkan isolasi di level controller dan query: akun putra yang mengakses properti putri langsung ditolak dengan status HTTP <code class="font-mono font-bold">403 Forbidden</code>.
                    </p>
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-xl p-4 space-y-2 text-xs">
                        <p class="font-extrabold text-[#0B0F19] dark:text-white">Kriteria Robot Matching:</p>
                        <p class="text-slate-600 dark:text-slate-400">Kategori Syariah (otomatis dari akun) + batas anggaran kamar tersedia + multi-fasilitas wajib + kata kunci alamat/nama.</p>
                    </div>
                    @if($sampleKost)
                        <a href="{{ route('kost.show', $sampleKost) }}" data-demo-launch data-slide-origin="5" class="min-h-[44px] inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm rounded-xl transition">
                            Demo Detail Kost & Mini-Peta ({{ $sampleKost->nama_kost }})
                        </a>
                    @endif
                </div>

                <div class="lg:col-span-7 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Data Properti Terverifikasi Saat Ini</p>
                    @forelse($featuredKosts as $fk)
                        @php
                            $fkAvailable = $fk->rooms->where('status', 'tersedia')->count();
                            $fkMinPrice = $fk->rooms->min('harga_bulanan');
                        @endphp
                        <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-xl p-4 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $fk->foto_url }}" alt="{{ $fk->nama_kost }}" width="64" height="64" class="w-16 h-16 rounded-lg object-cover shrink-0 bg-slate-200 dark:bg-slate-800">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-sm font-extrabold text-[#0B0F19] dark:text-white truncate">{{ $fk->nama_kost }}</h3>
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $fk->tipe_kost === 'putra' ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300' : 'bg-pink-100 text-pink-800 dark:bg-pink-950/70 dark:text-pink-300' }}">
                                            {{ $fk->tipe_kost }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 truncate mt-0.5">{{ $fk->alamat }}</p>
                                    <div class="flex items-center gap-3 text-xs mt-1">
                                        @if($fk->distance_to_unimal_km !== null)
                                            <span class="font-mono font-semibold text-blue-700 dark:text-blue-400">{{ number_format($fk->distance_to_unimal_km, 1) }} km ke Unimal</span>
                                        @endif
                                        <span class="font-bold text-emerald-700 dark:text-emerald-400">{{ $fkAvailable }} kamar kosong</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-xs font-extrabold text-[#0B0F19] dark:text-white">
                                    {{ $fkMinPrice ? 'Rp ' . number_format($fkMinPrice, 0, ',', '.') : '-' }}
                                </p>
                                <a href="{{ route('kost.show', $fk) }}" data-demo-launch data-slide-origin="5" class="text-xs font-bold text-blue-700 dark:text-blue-400 hover:underline">
                                    Buka Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-xl text-xs text-slate-600 dark:text-slate-400">
                            Belum ada properti kost terverifikasi pada database.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- SLIDE 6: DUAL-MODE PENCARI MENJADI PENGHUNI AKTIF -->
        <section data-slide="6" class="slide-panel is-hidden min-h-full p-6 sm:p-10 lg:p-14 flex-col justify-center">
            <div class="max-w-6xl w-full mx-auto space-y-8">
                <div class="space-y-2 max-w-3xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">05 • Siklus Dual-Mode Pengguna</p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0B0F19] dark:text-white">
                        Dari Pencari Kost menjadi Penghuni Aktif secara otomatis
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                        Satu akun mahasiswa beradaptasi sesuai status huniannya tanpa perlu membuat akun terpisah.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-2">
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400">TAHAP 01</span>
                        <h3 class="text-sm font-extrabold text-[#0B0F19] dark:text-white">Ajukan Sewa Kamar</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Pencari memilih kamar tersedia dan mengirim permohonan sewa (dapat dibatalkan selama masih menunggu).</p>
                    </div>
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-2">
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400">TAHAP 02</span>
                        <h3 class="text-sm font-extrabold text-[#0B0F19] dark:text-white">Persetujuan Pemilik</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Pemilik memverifikasi calon penyewa. Saat disetujui, kamar otomatis terisi dan tagihan awal dibuat.</p>
                    </div>
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-2">
                        <span class="text-xs font-mono font-bold text-emerald-700 dark:text-emerald-400">TAHAP 03</span>
                        <h3 class="text-sm font-extrabold text-[#0B0F19] dark:text-white">Portal Penghuni & QRIS</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Penghuni memantau tagihan kamar saat ini, melunasi lewat Simulator QRIS aksesibel, dan mengirim tiket perbaikan.</p>
                    </div>
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-2">
                        <span class="text-xs font-mono font-bold text-rose-700 dark:text-rose-400">TAHAP 04</span>
                        <h3 class="text-sm font-extrabold text-[#0B0F19] dark:text-white">Check-Out Terproteksi</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Sistem memblokir check-out dan penghapusan akun bila masih ada tagihan belum lunas demi melindungi pemilik.</p>
                    </div>
                </div>

                <div class="bg-[#0B0F19] text-white rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border border-slate-800">
                    <div>
                        <p class="text-sm font-extrabold">Akses Mode Pencari & Penghuni</p>
                        <p class="text-xs text-slate-300 mt-0.5">Masuk menggunakan akun terdaftar melalui halaman login untuk memperlihatkan kedua mode.</p>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        <a href="{{ route('login') }}" data-demo-launch data-slide-origin="6" class="min-h-[44px] inline-flex items-center px-5 py-2.5 bg-[#4482EE] hover:bg-blue-500 text-black font-extrabold text-xs rounded-xl transition">
                            Masuk Akun Pencari / Penghuni
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- SLIDE 7: DASHBOARD PEMILIK KOST (PMS) -->
        <section data-slide="7" class="slide-panel is-hidden min-h-full p-6 sm:p-10 lg:p-14 flex-col justify-center">
            <div class="max-w-6xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">06 • Manajemen Properti</p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0B0F19] dark:text-white leading-tight">
                        Kendali penuh pemilik kost dari okupansi kamar hingga tiket perbaikan
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div class="p-4 rounded-xl bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800">
                            <p class="font-extrabold text-[#0B0F19] dark:text-white">Kamar & Tarif Fleksibel</p>
                            <p class="text-slate-600 dark:text-slate-400 mt-1">Tambah, ubah harga, toggle status tersedia/terisi, dan filter instan status kamar.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800">
                            <p class="font-extrabold text-[#0B0F19] dark:text-white">Tagihan Sewa, Listrik, & Air</p>
                            <p class="text-slate-600 dark:text-slate-400 mt-1">Catat tagihan per kamar, ubah status lunas, dan bersihkan riwayat lunas secara aman.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800">
                            <p class="font-extrabold text-[#0B0F19] dark:text-white">Verifikasi Calon Penghuni</p>
                            <p class="text-slate-600 dark:text-slate-400 mt-1">Setujui atau tolak permohonan sewa agar tidak ada penghuni masuk tanpa izin.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800">
                            <p class="font-extrabold text-[#0B0F19] dark:text-white">Tiket Komplain Terpantau</p>
                            <p class="text-slate-600 dark:text-slate-400 mt-1">Perbarui progres perbaikan fasilitas (Menunggu, Diproses, Selesai) langsung di web.</p>
                        </div>
                    </div>

                    <a href="{{ route('login') }}" data-demo-launch data-slide-origin="7" class="min-h-[44px] inline-flex items-center px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl transition">
                        Masuk Dashboard Pemilik
                    </a>
                </div>

                <div class="lg:col-span-5 bg-[#090B10] text-white rounded-2xl p-6 sm:p-7 border border-slate-800 space-y-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-400">Data Okupansi Langsung</p>
                    <div class="flex items-center gap-6">
                        <div class="relative w-28 h-28 flex items-center justify-center shrink-0">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
                                <circle cx="50" cy="50" r="40" stroke="#047857" stroke-width="14" fill="transparent" class="opacity-35"/>
                                <circle cx="50" cy="50" r="40" stroke="#4482EE" stroke-width="14" fill="transparent"
                                        stroke-dasharray="{{ $circumference }}"
                                        stroke-dashoffset="{{ $dashOffset }}"
                                        stroke-linecap="round"/>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-xl font-extrabold">{{ $occupancyPct }}%</span>
                                <span class="text-[10px] text-slate-300 uppercase font-bold">Terisi</span>
                            </div>
                        </div>
                        <div class="space-y-2 text-xs">
                            <p class="font-bold text-white">{{ $totalRooms }} Total Kamar Terverifikasi</p>
                            <p class="text-emerald-400 font-semibold">{{ $totalKamarKosong }} Kamar Kosong</p>
                            <p class="text-blue-400 font-semibold">{{ $totalKamarTerisi }} Kamar Terisi</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SLIDE 8: KEAMANAN & VERIFIKASI KYC 3 LAPIS -->
        <section data-slide="8" class="slide-panel is-hidden min-h-full p-6 sm:p-10 lg:p-14 flex-col justify-center">
            <div class="max-w-6xl w-full mx-auto space-y-8">
                <div class="max-w-3xl space-y-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">07 • Keamanan & Kepercayaan</p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0B0F19] dark:text-white">
                        Verifikasi KYC 3 Lapis sebelum properti tampil ke publik
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                        Mencegah listing palsu dengan audit dokumen identitas dan kepemilikan di penyimpanan privat server.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-2">
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400">LAPIS 01</span>
                        <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Foto KTP Asli Pemilik</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Wajib diunggah saat pendaftaran properti baru dan disimpan di disk <code class="font-mono">local</code> non-publik.</p>
                    </div>
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-2">
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400">LAPIS 02</span>
                        <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Swafoto Memegang KTP</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Memastikan kecocokan wajah pengelola dengan identitas KTP untuk mencegah penyalahgunaan dokumen.</p>
                    </div>
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-2">
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400">LAPIS 03</span>
                        <h3 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Bukti Kepemilikan (PBB / Keuchik)</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Menjamin keabsahan usaha kost di lingkungan kampus sebelum Admin mengaktifkan visibilitas listing.</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="text-xs space-y-1">
                        <p class="font-extrabold text-sm text-[#0B0F19] dark:text-white">Proteksi Akses Berkas Privat</p>
                        <p class="text-slate-600 dark:text-slate-400">Endpoint berkas KYC hanya dapat diakses oleh role <code class="font-mono font-bold">admin</code>; pencari dan pemilik lain otomatis ditolak (403).</p>
                    </div>
                    <a href="{{ route('login') }}" data-demo-launch data-slide-origin="8" class="min-h-[44px] inline-flex items-center px-5 py-2.5 bg-[#0B0F19] dark:bg-[#4482EE] hover:opacity-90 text-white dark:text-black font-extrabold text-xs sm:text-sm rounded-xl transition shrink-0">
                        Masuk Portal Admin KYC
                    </a>
                </div>
            </div>
        </section>

        <!-- SLIDE 9: ARSITEKTUR, STANDAR UI, & PENGUJIAN -->
        <section data-slide="9" class="slide-panel is-hidden min-h-full p-6 sm:p-10 lg:p-14 flex-col justify-center">
            <div class="max-w-6xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-5 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">08 • Fondasi Rekayasa</p>
                    <h2 class="text-3xl font-extrabold text-[#0B0F19] dark:text-white leading-tight">
                        Arsitektur teknologi, aksesibilitas antarmuka, dan cakupan uji otomatis
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Setiap fitur inti dan aturan keamanan diuji secara otomatis menggunakan suite Pest agar siap dijalankan di lingkungan nyata.
                    </p>
                </div>

                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-2">
                        <h3 class="text-sm font-extrabold text-[#0B0F19] dark:text-white">Stack Aplikasi</h3>
                        <ul class="text-xs text-slate-600 dark:text-slate-400 space-y-1.5">
                            <li>Backend: PHP 8.3 & Laravel Framework</li>
                            <li>Database: PostgreSQL (Testing SQLite)</li>
                            <li>Frontend: Tailwind CSS, Flux UI, JavaScript</li>
                            <li>Pemetaan GIS: Leaflet.js & OpenStreetMap</li>
                        </ul>
                    </div>

                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-2">
                        <h3 class="text-sm font-extrabold text-[#0B0F19] dark:text-white">Standar Kualitas UI (DESIGN.md)</h3>
                        <ul class="text-xs text-slate-600 dark:text-slate-400 space-y-1.5">
                            <li>Kontras warna terverifikasi WCAG AA</li>
                            <li>Mode Terang & Gelap tersinkronisasi penuh</li>
                            <li>Responsif mobile (375px) & navigasi keyboard</li>
                            <li>Logo resmi Kost [hub] & animasi sesi pertama</li>
                        </ul>
                    </div>

                    <div class="sm:col-span-2 bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-2">
                        <h3 class="text-sm font-extrabold text-[#0B0F19] dark:text-white">Pengujian Otomatis (Pest Feature Tests)</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                            Mencakup isolasi Syariah lintas gender, validasi pendaftaran kost 3 berkas KYC, penyembunyian kost belum terverifikasi, persetujuan sewa kamar, reset tagihan penghuni lama, proteksi check-out berstatus belum lunas, dan manajemen iklan teman sekamar.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SLIDE 10: DEMO HUB 1-KLIK & PENUTUP -->
        <section data-slide="10" class="slide-panel is-hidden min-h-full bg-[#090B10] text-white p-6 sm:p-10 lg:p-14 flex-col justify-between">
            <div class="max-w-6xl w-full mx-auto flex items-center justify-between text-xs text-slate-300 border-b border-slate-800 pb-4">
                <span>Sesi Tanya Jawab & Demo Interaktif</span>
                <span class="font-mono">Slide 10 / 10</span>
            </div>

            <div class="max-w-6xl w-full mx-auto my-auto py-8 space-y-8">
                <div class="space-y-4">
                    <x-brand-logo variant="on-dark" size="lg" />
                    <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                        Terima kasih. Siap untuk demo langsung fitur mana saja.
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                        Pilih salah satu pintu masuk di bawah untuk menunjukkan alur secara nyata. Dock pengembalian presenter akan tetap tersedia di pojok kanan bawah.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <a href="{{ route('home') }}" data-demo-launch data-slide-origin="10" class="min-h-[56px] p-4 rounded-xl bg-[#111622] hover:bg-slate-800 border border-slate-800 flex flex-col justify-center transition">
                        <span class="text-xs font-extrabold text-white">Beranda Utama</span>
                        <span class="text-[11px] text-slate-300 mt-0.5">Katalog & Pencarian</span>
                    </a>
                    <a href="{{ route('kost.katalog') }}" data-demo-launch data-slide-origin="10" class="min-h-[56px] p-4 rounded-xl bg-[#111622] hover:bg-slate-800 border border-slate-800 flex flex-col justify-center transition">
                        <span class="text-xs font-extrabold text-blue-400">Peta GIS Interaktif</span>
                        <span class="text-[11px] text-slate-300 mt-0.5">Leaflet & Jarak Kampus</span>
                    </a>
                    <a href="{{ route('login') }}" data-demo-launch data-slide-origin="10" class="min-h-[56px] p-4 rounded-xl bg-[#111622] hover:bg-slate-800 border border-slate-800 flex flex-col justify-center transition">
                        <span class="text-xs font-extrabold text-emerald-400">Masuk ke Dashboard</span>
                        <span class="text-[11px] text-slate-300 mt-0.5">Pencari & Penghuni</span>
                    </a>
                    <a href="{{ route('login') }}" data-demo-launch data-slide-origin="10" class="min-h-[56px] p-4 rounded-xl bg-[#111622] hover:bg-slate-800 border border-slate-800 flex flex-col justify-center transition">
                        <span class="text-xs font-extrabold text-amber-300">Portal Pemilik</span>
                        <span class="text-[11px] text-slate-300 mt-0.5">Kamar, Sewa & Tagihan</span>
                    </a>
                    <a href="{{ route('login') }}" data-demo-launch data-slide-origin="10" class="min-h-[56px] p-4 rounded-xl bg-[#111622] hover:bg-slate-800 border border-slate-800 flex flex-col justify-center transition">
                        <span class="text-xs font-extrabold text-white">Portal Admin</span>
                        <span class="text-[11px] text-slate-300 mt-0.5">Audit KYC 3 Lapis</span>
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" onclick="goToSlide(1)" class="min-h-[44px] px-5 py-2.5 bg-[#4482EE] hover:bg-blue-500 text-black font-extrabold text-sm rounded-xl transition">
                        Ulangi dari Slide 1
                    </button>
                    <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-white font-bold text-sm rounded-xl border border-slate-700 transition">
                        Keluar ke Beranda
                    </a>
                </div>
            </div>

            <div class="max-w-6xl w-full mx-auto flex items-center justify-between text-xs text-slate-300 border-t border-slate-800 pt-4">
                <span>KostHub • Universitas Malikussaleh</span>
                <span class="font-mono">Pintasan: ← → G F N T</span>
            </div>
        </section>
    </main>

    <!-- Speaker Notes Drawer -->
    <aside
        id="speaker-notes-drawer"
        aria-label="Catatan Presenter"
        class="hidden bg-[#111622] text-white border-t border-slate-700 px-4 sm:px-6 py-3 text-xs shrink-0"
    >
        <div class="max-w-6xl mx-auto flex items-start justify-between gap-4">
            <div class="space-y-1">
                <p class="font-bold text-blue-400 uppercase tracking-wider text-[11px]">Catatan Pembicara</p>
                <p id="speaker-notes-text" class="text-slate-200 leading-relaxed"></p>
            </div>
            <button type="button" id="btn-close-notes" aria-label="Tutup catatan pembicara" class="min-w-[36px] min-h-[36px] rounded-lg border border-slate-700 text-slate-300 hover:text-white shrink-0">
                ✕
            </button>
        </div>
    </aside>

    <!-- Bottom Navigation Footer -->
    <footer class="h-16 bg-white dark:bg-[#111622] border-t border-slate-200 dark:border-slate-800 px-3 sm:px-6 flex items-center justify-between gap-3 shrink-0">
        <button
            type="button"
            id="btn-prev-slide"
            class="min-h-[42px] px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-900 dark:text-white font-bold text-xs rounded-xl border border-slate-200 dark:border-slate-700 transition disabled:opacity-40"
        >
            Sebelumnya
        </button>

        <nav aria-label="Navigasi nomor slide" class="hidden md:flex items-center gap-1.5">
            @for($i = 1; $i <= 10; $i++)
                <button
                    type="button"
                    data-slide-dot="{{ $i }}"
                    aria-label="Slide {{ $i }}: {{ $slideTitles[$i] }}"
                    class="min-w-[34px] min-h-[34px] rounded-lg text-xs font-mono font-bold transition border border-slate-200 dark:border-slate-700"
                >
                    {{ $i }}
                </button>
            @endfor
        </nav>

        <button
            type="button"
            id="btn-next-slide"
            class="min-h-[42px] px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition disabled:opacity-40"
        >
            Berikutnya
        </button>
    </footer>

    <!-- Slide Grid Overview Modal -->
    <div
        id="slide-grid-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="slide-grid-title"
        aria-hidden="true"
        class="hidden fixed inset-0 z-50 bg-slate-950/80 flex items-center justify-center p-4"
    >
        <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-700 rounded-2xl max-w-4xl w-full p-6 space-y-5 max-h-[88dvh] overflow-y-auto shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h2 id="slide-grid-title" class="text-base font-extrabold text-[#0B0F19] dark:text-white">Daftar Semua Slide (10)</h2>
                    <p class="text-xs text-slate-600 dark:text-slate-400">Klik slide untuk langsung melompat ke bagian tersebut.</p>
                </div>
                <button type="button" id="btn-close-grid" aria-label="Tutup daftar slide" class="min-w-[40px] min-h-[40px] rounded-lg border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 font-bold text-sm">
                    ✕
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($slideTitles as $num => $label)
                    <button
                        type="button"
                        data-grid-jump="{{ $num }}"
                        class="text-left p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-[#F8FAFC] dark:bg-[#090B10] hover:border-blue-600 transition space-y-1"
                    >
                        <span class="text-xs font-mono font-bold text-blue-700 dark:text-blue-400">SLIDE {{ str_pad((string) $num, 2, '0', STR_PAD_LEFT) }}</span>
                        <p class="text-sm font-extrabold text-[#0B0F19] dark:text-white">{{ $label }}</p>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        (function () {
            const totalSlides = 10;
            const speakerNotes = @json($speakerNotes);
            const slides = Array.from(document.querySelectorAll('[data-slide]'));
            const dots = Array.from(document.querySelectorAll('[data-slide-dot]'));
            const counterEl = document.getElementById('slide-counter');
            const progressEl = document.getElementById('slide-progress');
            const prevBtn = document.getElementById('btn-prev-slide');
            const nextBtn = document.getElementById('btn-next-slide');
            const notesDrawer = document.getElementById('speaker-notes-drawer');
            const notesText = document.getElementById('speaker-notes-text');
            const toggleNotesBtn = document.getElementById('btn-toggle-notes');
            const closeNotesBtn = document.getElementById('btn-close-notes');
            const gridModal = document.getElementById('slide-grid-modal');
            const toggleGridBtn = document.getElementById('btn-toggle-grid');
            const closeGridBtn = document.getElementById('btn-close-grid');
            const fullscreenBtn = document.getElementById('btn-fullscreen');
            const fullscreenLabel = document.getElementById('fullscreen-label');
            const stage = document.getElementById('presentation-stage');

            let currentSlide = 1;
            let mapMounted = false;

            function parseHashSlide() {
                const m = /^#slide-(\d+)$/.exec(window.location.hash);
                if (!m) return 1;
                const n = parseInt(m[1], 10);
                return n >= 1 && n <= totalSlides ? n : 1;
            }

            function renderSlide(n, updateHash) {
                if (n < 1) n = 1;
                if (n > totalSlides) n = totalSlides;
                currentSlide = n;

                slides.forEach((el) => {
                    const num = parseInt(el.dataset.slide, 10);
                    const active = num === n;
                    el.classList.toggle('is-active', active);
                    el.classList.toggle('is-hidden', !active);
                });

                dots.forEach((dot) => {
                    const num = parseInt(dot.dataset.slideDot, 10);
                    const active = num === n;
                    dot.setAttribute('aria-current', active ? 'step' : 'false');
                    dot.classList.toggle('bg-[#4482EE]', active);
                    dot.classList.toggle('text-black', active);
                    dot.classList.toggle('border-[#4482EE]', active);
                    dot.classList.toggle('bg-white', !active);
                    dot.classList.toggle('dark:bg-slate-900', !active);
                    dot.classList.toggle('text-slate-700', !active);
                    dot.classList.toggle('dark:text-slate-300', !active);
                });

                if (counterEl) {
                    counterEl.textContent = `${String(n).padStart(2, '0')} / ${totalSlides}`;
                }
                if (progressEl) {
                    progressEl.style.width = `${(n / totalSlides) * 100}%`;
                }
                if (prevBtn) prevBtn.disabled = n === 1;
                if (nextBtn) nextBtn.disabled = n === totalSlides;
                if (notesText) notesText.textContent = speakerNotes[n] || '';
                if (stage) stage.scrollTop = 0;

                if (updateHash) {
                    history.replaceState(null, '', '#slide-' + n);
                }
            }

            window.goToSlide = function (n) {
                renderSlide(n, true);
            };

            window.mountMapPreview = function () {
                if (mapMounted) return;
                mapMounted = true;
                const placeholder = document.getElementById('map-preview-placeholder');
                const wrap = document.getElementById('map-preview-frame-wrap');
                if (!placeholder || !wrap) return;
                placeholder.classList.add('hidden');
                wrap.classList.remove('hidden');
                const iframe = document.createElement('iframe');
                iframe.src = @json(route('kost.katalog'));
                iframe.title = 'Pratinjau Peta GIS KostHub';
                iframe.className = 'w-full h-full border-0';
                wrap.appendChild(iframe);
            };

            document.getElementById('btn-load-map-preview')?.addEventListener('click', window.mountMapPreview);

            prevBtn?.addEventListener('click', () => renderSlide(currentSlide - 1, true));
            nextBtn?.addEventListener('click', () => renderSlide(currentSlide + 1, true));
            dots.forEach((d) => d.addEventListener('click', () => renderSlide(parseInt(d.dataset.slideDot, 10), true)));

            function toggleNotes(force) {
                if (!notesDrawer) return;
                const open = typeof force === 'boolean' ? force : notesDrawer.classList.contains('hidden');
                notesDrawer.classList.toggle('hidden', !open);
                toggleNotesBtn?.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            toggleNotesBtn?.addEventListener('click', () => toggleNotes());
            closeNotesBtn?.addEventListener('click', () => toggleNotes(false));

            function toggleGrid(force) {
                if (!gridModal) return;
                const open = typeof force === 'boolean' ? force : gridModal.classList.contains('hidden');
                gridModal.classList.toggle('hidden', !open);
                gridModal.setAttribute('aria-hidden', open ? 'false' : 'true');
                if (open) closeGridBtn?.focus();
            }
            toggleGridBtn?.addEventListener('click', () => toggleGrid());
            closeGridBtn?.addEventListener('click', () => toggleGrid(false));
            gridModal?.addEventListener('click', (e) => {
                if (e.target === gridModal) toggleGrid(false);
            });
            document.querySelectorAll('[data-grid-jump]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    renderSlide(parseInt(btn.dataset.gridJump, 10), true);
                    toggleGrid(false);
                });
            });

            fullscreenBtn?.addEventListener('click', () => {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen?.();
                } else {
                    document.exitFullscreen?.();
                }
            });
            document.addEventListener('fullscreenchange', () => {
                if (fullscreenLabel) {
                    fullscreenLabel.textContent = document.fullscreenElement ? 'Keluar Penuh' : 'Layar Penuh';
                }
            });

            document.querySelectorAll('[data-demo-launch]').forEach((link) => {
                link.addEventListener('click', () => {
                    try {
                        const origin = link.dataset.slideOrigin || String(currentSlide);
                        sessionStorage.setItem('kh_presenter_slide', origin);
                    } catch (e) {}
                });
            });

            document.addEventListener('keydown', (e) => {
                const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
                if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

                if (e.key === 'Escape') {
                    if (gridModal && !gridModal.classList.contains('hidden')) toggleGrid(false);
                    if (notesDrawer && !notesDrawer.classList.contains('hidden')) toggleNotes(false);
                    return;
                }
                if (gridModal && !gridModal.classList.contains('hidden')) return;

                if (e.key === 'ArrowRight' || e.key === 'PageDown' || e.key === ' ') {
                    if (tag !== 'button' && tag !== 'a') {
                        e.preventDefault();
                        renderSlide(currentSlide + 1, true);
                    }
                } else if (e.key === 'ArrowLeft' || e.key === 'PageUp') {
                    e.preventDefault();
                    renderSlide(currentSlide - 1, true);
                } else if (e.key === 'Home') {
                    renderSlide(1, true);
                } else if (e.key === 'End') {
                    renderSlide(totalSlides, true);
                } else if (e.key >= '1' && e.key <= '9') {
                    renderSlide(parseInt(e.key, 10), true);
                } else if (e.key === '0') {
                    renderSlide(10, true);
                } else if (e.key.toLowerCase() === 'n') {
                    toggleNotes();
                } else if (e.key.toLowerCase() === 'g') {
                    toggleGrid();
                } else if (e.key.toLowerCase() === 'f') {
                    fullscreenBtn?.click();
                } else if (e.key.toLowerCase() === 't') {
                    window.KostHubTheme?.toggle();
                }
            });

            let touchStartX = null;
            stage?.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0]?.screenX ?? null;
            }, { passive: true });
            stage?.addEventListener('touchend', (e) => {
                if (touchStartX === null) return;
                const dx = (e.changedTouches[0]?.screenX ?? touchStartX) - touchStartX;
                touchStartX = null;
                if (Math.abs(dx) < 55) return;
                if (dx < 0) renderSlide(currentSlide + 1, true);
                else renderSlide(currentSlide - 1, true);
            }, { passive: true });

            window.addEventListener('hashchange', () => renderSlide(parseHashSlide(), false));
            renderSlide(parseHashSlide(), false);
        })();
    </script>
</body>
</html>
