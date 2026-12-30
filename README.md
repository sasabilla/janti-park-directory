# Janti Park Interactive Facility Directory

Aplikasi web media informasi dan denah interaktif fasilitas wisata **Janti Park Klaten** (Dusun Ngendo, Desa Janti, Kec. Polanharjo, Kab. Klaten).  
Proyek Ujian Akhir Semester (UAS) — Pemrograman Berorientasi Projek, S1 Informatika Tiga Serangkai University (TSU), 2026.

## Tim Penyusun
- **Sabilla Istiqomah** (`025A00230003`)
- **Ananda Eka Cahya** (`025A00230001`)
- **Hera Larissa Rudiyana** (`025A00200020`)

## Fitur Utama
- **Denah Interaktif Realistis**: Tampilan peta tampak atas Janti Park lengkap dengan kontrol *zoom*, *pan* (geser), dan penanda (*pin*) berwarna sesuai kategori fasilitas.
- **Direktori & Pencarian**: Pencarian *real-time*, filter zona kawasan, dan filter kategori yang langsung terhubung ke posisi pin pada denah.
- **Responsif**: Mendukung tampilan *split-view* pada desktop dan tab khusus *Peta Denah / Daftar Fasilitas* pada smartphone.
- **Panel Pengelola (Admin)**: Login pengelola dengan CRUD fasilitas serta fitur **Map Coordinate Picker** (klik langsung pada denah untuk menentukan titik koordinat `x%`, `y%`).
- **Mode Kiosk Layar Sentuh (`/kiosk`)**: Tampilan khusus anjungan informasi di pintu masuk tanpa tombol login admin, dilengkapi tombol *Akses Cepat*, *auto-reset idle* 60 detik, dan skrip `JALANKAN_KIOSK.bat` untuk mode *fullscreen*.

## Teknologi
- PHP 8.1+ & Laravel 10
- Tailwind CSS v3 & Vite
- JavaScript ES6
- MySQL / SQLite

## Cara Instalasi Setelah Clone dari GitHub
```bash
git clone <URL_REPO_GITHUB_ANDA>
cd janti-park

composer install
npm install
npm run build

cp .env.example .env
php artisan key:generate
```

1. Buat database MySQL bernama `janti_park` (atau ubah `.env` ke `DB_CONNECTION=sqlite` dengan file `database/database.sqlite`).
2. Jalankan migrasi dan data awal (28 fasilitas Janti Park):
   ```bash
   php artisan migrate --seed
   ```
3. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
4. Buka `http://127.0.0.1:8000` (Preview), `http://127.0.0.1:8000/kiosk` (Mode Kiosk Layar Sentuh), atau `http://127.0.0.1:8000/login` (Admin demo: `admin@jantipark.com` / `jantipark123`).
