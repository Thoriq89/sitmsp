# SITMS HC - Aplikasi Human Capital

Aplikasi Human Capital (HC) berbasis Laravel dengan database MySQL untuk mengelola departemen, karyawan, absensi, dan cuti.

## Konfigurasi Database

Database sudah dikonfigurasi di `.env`:

- **Host:** 10.3.1.85
- **Database:** sitms_p
- **Username:** dti
- **Password:** 4dm1Ndti@2023

## Cara Menjalankan

1. Pastikan PHP (>= 8.2), Composer, dan MySQL extension sudah terpasang.
2. Document root Apache bisa diarahkan ke folder `public`:
   - Contoh: `c:\Apache24\htdocs\sitms_p\hc\public`
   - Atau buat virtual host dengan DocumentRoot ke `hc/public`.
3. Atau jalankan server development:
   ```bash
   cd hc
   php artisan serve
   ```
   Buka http://127.0.0.1:8000

## Fitur

- **Dashboard** – Ringkasan jumlah karyawan, departemen, hadir hari ini, cuti pending.
- **Departemen** – CRUD departemen (parent/child, kode, status aktif).
- **Karyawan** – CRUD karyawan (NIK, nama, departemen, posisi, status, dll) dengan filter dan pencarian.
- **Absensi** – Input/edit absensi per tanggal (check in/out, status: hadir, terlambat, tidak hadir, cuti, sakit).
- **Cuti** – Pengajuan cuti per karyawan dan tipe cuti; approval/reject (untuk pengajuan pending).

## Tabel Database

- `users` – User (default Laravel)
- `departments` – Departemen
- `employees` – Karyawan
- `attendances` – Absensi
- `leave_types` – Tipe cuti (seeded: Cuti Tahunan, Sakit, Cuti Besar, Izin)
- `leaves` – Pengajuan cuti

## Menambah Authentication (opsional)

Untuk fitur login dan `approved_by` di cuti, bisa ditambahkan Laravel Breeze atau Filament:

```bash
composer require laravel/breeze --dev
php artisan breeze:install
php artisan migrate
```

---

Aplikasi siap dipakai. Untuk UI lebih lengkap, template Metronic di folder `themeforest-hHekrL7e-metronic-...` bisa diintegrasikan ke layout Blade.
