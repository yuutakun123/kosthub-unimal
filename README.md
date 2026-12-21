# KostHub Unimal

Platform pencarian, pemetaan GIS, dan manajemen kost mahasiswa Universitas Malikussaleh (Unimal) yang dikembangkan oleh **Kelompok 9** Program Studi Teknik Informatika, Jurusan Informatika, Fakultas Teknik, Universitas Malikussaleh untuk mata kuliah Capstone Project.

- **Website Live:** https://kosthub.wuaze.com
- **Mode Presentasi Interaktif:** https://kosthub.wuaze.com/presentasi

## Tim Pengembang (Kelompok 9)

| Nama | NIM | Peran |
| :--- | :--- | :--- |
| M. Kharizky Rachman Kombih | 230170096 | Project Leader & Analyst |
| Andre Ardiansah | 230170105 | Backend Developer |
| Teuku Zakkiansyah | 230170084 | Frontend & Peta Specialist |
| Mhd. Hamdan Quddri Lubis | 230170085 | UI/UX & Penguji (QA) |

## Fitur Utama

- **Peta GIS Interaktif & Jarak Haversine:** Pemetaan kost sekitar kampus Unimal (Reuleut dan Bukit Indah) berbasis Leaflet.js dengan perhitungan jarak garis lurus otomatis ke kampus utama.
- **Isolasi Syariah Putra/Putri:** Penyaringan otomatis agar pencari kost hanya dapat melihat katalog, detail kost, ulasan, dan postingan Roommate Finder sesuai gender akun.
- **Verifikasi KYC Pemilik & Moderasi Admin:** Setiap pemilik kost wajib mengunggah dokumen KTP, selfie dengan KTP, dan bukti kepemilikan yang disimpan pada disk privat (`local`) dan hanya dapat diakses Admin untuk proses audit sebelum kost tayang ke publik.
- **Dual Mode Pencari & Penghuni:** Satu akun mahasiswa otomatis beralih dari Mode Pencari (pencarian, Robot Matching budget/fasilitas, Roommate Finder, pengajuan sewa) menjadi Mode Penghuni Aktif (tagihan kamar, simulasi pembayaran QRIS, tiket komplain fasilitas, dan check-out tervalidasi) setelah permohonan disetujui pemilik.
- **Dashboard Pemilik Kost:** Manajemen kost, kamar, fasilitas, foto, persetujuan/penolakan permohonan sewa, pencatatan tagihan, pembersihan riwayat lunas, serta penanganan tiket komplain.
- **Dashboard Admin:** Pemantauan statistik real-time, filter pencarian kost instan, pratinjau dokumen KYC privat, dan verifikasi atau penangguhan kost dengan catatan audit.
- **Mode Presentasi Web (`/presentasi`):** Dek presentasi interaktif 10 slide yang langsung menarik data aktual dari database.

## Tech Stack

- **Backend:** Laravel 13, PHP 8.3+ (kompatibel PHP 8.4), Laravel Fortify
- **Frontend:** Livewire 4, Flux UI, Tailwind CSS v4, Alpine.js, Vite
- **Peta & GIS:** Leaflet.js 1.9.4 + OpenStreetMap
- **Database:** PostgreSQL / MySQL (MariaDB)
- **Pengujian:** Pest PHP

## Panduan Instalasi Lokal

1. Salin dependensi PHP dan JavaScript:
   ```bash
   composer install
   npm install
   ```
2. Salin berkas konfigurasi lingkungan dan buat kunci aplikasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Sesuaikan konfigurasi database (`DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada `.env`, lalu jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
4. Buat symbolic link penyimpanan publik dan bangun aset frontend:
   ```bash
   php artisan storage:link
   npm run build
   ```
5. Jalankan server pengembangan dan pengujian:
   ```bash
   composer run dev
   php artisan test --compact
   ```

## Catatan Keamanan

- Seluruh rute login demo instan (`/demo-login/{role}`) telah dinonaktifkan pada kode aplikasi.
- Dokumen KYC pemilik disimpan di penyimpanan privat (`storage/app/private/kyc`) dan tidak pernah dipublikasikan ke repositori maupun disk publik.
- File konfigurasi `.env`, `vendor/`, `node_modules/`, serta file dump SQL lokal dikecualikan melalui `.gitignore`.
