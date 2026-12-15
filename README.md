<p align="center"><img src="public/logo.svg" alt="Red Menstruasi" width="96"></p>

# Red Menstruasi — Admin Dashboard

> **PBO Laravel** — Aplikasi pencatatan & monitoring siklus menstruasi dengan dashboard admin interaktif berbasis pink design system.

| | |
|---|---|
| **Mahasiswa** | Fija Mushofaini |
| **NPM** | 2410010375 |
| **Kelas** | TI 5D REG BJB |
| **Phase** | P01 sampai P10 |
| **Status** | ✅ Modul 1 sampai 10 selesai (diperbarui 2026-12-15) |
| **Fork / branch** | [fijamushofaini77/PBO_LARAVEL_5D](https://github.com/fijamushofaini77/PBO_LARAVEL_5D) · [`feature/red-menstruasi`](https://github.com/fijamushofaini77/PBO_LARAVEL_5D/tree/feature/red-menstruasi) |

---

## Tentang Aplikasi

**Red Menstruasi** adalah aplikasi admin berbasis Laravel untuk mengelola data siklus menstruasi. Dibangun dengan:

- **Backend:** Laravel 13, PHP 8.3+, Eloquent ORM, SQLite (bisa diganti MySQL), laravel-dompdf untuk laporan PDF
- **Frontend:** Tailwind CSS v4, Alpine.js v3, ikon [Lucide](https://lucide.dev/), pola shadcn/ui dashboard-01 (sidebar inset)
- **Design:** Tema pink/rose, diaudit dengan [unslop-ui](https://github.com/felipebasurto/unslop-ui) agar tidak terlihat dibuat AI
- **Font:** Inter 400/500/600

---

## Pekerjaan yang Dilakukan

| Job | Deskripsi | Status |
|-----|-----------|--------|
| J1 | Database design + migration tabel `periode` | ✅ Done |
| J2 | Model `Periode` + Factory + Seeder (4 data) | ✅ Done |
| J3 | `PeriodeController` — CRUD lengkap (index, create, store, edit, update, destroy) | ✅ Done |
| J4 | Layout shadcn sidebar-07: collapsible desktop (Ctrl+B), mobile drawer, command palette (Ctrl+K) | ✅ Done |
| J5 | Dashboard interaktif: stat cards, cycle explorer 28 hari, quick logger (mood + flow + symptom) | ✅ Done |
| J6 | CRUD views: `periode/`, `cycles/`, `symptoms/`, `medications/`, `reminders/` | ✅ Done |
| J7 | Feature tests periode dan halaman utama | ✅ Done |
| J8 | Perombakan UI ke gaya dashboard-01: sidebar inset, kartu statistik, grafik intensitas aliran haid, font Inter, ikon Lucide dengan animasi hover | ✅ Done |
| J9 | Perbaikan responsif: sidebar mobile, kelas tombol dan input yang belum terdefinisi, tabel dan form di layar kecil | ✅ Done |
| J10 | Audit unslop-ui untuk layout, dashboard, dan seluruh view CRUD | ✅ Done |
| J11 | Login, level `admin` dan `pengguna`, middleware `CekLevel`, kelola pengguna (modul 10) | ✅ Done |
| J12 | Laporan PDF periode dan gejala dengan laravel-dompdf (modul 6 dan 7) | ✅ Done |
| J13 | Radiobutton status obat (modul 9), dropdown kustom, dan toast notifikasi desktop | ✅ Done |
| J14 | Logo baru (`public/logo.svg`) di sidebar, login, favicon, dan README | ✅ Done |

---

## Progress Modul

| Pertemuan | Topik | Status |
|---|---|---|
| 1 | Pengenalan Laravel dan rencana perkuliahan | ✅ |
| 2 | Instalasi dan struktur proyek | ✅ |
| 3 | Koneksi database, migration, seeder | ✅ |
| 4 | Template admin | ✅ Diganti layout Blade bergaya shadcn dashboard-01 |
| 5 | CRUD Periode | ✅ |
| 6 | Laporan PDF | ✅ Memakai laravel-dompdf, bukan spipu/html2pdf (lihat catatan) |
| 7 | CRUD kedua dan cetak PDF | ✅ Master Gejala |
| 8 | UTS | Tidak ada kode |
| 9 | Combobox, combobox dari tabel lain, radiobutton | ✅ |
| 10 | Login, level pengguna, halaman admin | ✅ |

**Catatan:** `spipu/html2pdf` tidak bisa dipasang karena dependensinya, `tecnickcom/tcpdf`, terkena advisory keamanan PKSA-2q83-1815-s24b dan belum ada rilis html2pdf yang mendukung TCPDF 7. Laporan memakai `barryvdh/laravel-dompdf`. Kop dan nomor halaman dibuat dengan CSS, nomor halaman tampil sebagai "Halaman N" tanpa jumlah total, dan tidak ada QR code.

---

## Cara Menjalankan

```bash
# 1. Install dependencies
composer install
npm install

# 2. Konfigurasi environment
cp .env.example .env
php artisan key:generate
```

Secara bawaan `.env.example` memakai SQLite, jadi tidak perlu MySQL. Buat berkas database lalu lanjut:

```bash
touch database/database.sqlite
```

Untuk MySQL, ubah `DB_CONNECTION` dan `DB_*` di `.env`.

```bash
# 3. Migrate & seed database
php artisan migrate:fresh --seed

# 4. Build frontend assets
npm run build

# 5. Jalankan server
php artisan serve
```

Buka `http://localhost:8000`. Anda diarahkan ke halaman login. Akun awal (admin dan pengguna) dibuat oleh `database/seeders/UserSeeder.php`; ganti password-nya sebelum aplikasi dipakai di luar komputer sendiri.

---

## Pemetaan Modul SIMTIKUM ke Red Menstruasi

Aplikasi ini mengikuti [seri Laravel SIMTIKUM](https://mirzayogy.github.io/blog/2026-09-15-laravel-simtikum-1) pertemuan 1 sampai 10. Studi kasusnya diganti dari praktikum ke pencatatan siklus menstruasi.

| Pertemuan | Materi modul | Di proyek ini |
|---|---|---|
| 1-2 | Pengenalan, instalasi, struktur proyek | Proyek Laravel, dijalankan dengan `php artisan serve` |
| 3 | Koneksi database, migration, seeder | Tabel `periode`, `cycles`, `symptoms`, dan lainnya beserta seeder |
| 4 | Template admin (AdminLTE) | Layout Blade bergaya shadcn dashboard-01 (sidebar inset, header, Tailwind v4, Alpine.js) |
| 5 | CRUD Periode | `PeriodeController`, view `periode/*`, validasi, konfirmasi hapus |
| 6 | Laporan PDF | `PeriodeController::cetak`, view `periode/cetak`, route `/laporan/periode` |
| 7 | CRUD kedua dan cetak PDF (Program Studi) | Master Gejala (`symptoms`) sebagai padanannya, laporan di `/laporan/gejala` |
| 8 | UTS | Tidak ada kode |
| 9 | Combobox, combobox dari tabel lain, radiobutton | Combobox tetap (jenis obat, kategori gejala, tipe pengingat), combobox dari tabel `medications` di form pengingat, radiobutton status konsumsi obat |
| 10 | Login, level pengguna, halaman admin | `AuthController`, middleware `CekLevel` (`level:admin`), kelola pengguna di `/user`. Level: `admin` dan `pengguna` |

Tidak ada halaman pendaftaran. Akun baru dibuat admin di menu Pengguna.


---

## Struktur Utama

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── PeriodeController.php     # CRUD periode + cetak PDF (modul 5, 6)
│   │   ├── SymptomController.php     # CRUD gejala + cetak PDF (modul 7)
│   │   ├── AuthController.php        # Login dan logout (modul 10)
│   │   ├── UserController.php        # Kelola pengguna, hanya admin (modul 10)
│   │   ├── DashboardController.php   # Statistik dan data grafik
│   │   └── CycleController.php, MedicationController.php, ReminderController.php
│   └── Middleware/CekLevel.php       # Pembatas akses per level (alias `level`)
└── Models/                           # Periode, Cycle, Symptom, Medication, Reminder, User
resources/
├── views/
│   ├── layouts/                      # app.blade.php, components/sidebar, components/header
│   ├── auth/login.blade.php
│   ├── dashboard.blade.php
│   ├── periode/, symptoms/           # CRUD + cetak.blade.php (PDF)
│   ├── cycles/, medications/, reminders/
│   ├── user/                         # Kelola pengguna
│   └── laporan/layout.blade.php      # Kop, footer, dan tanda tangan laporan PDF
├── css/app.css                       # Token tema pink, komponen, dropdown, toast
└── js/app.js                         # Dropdown kustom dan toast
public/logo.svg                       # Logo aplikasi
database/
├── migrations/                       # Termasuk kolom `level` pada users
├── seeders/                          # DatabaseSeeder, UserSeeder, PeriodeSeeder, SymptomSeeder
└── factories/
docs/
├── design/                           # Design tokens dan variabel
└── progress/                         # Laporan progress
tests/Feature/                        # 47 test: periode, auth dan level, PDF, radiobutton, dll.
```

---

## Hasil Test

```
php artisan test --compact

Tests:      47 passed
Assertions: 130 passed
```

Cakupan: CRUD periode, halaman utama, login dan logout, pembatasan level, kelola pengguna, laporan PDF, dan radiobutton status obat.

---

## Design System (Stop Slop AI)

| Token | Value |
|-------|-------|
| Primary | `#f43f5e` (rose-500) |
| Canvas | `#fdfafb` (off-white) |
| Ink | `#14140f` (near-black) |
| Border | `#fed7dc` (rose-100) |
| Card radius | `28px` |
| Button | pill `9999px` |
| Font weight | 400 / 500 only |

---

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
