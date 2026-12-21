<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#F8FAFC] dark:bg-[#090B10] font-sans antialiased text-[#0B0F19] dark:text-[#F8FAFC]">
        <div class="relative min-h-screen flex flex-col lg:flex-row">
            <!-- Left Panel: Official Brand Identity & Core Platform Capabilities -->
            <div class="relative hidden lg:flex lg:w-1/2 xl:w-5/12 flex-col justify-between p-10 xl:p-14 text-white overflow-hidden bg-[#090B10] border-e border-slate-800">
                <!-- Top Brand Section -->
                <div>
                    <a href="{{ route('home') }}" class="inline-flex items-center" wire:navigate aria-label="Beranda KostHub">
                        <x-brand-logo variant="on-dark" size="lg" subtitle="Platform Hunian Kampus Unimal" />
                    </a>
                </div>

                <!-- Center Content -->
                <div class="my-auto py-8 space-y-6">
                    <div class="space-y-3">
                        <p class="text-3xl xl:text-4xl font-extrabold tracking-tight text-white leading-tight">
                            Pencarian kost dan manajemen sewa terpadu untuk Kampus Unimal.
                        </p>
                        <p class="text-slate-300 text-sm xl:text-base leading-relaxed max-w-md">
                            Menghubungkan mahasiswa dan pemilik kost di kawasan Reuleut dan Lhokseumawe dengan peta lokasi Leaflet.js, pemisahan Syariah putra dan putri, serta pencatatan tagihan digital.
                        </p>
                    </div>

                    <div class="space-y-3 pt-2 border-t border-slate-800">
                        <div class="p-4 rounded-xl bg-[#111622] border border-slate-800">
                            <h2 class="text-sm font-bold text-white">Peta GIS Leaflet.js Presisi</h2>
                            <p class="text-xs text-slate-300 mt-1">Lihat titik properti terverifikasi, jarak ke Kampus Unimal Reuleut, dan buka rute langsung.</p>
                        </div>

                        <div class="p-4 rounded-xl bg-[#111622] border border-slate-800">
                            <h2 class="text-sm font-bold text-white">Pemisahan Syariah Mutlak</h2>
                            <p class="text-xs text-slate-300 mt-1">Akses properti dan papan teman sekamar dipisahkan secara ketat antara akun putra dan putri.</p>
                        </div>

                        <div class="p-4 rounded-xl bg-[#111622] border border-slate-800">
                            <h2 class="text-sm font-bold text-white">Tagihan, Verifikasi Sewa, & Tiket Fasilitas</h2>
                            <p class="text-xs text-slate-300 mt-1">Riwayat tagihan kamar, persetujuan penyewa, dan pelaporan kerusakan tercatat rapi per akun.</p>
                        </div>
                    </div>
                </div>

                <!-- Bottom Meta -->
                <div class="pt-6 border-t border-slate-800 flex items-center justify-between text-xs text-slate-300">
                    <span>&copy; {{ date('Y') }} KostHub Unimal</span>
                    <a href="{{ route('kost.katalog') }}" class="text-blue-400 hover:text-blue-300 font-semibold transition" wire:navigate>
                        Buka Peta Kost
                    </a>
                </div>
            </div>

            <!-- Right Panel: Auth Form & Demo Access -->
            <div class="flex-1 flex flex-col justify-between p-6 sm:p-10 lg:p-12 xl:p-16 overflow-y-auto min-h-screen">
                <div class="flex items-center justify-between w-full max-w-md mx-auto mb-6">
                    <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-700 hover:text-blue-700 dark:text-slate-300 dark:hover:text-blue-400 transition" wire:navigate>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>

                    <x-theme-toggle />
                </div>

                <!-- Center Content Slot -->
                <div class="w-full max-w-md mx-auto my-auto">
                    <div class="lg:hidden flex flex-col items-center text-center mb-6">
                        <a href="{{ route('home') }}" class="inline-flex items-center" wire:navigate aria-label="Beranda KostHub">
                            <x-brand-logo size="md" subtitle="Platform Hunian Kampus Unimal" />
                        </a>
                    </div>

                    {{ $slot }}
                </div>

                <!-- Bottom Helper -->
                <div class="w-full max-w-md mx-auto text-center mt-8 pt-4 border-t border-slate-200 dark:border-slate-800 text-xs text-slate-600 dark:text-slate-400">
                    <p>
                        Gunakan tautan <a href="{{ route('kost.katalog') }}" class="text-blue-700 dark:text-blue-400 font-bold hover:underline" wire:navigate>Peta & Katalog Kost</a> untuk melihat properti terverifikasi tanpa masuk akun.
                    </p>
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
