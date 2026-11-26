# Bank Sampah Digital

Aplikasi Laravel 13 untuk pengelolaan bank sampah tingkat warga/komunitas. Implementasi ini mengikuti pola MVC dan materi Route, Middleware, Controller, View Blade, serta Eloquent ORM pada materi Pemrograman Web.

## Fitur yang sudah diimplementasikan

- Login dan logout menggunakan session Laravel.
- Pemisahan akses `admin` dan `nasabah` melalui middleware `admin`.
- Dashboard petugas dan dashboard nasabah.
- CRUD data nasabah (akun nasabah dibuat oleh admin).
- CRUD jenis sampah dan pengaturan poin per kilogram.
- Pencatatan setoran, perhitungan poin otomatis, serta penambahan saldo nasabah.
- CRUD hadiah dan stok hadiah.
- Pengajuan penukaran poin oleh nasabah.
- Persetujuan/penolakan penukaran oleh admin. Jika ditolak, poin dan stok dikembalikan.
- Riwayat setoran dan penukaran.
- Validasi server-side, CSRF pada form, password hashing, dan pembatasan akses berdasarkan role.

## Persyaratan

- PHP 8.3 atau lebih baru beserta ekstensi PHP yang dibutuhkan Laravel (termasuk PDO dan driver database yang dipilih).
- Composer.
- Node.js dan npm (jika ingin membangun asset frontend).

## Instalasi lokal

1. Masuk ke folder proyek:

   ```bash
   cd bank-sampah
   ```

2. Pasang dependency dan siapkan konfigurasi:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

3. Konfigurasi database di `.env`.

   Konfigurasi contoh menggunakan SQLite (`DB_CONNECTION=sqlite`). Pastikan file `database/database.sqlite` tersedia dan ekstensi `pdo_sqlite` aktif. Jika menggunakan MySQL/XAMPP, ubah `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai database lokal.

4. Jalankan migration dan data awal:

   ```bash
   php artisan migrate --seed
   ```

5. Jalankan server:

   ```bash
   php artisan serve
   ```

6. Buka `http://127.0.0.1:8000`.

## Akun demo hasil seeding

| Role | Email | Password |
|---|---|---|
| Admin/Petugas | `admin@banksampah.test` | `password123` |
| Nasabah | `nasabah@banksampah.test` | `password123` |

Ganti password akun demo sebelum aplikasi dipakai pada lingkungan nyata.

## Alur pengujian singkat

1. Login sebagai admin.
2. Tambah atau periksa data nasabah, jenis sampah, dan hadiah.
3. Buka menu Setoran, catat setoran untuk nasabah. Sistem menghitung poin dari berat × poin/kg dan menambahkan poin bulat ke saldo nasabah.
4. Logout, lalu login sebagai nasabah.
5. Periksa saldo dan riwayat setoran, kemudian ajukan penukaran hadiah.
6. Login kembali sebagai admin dan proses penukaran melalui menu Penukaran.

## Catatan pengembangan

- Struktur mengikuti MVC Laravel: route berada di `routes/web.php`, controller di `app/Http/Controllers`, model di `app/Models`, middleware di `app/Http/Middleware`, migration dan seeder di `database`, serta Blade view di `resources/views`.
- `php artisan migrate:fresh --seed` menghapus seluruh tabel dan data lalu membuat ulang dari migration. Gunakan hanya pada database pengembangan yang boleh di-reset.
- Untuk produksi, tambahkan pengujian otomatis, audit log transaksi, kebijakan backup, rate limiting login, dan proses deployment dengan HTTPS.
