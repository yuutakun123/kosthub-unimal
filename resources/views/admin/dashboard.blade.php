<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    @include('partials.theme-head', [
        'title' => 'Admin Dashboard - KostHub'
    ])
</head>
<body class="min-h-full flex flex-col bg-[#F8FAFC] dark:bg-[#090B10] text-[#0B0F19] dark:text-[#F8FAFC] antialiased">

    <!-- Navbar -->
    <header class="sticky top-0 z-30 bg-white/95 dark:bg-[#090B10]/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center" aria-label="Beranda KostHub">
                <x-brand-logo size="sm" subtitle="Panel Audit & Verifikasi Admin" />
            </a>

            <!-- Desktop Actions -->
            <div class="hidden md:flex items-center gap-2.5">
                <a href="{{ route('kost.katalog') }}" class="min-h-[40px] inline-flex items-center px-3 py-1.5 text-xs font-bold text-blue-700 dark:text-blue-400 hover:underline">
                    Lihat Peta Katalog
                </a>
                <span class="text-xs bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 font-bold px-3 py-1.5 rounded-full border border-slate-200 dark:border-slate-700">
                    Role: Admin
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
                    data-mobile-menu-toggle="admin-mobile-menu"
                    aria-expanded="false"
                    aria-controls="admin-mobile-menu"
                    aria-label="Buka menu admin"
                    class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="admin-mobile-menu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-[#111622] px-4 py-4 space-y-2 text-sm">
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

        <!-- Stat Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white dark:bg-[#111622] p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Total Kost Terdaftar</p>
                <p class="text-3xl font-extrabold text-[#0B0F19] dark:text-white mt-2">{{ $totalKosts }}</p>
                <div class="mt-3 flex items-center gap-2 text-xs">
                    <span class="bg-sky-100 dark:bg-sky-950/70 text-sky-700 dark:text-sky-300 px-2.5 py-0.5 rounded font-bold">Putra: {{ $kostPutra }}</span>
                    <span class="bg-pink-100 dark:bg-pink-950/70 text-pink-800 dark:text-pink-300 px-2.5 py-0.5 rounded font-bold">Putri: {{ $kostPutri }}</span>
                </div>
            </div>

            <div class="bg-white dark:bg-[#111622] p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Total Kamar</p>
                <p class="text-3xl font-extrabold text-[#0B0F19] dark:text-white mt-2">{{ $totalRooms }}</p>
                <div class="mt-3 flex items-center gap-2 text-xs">
                    <span class="bg-emerald-50 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 px-2.5 py-0.5 rounded font-bold">Tersedia: {{ $roomsTersedia }}</span>
                    <span class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-2.5 py-0.5 rounded font-bold">Terisi: {{ $roomsTerisi }}</span>
                </div>
            </div>

            <div class="bg-white dark:bg-[#111622] p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Total Pengguna</p>
                <p class="text-3xl font-extrabold text-[#0B0F19] dark:text-white mt-2">{{ $totalUsers }}</p>
                <div class="mt-3 flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400 flex-wrap">
                    <span>Pemilik: {{ $totalPemilik }}</span>
                    <span>•</span>
                    <span>Putra: {{ $totalPencariPutra }}</span>
                    <span>•</span>
                    <span>Putri: {{ $totalPencariPutri }}</span>
                </div>
            </div>

            <div class="bg-white dark:bg-[#111622] p-5 rounded-2xl border border-slate-200 dark:border-slate-800">
                <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Tiket Komplain</p>
                <p class="text-3xl font-extrabold text-[#0B0F19] dark:text-white mt-2">{{ $totalTiket }}</p>
                <div class="mt-3 text-xs">
                    <span class="bg-amber-50 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 px-2.5 py-0.5 rounded font-bold">Menunggu: {{ $tiketPending }}</span>
                </div>
            </div>
        </section>

        <!-- Tabel Monitoring Kost & Verifikasi KYC + Upgrade F Instant Filter -->
        <section data-filter-root class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800 space-y-4">
                <div>
                    <h1 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Monitoring & Verifikasi Kost (Audit KYC)</h1>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Periksa kelengkapan berkas KTP, swafoto KTP, bukti kepemilikan, serta pemisahan kategori Syariah.</p>
                </div>

                @if($allKosts->isNotEmpty())
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <button type="button" data-filter-btn="all" aria-pressed="true" class="min-h-[36px] px-3 py-1 text-xs font-bold rounded-lg border border-blue-600 bg-blue-600 text-white">Semua</button>
                            <button type="button" data-filter-btn="pending" aria-pressed="false" class="min-h-[36px] px-3 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Menunggu Review</button>
                            <button type="button" data-filter-btn="verified" aria-pressed="false" class="min-h-[36px] px-3 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Terverifikasi</button>
                            <button type="button" data-filter-btn="putra" aria-pressed="false" class="min-h-[36px] px-3 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Putra</button>
                            <button type="button" data-filter-btn="putri" aria-pressed="false" class="min-h-[36px] px-3 py-1 text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Putri</button>
                        </div>
                        <div class="flex items-center gap-2">
                            <label for="admin-filter-search" class="sr-only">Cari nama kost atau pemilik</label>
                            <input id="admin-filter-search" type="search" data-filter-search placeholder="Cari nama kost, pemilik, alamat..." class="min-h-[36px] text-xs px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white">
                            <span data-filter-count class="text-xs text-slate-600 dark:text-slate-400 font-semibold whitespace-nowrap">{{ $allKosts->count() }} ditampilkan</span>
                        </div>
                    </div>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm text-left">
                    <thead class="bg-[#F1F5F9] dark:bg-[#181F30] text-slate-700 dark:text-slate-300 uppercase text-xs font-bold">
                        <tr>
                            <th class="py-3 px-4">Nama Kost</th>
                            <th class="py-3 px-4">Tipe Syariah</th>
                            <th class="py-3 px-4">Pemilik Kost</th>
                            <th class="py-3 px-4">Alamat & Koordinat</th>
                            <th class="py-3 px-4">Berkas KYC</th>
                            <th class="py-3 px-4">Kamar</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Tindakan Audit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($allKosts as $kost)
                            <tr
                                data-filter-item
                                data-status="{{ $kost->is_verified ? 'verified' : 'pending' }}"
                                data-type="{{ $kost->tipe_kost }}"
                                data-search="{{ $kost->nama_kost }} {{ $kost->alamat }} {{ $kost->user->name ?? '' }} {{ $kost->user->email ?? '' }}"
                                class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition"
                            >
                                <td class="py-3.5 px-4 font-bold text-[#0B0F19] dark:text-white">
                                    {{ $kost->nama_kost }}
                                    <div class="text-xs text-slate-600 dark:text-slate-400 font-normal font-mono">WA: {{ $kost->no_hp ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-xs font-bold uppercase px-2.5 py-1 rounded-full {{ $kost->tipe_kost === 'putra' ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300' : 'bg-pink-100 text-pink-800 dark:bg-pink-950/70 dark:text-pink-300' }}">
                                        {{ $kost->tipe_kost }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-700 dark:text-slate-300">
                                    <div class="font-semibold">{{ $kost->user->name ?? 'N/A' }}</div>
                                    <div class="text-xs text-slate-600 dark:text-slate-400">{{ $kost->user->email ?? '' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-700 dark:text-slate-300 max-w-xs">
                                    <div class="truncate">{{ $kost->alamat }}</div>
                                    <div class="text-xs text-slate-600 dark:text-slate-400 font-mono">{{ $kost->latitude }}, {{ $kost->longitude }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-xs space-y-1">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-700 dark:text-slate-300 font-semibold">KTP:</span>
                                        @if($kost->foto_ktp)
                                            <a href="{{ route('admin.kost.kyc', [$kost, 'ktp']) }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 dark:text-blue-400 underline font-bold">
                                                Lihat KTP
                                            </a>
                                        @else
                                            <span class="text-slate-600 dark:text-slate-400">Belum Ada</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-700 dark:text-slate-300 font-semibold">Selfie:</span>
                                        @if($kost->foto_selfie_ktp)
                                            <a href="{{ route('admin.kost.kyc', [$kost, 'selfie']) }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 dark:text-blue-400 underline font-bold">
                                                Lihat Selfie
                                            </a>
                                        @else
                                            <span class="text-slate-600 dark:text-slate-400">Belum Ada</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-700 dark:text-slate-300 font-semibold">Kepemilikan:</span>
                                        @if($kost->bukti_kepemilikan)
                                            <a href="{{ route('admin.kost.kyc', [$kost, 'kepemilikan']) }}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 dark:text-emerald-400 underline font-bold">
                                                Lihat PBB / Keuchik
                                            </a>
                                        @else
                                            <span class="text-slate-600 dark:text-slate-400">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-lg">
                                        {{ $kost->rooms->count() }} Kamar
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 max-w-xs">
                                    @if($kost->is_verified)
                                        <span class="text-xs font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/70 border border-emerald-200 dark:border-emerald-800 px-2.5 py-0.5 rounded-full inline-block">
                                            Terverifikasi
                                        </span>
                                    @else
                                        <span class="text-xs font-bold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/70 border border-amber-200 dark:border-amber-800 px-2.5 py-0.5 rounded-full inline-block">
                                            Menunggu Review
                                        </span>
                                    @endif
                                    @if($kost->catatan_verifikasi)
                                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-snug">{{ $kost->catatan_verifikasi }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <form method="POST" action="{{ route('admin.kost.toggle', $kost) }}" data-loading-form class="inline-flex flex-col items-end gap-1.5">
                                        @csrf
                                        <label for="catatan-verifikasi-{{ $kost->id }}" class="text-[11px] font-bold text-slate-700 dark:text-slate-300">
                                            Catatan Audit
                                        </label>
                                        <input
                                            id="catatan-verifikasi-{{ $kost->id }}"
                                            type="text"
                                            name="catatan_verifikasi"
                                            value=""
                                            placeholder="Catatan audit (opsional)"
                                            class="text-xs px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#090B10] text-slate-900 dark:text-white w-48"
                                        >
                                        <button type="submit" data-loading-text="Memproses..." class="min-h-[38px] text-xs px-3.5 py-1.5 rounded-lg font-bold {{ $kost->is_verified ? 'bg-amber-50 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 hover:bg-amber-100 border border-amber-300 dark:border-amber-800' : 'bg-emerald-700 text-white hover:bg-emerald-800' }} transition">
                                            {{ $kost->is_verified ? 'Tangguhkan' : 'Verifikasi' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-600 dark:text-slate-400 text-sm">
                                    Belum ada data kost terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div data-filter-empty class="hidden py-6 text-center text-xs text-slate-600 dark:text-slate-400">
                    Tidak ada properti kost yang sesuai dengan filter.
                </div>
            </div>
        </section>
    </main>
    <x-presenter-dock />
</body>
</html>
