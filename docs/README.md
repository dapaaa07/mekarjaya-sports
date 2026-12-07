# Dokumentasi SSB Mekar Jaya & Mini Soccer Subang

## Overview

Sistem Informasi SSB Mekar Jaya & Mini Soccer Subang adalah aplikasi web berbasis Laravel 13 untuk mengelola operasional Sekolah Sepak Bola (SSB) Mekar Jaya Kabupaten Subang, serta menampilkan informasi tarif penyewaan lapangan Mini Soccer. Sistem ini mempermudah pendataan siswa berdasarkan Kelompok Umur (`U-10` s.d. `U-18`) dan tahun kelahiran (`2008` s.d. `2018`), integrasi jadwal latihan dengan presensi, pemantauan perkembangan skill jangka panjang, riwayat SPP bulanan, kartu siswa digital ber-QR Code, Match Center dengan susunan 11 pemain inti, hingga notifikasi internal pengurus dan pelatih.

Antarmuka aplikasi menerapkan gaya desain **De Stijl Abstrato** dengan struktur grid tegas, permukaan terang (`#FFFFFF` / `#F4F4F4`), garis batas `2px solid #111111`, sudut `0px`, dan warna primer `#FF0000`, `#0000FF`, serta `#FFFF00`.

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Struktur Proyek](#struktur-proyek)
- [Model Data](#model-data)
- [Rute & Akses](#rute--akses)
- [Instalasi](#instalasi)
- [Kredensial Demo](#kredensial-demo)
- [Gambar Antarmuka](#gambar-antarmuka)

## Fitur Utama

### 1. Portal Publik & Orang Tua (`/`, `/portal-ortu`)
- Landing Page Akademi & Roster Publik: pencarian dan filter pemain aktif berdasarkan Kelompok Umur, tahun lahir, dan nama/NIS.
- Pendaftaran Siswa Baru Online (`POST /register-siswa`): formulir mandiri dengan unggah dokumen Kartu Keluarga (KK) terkompresi otomatis, persetujuan Syarat & Ketentuan, FAQ privasi berkas KK, serta notifikasi otomatis ke admin.
- Portal Orang Tua (`/portal-ortu`): pencarian kartu siswa digital dan status perkembangan anak menggunakan NIS atau nomor WhatsApp wali, lengkap dengan QR Code SVG siap cetak.
- Informasi Tarif Mini Soccer: penayangan daftar tarif lapangan weekday/weekend (`MiniSoccerRate`) dan tombol pesan langsung via WhatsApp.
- Akses Login Terpadu (`/login`): halaman login terpisah tanpa tombol admin yang menonjol di navigasi pengunjung publik.

### 2. Portal Pengurus & Pelatih (`/admin`)
- Kontrol Akses Berbasis Role (`admin` & `coach`):
  - **Admin (`admin`)**: akses penuh ke Dashboard, Data Pemain Per Tahun & Rapor, Verifikasi Pendaftaran Online, Riwayat Pembayaran SPP Bulanan, Inventaris Peralatan, Jadwal Latihan, Presensi, Evaluasi Pemain, Match Center, dan Notifikasi.
  - **Pelatih (`coach`)**: fokus pembinaan lapangan dengan akses ke Dashboard, Jadwal Latihan, Presensi Latihan, Evaluasi Pemain, Match Center, dan Notifikasi (rute sensitif seperti Data Pemain/SPP/Pendaftaran/Inventaris dibatasi `403 Forbidden`).
- Kartu Siswa Digital & Rapor Cetak dengan QR Code: QR Code SVG terintegrasi pada kartu detail pemain, Portal Orang Tua, dan Rapor Periodik yang ikut tercetak pada tampilan `@media print`.
- Riwayat Pembayaran SPP Bulanan (`spp_payments`): pencatatan pembayaran berperiode bulan dan tahun dengan nominal default berdasarkan tarif Kelompok Umur, metode (`tunai`/`transfer`), pencegahan duplikasi periode, penghapusan catatan, serta sinkronisasi otomatis status SPP bulan berjalan.
- Riwayat Evaluasi Performa & Grafik Progres: penyimpanan riwayat evaluasi bertanggal tanpa menimpa penilaian terdahulu, disertai Radar Chart profil kemampuan terkini dan Line Chart perkembangan 6 aspek teknik/taktik/disiplin dari waktu ke waktu (Chart.js).
- Match Center, Formasi & Skuad Lengkap (Inti + Cadangan): pencatatan hasil pertandingan lengkap dengan pilihan formasi (`4-3-3`, `4-4-2`, `3-5-2`, `4-2-3-1`, `5-3-2`), validator 11 pemain inti unik dengan tepat 1 Kiper, serta daftar dinamis pemain cadangan (hingga 15 pemain).
- Notifikasi In-App & Pengingat Latihan H-1: tabel `notifications` untuk pendaftaran baru, perubahan status pendaftaran (lengkap dengan template pesan WhatsApp siap salin/kirim untuk orang tua), dan pengingat latihan H-1 ke Admin dan Pelatih via command `php artisan app:send-training-reminders` (terjadwal harian pukul `07:00`).

## Teknologi

- **Back-End**: Laravel `13.x` (`laravel/framework ^13.17`), PHP `^8.3`
- **Front-End**: Blade Templates, Tailwind CSS `^4.0` (`@tailwindcss/vite`), Vite `^8.0`, FontAwesome `6.5.1`, Chart.js
- **QR Code Generator**: `simplesoftwareio/simple-qrcode` `^4.2` (output SVG inline tanpa ketergantungan `ext-gd` saat render)
- **Database**: MySQL `8.0+` (pengembangan/produksi) & SQLite `:memory:` (pengujian otomatis PHPUnit)
- **Pengujian**: PHPUnit `^12.5` dengan Laravel `RefreshDatabase`

## Struktur Proyek

```text
mekarjaya/
├── app/
│   ├── Console/Commands/         # SendTrainingReminders (pengingat H-1 terjadwal)
│   ├── Http/
│   │   ├── Controllers/          # Home, Admin, Player, Registration, Attendance,
│   │   │                         # Evaluation, Schedule, Inventory, Match, Notification
│   │   └── Middleware/           # RoleMiddleware ('role' alias)
│   ├── Models/                   # User, Player, Registration, AgeCategory, TrainingSchedule,
│   │                             # Attendance, Evaluation, SppPayment, Coach, Inventory,
│   │                             # MatchModel, MiniSoccerRate
│   ├── Notifications/            # NewRegistration, RegistrationStatusUpdated, TrainingReminder
│   └── Services/                 # ImageCompressionService
├── database/
│   ├── migrations/               # Skema tabel aplikasi + roles, spp_payments, notifications
│   └── seeders/                  # DatabaseSeeder (akun admin/coach, KU, siswa, SPP, match)
├── docs/
│   ├── README.md                 # Dokumen ini
│   └── images/                   # Screenshot antarmuka
├── resources/
│   ├── css/app.css               # Tailwind v4 + token gaya De Stijl Abstrato + aturan @media print
│   └── views/                    # Layouts (public, admin), views modul admin & portal orang tua
├── routes/
│   ├── web.php                   # Rute publik & grup rute role:admin,coach / role:admin
│   └── console.php               # Penjadwalan harian command app:send-training-reminders
└── tests/
    └── Feature/                  # Feature tests (Auth/Role, Pendaftaran, Presensi, Evaluasi,
                                  # SPP, Lineup Match, Notifikasi H-1)
```

## Model Data

Tabel utama dan model yang digunakan:

| Model | Tabel | Deskripsi |
|-------|-------|-----------|
| `Player` | `players` | Data siswa: NIS, nama, tahun lahir, posisi, status, SPP. |
| `Evaluation` | `evaluations` | Penilaian performa per pertandingan (6 aspek). |
| `MatchModel` | `matches` | Catatan pertandingan, formasi, lineup JSON (inti + cadangan). |
| `Attendance` | `attendances` | Presensi latihan per sesi. |
| `TrainingSchedule` | `training_schedules` | Jadwal latihan per Kelompok Umur. |
| `SppPayment` | `spp_payments` | Pembayaran SPP bulanan (bulan, tahun, jumlah, metode). |
| `Registration` | `registrations` | Pendaftaran siswa baru online. |
| `Inventory` | `inventories` | Inventaris peralatan. |
| `Coach` | `coaches` | Data pelatih. |
| `MiniSoccerRate` | `mini_soccer_rates` | Tarif penyewaan lapangan mini soccer. |
| `AgeCategory` | `age_categories` | Kelompok umur & tarif SPP default. |
| `User` | `users` | Akun admin & pelatih (role). |

## Rute & Akses

### Publik
- `GET /` — Landing page akademi & roster publik.
- `GET /portal-ortu` — Portal orang tua (kartu siswa digital & status SPP).
- `POST /register-siswa` — Pendaftaran siswa baru online.
- `GET /login`, `POST /login` — Login admin/pelatih.
- `POST /logout` — Logout.

### Admin (`/admin`, middleware `auth` + `role:admin,coach`)
- `GET /admin` — Dashboard.
- `GET /admin/players` — Data pemain (filter birth year, KU, status, SPP).
- `GET /admin/players/{player}/print-rapor` — Rapor periodik cetak.
- `GET/POST /admin/schedules` — Kelola jadwal latihan.
- `GET/POST /admin/attendances` — Presensi latihan.
- `GET /admin/evaluations`, `GET/POST /admin/players/{player}/evaluations` — Evaluasi performa.
- `GET/POST /admin/matches` — Match Center & lineup.
- `GET/POST /admin/matches/{match}/evaluations` — Penilaian skuad pertandingan.

### Admin only (`role:admin`)
- `POST/DELETE /admin/players/{player}/spp-payments` — Pembayaran SPP.
- `GET /admin/registrations` — Verifikasi pendaftaran online.
- `GET/POST/DELETE /admin/inventories` — Inventaris.

## Instalasi

### 1. Prasyarat Sistem
- PHP >= 8.3
- Composer >= 2.x
- Node.js >= 18.x & NPM
- MySQL Database

### 2. Instalasi Dependensi
```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)
```bash
cp .env.example .env
php artisan key:generate
```
Sesuaikan koneksi MySQL pada `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mekarjaya_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi & Seeder Data Awal
```bash
php artisan storage:link
php artisan migrate:fresh --seed
```

### 5. Build Aset & Jalankan Server
```bash
npm run build
php artisan serve
```
Akses aplikasi di `http://127.0.0.1:8000`.

### 6. Menjalankan Scheduler & Tes
```bash
# Eksekusi manual command pengingat jadwal latihan besok (H-1)
php artisan app:send-training-reminders

# Menjalankan seluruh rangkaian Feature & Unit Test (SQLite :memory:)
php artisan test
```

## Kredensial Demo

Setelah menjalankan `php artisan migrate:fresh --seed`, akun berikut tersedia pada halaman `/login`:

| Peran (Role) | Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin** (`admin`) | `admin@mekarjaya.com` | `password` | Akses penuh seluruh modul manajemen SSB |
| **Pelatih** (`coach`) | `coach@mekarjaya.com` | `password` | Jadwal latihan, presensi, evaluasi siswa, match center |

## Gambar Antarmuka

Screenshot antarmuka tersimpan di `docs/images/`:

- `public-landing.png` — Landing page publik & roster akademi.
- `digital-student-card.png` — Kartu siswa digital & QR Code (Portal Orang Tua).
- `admin-dashboard.png` — Dashboard admin & lonceng notifikasi.
- `schedule-management.png` — Kelola jadwal latihan & 1-click presensi.
- `player-spp-evaluation.png` — Grafik progres evaluasi & riwayat SPP bulanan.
- `match-center-lineup.png` — Match Center & skuad pertandingan (inti + cadangan).

---

Hak Cipta 2026 **SSB Mekar Jaya & Mini Soccer Subang**. Dirilis di bawah lisensi [MIT](../LICENSE).
