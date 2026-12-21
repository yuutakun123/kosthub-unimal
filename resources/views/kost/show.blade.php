<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    @include('partials.theme-head', [
        'title' => $kost->nama_kost . ' - KostHub Unimal',
        'description' => Str::limit($kost->deskripsi ?? $kost->alamat, 160)
    ])

    @if($kost->latitude && $kost->longitude)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    @endif

    <style>
        .hero-scrim {
            background: linear-gradient(180deg, rgba(9, 11, 16, 0.15) 0%, rgba(9, 11, 16, 0.55) 55%, rgba(9, 11, 16, 0.94) 100%);
        }
        .photo-hero {
            height: 400px;
            object-fit: cover;
            width: 100%;
        }
        @media (max-width: 640px) {
            .photo-hero { height: 260px; }
        }
    </style>
</head>
<body class="min-h-full flex flex-col bg-[#F8FAFC] dark:bg-[#090B10] text-[#0B0F19] dark:text-[#F8FAFC] antialiased">

    @php
        $avgRating = $kost->average_rating;
        $reviewCount = $kost->reviews->count();
        $roomsAvailable = $kost->rooms->where('status', 'tersedia');
        $roomsOccupied = $kost->rooms->where('status', 'terisi');
        $distanceKm = $kost->distance_to_unimal_km;
        $waNumber = $kost->no_hp ? preg_replace('/\D/', '', $kost->no_hp) : null;
    @endphp

    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 dark:bg-[#090B10]/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ url()->previous() }}" class="min-h-[44px] inline-flex items-center gap-1.5 text-slate-700 dark:text-slate-300 hover:text-blue-700 dark:hover:text-blue-400 text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Kembali</span>
                </a>
                <span class="hidden sm:inline-block w-px h-5 bg-slate-200 dark:bg-slate-800"></span>
                <a href="{{ route('home') }}" class="hidden sm:inline-flex items-center" aria-label="Beranda KostHub">
                    <x-brand-logo size="sm" />
                </a>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <x-theme-toggle />
                @if($user)
                    <span class="hidden sm:inline-flex text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 px-3 py-1.5 rounded-full border border-slate-200 dark:border-slate-700">
                        {{ $user->name }}
                    </span>
                    <a href="{{ route('dashboard') }}" class="min-h-[44px] inline-flex items-center px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition">
                        Masuk
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Hero Photo Banner (R-40: fetchpriority="high", width & height) -->
    <div class="relative w-full overflow-hidden bg-[#090B10]">
        <img
            src="{{ $kost->foto_url }}"
            alt="Foto utama {{ $kost->nama_kost }}"
            width="1200"
            height="520"
            fetchpriority="high"
            class="photo-hero"
        >
        <div class="hero-scrim absolute inset-0"></div>
        <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-8 max-w-6xl mx-auto w-full">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-white px-3 py-1 rounded-full {{ $kost->tipe_kost === 'putra' ? 'bg-sky-700' : 'bg-pink-700' }}">
                    Kost {{ ucfirst($kost->tipe_kost) }}
                </span>
                @if($kost->is_verified)
                    <span class="text-xs font-bold text-white bg-emerald-700 px-3 py-1 rounded-full">
                        Terverifikasi Admin
                    </span>
                @endif
                @if($reviewCount > 0)
                    <span class="text-xs font-bold text-amber-200 bg-slate-900/90 border border-slate-700 px-3 py-1 rounded-full inline-flex items-center gap-1">
                        <span aria-hidden="true">★</span> {{ number_format($avgRating, 1) }} ({{ $reviewCount }} ulasan)
                    </span>
                @endif
                @if($distanceKm !== null)
                    <span class="text-xs font-mono font-semibold text-blue-200 bg-slate-900/90 border border-slate-700 px-3 py-1 rounded-full">
                        {{ number_format($distanceKm, 1) }} km ke Unimal Reuleut
                    </span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-white leading-tight">
                {{ $kost->nama_kost }}
            </h1>
            <p class="text-slate-200 text-sm mt-2 flex items-center gap-1.5">
                <svg class="w-4 h-4 shrink-0 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0L6.343 16.657a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>{{ $kost->alamat }}</span>
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8 space-y-6">
        @if(session('status'))
            <div class="p-4 bg-emerald-50 dark:bg-emerald-950/70 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 rounded-xl text-sm font-semibold">
                {{ session('status') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-rose-50 dark:bg-rose-950/70 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 rounded-xl text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Deskripsi -->
                <section class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-3">
                    <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Tentang Kost Ini</h2>
                    @if($kost->deskripsi)
                        <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed">{{ $kost->deskripsi }}</p>
                    @else
                        <p class="text-slate-600 dark:text-slate-400 text-sm italic">Pemilik belum menambahkan deskripsi properti.</p>
                    @endif
                </section>

                <!-- Fasilitas -->
                @if($kost->facilities->count() > 0)
                    <section class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-4">
                        <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Fasilitas Tersedia</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($kost->facilities as $facility)
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 px-3 py-1.5 rounded-lg">
                                    {{ $facility->nama }}
                                </span>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- Ketersediaan Kamar -->
                <section class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Ketersediaan Kamar</h2>
                        <div class="flex items-center gap-3 text-xs font-bold">
                            <span class="text-emerald-700 dark:text-emerald-400">{{ $roomsAvailable->count() }} Tersedia</span>
                            <span class="text-slate-600 dark:text-slate-400">{{ $roomsOccupied->count() }} Terisi</span>
                            <span class="text-slate-600 dark:text-slate-400">Total {{ $kost->rooms->count() }}</span>
                        </div>
                    </div>

                    @if($kost->rooms->count() === 0)
                        <p class="text-slate-600 dark:text-slate-400 text-sm italic">Belum ada data kamar terdaftar.</p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($kost->rooms as $room)
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-800 rounded-xl p-4">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-extrabold text-[#0B0F19] dark:text-white">{{ $room->nomor_kamar }}</p>
                                            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $room->status === 'tersedia' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/70 dark:text-emerald-300 dark:border-emerald-800' : 'bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-950/70 dark:text-rose-300 dark:border-rose-800' }}">
                                                {{ ucfirst($room->status) }}
                                            </span>
                                        </div>
                                        <p class="text-xs font-bold text-blue-700 dark:text-blue-400 mt-1">
                                            Rp {{ number_format($room->harga_bulanan, 0, ',', '.') }}<span class="text-slate-600 dark:text-slate-400 font-normal">/bulan</span>
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        @auth
                                            @if(auth()->user()->role === 'pencari')
                                                @if(auth()->user()->current_room_id === $room->id)
                                                    <span class="text-xs font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/70 border border-emerald-200 dark:border-emerald-800 px-3 py-1.5 rounded-lg">
                                                        Kamarmu
                                                    </span>
                                                @elseif(!auth()->user()->isPenghuni() && $room->status === 'tersedia')
                                                    <form action="{{ route('pencari.rooms.rent', $room) }}" method="POST" data-loading-form onsubmit="return confirm('Ajukan permohonan sewa untuk {{ $room->nomor_kamar }} di {{ $kost->nama_kost }}? Pemilik kost akan memverifikasi permohonan Anda terlebih dahulu.');">
                                                        @csrf
                                                        <button type="submit" data-loading-text="Mengajukan..." class="min-h-[40px] text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 px-3.5 py-2 rounded-lg transition inline-flex items-center gap-1.5">
                                                            Ajukan Sewa
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        @else
                                            @if($room->status === 'tersedia')
                                                <a href="{{ route('login') }}" class="min-h-[40px] inline-flex items-center text-xs font-bold text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-950/50 hover:bg-blue-100 dark:hover:bg-blue-900/50 px-3 py-2 rounded-lg transition">
                                                    Masuk untuk Sewa
                                                </a>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>

                <!-- Rating Summary -->
                @if($reviewCount > 0)
                    <section class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-5">
                        <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Ringkasan Rating Penghuni</h2>
                        <div class="flex flex-col sm:flex-row gap-6 items-start sm:items-center">
                            <div class="flex flex-col items-center justify-center bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-200 dark:border-slate-800 rounded-xl p-5 min-w-[130px]">
                                <span class="text-4xl font-extrabold text-[#0B0F19] dark:text-white">{{ number_format($avgRating, 1) }}</span>
                                <div class="flex items-center gap-0.5 mt-1.5" aria-label="Rating {{ number_format($avgRating, 1) }} dari 5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="text-base {{ $i <= round($avgRating) ? 'text-amber-600 dark:text-amber-400' : 'text-slate-300 dark:text-slate-700' }}" aria-hidden="true">★</span>
                                    @endfor
                                </div>
                                <span class="text-xs text-slate-600 dark:text-slate-400 mt-1">{{ $reviewCount }} ulasan</span>
                            </div>

                            <div class="flex-1 w-full space-y-2">
                                @for($star = 5; $star >= 1; $star--)
                                    @php $cnt = $kost->reviews->where('rating', $star)->count(); $pct = $reviewCount > 0 ? round(($cnt / $reviewCount) * 100) : 0; @endphp
                                    <div class="flex items-center gap-3 text-xs">
                                        <span class="text-amber-700 dark:text-amber-400 font-bold w-6 shrink-0">{{ $star }}★</span>
                                        <div class="flex-1 h-2.5 bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
                                            <div class="h-full bg-amber-600 dark:bg-amber-400 rounded-full" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="text-slate-600 dark:text-slate-400 w-8 text-right font-mono">{{ $cnt }}</span>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </section>
                @endif

                <!-- Reviews List -->
                <section class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-5">
                    <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">
                        Ulasan Penghuni
                        @if($reviewCount > 0)
                            <span class="text-xs font-semibold text-slate-600 dark:text-slate-400 ml-1">({{ $reviewCount }})</span>
                        @endif
                    </h2>

                    @forelse($kost->reviews->sortByDesc('created_at') as $review)
                        <div class="border-b border-slate-200 dark:border-slate-800 pb-5 last:border-0 last:pb-0">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-bold shrink-0">
                                    {{ strtoupper(substr($review->user->name ?? '?', 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        <span class="text-sm font-bold text-[#0B0F19] dark:text-white">{{ $review->user->name ?? 'Penghuni' }}</span>
                                        <span class="text-xs text-slate-600 dark:text-slate-400">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="flex items-center gap-0.5 mt-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span class="text-sm {{ $i <= $review->rating ? 'text-amber-600 dark:text-amber-400' : 'text-slate-300 dark:text-slate-700' }}" aria-hidden="true">★</span>
                                        @endfor
                                        <span class="text-xs text-slate-600 dark:text-slate-400 ml-1.5 font-semibold">{{ $review->rating }}/5</span>
                                    </div>
                                    <p class="text-sm text-slate-700 dark:text-slate-300 mt-2 leading-relaxed">{{ $review->komentar }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-600 dark:text-slate-400 text-sm">
                            Belum ada ulasan untuk kost ini.
                        </div>
                    @endforelse
                </section>

                <!-- Review Form -->
                @auth
                    @if(auth()->user()->role === 'pencari')
                        @if($hasReviewed)
                            <div class="bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 rounded-2xl p-6 text-center space-y-1">
                                <p class="text-emerald-800 dark:text-emerald-200 text-sm font-bold">Anda sudah memberikan ulasan untuk kost ini.</p>
                                <p class="text-emerald-700 dark:text-emerald-300 text-xs">Terima kasih telah berbagi informasi dengan pencari kost lainnya.</p>
                            </div>
                        @else
                            <section class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 space-y-5">
                                <h2 class="text-base font-extrabold text-[#0B0F19] dark:text-white">Tulis Ulasan Anda</h2>
                                <form action="{{ route('kost.review.store', $kost) }}" method="POST" id="review-form" data-loading-form class="space-y-5">
                                    @csrf
                                    <div class="space-y-2">
                                        <span class="block text-sm font-bold text-slate-800 dark:text-slate-200">Rating</span>
                                        <div class="flex items-center gap-1.5 flex-wrap" id="star-container" role="radiogroup" aria-label="Pilih rating bintang">
                                            @for($i = 1; $i <= 5; $i++)
                                                <button
                                                    type="button"
                                                    data-value="{{ $i }}"
                                                    onclick="setRating({{ $i }})"
                                                    class="star-btn min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-lg text-3xl text-slate-300 dark:text-slate-700 hover:text-amber-500 transition"
                                                    id="star-{{ $i }}"
                                                    aria-label="{{ $i }} bintang"
                                                >★</button>
                                            @endfor
                                            <span id="rating-label" class="text-xs font-semibold text-slate-600 dark:text-slate-400 ml-2">Pilih rating terlebih dahulu</span>
                                        </div>
                                        <input type="hidden" name="rating" id="rating-input" value="">
                                        @error('rating')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold">{{ $message }}</p>@enderror
                                    </div>

                                    <div class="space-y-2">
                                        <label for="komentar" class="block text-sm font-bold text-slate-800 dark:text-slate-200">Komentar / Ulasan</label>
                                        <textarea
                                            name="komentar"
                                            id="komentar"
                                            rows="4"
                                            maxlength="1000"
                                            placeholder="Ceritakan pengalaman Anda tentang kost ini (fasilitas, kebersihan, keamanan, dan kenyamanan)."
                                            class="w-full bg-[#F8FAFC] dark:bg-[#090B10] border border-slate-300 dark:border-slate-700 text-[#0B0F19] dark:text-white placeholder:text-slate-500 dark:placeholder:text-slate-400 rounded-xl px-4 py-3 text-sm resize-none"
                                        >{{ old('komentar') }}</textarea>
                                        <div class="flex justify-end"><span class="text-xs text-slate-600 dark:text-slate-400 font-mono" id="char-count">0 / 1000</span></div>
                                        @error('komentar')<p class="text-rose-700 dark:text-rose-400 text-xs font-semibold">{{ $message }}</p>@enderror
                                    </div>

                                    <button
                                        type="submit"
                                        id="submit-review-btn"
                                        data-loading-text="Mengirim ulasan..."
                                        class="w-full min-h-[44px] flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition disabled:opacity-50"
                                        disabled
                                    >
                                        Kirim Ulasan
                                    </button>
                                </form>
                            </section>
                        @endif
                    @endif
                @else
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 text-center space-y-3">
                        <p class="text-slate-700 dark:text-slate-300 text-sm">Masuk sebagai akun <strong class="text-[#0B0F19] dark:text-white">Pencari</strong> untuk menulis ulasan.</p>
                        <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl transition text-sm">
                            Masuk ke Akun
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Right Sidebar -->
            <aside class="space-y-5">
                <div class="lg:sticky lg:top-20 space-y-5">
                    <!-- Pemilik -->
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-4">
                        <h3 class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Pemilik Kost</h3>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-700 flex items-center justify-center text-white font-bold text-sm shrink-0">
                                {{ strtoupper(substr($kost->user->name ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-[#0B0F19] dark:text-white">{{ $kost->user->name ?? 'Pemilik' }}</p>
                                <p class="text-xs text-slate-600 dark:text-slate-400">Pengelola Properti</p>
                            </div>
                        </div>
                        @if($waNumber)
                            <a href="https://wa.me/{{ $waNumber }}?text=Halo%2C%20saya%20tertarik%20dengan%20{{ urlencode($kost->nama_kost) }}%20di%20KostHub"
                               target="_blank" rel="noopener noreferrer" id="btn-wa-pemilik"
                               class="min-h-[44px] flex items-center justify-center gap-2 w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2.5 rounded-xl text-sm transition">
                                Hubungi via WhatsApp
                            </a>
                        @endif
                    </div>

                    <!-- Mini-Map Leaflet Interaktif (Upgrade B) -->
                    @if($kost->latitude && $kost->longitude)
                        <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden">
                            <div id="detail-map" class="w-full h-44 bg-slate-200 dark:bg-slate-800" aria-label="Peta lokasi {{ $kost->nama_kost }}"></div>
                            <div class="p-4 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Lokasi Kost</h3>
                                    @if($distanceKm !== null)
                                        <span class="text-xs font-mono font-semibold text-blue-700 dark:text-blue-400">{{ number_format($distanceKm, 1) }} km ke Unimal</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">{{ $kost->alamat }}</p>
                                <p class="text-xs font-mono text-slate-600 dark:text-slate-400">{{ number_format($kost->latitude, 5) }}, {{ number_format($kost->longitude, 5) }}</p>
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ $kost->latitude }},{{ $kost->longitude }}"
                                   target="_blank" rel="noopener noreferrer" id="btn-gmaps"
                                   class="min-h-[44px] flex items-center justify-center w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-sm transition">
                                    Buka Rute Google Maps
                                </a>
                                <a href="{{ route('kost.katalog') }}" id="btn-lihat-peta"
                                   class="min-h-[44px] flex items-center justify-center w-full border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-800 dark:text-slate-200 font-semibold py-2 rounded-xl text-xs transition">
                                    Lihat di Peta Lengkap
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Quick Stats -->
                    <div class="bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-3">
                        <h3 class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Ringkasan Data</h3>
                        <div class="space-y-2.5 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-slate-600 dark:text-slate-400">Total Kamar</span>
                                <span class="font-bold text-[#0B0F19] dark:text-white">{{ $kost->rooms->count() }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-600 dark:text-slate-400">Kamar Tersedia</span>
                                <span class="font-bold text-emerald-700 dark:text-emerald-400">{{ $roomsAvailable->count() }}</span>
                            </div>
                            @if($kost->rooms->count() > 0)
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-600 dark:text-slate-400">Harga Mulai</span>
                                    <span class="font-bold text-blue-700 dark:text-blue-400">Rp {{ number_format($kost->rooms->min('harga_bulanan'), 0, ',', '.') }}/bln</span>
                                </div>
                            @endif
                            <div class="flex justify-between items-center">
                                <span class="text-slate-600 dark:text-slate-400">Total Ulasan</span>
                                <span class="font-bold text-[#0B0F19] dark:text-white">{{ $reviewCount }}</span>
                            </div>
                            @if($reviewCount > 0)
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-600 dark:text-slate-400">Rata-rata Rating</span>
                                    <span class="font-bold text-amber-700 dark:text-amber-400">{{ number_format($avgRating, 1) }} / 5</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <footer class="border-t border-slate-200 dark:border-slate-800 py-6 text-center text-xs text-slate-600 dark:text-slate-400 mt-8">
        &copy; {{ date('Y') }} KostHub. Platform pencarian dan manajemen kost di sekitar Kampus Unimal.
    </footer>

    @if($kost->latitude && $kost->longitude)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
            (function () {
                const mapEl = document.getElementById('detail-map');
                if (!mapEl || typeof L === 'undefined') return;
                const lat = {{ (float) $kost->latitude }};
                const lng = {{ (float) $kost->longitude }};
                const miniMap = L.map('detail-map', { zoomControl: true, scrollWheelZoom: false }).setView([lat, lng], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(miniMap);
                L.marker([lat, lng]).addTo(miniMap).bindPopup(@json($kost->nama_kost));
            })();
        </script>
    @endif

    <script>
        const ratingLabels = { 1: 'Sangat Buruk', 2: 'Kurang Memuaskan', 3: 'Cukup', 4: 'Bagus', 5: 'Sangat Bagus' };
        let currentRating = 0;

        function setRating(value) {
            currentRating = value;
            document.getElementById('rating-input').value = value;
            document.getElementById('rating-label').textContent = `${value}/5 - ${ratingLabels[value]}`;
            for (let i = 1; i <= 5; i++) {
                const s = document.getElementById('star-' + i);
                if (!s) continue;
                s.classList.toggle('text-amber-600', i <= value);
                s.classList.toggle('dark:text-amber-400', i <= value);
                s.classList.toggle('text-slate-300', i > value);
                s.classList.toggle('dark:text-slate-700', i > value);
            }
            const btn = document.getElementById('submit-review-btn');
            if (btn) btn.disabled = false;
        }

        document.querySelectorAll('#star-container .star-btn').forEach((btn) => {
            btn.addEventListener('mouseenter', () => {
                const val = parseInt(btn.dataset.value, 10);
                for (let i = 1; i <= 5; i++) {
                    const s = document.getElementById('star-' + i);
                    s.classList.toggle('text-amber-500', i <= val);
                }
            });
            btn.addEventListener('mouseleave', () => {
                for (let i = 1; i <= 5; i++) {
                    const s = document.getElementById('star-' + i);
                    s.classList.remove('text-amber-500');
                    s.classList.toggle('text-amber-600', i <= currentRating);
                    s.classList.toggle('dark:text-amber-400', i <= currentRating);
                }
            });
        });

        const textarea = document.getElementById('komentar');
        const charCount = document.getElementById('char-count');
        if (textarea && charCount) {
            textarea.addEventListener('input', () => {
                charCount.textContent = `${textarea.value.length} / 1000`;
            });
        }
    </script>
    <x-presenter-dock />
</body>
</html>
