# Janti Park Interactive Facility Directory

**Janti Park Interactive Facility Directory** adalah aplikasi web **media informasi dan denah interaktif fasilitas wisata** untuk kawasan **Janti Park Klaten** (Dusun Ngendo, Desa Janti, Kecamatan Polanharjo, Kabupaten Klaten, Jawa Tengah).

Aplikasi ini dirancang sebagai inovasi digital untuk menggantikan maupun melengkapi papan denah fisik statis di pintu masuk wisata—mendukung **Anjungan Kiosk Layar Sentuh (`/kiosk`)** di lokasi maupun akses pratinjau melalui browser desktop/smartphone (`/`), serta dilengkapi **Panel Pengelola (`/admin`)** dengan *Map Coordinate Picker*.

---

## Informasi Proyek & Tim Penyusun

- **Mata Kuliah**: Pemrograman Berorientasi Projek (Proyek Ujian Akhir Semester)
- **Program Studi**: S1 Informatika — Tiga Serangkai University (TSU), Kota Surakarta
- **Tahun**: 2026

| Nama Anggota | NIM |
| :--- | :--- |
| **Sabilla Istiqomah** | `025A00230003` |
| **Ananda Eka Cahya** | `025A00230001` |
| **Hera Larissa Rudiyana** | `025A00200020` |

---

## Fitur Utama

### 1. Halaman Publik & Denah Interaktif (`/`)
- **Denah Realistis 3D Tampak Atas**: Menggunakan aset visualisasi realistis (`public/images/denah-janti-park-realistis.jpg`) yang disusun mengikuti tata letak asli Janti Park beserta kompas orientasi **U–S–B–T** (cadangan versi vektor tersedia di `public/images/denah-janti-park.svg`).
- **Kontrol *Pan & Zoom***: Geser peta secara halus, perbesar/perkecil dengan tombol `+`, `−`, `1:1` maupun *scroll mouse*.
- **28 Fasilitas Resmi Terpetakan**: Seluruh titik fasilitas mengacu pada keterangan papan denah resmi Janti Park, dikelompokkan dalam **5 kategori** (*Wahana Air & Rekreasi*, *Outbound & Area Hijau*, *Kuliner & Bersantai*, *Fasilitas Umum & Ibadah*, serta *Akses, Layanan & Pengelola*) dan **4 zona kawasan** (*Zona Depan & Parkir*, *Zona Tengah*, *Zona Laguna & Kuliner*, *Zona Utara & Outbound*).
- **Pencarian & Filter *Real-Time***: Cari fasilitas berdasarkan nama, deskripsi, atau kata kunci (`tags`), filter per zona/kategori, serta sinkronisasi dua arah antara daftar direktori dan pin pada peta.
- **Kartu Detail & Info Wisata**: Klik pin atau item daftar untuk memfokuskan peta dan menampilkan detail fasilitas (zona, deskripsi, jam buka, status aksesibilitas ramah kursi roda), serta modal informasi umum (alamat, jam operasional `08.00 – 16.00 WIB`, estimasi HTM, dan akun media sosial resmi).
- **Responsif**: Mendukung *split-view* pada layar desktop dan tab *Peta Denah / Daftar Fasilitas* pada layar kecil.

### 2. Mode Kiosk Layar Sentuh (`/kiosk`)
Dirancang khusus untuk dijalankan pada monitor/TV layar sentuh di area depan loket Janti Park:
- **Tanpa Tombol Admin di Layar Depan**: Tombol *Login Pengelola* dan *Mode Kiosk* disembunyikan agar pengunjung tidak membuka halaman pengelolaan.
- **Bar *Akses Cepat (Quick Tap)***: Tombol sentuh instan untuk fasilitas paling sering dicari (*Toilet / Bilas*, *Musholla*, *Kolam Anak*, *Gazebo*, *Warung Makan*, *Area Parkir*) tanpa harus mengetik.
- **Kontrol Ramah Sentuhan**: Ukuran tombol zoom, pin, dan kartu daftar diperbesar serta memakai `touch-action: none` pada kanvas peta agar geseran jari tidak mengganggu guliran halaman browser.
- **Auto-Reset Idle (60 Detik)**: Jika layar tidak disentuh selama 50 detik, muncul notifikasi hitung mundur 10 detik, lalu pada detik ke-60 seluruh pencarian, filter, modal, dan posisi zoom otomatis kembali ke tampilan awal.
- **Launcher Fullscreen (`JALANKAN_KIOSK.bat`)**: Menyalakan server lokal dan membuka Microsoft Edge / Google Chrome otomatis dalam mode `--kiosk` layar penuh.

