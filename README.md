# SIMPROKER — Sistem Monitoring Progres Kerja

Aplikasi web berbasis **Laravel 11 / PHP 8.2** untuk monitoring pekerjaan end-to-end: input pekerjaan (manual / Google Form) → penugasan PIC → pengerjaan dengan **GPS & check-in/out** → upload bukti → **verifikasi supervisor** → laporan & export **Excel/PDF**.

## Fitur Utama

| Modul | Keterangan |
|---|---|
| Dashboard | 3 varian: Admin (grafik lengkap), PIC (pekerjaan saya), Executive (KPI & performa) |
| Pekerjaan | CRUD, filter & pencarian, prioritas, nomor otomatis `SPK-YYYY-NNNNNN` |
| Progres | Update progress dengan riwayat (history), GPS otomatis saat update |
| GPS | Check-in/check-out dengan koordinat + akurasi, peta monitoring (Leaflet/OpenStreetMap) |
| Bukti | Upload foto/dokumen (kategori BEFORE/PROGRESS/AFTER/DOCUMENT/OTHER) |
| Kendala | Pelaporan kendala + resolusi + notifikasi |
| Verifikasi | Submit saat 100%, approve/reject dengan alasan wajib |
| Notifikasi | In-app (database), email opsional |
| Laporan | Rekap per periode, per PIC, per wilayah + Export Excel/PDF |
| Integrasi | Sinkronisasi Google Form via CSV publish / webhook |
| Activity Log | Audit trail seluruh aktivitas penting |
| Role | Super Admin, Admin/Supervisor, PIC/Pelaksana, Viewer/Management |

## Role & Hak Akses

| Kemampuan | Super Admin | Admin/Supervisor | PIC | Viewer |
|---|:-:|:-:|:-:|:-:|
| Dashboard | ✔ | ✔ | ✔ | ✔ (executive) |
| Lihat semua pekerjaan | ✔ | ✔ | miliknya saja | ✔ |
| Buat/edit pekerjaan | ✔ | ✔ | ✖ | ✖ |
| Assign PIC | ✔ | ✔ | ✖ | ✖ |
| Update progress/GPS | ✔ | ✔ | ✔ (miliknya) | ✖ |
| Verifikasi | ✔ | ✔ | ✖ | ✖ |
| Hapus pekerjaan | ✔ | ✖ | ✖ | ✖ |
| Master data & user | ✔ | ✔ (bukan user) | ✖ | ✖ |
| Export laporan | ✔ | ✔ | ✔ | ✔ |

## Instalasi Lokal

```bash
# 1. Dependensi
composer install

# 2. Konfigurasi
cp .env.example .env
php artisan key:generate

# 3. Database (default: SQLite)
touch database/database.sqlite
php artisan migrate --seed

# 4. Jalankan
php artisan serve
```

Login demo (password semua: `password`):

| Username | Role |
|---|---|
| `admin` | Super Admin |
| `supervisor` | Admin/Supervisor |
| `budi`, `citra`, `dedi`, `eko` | PIC/Pelaksana |
| `viewer` | Management/Viewer |

## Testing

```bash
./vendor/bin/phpunit
```

58 test (167 assertion) mencakup: autentikasi, role/akses, CRUD pekerjaan, alur progres + GPS, verifikasi approve/reject, upload file, kendala, notifikasi, export Excel/PDF, dan integrasi Google Form (webhook).

## Integrasi Google Form

Dua metode (menu **Integrasi → Google Form**):

1. **CSV** — publish Google Sheets sebagai CSV (`File → Share → Publish to web → CSV`), tempel URL, klik *Sync*.
2. **Webhook** — kirim POST dari Apps Script ke:

```
POST /webhooks/google-form?token={webhook_token}
Content-Type: application/json

{"data": {"judul": "...", "deskripsi": "...", "jenis_pekerjaan": "...", "divisi": "...", "prioritas": "high", "latitude": "-6.2", "longitude": "106.8"}}
```

Kolom yang dikenali: `judul`, `deskripsi`, `jenis_pekerjaan`, `divisi`, `wilayah/kota`, `nama_lokasi`, `latitude`, `longitude`, `prioritas`, `tanggal_mulai`, `target_selesai`, `pic_email/email_pic`. Duplikat otomatis dilewati; baris gagal tercatat di *Sync Error*.

## Scheduler

Tambahkan ke cron server produksi:

```
* * * * * cd /path-to-simproker && php artisan schedule:run >> /dev/null 2>&1
```

Job terdaftar: `works:check-overdue` (harian 07:00) — menandai pekerjaan overdue & notifikasi supervisor.

## Deployment (cPanel/VPS)

1. Upload project, arahkan document root ke `public/`.
2. `composer install --no-dev --optimize-autoloader`
3. `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, DB MySQL/PostgreSQL.
4. `php artisan migrate --seed` (seed pertama kali saja) lalu buat user asli.
5. `php artisan storage:link` (untuk file upload).
6. `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
7. Pastikan folder `storage/` & `bootstrap/cache` writable (775).

## Struktur Penting

```
app/
├── Enums/            WorkStatus, WorkPriority (status & prioritas pekerjaan)
├── Models/           Work, WorkProgress, WorkLocation, WorkFile, WorkIssue, ...
├── Policies/         WorkPolicy (otorisasi per aksi)
├── Http/Controllers/ WorkController, WorkActionController (aksi PIC/verifikasi), Master/, ...
├── Notifications/    WorkAssigned, WorkSubmittedForVerification, WorkVerified, ...
├── Support/          ActivityLogger
└── Console/Commands/ CheckOverdueWorks
```

Dokumentasi lengkap penggunaan per role: **[docs/PANDUAN-PENGGUNA.md](docs/PANDUAN-PENGGUNA.md)**
# simproker
# simproker-apps
# simproker-apps
