# Bank Sampah Digital

**Rancang Bangun Sistem Informasi Bank Sampah Digital Berbasis Web
sebagai Sarana Pengelolaan Sampah dan Insentif Warga**

Aplikasi berbasis web untuk membantu pengelolaan administrasi bank
sampah pada tingkat warga atau komunitas. Sistem ini mengintegrasikan
data nasabah, pencatatan setoran sampah, perhitungan saldo poin, katalog
hadiah, dan pengajuan penukaran poin ke dalam satu aplikasi.

Proyek ini dikembangkan sebagai proyek akademik PWEB Kelompok 10,
Universitas Jember, Tahun Akademik 2026/2027.

------------------------------------------------------------------------

## Daftar Isi

-   [Latar Belakang](#latar-belakang)
-   [Tujuan](#tujuan)
-   [Fitur Aplikasi](#fitur-aplikasi)
-   [Alur Kerja Singkat](#alur-kerja-singkat)
-   [Teknologi](#teknologi)
-   [Persyaratan](#persyaratan)
-   [Instalasi Lokal dengan Laragon](#instalasi-lokal-dengan-laragon)
-   [Konfigurasi Google OAuth](#konfigurasi-google-oauth)
-   [Akun Demo](#akun-demo)
-   [Struktur Direktori](#struktur-direktori)
-   [Catatan Penggunaan](#catatan-penggunaan)
-   [Tim Pengembang](#tim-pengembang)

------------------------------------------------------------------------

## Latar Belakang

Pencatatan kegiatan bank sampah secara manual menggunakan buku dapat
menyulitkan petugas ketika harus menghitung poin, memperbarui saldo
nasabah, mencari riwayat transaksi, dan memeriksa pengajuan penukaran
hadiah. Data yang tersebar pada catatan terpisah juga berisiko
menimbulkan kesalahan pencatatan.

Bank Sampah Digital dikembangkan untuk membantu proses administrasi
tersebut melalui penyimpanan data terpusat. Petugas dapat mencatat
setoran dan mengelola data melalui dashboard, sedangkan nasabah dapat
memantau saldo poin serta riwayat aktivitasnya melalui akun
masing-masing.

## Tujuan

1.  Mendigitalisasi pencatatan setoran sampah nasabah.
2.  Menghitung poin berdasarkan berat dan nilai poin setiap jenis
    sampah.
3.  Menyimpan data nasabah, setoran, saldo poin, hadiah, dan penukaran
    secara terstruktur.
4.  Memudahkan petugas mengelola data dan memverifikasi pengajuan
    penukaran.
5.  Memberikan akses kepada nasabah untuk melihat saldo, riwayat
    setoran, dan informasi hadiah.

## Fitur Aplikasi

### Admin / Petugas

-   Dashboard untuk melihat ringkasan aktivitas pengelolaan bank sampah.
-   Pengelolaan data nasabah: melihat, menambahkan, dan memperbarui data
    anggota.
-   Pengelolaan kategori dan jenis sampah.
-   Pengaturan nilai poin untuk setiap jenis sampah.
-   Pencatatan setoran berdasarkan nasabah, jenis sampah, dan berat
    hasil penimbangan.
-   Perhitungan poin setoran secara otomatis.
-   Riwayat setoran dan pencarian transaksi.
-   Pengelolaan katalog hadiah serta stok hadiah yang memiliki
    persediaan.
-   Pemeriksaan dan pemrosesan pengajuan penukaran hadiah.
-   Persetujuan atau penolakan pendaftaran nasabah online.

### Nasabah

-   Pendaftaran akun secara online.
-   Informasi bahwa akun baru harus menunggu persetujuan admin sebelum
    dapat digunakan.
-   Dashboard untuk melihat informasi akun dan saldo poin.
-   Melihat riwayat setoran.
-   Melihat katalog hadiah dan kebutuhan poin.
-   Mengajukan penukaran poin dengan hadiah yang tersedia.
-   Melihat status pengajuan penukaran.

### Penukaran Saldo E-Wallet

Selain hadiah fisik, aplikasi menyediakan pilihan penukaran poin menjadi
saldo e-wallet.

-   Pilihan penyedia: GoPay, DANA, OVO, dan ShopeePay.
-   Nomor tujuan ditampilkan pada formulir berdasarkan nomor yang
    tersimpan pada akun nasabah, serta dapat disesuaikan oleh nasabah.
-   Nasabah memilih nominal penukaran yang tersedia.
-   Pengajuan dicatat untuk diperiksa oleh admin.
-   Opsi saldo e-wallet ditampilkan sebagai pilihan yang selalu tersedia
    dan tidak menggunakan stok seperti hadiah fisik.

**Catatan:** formulir e-wallet digunakan untuk mencatat detail pengajuan
penukaran. Fitur ini tidak dengan sendirinya berarti aplikasi terhubung
ke API penyedia e-wallet atau melakukan transfer saldo otomatis. Proses
penyaluran saldo tetap mengikuti prosedur verifikasi dan pelaksanaan
oleh pengelola bank sampah.

## Alur Kerja Singkat

1.  Pengguna membuka aplikasi dan masuk menggunakan akun yang tersedia.

2.  Nasabah dapat mendaftar secara online. Akun baru menunggu
    persetujuan admin.

3.  Petugas juga dapat mendaftarkan nasabah yang datang langsung ke bank
    sampah.

4.  Petugas memilih nasabah, jenis sampah, dan memasukkan berat hasil
    penimbangan.

5.  Sistem menghitung poin berdasarkan rumus:

    **Poin setoran = Berat sampah (kg) × Nilai poin per kg**

6.  Sistem menyimpan transaksi dan memperbarui saldo poin nasabah.

7.  Nasabah melihat saldo serta memilih hadiah yang ingin ditukarkan.

8.  Pengajuan penukaran diperiksa oleh admin. Status dan perubahan
    saldo/stok mengikuti hasil pemrosesan pengajuan.

## Teknologi

  -----------------------------------------------------------------------
  Komponen                            Teknologi
  ----------------------------------- -----------------------------------
  Backend                             PHP dan Laravel 13

  Bahasa pemrograman                  PHP 8.4

  Frontend                            Laravel Blade, HTML, CSS,
                                      JavaScript

  Styling                             Tailwind CSS

  Database                            MySQL

  ORM                                 Eloquent

  Autentikasi Google                  Laravel Socialite

  Lingkungan pengembangan             Laragon

  Pengelolaan database                MySQL melalui phpMyAdmin atau
                                      perangkat pengelola MySQL lainnya
  -----------------------------------------------------------------------

Versi yang digunakan pada lingkungan pengembangan proyek adalah Laravel
13.42.0 dan PHP 8.4.28.

## Persyaratan

Pastikan perangkat telah memiliki:

-   PHP 8.4 atau versi yang sesuai dengan dependensi proyek.
-   Composer.
-   MySQL atau MariaDB.
-   Node.js dan npm untuk proses instalasi/build aset frontend.
-   Git.
-   Laragon (disarankan untuk pengembangan lokal di Windows).

## Instalasi Lokal dengan Laragon

### 1. Siapkan project

Buka Terminal atau PowerShell, lalu jalankan:

``` powershell
git clone -b nadiv_dev --single-branch https://github.com/ZeraOktavius/bank_sampah.git
cd bank_sampah
```

Jika project sudah pernah di-clone, masuk ke folder project dan pastikan
menggunakan branch pengembangan yang benar:

``` powershell
git checkout nadiv_dev
git pull origin nadiv_dev
```

### 2. Instal dependensi PHP

``` powershell
composer install
```

### 3. Siapkan file environment

Jika file `.env` belum tersedia, salin file contoh:

``` powershell
Copy-Item .env.example .env
```

Jangan menimpa `.env` yang sudah berisi konfigurasi lokal.

### 4. Buat database

Jalankan MySQL melalui Laragon. Buat database kosong dengan nama:

``` text
bank_sampah
```

Database dapat dibuat melalui phpMyAdmin, HeidiSQL, atau aplikasi
pengelola MySQL lain yang tersedia.

### 5. Atur koneksi database

Buka file `.env`, kemudian sesuaikan konfigurasi berikut dengan
pengaturan MySQL lokal:

``` env
APP_NAME="Bank Sampah Digital"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8001

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bank_sampah
DB_USERNAME=root
DB_PASSWORD=
```

Nilai `DB_USERNAME` dan `DB_PASSWORD` harus disesuaikan dengan akun
MySQL pada perangkat masing-masing. Jangan menganggap semua instalasi
Laragon menggunakan konfigurasi akun yang sama.

### 6. Buat application key

``` powershell
php artisan key:generate
```

### 7. Jalankan migrasi dan seeder

``` powershell
php artisan migrate --seed
```

Perintah tersebut menjalankan migrasi tabel dan seeder yang tersedia
pada project. Jalankan pada database pengembangan yang sudah disiapkan.

### 8. Instal dan build aset frontend

``` powershell
npm install
npm run build
```

### 9. Buat symbolic link storage

``` powershell
php artisan storage:link
```

Jika aplikasi tidak menggunakan file pada storage publik, langkah ini
mungkin tidak diperlukan.

### 10. Bersihkan cache konfigurasi

``` powershell
php artisan optimize:clear
```

### 11. Jalankan aplikasi

``` powershell
php artisan serve --port=8001
```

Buka browser dan akses:

``` text
http://127.0.0.1:8001
```

Pastikan layanan MySQL tetap berjalan selama aplikasi digunakan.

## Konfigurasi Google OAuth

Login menggunakan Google memerlukan kredensial OAuth dari Google Cloud
Console.

Isi konfigurasi berikut pada `.env` apabila fitur Google Login akan
digunakan:

``` env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=
```

Nilai redirect URI harus sama dengan callback yang dikonfigurasi pada
Google Cloud Console dan konfigurasi layanan autentikasi pada project.

Apabila kredensial OAuth belum diatur, gunakan login email dan password
untuk pengujian lokal.

## Akun Demo

Akun berikut merupakan akun pengujian lokal yang tercantum pada data
demo/seeder proyek:

  Peran             Email                       Password
  ----------------- --------------------------- ---------------
  Admin / Petugas   `admin@banksampah.test`     `password123`
  Nasabah           `nasabah@banksampah.test`   `password123`

Akun demo hanya digunakan untuk pengujian lokal. Ketersediaannya
bergantung pada seeder yang dijalankan. Ganti atau nonaktifkan
kredensial demo sebelum aplikasi digunakan pada lingkungan publik.

## Struktur Direktori

Berikut gambaran direktori utama aplikasi Laravel:

``` text
bank_sampah/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── public/
│   ├── css/
│   ├── js/
│   └── images/
├── resources/
│   └── views/
│       ├── auth/
│       ├── dashboard/
│       ├── deposits/
│       ├── members/
│       ├── redemptions/
│       └── rewards/
├── routes/
│   └── web.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

Struktur di atas merupakan gambaran direktori utama. Susunan folder
dapat berkembang mengikuti perubahan implementasi aplikasi.

## Catatan Penggunaan

-   Nilai poin setiap jenis sampah mengikuti data yang dikonfigurasi
    admin.
-   Berat sampah dimasukkan petugas berdasarkan hasil penimbangan fisik.
-   Pendaftaran online tidak langsung memberikan akses kepada nasabah;
    akun harus disetujui admin terlebih dahulu.
-   Hadiah fisik mengikuti ketersediaan stok.
-   Penukaran saldo e-wallet menggunakan formulir pengajuan dan proses
    pemeriksaan admin.
-   Jangan membagikan file `.env`, password, atau kredensial Google
    OAuth ke repositori publik.
-   Sebelum digunakan secara nyata, lakukan pengujian alur pendaftaran,
    setoran, perhitungan poin, dan penukaran hadiah menggunakan data
    uji.

## Tim Pengembang

Proyek PWEB Kelompok 10\
Universitas Jember\
Tahun Akademik 2026/2027 (Gasal)

-   M. Nadiv Darmawan
-   Zera Oktavius
-   Ar Rifqi Mohamad Stiawan
