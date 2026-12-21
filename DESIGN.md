# DESIGN.md: KostHub Brand & UI System

> Reading this as: platform pencarian dan manajemen kost kampus untuk mahasiswa & pemilik kost Universitas Malikussaleh, dengan gaya editorial-modern tegas berakar pada logo resmi Kost [hub], dial ENERGY 2 / RHYTHM 3 / MOTION 2.

Dial: ENERGY 2 / RHYTHM 3 / MOTION 2

---

## 1. Identitas Merek & Logo Resmi

- **Nama Resmi:** KostHub (ditulis pada logotype sebagai **Kost [hub]**).
- **Aset Logo:** `public/images/kosthub-logo.jpg` (referensi asli), dirender tajam secara vektor lewat `resources/views/components/brand-logo.blade.php` dan ikon `public/favicon.svg`.
- **Konstruksi Logo:**
  - Kata `Kost` memakai bobot tebal (`800`), huruf rapat (`tracking-tight`), warna `#0B0F19` di mode terang dan `#FFFFFF` di mode gelap (atau `#FFFFFF` pada varian `on-dark`).
  - Blok `[hub]` berupa kotak persegi panjang bersudut lembut (`rounded-md`/`rx="6"`) berwarna biru merek `#4482EE` berisi teks `hub` berwarna hitam solid `#000000` (rasio kontras terukur `5.67:1`, lulus WCAG AA).
- **Alasan Satu Baris (R-31):** Identitas KostHub langsung berakar pada logo resmi **Kost [hub]** yang memadukan kontras tegas hitam-putih dengan satu aksen biru terfokus `#4482EE`.

---

## 2. Palet Warna (Terverifikasi WCAG AA, R-25 & R-29)

Aturan palet: maksimal 2 warna inti netral (Obsidian/Slate & Kanvas Putih/Gelap) + 1 warna aksen merek (`#4482EE` / `#2563EB`), ditambah warna semantik terukur hanya untuk status nyata (tersedia/lunas, menunggu, ditolak, kategori putra/putri).

### Mode Terang (Default)
- **Kanvas (`--kh-bg`):** `#F8FAFC`
- **Permukaan Kartu (`--kh-surface`):** `#FFFFFF`
- **Permukaan Sekunder (`--kh-surface-subtle`):** `#F1F5F9`
- **Batas (`--kh-border`):** `#E2E8F0`
- **Teks Utama (`--kh-ink`):** `#0B0F19` (rasio `18.30:1` di atas `#F8FAFC`)
- **Teks Sekunder (`--kh-ink-secondary`):** `#334155` (rasio `10.35:1` di atas `#FFFFFF`)
- **Teks Redup (`--kh-ink-muted`):** `#475569` (rasio `7.58:1` di atas `#FFFFFF`, `7.24:1` di atas `#F8FAFC`)
- **Aksen Utama & CTA:** `#2563EB` (hover `#1D4ED8`) dengan teks putih `#FFFFFF` (`5.17:1` / `6.70:1`)
- **Tautan Aksen:** `#1D4ED8` di atas putih (`6.70:1`)

### Mode Gelap (Toggle Sinkron)
- **Kanvas (`--kh-bg`):** `#090B10`
- **Permukaan Kartu (`--kh-surface`):** `#111622`
- **Permukaan Sekunder (`--kh-surface-subtle`):** `#181F30`
- **Batas (`--kh-border`):** `#232C40`
- **Teks Utama (`--kh-ink`):** `#F8FAFC` (rasio `18.81:1` di atas `#090B10`)
- **Teks Sekunder (`--kh-ink-secondary`):** `#CBD5E1` (rasio `12.18:1` di atas `#111622`)
- **Teks Redup (`--kh-ink-muted`):** `#94A3B8` (rasio `7.05:1` di atas `#111622`, `6.41:1` di atas `#181F30`)
- **Tautan Aksen:** `#60A5FA` di atas `#111622` (`7.11:1`)

### Status Semantik
- **Tersedia / Lunas:** `#047857` di atas `#ECFDF5` (`5.21:1`) atau solid `#047857` dengan teks putih (`5.48:1`).
- **Menunggu / Perhatian:** `#B45309` di atas `#FFFBEB` (`4.84:1`) atau `#FDE68A` di atas `#78350F` di mode gelap.
- **Ditolak / Hapus:** `#BE123C` di atas `#FFF1F2` (`5.72:1`).
- **Kategori Syariah Putra / Putri:** `#0369A1` di atas `#E0F2FE` (`5.17:1`) dan `#9D174D` di atas `#FCE7F3` (`6.71:1`), atau solid `#0369A1` (`5.93:1`) dan `#BE185D` (`6.04:1`) dengan teks putih di atas foto.

- **Alasan Satu Baris (R-31):** Setiap pasangan teks-latar melewati uji `contrast-check.py` di atas 4.5:1 tanpa gradien hias atau warna neon berlebih.

---

## 3. Tipografi (R-06)

- **Sans Utama:** `Plus Jakarta Sans` (bobot 400, 500, 600, 700, 800) untuk seluruh antarmuka publik, katalog, detail kost, autentikasi, dan dashboard.
- **Monospace Teknis:** `JetBrains Mono` khusus untuk koordinat geografis (`latitude`, `longitude`), kode referensi simulasi, dan angka jarak.
- **Alasan Satu Baris (R-31):** `Plus Jakarta Sans` menjaga keterbacaan angka harga Rupiah dan label form berbahasa Indonesia dengan proporsi huruf geometris yang selaras dengan blok kotak `[hub]`.

---

## 4. Skala Radius, Elevasi, & Glassmorphism (R-10, R-11, R-12)

- **Skala Radius:**
  - `rounded-lg` (`8px`): input form, select, tombol aksi tabel, tag fasilitas.
  - `rounded-xl` (`12px`): tombol CTA utama/sekunder, kartu item daftar, kotak ringkas.
  - `rounded-2xl` (`16px`): panel utama, kartu properti kost, modal dialog.
  - `rounded-full`: khusus untuk avatar inisial dan badge status singkat.
- **Elevasi:** Permukaan datar dengan garis batas (`border`) 1px sebagai pemisah utama. Bayangan halus hanya dipakai pada overlay interaktif (navbar melayang, panel peta, modal dialog) agar hierarki kedalaman tetap jelas.
- **Glassmorphism (R-10):** `backdrop-blur-md` dibatasi maksimal 2 elemen per layar (hanya navbar lengket utama dan laci peta mobile).

---

## 5. Ritme Layout & Gerak (R-05, R-19, R-39)

- **RHYTHM 3:** Bagian di beranda bervariasi secara nyata: Hero asimetris 2 kolom (narasi + panel pencarian Robot Matching), sorotan kapabilitas bernomor berpadu tabel perbandingan ringkas, grid katalog kost dengan jarak nyata ke Unimal, papan Roommate Finder 2 kolom, lalu blok CTA obsidian sebelum footer.
- **MOTION 2:**
  - **First-Visit Session Brand Reveal (`~0.9 detik`):** Animasi pembuka di beranda yang menampilkan perakitan logo **Kost [hub]** sekali per sesi browser (`sessionStorage`), dapat dilewati klik/Escape, tidak memblokir pengindeksan maupun LCP, dan dinonaktifkan otomatis saat `prefers-reduced-motion: reduce`.
  - **Scroll & State Transitions:** Transisi reveal halus saat elemen masuk viewport, mikro-transisi hover, dan indikator loading pada form pengiriman data.
