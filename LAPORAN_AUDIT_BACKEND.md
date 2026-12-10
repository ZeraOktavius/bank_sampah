# Laporan Final Audit Backend — Bank Sampah Digital

## Cakupan pemeriksaan

Audit dilakukan terhadap source project Laravel yang diunggah, meliputi controller, model, migration, route, middleware, seeder, dan Blade yang terkait dengan autentikasi, kategori, jenis sampah, setoran, hadiah, dan penukaran.

## Hasil pemeriksaan statis

- Pemeriksaan sintaks PHP pada folder `app`, `bootstrap`, `routes`, dan `tests`: **lolos**.
- `php artisan route:list`: **berhasil**, 38 route terdaftar pada source yang diperiksa.
- Setelah patch final diterapkan pada salinan kerja, route login menampilkan middleware `throttle:5,1` dan route terautentikasi menampilkan middleware `active`.
- Tidak ada migration baru pada paket ini.

## Temuan yang diperbaiki dalam paket

1. Jenis sampah sebelumnya dapat memilih kategori nonaktif. Controller sekarang hanya menerima kategori aktif.
2. Form setoran sebelumnya menampilkan jenis sampah aktif tanpa memeriksa status kategorinya. Form dan penyimpanan setoran sekarang mensyaratkan kategori aktif.
3. Perhitungan poin setoran menggunakan perkalian float. Paket memakai nilai perseratus dan pembagian integer untuk mengurangi risiko pembulatan floating point.
4. Nilai poin hasil setoran sekarang diperiksa terhadap kapasitas kolom transaksi dan batas saldo integer aplikasi.
5. Nilai poin dan stok hadiah divalidasi terhadap batas `unsignedInteger` database.
6. Percobaan login dibatasi lima kali per menit per IP.
7. Sesi pengguna yang dinonaktifkan akan dihentikan saat permintaan terautentikasi berikutnya.
8. Halaman login menampilkan pesan validasi dan status.
9. Tes fitur ditambahkan untuk setoran, kategori nonaktif, pembatasan role, alur penukaran, refund, dan autentikasi.

## Batasan pengujian

Lingkungan pemeriksaan ini tidak memiliki ekstensi PHP `dom`, `mbstring`, `xmlwriter`, dan driver `PDO SQLite`. Karena itu `php artisan test` dan kompilasi Blade penuh tidak dapat dijalankan di sini. Pemeriksaan sintaks PHP dan pendaftaran route berhasil, tetapi belum membuktikan transaksi database berjalan di komputer pengguna.

## Checklist uji manual di Laragon

- [ ] Login admin dan nasabah.
- [ ] Login Google dengan akun yang terdaftar dan email terverifikasi.
- [ ] Akun nonaktif gagal login.
- [ ] Akun yang dinonaktifkan saat masih login terkeluar pada permintaan berikutnya.
- [ ] Nasabah tidak dapat membuka halaman admin.
- [ ] Kategori nonaktif tidak dapat dipilih untuk jenis sampah baru.
- [ ] Jenis sampah dari kategori nonaktif tidak muncul pada form setoran.
- [ ] Setoran 1,25 kg dengan 100 poin/kg menambah saldo 125 poin.
- [ ] Pengajuan penukaran mengurangi saldo dan stok.
- [ ] Penukaran disetujui lalu dapat ditandai selesai.
- [ ] Penukaran ditolak mengembalikan saldo dan stok tepat satu kali.

## Catatan pemasangan

Backup project sebelum menimpa file. Ekstrak ZIP ke root project Laravel dan jalankan `php artisan optimize:clear`. Jangan menjalankan `php artisan migrate:fresh`. Paket tidak menyertakan `.env`, database, `vendor`, atau folder `.git`.
