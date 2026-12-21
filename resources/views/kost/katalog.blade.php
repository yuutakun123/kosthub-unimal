<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    @include('partials.theme-head', [
        'title' => 'Peta & Katalog Kost - KostHub Unimal',
        'description' => 'Peta interaktif dan daftar kost terverifikasi di sekitar Kampus Universitas Malikussaleh.'
    ])

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <style>
        #map {
            width: 100%;
            height: 100%;
            z-index: 10;
        }
    </style>
</head>
<body class="h-full flex flex-col bg-[#F8FAFC] dark:bg-[#090B10] text-[#0B0F19] dark:text-[#F8FAFC] antialiased overflow-hidden">

    <!-- Top Navbar -->
    <header class="bg-white dark:bg-[#111622] border-b border-slate-200 dark:border-slate-800 z-30 px-4 py-2 flex items-center justify-between gap-3 shrink-0">
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center" aria-label="Kembali ke beranda KostHub">
                <x-brand-logo size="sm" subtitle="Peta & Katalog Unimal" />
            </a>
        </div>

        <!-- Desktop Search & Filter Bar -->
        <form method="GET" action="{{ route('kost.katalog') }}" data-loading-form class="hidden md:flex items-center gap-2 max-w-2xl flex-1 mx-2">
            <div class="relative flex-1">
                <label for="katalog-search-desktop" class="sr-only">Cari nama atau lokasi kost</label>
                <input
                    id="katalog-search-desktop"
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari kost / alamat (Reuleut, Blang Pulo...)"
                    class="w-full min-h-[40px] text-xs py-2 pl-3 pr-3 rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-[#090B10] text-slate-900 dark:text-white placeholder:text-slate-500 dark:placeholder:text-slate-400"
                >
            </div>

            @if(!$user || !$user->gender)
                <div>
                    <label for="katalog-tipe-desktop" class="sr-only">Filter kategori kost</label>
                    <select id="katalog-tipe-desktop" name="tipe" onchange="this.form.submit()" class="min-h-[40px] text-xs py-2 px-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#090B10] font-semibold text-slate-800 dark:text-slate-200">
                        <option value="">Semua Gender</option>
                        <option value="putra" {{ request('tipe') === 'putra' ? 'selected' : '' }}>Khusus Putra</option>
                        <option value="putri" {{ request('tipe') === 'putri' ? 'selected' : '' }}>Khusus Putri</option>
                    </select>
                </div>
            @endif

            <div>
                <label for="katalog-budget-desktop" class="sr-only">Filter batas anggaran</label>
                <select id="katalog-budget-desktop" name="max_budget" onchange="this.form.submit()" class="min-h-[40px] text-xs py-2 px-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#090B10] font-semibold text-slate-800 dark:text-slate-200">
                    <option value="">Semua Budget</option>
                    <option value="500000" {{ request('max_budget') == '500000' ? 'selected' : '' }}>Maks. Rp 500rb</option>
                    <option value="600000" {{ request('max_budget') == '600000' ? 'selected' : '' }}>Maks. Rp 600rb</option>
                    <option value="800000" {{ request('max_budget') == '800000' ? 'selected' : '' }}>Maks. Rp 800rb</option>
                    <option value="1000000" {{ request('max_budget') == '1000000' ? 'selected' : '' }}>Maks. Rp 1jt</option>
                </select>
            </div>

            <button type="submit" data-loading-text="Menyaring..." class="min-h-[40px] px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-lg transition inline-flex items-center gap-1.5">
                Filter
            </button>

            @if(request()->hasAny(['q', 'tipe', 'max_budget', 'facilities']))
                <a href="{{ route('kost.katalog') }}" class="min-h-[40px] inline-flex items-center px-2.5 text-xs text-rose-700 dark:text-rose-400 hover:underline font-bold">
                    Reset
                </a>
            @endif
        </form>

        <!-- Right User Actions -->
        <div class="flex items-center gap-2 shrink-0">
            <x-theme-toggle />

            @if($user)
                <span class="hidden lg:inline-flex items-center gap-1.5 text-xs bg-slate-100 dark:bg-slate-800 px-3 py-1.5 rounded-full border border-slate-200 dark:border-slate-700">
                    <span class="text-slate-800 dark:text-slate-200 font-bold">{{ $user->name }}</span>
                    <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full {{ $user->gender === 'putra' ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300' : 'bg-pink-100 text-pink-800 dark:bg-pink-950/70 dark:text-pink-300' }}">
                        {{ $user->gender ? 'Khusus '.$user->gender : $user->role }}
                    </span>
                </span>
                <a href="{{ route('dashboard') }}" class="min-h-[44px] inline-flex items-center px-3.5 py-2 text-xs bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('home') }}" class="hidden sm:inline-flex min-h-[44px] items-center px-2.5 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:text-blue-700 dark:hover:text-blue-400">
                    Beranda
                </a>
                <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center px-4 py-2 text-xs bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition">
                    Masuk
                </a>
            @endif
        </div>
    </header>

    <!-- Sub-bar for Mobile Search -->
    <div class="md:hidden bg-white dark:bg-[#111622] border-b border-slate-200 dark:border-slate-800 p-2.5 z-20 shrink-0">
        <form method="GET" action="{{ route('kost.katalog') }}" data-loading-form class="flex items-center gap-2 w-full">
            <label for="katalog-search-mobile" class="sr-only">Cari lokasi kost</label>
            <input
                id="katalog-search-mobile"
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari lokasi atau nama kost..."
                class="w-full min-h-[40px] text-xs px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-[#090B10] text-slate-900 dark:text-white"
            >
            <button type="submit" data-loading-text="..." class="min-h-[40px] px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-lg shrink-0">
                Cari
            </button>
        </form>
    </div>

    <!-- Main Content: Side Panel & Fullscreen Map -->
    <main class="relative flex-1 w-full h-full overflow-hidden flex">

        <!-- Collapsible Side Panel (Desktop docked, Mobile drawer) -->
        <aside
            id="sidePanel"
            aria-label="Daftar kost hasil pencarian"
            class="absolute md:relative inset-x-2 top-2 bottom-16 md:inset-auto z-20 md:w-96 md:h-full flex flex-col bg-white/95 dark:bg-[#111622]/95 backdrop-blur-md shadow-xl md:shadow-none rounded-2xl md:rounded-none border border-slate-200 dark:border-slate-800 md:border-y-0 md:border-l-0 overflow-hidden transition-transform duration-200 shrink-0 -translate-x-[110%] md:translate-x-0"
        >
            <!-- Panel Header -->
            <div class="p-4 border-b border-slate-200 dark:border-slate-800 bg-[#F8FAFC] dark:bg-[#090B10]">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h1 class="font-extrabold text-[#0B0F19] dark:text-white text-sm">
                            Daftar Kost ({{ $kosts->count() }})
                        </h1>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Pilih kost untuk fokus pada peta</p>
                    </div>
                    <button
                        type="button"
                        id="closeMobilePanelBtn"
                        class="md:hidden min-h-[44px] px-3 py-1.5 text-xs font-bold bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-200 rounded-lg"
                    >
                        Tutup
                    </button>
                </div>

                <!-- Robot Matching Filters Drawer -->
                <details class="mt-3 group">
                    <summary class="min-h-[40px] text-xs font-bold text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 px-3 py-2 rounded-lg border border-blue-200 dark:border-blue-800 transition flex items-center justify-between">
                        <span>Filter Robot Matching</span>
                        <span class="group-open:rotate-180 transition-transform text-[10px]" aria-hidden="true">▼</span>
                    </summary>
                    <form method="GET" action="{{ route('kost.katalog') }}" data-loading-form class="mt-2 p-3 bg-white dark:bg-[#111622] border border-slate-200 dark:border-slate-700 rounded-xl space-y-3 text-xs">
                        @if(request('q'))
                            <input type="hidden" name="q" value="{{ request('q') }}">
                        @endif
                        @if(request('tipe'))
                            <input type="hidden" name="tipe" value="{{ request('tipe') }}">
                        @endif

                        <div>
                            <label for="drawer-max-budget" class="block font-bold text-slate-800 dark:text-slate-200 mb-1">Maksimal Budget (Rp)</label>
                            <input id="drawer-max-budget" type="number" name="max_budget" value="{{ request('max_budget') }}" placeholder="Contoh: 600000" class="w-full min-h-[38px] px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#090B10] text-slate-900 dark:text-white">
                        </div>

                        <div>
                            <span class="block font-bold text-slate-800 dark:text-slate-200 mb-1.5">Fasilitas Wajib</span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($allFacilities as $fac)
                                    <label for="drawer-fac-{{ $fac->id }}" class="inline-flex items-center gap-1.5 text-xs bg-slate-50 dark:bg-[#090B10] hover:bg-blue-50 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 px-2.5 py-1 rounded-lg">
                                        <input id="drawer-fac-{{ $fac->id }}" type="checkbox" name="facilities[]" value="{{ $fac->id }}" {{ in_array($fac->id, (array)request('facilities', [])) ? 'checked' : '' }} class="rounded text-blue-600">
                                        <span class="text-slate-800 dark:text-slate-200">{{ $fac->nama }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" data-loading-text="Menerapkan..." class="w-full min-h-[40px] bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg text-xs transition">
                            Terapkan Filter
                        </button>
                    </form>
                </details>
            </div>

            <!-- List Kost Cards -->
            <div class="overflow-y-auto divide-y divide-slate-200 dark:divide-slate-800 flex-1 p-2.5 space-y-2">
                @forelse($kosts as $kost)
                    @php
                        $kamarKosong = $kost->rooms->where('status', 'tersedia');
                        $hargaTermurah = $kamarKosong->min('harga_bulanan') ?? $kost->rooms->min('harga_bulanan');
                        $avgRating = $kost->average_rating;
                        $reviewCount = $kost->reviews->count();
                        $distanceKm = $kost->distance_to_unimal_km;
                    @endphp
                    <article class="p-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#090B10] hover:border-blue-500 transition flex gap-3">
                        <img
                            src="{{ $kost->foto_url }}"
                            alt="Foto {{ $kost->nama_kost }}"
                            width="80"
                            height="80"
                            loading="lazy"
                            class="w-20 h-20 rounded-lg object-cover bg-slate-200 dark:bg-slate-800 shrink-0"
                        >
                        <div class="flex-1 min-w-0 flex flex-col justify-between gap-2">
                            <div>
                                <div class="flex items-start justify-between gap-1.5">
                                    <button
                                        type="button"
                                        onclick="focusMarker({{ $kost->latitude }}, {{ $kost->longitude }})"
                                        class="text-left text-xs font-extrabold text-[#0B0F19] dark:text-white hover:text-blue-700 dark:hover:text-blue-400 truncate leading-snug"
                                    >
                                        {{ $kost->nama_kost }}
                                    </button>
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full shrink-0 {{ $kost->tipe_kost === 'putra' ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300' : 'bg-pink-100 text-pink-800 dark:bg-pink-950/70 dark:text-pink-300' }}">
                                        {{ $kost->tipe_kost }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 dark:text-slate-400 truncate mt-0.5">{{ $kost->alamat }}</p>

                                <div class="flex items-center gap-2 flex-wrap mt-1 text-[11px]">
                                    @if($distanceKm !== null)
                                        <span class="font-mono font-semibold text-blue-700 dark:text-blue-400">{{ number_format($distanceKm, 1) }} km</span>
                                    @endif
                                    @if($reviewCount > 0)
                                        <span class="font-bold text-amber-700 dark:text-amber-300">★ {{ number_format($avgRating, 1) }} ({{ $reviewCount }})</span>
                                    @endif
                                    <span class="font-bold {{ $kamarKosong->count() > 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-600 dark:text-slate-400' }}">
                                        {{ $kamarKosong->count() }} Kosong
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-slate-100 dark:border-slate-800 text-xs">
                                <span class="font-extrabold text-[#0B0F19] dark:text-white">
                                    {{ $hargaTermurah ? 'Rp ' . number_format($hargaTermurah, 0, ',', '.') : 'Hubungi Pemilik' }}
                                </span>
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        onclick="focusMarker({{ $kost->latitude }}, {{ $kost->longitude }})"
                                        class="px-2 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:text-blue-700 dark:hover:text-blue-400 rounded-lg border border-slate-200 dark:border-slate-700"
                                    >
                                        Peta
                                    </button>
                                    <a
                                        href="{{ route('kost.show', $kost) }}"
                                        class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition"
                                    >
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="p-8 text-center text-xs text-slate-600 dark:text-slate-400 space-y-3">
                        <p class="font-bold text-sm text-[#0B0F19] dark:text-white">Tidak ada kost yang cocok</p>
                        <p>Sesuaikan kata kunci pencarian atau hapus filter Robot Matching.</p>
                        <a href="{{ route('kost.katalog') }}" class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 bg-blue-600 text-white font-bold rounded-lg">
                            Tampilkan Semua Kost
                        </a>
                    </div>
                @endforelse
            </div>
        </aside>

        <!-- Map Canvas Wrapper -->
        <div class="relative flex-1 h-full">
            <!-- Quick Campus Jump Bar (Upgrade C) -->
            <div class="absolute top-3 left-3 z-20 flex items-center gap-1.5 flex-wrap max-w-[calc(100%-1.5rem)]" role="group" aria-label="Fokus area kampus Unimal">
                <button type="button" onclick="focusCampus(5.2312, 97.0615, 15)" class="min-h-[38px] px-3 py-1.5 bg-white dark:bg-[#111622] hover:bg-slate-100 dark:hover:bg-slate-800 text-[#0B0F19] dark:text-white text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 shadow-sm transition">
                    Unimal Reuleut
                </button>
                <button type="button" onclick="focusCampus(5.2028, 97.1072, 15)" class="min-h-[38px] px-3 py-1.5 bg-white dark:bg-[#111622] hover:bg-slate-100 dark:hover:bg-slate-800 text-[#0B0F19] dark:text-white text-xs font-bold rounded-lg border border-slate-300 dark:border-slate-700 shadow-sm transition">
                    Unimal Bukit Indah
                </button>
                <button type="button" onclick="resetMapBounds()" class="min-h-[38px] px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                    Semua Kost
                </button>
            </div>

            <!-- Map Tile Error Banner (R-27) -->
            <div id="map-error-banner" class="hidden absolute top-16 left-3 right-3 sm:right-auto sm:max-w-md z-20 p-3 bg-rose-50 dark:bg-rose-950/90 border border-rose-300 dark:border-rose-800 text-rose-800 dark:text-rose-200 rounded-xl text-xs font-semibold flex items-center justify-between gap-3 shadow-md">
                <span>Peta dasar gagal dimuat. Periksa koneksi internet Anda.</span>
                <button type="button" onclick="retryMapTiles()" class="px-2.5 py-1 bg-rose-700 text-white font-bold rounded-lg shrink-0">
                    Muat Ulang
                </button>
            </div>

            <!-- Mobile Floating Toggle for List Drawer (Upgrade C / R-03) -->
            <button
                type="button"
                id="openMobilePanelBtn"
                aria-expanded="false"
                aria-controls="sidePanel"
                class="md:hidden fixed bottom-4 left-1/2 -translate-x-1/2 z-30 min-h-[44px] px-5 py-2.5 bg-[#0B0F19] dark:bg-blue-600 text-white font-bold text-xs rounded-full shadow-lg border border-slate-700 dark:border-blue-500 flex items-center gap-2"
            >
                <span>Daftar Kost ({{ $kosts->count() }})</span>
            </button>

            <div id="map" aria-label="Peta interaktif lokasi kost sekitar Kampus Unimal"></div>
        </div>
    </main>

    <!-- Non-blocking Leaflet JS at bottom of body (R-40) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const kostData = @json($kosts);
        const defaultLat = 5.2312;
        const defaultLng = 97.0615;
        const defaultZoom = 14;

        const map = L.map('map', { zoomControl: false }).setView([defaultLat, defaultLng], defaultZoom);
        L.control.zoom({ position: 'bottomright' }).addTo(map);

        let tileLayer = null;
        let tileErrorShown = false;

        function mountTiles() {
            if (tileLayer) {
                map.removeLayer(tileLayer);
            }
            tileErrorShown = false;
            document.getElementById('map-error-banner')?.classList.add('hidden');
            tileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap • KostHub Unimal'
            });
            tileLayer.on('tileerror', () => {
                if (!tileErrorShown) {
                    tileErrorShown = true;
                    document.getElementById('map-error-banner')?.classList.remove('hidden');
                }
            });
            tileLayer.addTo(map);
        }

        function retryMapTiles() {
            mountTiles();
        }

        mountTiles();

        const markers = {};
        const bounds = [];

        const createMarkerIcon = (tipe) => {
            const color = tipe === 'putra' ? '#0369a1' : '#be185d';
            return L.divIcon({
                className: 'custom-div-icon',
                html: `
                    <div style="background-color: ${color}; width: 32px; height: 32px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 12px rgba(0,0,0,0.28); border: 2px solid #ffffff;">
                        <span style="transform: rotate(45deg); color: #ffffff; font-size: 11px; font-weight: 800;">${tipe === 'putra' ? 'P' : 'W'}</span>
                    </div>
                `,
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });
        };

        if (kostData.length > 0) {
            kostData.forEach((kost) => {
                if (kost.latitude && kost.longitude) {
                    const latLng = [parseFloat(kost.latitude), parseFloat(kost.longitude)];
                    bounds.push(latLng);

                    const marker = L.marker(latLng, { icon: createMarkerIcon(kost.tipe_kost) }).addTo(map);
                    const googleMapsUrl = `https://www.google.com/maps/dir/?api=1&destination=${kost.latitude},${kost.longitude}`;
                    const waNum = kost.no_hp ? String(kost.no_hp).replace(/\D/g, '') : '';
                    const waUrl = waNum ? `https://wa.me/${waNum}?text=Halo%20saya%20tertarik%20dengan%20${encodeURIComponent(kost.nama_kost)}%20di%20KostHub` : null;
                    const roomsCount = kost.rooms ? kost.rooms.filter((r) => r.status === 'tersedia').length : 0;

                    const popupPhoto = kost.foto_url
                        ? `<div class="w-full h-24 rounded-lg overflow-hidden mb-2 bg-slate-200"><img src="${kost.foto_url}" alt="${kost.nama_kost}" width="260" height="96" class="w-full h-full object-cover"></div>`
                        : '';

                    const badgeStyle = kost.tipe_kost === 'putra'
                        ? 'background:#e0f2fe;color:#0369a1;'
                        : 'background:#fce7f3;color:#9d174d;';
                    const statusStyle = roomsCount > 0
                        ? 'background:#ecfdf5;color:#047857;'
                        : 'background:#f1f5f9;color:#334155;';

                    const popupContent = `
                        <div style="padding:6px;min-width:225px;max-width:265px;font-family:'Plus Jakarta Sans',sans-serif;">
                            ${popupPhoto}
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:6px;">
                                <span style="${badgeStyle}font-size:10px;font-weight:800;text-transform:uppercase;padding:2px 8px;border-radius:999px;">
                                    Kost ${kost.tipe_kost}
                                </span>
                                <span style="${statusStyle}font-size:10px;font-weight:800;padding:2px 8px;border-radius:999px;">
                                    ${roomsCount} Kamar Kosong
                                </span>
                            </div>
                            <h4 style="font-weight:800;font-size:13px;margin:0 0 4px 0;line-height:1.3;">${kost.nama_kost}</h4>
                            <p style="font-size:11px;opacity:0.8;margin:0 0 8px 0;line-height:1.4;">${kost.alamat || 'Area Kampus Unimal'}</p>
                            <div style="display:flex;flex-direction:column;gap:6px;">
                                <a href="${googleMapsUrl}" target="_blank" rel="noopener noreferrer" style="display:flex;align-items:center;justify-content:center;padding:7px 10px;font-size:11px;font-weight:700;color:#ffffff;background:#2563eb;border-radius:8px;text-decoration:none;">
                                    Buka Rute Google Maps
                                </a>
                                ${waUrl ? `
                                <a href="${waUrl}" target="_blank" rel="noopener noreferrer" style="display:flex;align-items:center;justify-content:center;padding:7px 10px;font-size:11px;font-weight:700;color:#ffffff;background:#047857;border-radius:8px;text-decoration:none;">
                                    Hubungi Pemilik (WA)
                                </a>` : ''}
                                <a href="/kost/${kost.id}" style="display:flex;align-items:center;justify-content:center;padding:7px 10px;font-size:11px;font-weight:700;color:#ffffff;background:#0b0f19;border-radius:8px;text-decoration:none;">
                                    Detail Kamar & Ulasan
                                </a>
                            </div>
                        </div>
                    `;

                    marker.bindPopup(popupContent);
                    markers[`${kost.latitude}_${kost.longitude}`] = marker;
                }
            });

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [50, 50], maxZoom: 16 });
            }
        }

        const sidePanel = document.getElementById('sidePanel');
        const openMobileBtn = document.getElementById('openMobilePanelBtn');
        const closeMobileBtn = document.getElementById('closeMobilePanelBtn');

        function setMobilePanel(open) {
            if (!sidePanel || window.innerWidth >= 768) return;
            sidePanel.classList.toggle('-translate-x-[110%]', !open);
            sidePanel.classList.toggle('translate-x-0', open);
            if (openMobileBtn) {
                openMobileBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
        }

        openMobileBtn?.addEventListener('click', () => {
            const isClosed = sidePanel.classList.contains('-translate-x-[110%]');
            setMobilePanel(isClosed);
        });
        closeMobileBtn?.addEventListener('click', () => setMobilePanel(false));

        function focusMarker(lat, lng) {
            setMobilePanel(false);
            map.flyTo([lat, lng], 17, { animate: true, duration: 0.8 });
            const key = `${lat}_${lng}`;
            if (markers[key]) {
                window.setTimeout(() => markers[key].openPopup(), 850);
            }
        }

        function focusCampus(lat, lng, zoom) {
            map.flyTo([lat, lng], zoom, { animate: true, duration: 0.8 });
        }

        function resetMapBounds() {
            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [50, 50], maxZoom: 16 });
            } else {
                map.setView([defaultLat, defaultLng], defaultZoom);
            }
        }
    </script>
    <x-presenter-dock />
</body>
</html>
