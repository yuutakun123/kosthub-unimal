<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    @include('partials.theme-head', [
        'title' => ($user->isPenghuni() ? 'Portal Penghuni Kost' : 'Dashboard Pencarian Kost') . ' - KostHub'
    ])
</head>
<body class="min-h-full flex flex-col bg-[#F8FAFC] dark:bg-[#090B10] text-[#0B0F19] dark:text-[#F8FAFC] antialiased">

    <!-- Responsive Header -->
    <header class="sticky top-0 z-30 bg-white/95 dark:bg-[#090B10]/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center" aria-label="Beranda KostHub">
                <x-brand-logo size="sm" :subtitle="$user->isPenghuni() ? 'Portal Penghuni Kost' : 'Pencarian Kost Unimal'" />
            </a>

            <!-- Desktop Actions -->
            <div class="hidden md:flex items-center gap-2.5">
                @if(!$user->isPenghuni())
                    <a href="{{ route('kost.katalog') }}" class="min-h-[40px] inline-flex items-center px-3 py-1.5 text-xs font-bold text-blue-700 dark:text-blue-400 hover:underline">
                        Peta Interaktif
                    </a>
                @endif

                <span class="text-xs font-bold px-3 py-1.5 rounded-full border capitalize {{ $user->isPenghuni() ? 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800' : 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800' }}">
                    {{ $user->isPenghuni() ? 'Penghuni ' . ucfirst($user->gender) : 'Pencari ' . ucfirst($user->gender) }}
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
                    data-mobile-menu-toggle="pencari-mobile-menu"
                    aria-expanded="false"
                    aria-controls="pencari-mobile-menu"
                    aria-label="Buka menu akun"
                    class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="pencari-mobile-menu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-[#111622] px-4 py-4 space-y-2 text-sm">
            <div class="px-2 py-1 text-xs font-bold text-slate-600 dark:text-slate-400">
                {{ $user->name }} ({{ $user->isPenghuni() ? 'Penghuni ' . ucfirst($user->gender) : 'Pencari ' . ucfirst($user->gender) }})
            </div>
            @if(!$user->isPenghuni())
                <a href="{{ route('kost.katalog') }}" class="min-h-[44px] flex items-center px-3 rounded-lg font-semibold text-blue-700 dark:text-blue-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                    Buka Peta Interaktif
                </a>
            @endif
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

        @if($user->isPenghuni() && $currentRoom)
            @php
                $kost = $currentRoom->kost;
                $pemilik = $kost->user;
                $waNumber = $kost->no_hp ? preg_replace('/\D/', '', $kost->no_hp) : null;
                $waLink = $waNumber ? 'https://wa.me/'.$waNumber.'?text=Halo%20Pemilik%20'.urlencode($kost->nama_kost).',%20saya%20'.urlencode($user->name).'%20dari%20'.urlencode($currentRoom->nomor_kamar) : null;
                $unpaidCount = $user->unpaidBillingsCount();
            @endphp

            <!-- Banner Penghuni Aktif -->
            <section class="bg-[#0B0F19] text-white rounded-2xl p-6 sm:p-8 border border-slate-800 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#4482EE] text-black uppercase tracking-wide">
                        Status: Penghuni Aktif
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                        Selamat Datang, {{ $user->name }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Anda sedang menempati <strong>{{ $currentRoom->nomor_kamar }}</strong> di <strong>{{ $kost->nama_kost }}</strong>. Pantau tagihan bulanan, lakukan simulasi pembayaran QRIS, dan kirim tiket perbaikan fasilitas dari panel ini.
                    </p>
                </div>

                <div class="flex flex-col items-start md:items-end gap-2 shrink-0">
                    <form method="POST" action="{{ route('pencari.checkout') }}"
                          data-loading-form
                          onsubmit="return {{ $unpaidCount > 0 ? "alert('Anda masih memiliki {$unpaidCount} tagihan belum lunas. Lunasi seluruh tagihan kamar terlebih dahulu sebelum check-out.'); false;" : "confirm('Apakah Anda yakin ingin check-out dari kamar kost ini? Status akun akan kembali menjadi Pencari Kost.');" }}">
                        @csrf
                        <button type="submit"
                                data-loading-text="Memproses..."
                                class="min-h-[44px] px-5 py-2.5 {{ $unpaidCount > 0 ? 'bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700' : 'bg-rose-600 hover:bg-rose-700 text-white' }} font-bold rounded-xl text-xs sm:text-sm transition whitespace-nowrap">
                            Keluar dari Kost (Check-Out)
                        </button>
                    </form>
                    @if($unpaidCount > 0)
                        <span class="text-xs text-amber-200 bg-amber-950/80 border border-amber-700 px-3 py-1 rounded-full font-semibold">
                            {{ $unpaidCount }} tagihan belum lunas
                        </span>
                    @endif
                </div>
            </section>

            <!-- Ringkasan Kamar & Kost -->
            <section class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-200 dark:border-slate-800">
                    <div>
                        <span class="text-xs font-bold uppercase px-2.5 py-1 rounded-full {{ $kost->tipe_kost === 'putra' ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300' : 'bg-pink-100 text-pink-800 dark:bg-pink-950/70 dark:text-pink-300' }}">
                            Kost Khusus {{ ucfirst($kost->tipe_kost) }}
                        </span>
                        <h2 class="text-xl font-extrabold text-[#0B0F19] dark:text-white mt-2">{{ $kost->nama_kost }}</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">{{ $kost->alamat }}</p>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap">
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $kost->latitude }},{{ $kost->longitude }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] inline-flex items-center px-3.5 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-bold text-xs rounded-xl border border-slate-200 dark:border-slate-700 transition">
                            Buka Peta Rute
                        </a>
                        @if($waLink)
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] inline-flex items-center px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition">
                                WhatsApp Pemilik
                            </a>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Kamar Dihuni</p>
                        <p class="text-xl font-extrabold text-[#0B0F19] dark:text-white">{{ $currentRoom->nomor_kamar }}</p>
                        <p class="text-xs font-bold text-blue-700 dark:text-blue-400">Rp {{ number_format($currentRoom->harga_bulanan, 0, ',', '.') }} / bulan</p>
                        @if($currentRoom->deskripsi)
                            <p class="text-xs text-slate-600 dark:text-slate-400 pt-1">{{ $currentRoom->deskripsi }}</p>
                        @endif
                    </div>

                    <div class="space-y-2">
                        <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Fasilitas Kost</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($kost->facilities as $fac)
                                <span class="text-xs bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 px-2.5 py-1 rounded-lg font-medium">
                                    {{ $fac->nama }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <p class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Pemilik Kost</p>
                        <p class="text-sm font-extrabold text-[#0B0F19] dark:text-white">{{ $pemilik->name ?? 'Pemilik Kost' }}</p>
                        <p class="text-xs text-slate-600 dark:text-slate-400 font-mono">HP/WA: {{ $kost->no_hp ?? '-' }}</p>
                        <a href="{{ route('kost.show', $kost) }}" class="inline-block text-xs text-blue-700 dark:text-blue-400 hover:underline font-bold pt-1">
                            Lihat Detail Kost & Ulasan
                        </a>
                    </div>
                </div>
            </section>

            <!-- Tagihan Kamar & Accessible QRIS Modal (Upgrade E) -->
            <section class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4">
                <div class="flex items-center justify-between flex-wrap gap-2 pb-3 border-b border-slate-200 dark:border-slate-800">
                    <div>
                        <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Tagihan Kamar Kamu & Pembayaran QRIS</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Daftar tagihan sewa, listrik, dan air kamar Anda.</p>
                    </div>
                    <span class="text-xs bg-amber-50 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 font-bold px-3 py-1 rounded-full border border-amber-200 dark:border-amber-800">
                        {{ $myBillings->where('status', 'belum_lunas')->count() }} Tagihan Belum Lunas
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-xs">
                        <thead class="bg-[#F1F5F9] dark:bg-[#181F30] text-slate-700 dark:text-slate-300 uppercase font-bold">
                            <tr>
                                <th class="py-3 px-4 text-left">Jenis Tagihan</th>
                                <th class="py-3 px-4 text-left">Jatuh Tempo</th>
                                <th class="py-3 px-4 text-left">Nominal</th>
                                <th class="py-3 px-4 text-left">Status</th>
                                <th class="py-3 px-4 text-right">Aksi Bayar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse($myBillings as $bill)
                                <tr>
                                    <td class="py-3.5 px-4 capitalize font-bold text-[#0B0F19] dark:text-white">
                                        {{ $bill->jenis_tagihan }}
                                        @if($bill->keterangan)
                                            <span class="block text-[11px] text-slate-600 dark:text-slate-400 font-normal">{{ $bill->keterangan }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-700 dark:text-slate-300">
                                        {{ $bill->jatuh_tempo->format('d M Y') }}
                                    </td>
                                    <td class="py-3.5 px-4 font-extrabold text-[#0B0F19] dark:text-white text-sm">
                                        Rp {{ number_format($bill->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-1 rounded-full font-bold text-[11px] uppercase {{ $bill->status === 'lunas' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/70 dark:text-emerald-300 dark:border-emerald-800' : 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/70 dark:text-amber-300 dark:border-amber-800' }}">
                                            {{ $bill->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        @if($bill->status === 'lunas')
                                            <span class="text-emerald-700 dark:text-emerald-400 font-bold text-xs">Pembayaran Selesai</span>
                                        @else
                                            <button
                                                type="button"
                                                data-modal-open="qris-modal-{{ $bill->id }}"
                                                class="min-h-[40px] bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs px-3.5 py-2 rounded-lg transition inline-flex items-center"
                                            >
                                                Bayar via QRIS
                                            </button>

                                            <!-- Accessible QRIS Simulation Modal (R-26, R-32, R-36) -->
                                            <div
                                                id="qris-modal-{{ $bill->id }}"
                                                data-kh-modal
                                                role="dialog"
                                                aria-modal="true"
                                                aria-labelledby="qris-title-{{ $bill->id }}"
                                                aria-hidden="true"
                                                class="hidden fixed inset-0 z-50 bg-slate-950/75 flex items-center justify-center p-4"
                                            >
                                                <div class="bg-white dark:bg-[#111622] rounded-2xl max-w-sm w-full p-6 space-y-4 border border-slate-200 dark:border-slate-700 text-center shadow-2xl">
                                                    <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                                                        <div class="flex items-center gap-2">
                                                            <x-brand-logo size="sm" />
                                                            <span id="qris-title-{{ $bill->id }}" class="text-xs font-bold text-slate-700 dark:text-slate-300">Simulator QRIS</span>
                                                        </div>
                                                        <button
                                                            type="button"
                                                            data-modal-close
                                                            data-modal-initial
                                                            aria-label="Tutup modal pembayaran"
                                                            class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-bold text-sm"
                                                        >
                                                            ✕
                                                        </button>
                                                    </div>

                                                    <div class="space-y-1">
                                                        <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-amber-50 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                                            Mode Simulasi Pembayaran
                                                        </span>
                                                        <p class="text-xs text-slate-600 dark:text-slate-400 pt-1">Total Tagihan:</p>
                                                        <p class="text-2xl font-extrabold text-[#0B0F19] dark:text-white">Rp {{ number_format($bill->nominal, 0, ',', '.') }}</p>
                                                        <p class="text-xs font-medium text-slate-600 dark:text-slate-400">{{ $kost->nama_kost }} • {{ ucfirst($bill->jenis_tagihan) }}</p>
                                                    </div>

                                                    <div class="p-4 bg-[#F8FAFC] dark:bg-[#090B10] rounded-xl border border-slate-200 dark:border-slate-800 inline-block mx-auto">
                                                        <svg class="w-40 h-40 mx-auto text-[#0B0F19] dark:text-white" viewBox="0 0 100 100" fill="currentColor" aria-label="Kode QR Simulasi Pembayaran">
                                                            <path d="M0 0h30v30H0zm5 5h20v20H5zm35 0h10v10H40zm15 0h10v10H55zm15 0h30v30H70zm5 5h20v20H75zm-35 15h10v10H40zm15 0h10v10H55zm-55 20h30v30H0zm5 5h20v20H5zm35 0h10v10H40zm15 0h10v10H55zm15 0h10v10H70zm15 0h15v15H85zm-30 15h10v10H55zm15 0h10v10H70zm-45 15h10v10H25zm15 0h10v10H40zm30 0h10v10H70zm15 0h15v15H85z"/>
                                                        </svg>
                                                        <p class="text-[11px] font-mono font-semibold text-slate-600 dark:text-slate-400 mt-2">
                                                            Ref Simulasi: SIM-{{ $bill->id }}
                                                        </p>
                                                    </div>

                                                    <div class="text-xs text-slate-600 dark:text-slate-400 bg-[#F8FAFC] dark:bg-[#090B10] p-3 rounded-xl text-left space-y-1 border border-slate-200 dark:border-slate-800">
                                                        <p>1. Kode QR ini adalah pratinjau simulasi pembayaran.</p>
                                                        <p>2. Klik tombol konfirmasi di bawah untuk menandai tagihan sebagai lunas pada sistem.</p>
                                                    </div>

                                                    <div class="flex items-center gap-2 pt-1">
                                                        <button type="button" data-modal-close class="min-h-[44px] px-4 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-bold text-xs rounded-xl transition">
                                                            Batal
                                                        </button>
                                                        <form method="POST" action="{{ route('pencari.billings.pay', $bill) }}" data-loading-form class="flex-1">
                                                            @csrf
                                                            <button type="submit" data-loading-text="Memverifikasi..." class="w-full min-h-[44px] bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs py-2.5 px-4 rounded-xl transition">
                                                                Konfirmasi Bayar (Simulasi)
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-600 dark:text-slate-400 text-xs">
                                        Belum ada catatan tagihan untuk kamar Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Tiket Komplain Fasilitas -->
            <section class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-5">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-3 border-b border-slate-200 dark:border-slate-800">
                    <div>
                        <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Tiket Komplain Fasilitas (Lapor Kerusakan)</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Laporkan kerusakan fasilitas kamar langsung kepada pemilik kost.</p>
                    </div>

                    <details class="w-full sm:w-auto">
                        <summary class="min-h-[40px] bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition inline-flex items-center">
                            + Lapor Kerusakan Fasilitas
                        </summary>
                        <form method="POST" action="{{ route('pencari.tickets.store') }}" data-loading-form class="mt-4 p-4 bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-700 rounded-xl space-y-3 text-xs">
                            @csrf
                            <div class="p-3 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 rounded-lg text-blue-800 dark:text-blue-200 font-bold">
                                Lokasi Kamar: {{ $kost->nama_kost }} • {{ $currentRoom->nomor_kamar }}
                            </div>
                            <div>
                                <label for="ticket-judul" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Judul Masalah</label>
                                <input id="ticket-judul" type="text" name="judul" placeholder="Contoh: Lampu kamar mandi mati" class="w-full min-h-[40px] p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                            </div>
                            <div>
                                <label for="ticket-deskripsi" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Detail Kerusakan</label>
                                <textarea id="ticket-deskripsi" name="deskripsi" rows="3" placeholder="Jelaskan kondisi kerusakan agar pemilik cepat menindaklanjuti..." class="w-full p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required></textarea>
                            </div>
                            <button type="submit" data-loading-text="Mengirim tiket..." class="w-full min-h-[44px] bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl transition">
                                Kirim Tiket Komplain
                            </button>
                        </form>
                    </details>
                </div>

                <div class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($myTickets as $ticket)
                        <div class="py-4 flex items-start justify-between text-xs gap-4">
                            <div class="space-y-1">
                                <h3 class="font-extrabold text-[#0B0F19] dark:text-white text-sm">{{ $ticket->judul }}</h3>
                                <p class="text-slate-600 dark:text-slate-400">{{ $ticket->room->kost->nama_kost ?? 'Kost' }} • {{ $ticket->room->nomor_kamar ?? '-' }} • {{ $ticket->created_at->diffForHumans() }}</p>
                                <p class="text-slate-700 dark:text-slate-300 pt-1">"{{ $ticket->deskripsi }}"</p>
                            </div>
                            <span class="text-[11px] font-bold uppercase px-3 py-1 rounded-full shrink-0 {{ $ticket->status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/70 dark:text-emerald-300 dark:border-emerald-800' : ($ticket->status === 'diproses' ? 'bg-sky-100 text-sky-700 border border-sky-200 dark:bg-sky-950/70 dark:text-sky-300 dark:border-sky-800' : 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/70 dark:text-amber-300 dark:border-amber-800') }}">
                                {{ $ticket->status }}
                            </span>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-600 dark:text-slate-400 text-xs">
                            Belum ada tiket komplain kerusakan yang dikirimkan.
                        </div>
                    @endforelse
                </div>
            </section>

        @else
            <!-- MODE 2: PENCARI KOST AKTIF -->
            <section class="bg-[#0B0F19] text-white rounded-2xl p-6 sm:p-8 border border-slate-800 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#4482EE] text-black uppercase tracking-wide">
                        Status: Pencari Kost Aktif
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                        Halo, {{ $user->name }} (Khusus Kost {{ ucfirst($user->gender) }})
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Anda belum menempati kamar kost. Gunakan filter pencocokan di bawah atau buka peta interaktif untuk menemukan kamar yang sesuai, lalu ajukan sewa kamar.
                    </p>
                </div>
                <a href="{{ route('kost.katalog') }}" class="min-h-[44px] inline-flex items-center px-5 py-3 bg-[#4482EE] hover:bg-blue-500 text-black font-extrabold rounded-xl text-xs sm:text-sm transition shrink-0">
                    Buka Peta Interaktif
                </a>
            </section>

            @if(isset($myApplication) && $myApplication)
                <section class="bg-amber-50 dark:bg-amber-950/50 border border-amber-300 dark:border-amber-800 rounded-2xl p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="space-y-1.5 max-w-2xl">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 dark:bg-amber-900 text-amber-800 dark:text-amber-200 uppercase">
                            Menunggu Verifikasi Pemilik
                        </span>
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#0B0F19] dark:text-white">
                            Pengajuan: {{ $myApplication->room->nomor_kamar }} di {{ $myApplication->room->kost->nama_kost }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                            Permohonan Anda telah dikirim ke pemilik kost (<strong>{{ $myApplication->room->kost->user->name ?? 'Pemilik' }}</strong>) untuk verifikasi sebelum status penghuni diaktifkan.
                        </p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0 flex-wrap">
                        @if($myApplication->room->kost->no_hp)
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $myApplication->room->kost->no_hp) }}?text=Halo%20Pemilik%20Kost,%20saya%20{{ urlencode($user->name) }}%20telah%20mengajukan%20permohonan%20sewa%20kamar%20{{ urlencode($myApplication->room->nomor_kamar) }}%20di%20KostHub" target="_blank" rel="noopener noreferrer" class="min-h-[44px] inline-flex items-center px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition">
                                Hubungi via WA
                            </a>
                        @endif
                        <form method="POST" action="{{ route('pencari.applications.cancel', $myApplication) }}" data-loading-form onsubmit="return confirm('Apakah Anda yakin ingin membatalkan permohonan sewa kamar ini?')">
                            @csrf
                            <button type="submit" data-loading-text="Membatalkan..." class="min-h-[44px] px-4 py-2.5 bg-white dark:bg-[#111622] hover:bg-rose-50 dark:hover:bg-rose-950/60 text-rose-700 dark:text-rose-300 font-bold text-xs rounded-xl border border-rose-300 dark:border-rose-800 transition">
                                Batalkan
                            </button>
                        </form>
                    </div>
                </section>
            @endif

            <!-- Robot Matching Form -->
            <section class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4">
                <div class="flex items-center justify-between flex-wrap gap-2 pb-3 border-b border-slate-200 dark:border-slate-800">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-[#0B0F19] dark:text-white">Robot Matching Pencarian Kost</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Sesuaikan batas anggaran dan fasilitas wajib untuk menyaring properti khusus {{ ucfirst($user->gender) }}.</p>
                    </div>
                    @if($maxBudget || !empty($selectedFacilities))
                        <a href="{{ route('pencari.dashboard') }}" class="text-xs text-rose-700 dark:text-rose-400 hover:underline font-bold">
                            Reset Filter
                        </a>
                    @endif
                </div>

                <form method="GET" action="{{ route('pencari.dashboard') }}" data-loading-form class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="pencari-max-budget" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5">Maksimal Budget Bulanan (Rp)</label>
                            <input
                                id="pencari-max-budget"
                                type="number"
                                name="max_budget"
                                value="{{ $maxBudget }}"
                                placeholder="Contoh: 500000"
                                class="w-full min-h-[44px] text-xs px-3 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white"
                            >
                        </div>

                        <div>
                            <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5">Fasilitas Wajib</span>
                            <div class="flex flex-wrap gap-2">
                                @foreach($allFacilities as $fac)
                                    <label for="pencari-fac-{{ $fac->id }}" class="inline-flex items-center gap-1.5 min-h-[38px] text-xs bg-[#F8FAFC] dark:bg-[#090B10] hover:bg-blue-50 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 px-3 py-1.5 rounded-lg transition">
                                        <input
                                            id="pencari-fac-{{ $fac->id }}"
                                            type="checkbox"
                                            name="facilities[]"
                                            value="{{ $fac->id }}"
                                            {{ in_array($fac->id, (array)$selectedFacilities) ? 'checked' : '' }}
                                            class="rounded text-blue-600"
                                        >
                                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $fac->nama }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <button type="submit" data-loading-text="Menjalankan pencocokan..." class="w-full min-h-[44px] bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm py-3 rounded-xl transition">
                        Jalankan Robot Matching
                    </button>
                </form>
            </section>

            <!-- Hasil Rekomendasi Kost -->
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">
                        Hasil Rekomendasi Kost ({{ $kosts->count() }} Ditemukan)
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($kosts as $k)
                        @php
                            $kamarTersedia = $k->rooms->where('status', 'tersedia');
                            $hargaTermurah = $kamarTersedia->min('harga_bulanan') ?? $k->rooms->min('harga_bulanan');
                            $waNum = $k->no_hp ? preg_replace('/\D/', '', $k->no_hp) : null;
                            $waLink = $waNum ? 'https://wa.me/'.$waNum.'?text=Halo%20saya%20tertarik%20dengan%20kost%20'.urlencode($k->nama_kost).'%20di%20KostHub' : null;
                            $avgRating = $k->average_rating;
                            $reviewCount = $k->reviews->count();
                            $distanceKm = $k->distance_to_unimal_km;
                        @endphp
                        <article class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden flex flex-col">
                            <a href="{{ route('kost.show', $k) }}" class="block relative h-48 w-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                <img src="{{ $k->foto_url }}" alt="Foto {{ $k->nama_kost }}" width="800" height="480" loading="lazy" class="w-full h-full object-cover">
                                <span class="absolute top-3 left-3 text-[11px] font-bold uppercase px-2.5 py-1 rounded-full text-white {{ $k->tipe_kost === 'putra' ? 'bg-sky-700' : 'bg-pink-700' }}">
                                    Kost {{ ucfirst($k->tipe_kost) }}
                                </span>
                                <span class="absolute bottom-3 right-3 text-xs font-bold px-2.5 py-1 rounded-full {{ $kamarTersedia->count() > 0 ? 'bg-emerald-700 text-white' : 'bg-slate-800 text-white' }}">
                                    {{ $kamarTersedia->count() }} Kamar Tersedia
                                </span>
                            </a>

                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-extrabold text-[#0B0F19] dark:text-white text-base leading-snug">
                                            <a href="{{ route('kost.show', $k) }}" class="hover:text-blue-700 dark:hover:text-blue-400">{{ $k->nama_kost }}</a>
                                        </h3>
                                        @if($reviewCount > 0)
                                            <span class="shrink-0 bg-amber-50 dark:bg-amber-950/70 border border-amber-200 dark:border-amber-800 rounded-lg px-2 py-0.5 text-xs font-bold text-amber-700 dark:text-amber-300">
                                                ★ {{ number_format($avgRating, 1) }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-1">{{ $k->alamat }}</p>
                                    @if($distanceKm !== null)
                                        <p class="text-xs font-mono text-blue-700 dark:text-blue-400 font-semibold">{{ number_format($distanceKm, 1) }} km dari Unimal Reuleut</p>
                                    @endif

                                    @if($k->facilities->isNotEmpty())
                                        <div class="flex flex-wrap gap-1 pt-1">
                                            @foreach($k->facilities->take(3) as $fac)
                                                <span class="text-[11px] bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 px-2 py-0.5 rounded-md font-medium">
                                                    {{ $fac->nama }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                @if($kamarTersedia->isNotEmpty())
                                    <div class="pt-3 border-t border-slate-200 dark:border-slate-800 space-y-2">
                                        <p class="text-[11px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Kamar Siap Huni</p>
                                        <div class="space-y-2">
                                            @foreach($kamarTersedia->take(2) as $kmr)
                                                <div class="flex items-center justify-between gap-2 text-xs py-1.5">
                                                    <div>
                                                        <span class="font-bold text-[#0B0F19] dark:text-white">{{ $kmr->nomor_kamar }}</span>
                                                        <span class="text-xs text-blue-700 dark:text-blue-400 font-semibold block">Rp {{ number_format($kmr->harga_bulanan, 0, ',', '.') }}/bln</span>
                                                    </div>
                                                    @if(in_array($kmr->id, $appliedRoomIds ?? []))
                                                        <span class="px-2.5 py-1 bg-amber-50 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 font-bold text-[11px] rounded-lg border border-amber-200 dark:border-amber-800">
                                                            Menunggu Verifikasi
                                                        </span>
                                                    @else
                                                        <form method="POST" action="{{ route('pencari.rooms.rent', $kmr) }}" data-loading-form onsubmit="return confirm('Ajukan permohonan menempati {{ $kmr->nomor_kamar }} di {{ $k->nama_kost }}? Pemilik kost akan memverifikasi permohonan Anda terlebih dahulu.');">
                                                            @csrf
                                                            <button type="submit" data-loading-text="Mengajukan..." class="min-h-[38px] px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-lg transition">
                                                                Tempati
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-2">
                                    <div>
                                        <span class="text-[11px] text-slate-600 dark:text-slate-400 block">Mulai dari</span>
                                        <p class="text-sm font-extrabold text-[#0B0F19] dark:text-white">
                                            {{ $hargaTermurah ? 'Rp ' . number_format($hargaTermurah, 0, ',', '.') . '/bln' : 'Hubungi Pemilik' }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $k->latitude }},{{ $k->longitude }}" target="_blank" rel="noopener noreferrer" class="min-h-[40px] inline-flex items-center px-2.5 py-1.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-semibold rounded-lg text-xs">
                                            Rute
                                        </a>
                                        @if($waLink)
                                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="min-h-[40px] inline-flex items-center px-2.5 py-1.5 bg-emerald-50 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 font-bold rounded-lg text-xs">
                                                WA
                                            </a>
                                        @endif
                                        <a href="{{ route('kost.show', $k) }}" class="min-h-[40px] inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-lg transition">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full bg-white dark:bg-[#111622] p-12 text-center rounded-2xl border border-slate-200 dark:border-slate-800">
                            <h3 class="font-bold text-[#0B0F19] dark:text-white text-base">Tidak Ada Kost yang Cocok</h3>
                            <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Sesuaikan filter anggaran atau kurangi pilihan fasilitas wajib.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Roommate Finder Board -->
            <section class="bg-white dark:bg-[#111622] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-5">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-3 border-b border-slate-200 dark:border-slate-800">
                    <div>
                        <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Roommate Finder (Cari Teman Sekamar)</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Khusus sesama mahasiswa {{ ucfirst($user->gender) }} sesuai pemisahan Syariah.</p>
                    </div>

                    <details class="w-full sm:w-auto">
                        <summary class="min-h-[40px] bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition inline-flex items-center">
                            + Pasang Iklan Cari Teman
                        </summary>
                        <form method="POST" action="{{ route('pencari.roommates.store') }}" data-loading-form class="mt-4 p-4 bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-700 rounded-xl space-y-3 text-xs">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="rm-judul" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Judul Postingan</label>
                                    <input id="rm-judul" type="text" name="judul" placeholder="Contoh: Cari teman patungan kamar dekat FT Reuleut" class="w-full min-h-[40px] p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                </div>
                                <div>
                                    <label for="rm-jurusan" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Jurusan / Fakultas & Semester</label>
                                    <input id="rm-jurusan" type="text" name="kampus_jurusan" placeholder="Contoh: Teknik Informatika Unimal - Semester 4" class="w-full min-h-[40px] p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                </div>
                                <div>
                                    <label for="rm-budget" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Estimasi Budget Patungan (Rp / Bulan)</label>
                                    <input id="rm-budget" type="number" name="budget_patungan" placeholder="Contoh: 250000" class="w-full min-h-[40px] p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                </div>
                                <div>
                                    <label for="rm-lokasi" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Lokasi yang Diinginkan</label>
                                    <input id="rm-lokasi" type="text" name="lokasi_diinginkan" placeholder="Contoh: Jl. Kampus Unimal Reuleut" class="w-full min-h-[40px] p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required>
                                </div>
                            </div>
                            <div>
                                <label for="rm-kriteria" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Kriteria Teman yang Dicari</label>
                                <textarea id="rm-kriteria" name="kriteria" rows="2" placeholder="Contoh: Menjaga kebersihan kamar, tertib waktu istirahat, tidak merokok..." class="w-full p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white" required></textarea>
                            </div>
                            <div>
                                <label for="rm-nowa" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Nomor WhatsApp untuk Dihubungi</label>
                                <input id="rm-nowa" type="text" name="no_wa" placeholder="Contoh: 628123456789" class="w-full min-h-[40px] p-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-slate-900 dark:text-white">
                            </div>
                            <button type="submit" data-loading-text="Mempublikasikan..." class="w-full min-h-[44px] bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl transition">
                                Publikasikan Postingan
                            </button>
                        </form>
                    </details>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($roommates as $rm)
                        <article class="p-5 rounded-xl border {{ $rm->user_id === $user->id ? 'border-blue-300 dark:border-blue-800 bg-blue-50/40 dark:bg-blue-950/20' : 'border-slate-200 dark:border-slate-800 bg-[#F8FAFC] dark:bg-[#090B10]' }} space-y-3 flex flex-col justify-between">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="text-[11px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ $rm->tipe_gender === 'putra' ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300' : 'bg-pink-100 text-pink-800 dark:bg-pink-950/70 dark:text-pink-300' }}">
                                        {{ $rm->tipe_gender === 'putra' ? 'Teman Putra' : 'Teman Putri' }}
                                    </span>
                                    <span class="text-xs font-extrabold text-emerald-700 dark:text-emerald-400">
                                        Patungan: Rp {{ number_format($rm->budget_patungan, 0, ',', '.') }}/bln
                                    </span>
                                </div>
                                <h3 class="font-bold text-[#0B0F19] dark:text-white text-sm pt-1">{{ $rm->judul }}</h3>
                                <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">{{ $rm->kampus_jurusan }} • {{ $rm->lokasi_diinginkan }}</p>
                                <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed pt-1">"{{ $rm->kriteria }}"</p>
                            </div>

                            <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-2 text-xs flex-wrap">
                                <span class="text-slate-600 dark:text-slate-400 flex items-center gap-1.5">
                                    <span>{{ $rm->user->name ?? 'Mahasiswa' }}</span>
                                    @if($rm->user_id === $user->id)
                                        <span class="px-2 py-0.5 bg-blue-100 dark:bg-blue-950/70 text-blue-700 dark:text-blue-300 font-bold rounded text-[10px] uppercase">Iklan Anda</span>
                                    @endif
                                </span>
                                <div class="flex items-center gap-2">
                                    @if($rm->no_wa)
                                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $rm->no_wa) }}?text=Halo%20saya%20tertarik%20dengan%20postingan%20teman%20sekamar%20kamu%20di%20KostHub" target="_blank" rel="noopener noreferrer"
                                           class="min-h-[38px] inline-flex items-center px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-lg transition">
                                            Chat WA
                                        </a>
                                    @endif
                                    @if($rm->user_id === $user->id)
                                        <form method="POST" action="{{ route('pencari.roommates.destroy', $rm) }}"
                                              data-loading-form
                                              onsubmit="return confirm('Tarik iklan teman sekamar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" data-loading-text="Menghapus..."
                                                    class="min-h-[38px] px-3 py-1.5 bg-rose-50 dark:bg-rose-950/70 hover:bg-rose-100 dark:hover:bg-rose-900 text-rose-700 dark:text-rose-300 font-bold rounded-lg border border-rose-200 dark:border-rose-800 transition">
                                                Tarik Iklan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            @if($rm->user_id === $user->id)
                                <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
                                    <details class="group">
                                        <summary class="flex items-center justify-between text-xs font-bold text-blue-700 dark:text-blue-400 py-1.5 px-2.5 rounded-lg bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-700">
                                            <span>Edit Detail Iklan</span>
                                            <span class="text-[10px] group-open:rotate-180 transition-transform" aria-hidden="true">▼</span>
                                        </summary>
                                        <form method="POST" action="{{ route('pencari.roommates.update', $rm) }}" data-loading-form class="mt-3 space-y-2.5 text-xs bg-white dark:bg-[#111622] p-3.5 rounded-xl border border-slate-200 dark:border-slate-700">
                                            @csrf
                                            @method('PUT')
                                            <div>
                                                <label for="edit-rm-judul-{{ $rm->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Judul Iklan</label>
                                                <input id="edit-rm-judul-{{ $rm->id }}" type="text" name="judul" value="{{ old('judul', $rm->judul) }}" required class="w-full min-h-[38px] p-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white">
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                <div>
                                                    <label for="edit-rm-jurusan-{{ $rm->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Kampus / Jurusan</label>
                                                    <input id="edit-rm-jurusan-{{ $rm->id }}" type="text" name="kampus_jurusan" value="{{ old('kampus_jurusan', $rm->kampus_jurusan) }}" required class="w-full min-h-[38px] p-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white">
                                                </div>
                                                <div>
                                                    <label for="edit-rm-budget-{{ $rm->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Budget Patungan (Rp/bln)</label>
                                                    <input id="edit-rm-budget-{{ $rm->id }}" type="number" name="budget_patungan" value="{{ old('budget_patungan', $rm->budget_patungan) }}" required class="w-full min-h-[38px] p-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white">
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                <div>
                                                    <label for="edit-rm-lokasi-{{ $rm->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Lokasi Diinginkan</label>
                                                    <input id="edit-rm-lokasi-{{ $rm->id }}" type="text" name="lokasi_diinginkan" value="{{ old('lokasi_diinginkan', $rm->lokasi_diinginkan) }}" required class="w-full min-h-[38px] p-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white">
                                                </div>
                                                <div>
                                                    <label for="edit-rm-wa-{{ $rm->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">No. WhatsApp</label>
                                                    <input id="edit-rm-wa-{{ $rm->id }}" type="text" name="no_wa" value="{{ old('no_wa', $rm->no_wa) }}" placeholder="628xxxxxxxxxx" class="w-full min-h-[38px] p-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white">
                                                </div>
                                            </div>
                                            <div>
                                                <label for="edit-rm-kriteria-{{ $rm->id }}" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Kriteria / Kebiasaan</label>
                                                <textarea id="edit-rm-kriteria-{{ $rm->id }}" name="kriteria" rows="2" required class="w-full p-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-[#F8FAFC] dark:bg-[#090B10] text-slate-900 dark:text-white">{{ old('kriteria', $rm->kriteria) }}</textarea>
                                            </div>
                                            <div class="flex justify-end pt-1">
                                                <button type="submit" data-loading-text="Menyimpan..." class="min-h-[38px] px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition">
                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </details>
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="col-span-full py-8 text-center text-slate-600 dark:text-slate-400 text-xs">
                            Belum ada postingan teman sekamar untuk kategori ini.
                        </div>
                    @endforelse
                </div>
            </section>
        @endif
    </main>
    <x-presenter-dock />
</body>
</html>