### 3. Panel Pengelola & Coordinate Picker (`/login` & `/admin/facilities`)
- **Autentikasi Pengelola**: Halaman login khusus pengelola yang melindungi seluruh rute `/admin/*` menggunakan middleware `auth` Laravel.
- **CRUD Fasilitas Lengkap**: Tambah, cari, ubah, aktif/nonaktifkan pin (`is_active`), atau hapus data fasilitas.
- **Map Coordinate Picker**: Pengelola cukup **mengklik langsung titik pada gambar denah** di halaman form (`resources/views/admin/facilities/form.blade.php`) untuk menentukan koordinat `coord_x` dan `coord_y` (satuan persen `0.00–100.00`) secara otomatis.

---

## Teknologi yang Digunakan

| Lapisan | Teknologi |
| :--- | :--- |
| **Backend** | PHP `^8.1` (diuji pada PHP `8.1.10`), Laravel Framework `^10.0` |
| **Frontend & Styling** | Laravel Blade, Tailwind CSS `^3.4`, PostCSS, Autoprefixer, Vite `^4.0.0` |
| **Interaktivitas Peta** | JavaScript ES6 murni (`resources/js/interactive-map.js`) |
| **Database** | SQLite (siap pakai lokal) / MySQL (kompatibel via konfigurasi `.env`) |
| **Pengujian** | PHPUnit `^10.0` (`tests/Feature/DirectoryTest.php`) |

---

## Struktur Direktori Proyek

```text
janti-park/
├── app/
│   ├── Http/Controllers/
│   │   ├── DirectoryController.php        # Halaman utama (/), mode kiosk (/kiosk), & API JSON
│   │   └── Admin/
│   │       ├── AuthController.php         # Login & logout pengelola
│   │       └── FacilityController.php     # CRUD fasilitas & coordinate picker
│   └── Models/
│       ├── Category.php
│       ├── Zone.php
│       └── Facility.php
├── database/
│   ├── migrations/                        # Skema tabel users, categories, zones, facilities
│   └── seeders/
│       ├── CategorySeeder.php             # 5 kategori utama
│       ├── ZoneSeeder.php                 # 4 zona kawasan
│       ├── FacilitySeeder.php             # 28 data fasilitas + koordinat denah realistis
│       └── DatabaseSeeder.php             # Seeder gabungan + akun admin demo
├── public/
│   ├── build/                             # Hasil compile Vite (CSS & JS produksi)
│   └── images/
│       ├── denah-janti-park-realistis.jpg # Aset denah utama (1200x896 px)
│       └── denah-janti-park.svg           # Aset denah cadangan berbasis vektor SVG
├── resources/
│   ├── css/app.css
│   ├── js/
│   │   ├── app.js
│   │   └── interactive-map.js             # Pan/zoom, filter, quick-tap, & idle auto-reset
│   └── views/
│       ├── layouts/app.blade.php
│       ├── directory/index.blade.php      # Tampilan pengunjung & mode kiosk
│       └── admin/
│           ├── login.blade.php
│           └── facilities/
│               ├── index.blade.php
│               └── form.blade.php         # Form CRUD + click-to-pin coordinate picker
├── routes/web.php
├── tests/Feature/DirectoryTest.php
├── JALANKAN_WEBSITE.bat                   # Launcher cepat preview (Windows/Laragon)
└── JALANKAN_KIOSK.bat                     # Launcher cepat mode kiosk fullscreen
```

---

## Skema Database & Daftar Endpoint

### Tabel Utama
- `categories`: `id`, `name`, `slug`, `color_hex`, `icon_name`, `sort_order`
- `zones`: `id`, `name`, `slug`, `description`
- `facilities`: `id`, `category_id`, `zone_id`, `name`, `slug`, `description`, `coord_x`, `coord_y`, `open_hours`, `is_accessible`, `is_active`, `tags`
- `users`: akun pengelola untuk akses panel admin

### Rute Aplikasi (`routes/web.php`)
| Method | URL | Keterangan | Akses |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | Halaman denah interaktif & direktori fasilitas | Publik |
| `GET` | `/kiosk` | Halaman mode kiosk layar sentuh (*auto-reset*, tanpa tombol admin) | Publik / Kiosk |
| `GET` | `/api/facilities` | Endpoint JSON daftar fasilitas (`?q=`, `?category=`, `?zone=`) | Publik |
| `GET` / `POST` | `/login` | Halaman & proses login pengelola | Tamu |
| `POST` | `/logout` | Keluar dari sesi admin | Admin (`auth`) |
| `RESOURCE` | `/admin/facilities` | Daftar, tambah, edit, & hapus fasilitas + *Coordinate Picker* | Admin (`auth`) |

---

## Panduan Instalasi & Menjalankan Aplikasi

### Opsi A — Cara Cepat di Komputer Ini (Windows + Laragon)
Jika proyek sudah tersedia di laptop beserta `vendor/` dan `public/build/`:
- **Preview Biasa**: Klik dua kali `JALANKAN_WEBSITE.bat` → otomatis membuka `http://127.0.0.1:8000`.
- **Mode Kiosk Fullscreen**: Klik dua kali `JALANKAN_KIOSK.bat` → otomatis membuka `http://127.0.0.1:8000/kiosk` dalam layar penuh *(tekan `Alt + F4` untuk keluar)*.

### Opsi B — Instalasi Ulang Setelah `git clone` (Untuk Anggota Tim)
1. Clone repositori dan masuk ke folder proyek:
   ```bash
   git clone https://github.com/sasabilla/janti-park-directory.git
   cd janti-park-directory
   ```
2. Pasang dependensi PHP dan frontend, lalu build aset Tailwind/JS:
   ```bash
   composer install
   npm install
   npm run build
   ```
   *(Di PowerShell Windows bila skrip `npm` diblokir ExecutionPolicy, gunakan `npm.cmd install` dan `npm.cmd run build`.)*
3. Salin file konfigurasi `.env` dan generate key Laravel:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Pilih konfigurasi database pada `.env`:
   - **Menggunakan MySQL (Laragon / XAMPP)**: Buat database bernama `janti_park`, lalu pastikan `DB_CONNECTION=mysql`, `DB_DATABASE=janti_park`, `DB_USERNAME=root`, dan `DB_PASSWORD=` sesuai konfigurasi MySQL Anda.
   - **Menggunakan SQLite (tanpa server MySQL)**: Ubah `DB_CONNECTION=sqlite`, hapus/komentari `DB_DATABASE=janti_park`, buat file kosong `database/database.sqlite`, dan pastikan ekstensi `pdo_sqlite` aktif di PHP (`php -d extension=pdo_sqlite ...`).
5. Jalankan migrasi dan *seeder* awal (28 fasilitas + akun admin):
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
7. Akses melalui browser:
   - **Pengunjung / Preview**: `http://127.0.0.1:8000`
   - **Mode Kiosk Layar Sentuh**: `http://127.0.0.1:8000/kiosk`
   - **Login Pengelola**: `http://127.0.0.1:8000/login`

### Akun Admin Demo (Hasil Seeder)
- **Email**: `admin@jantipark.com`
- **Password**: `jantipark123`

> **Penting**: Segera ganti email dan password default di atas serta ubah `APP_ENV=production` dan `APP_DEBUG=false` di file `.env` sebelum digunakan secara resmi di lokasi wisata.

---

## Pengujian Otomatis

Proyek ini dilengkapi *feature test* di `tests/Feature/DirectoryTest.php` yang mencakup tampilan halaman publik & 28 fasilitas, mode kiosk (`/kiosk`), filter API JSON, serta login admin dan penyimpanan koordinat fasilitas.

Jalankan pengujian dengan perintah:
```bash
php -d extension=pdo_sqlite vendor/bin/phpunit
```
*(Seluruh pengujian dijalankan terhadap SQLite `:memory:` sesuai konfigurasi `phpunit.xml`.)*

---

## Catatan Operasional & Perawatan Kiosk di Lokasi Wisata

1. **Pengamanan Perangkat Kiosk**: Jalankan browser dalam `--kiosk` mode pada akun Windows non-administrator dan letakkan `JALANKAN_KIOSK.bat` di folder `Startup` Windows agar menyala otomatis saat perangkat dihidupkan.
2. **Pembaruan Data Tanpa Ganggu Pengunjung**: Gunakan komputer/laptop kantor pada jaringan lokal yang sama untuk membuka `/login`, lalu ubah status wahana (*Tampilkan di Denah*) atau geser posisi pin lewat *Map Coordinate Picker*.
3. **Pemeliharaan Berkala**: Lakukan *backup* berkala pada database (`database/database.sqlite` atau export SQL MySQL) dan periksa `storage/logs/laravel.log` jika terjadi kendala teknis.
