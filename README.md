# Sistem E-Commerce Sepatu Bunut

Project ini adalah website e-commerce modern berbasis PHP dan MySQL untuk mendukung promosi serta penjualan produk Sepatu Bunut di Kabupaten Asahan.

## Fitur Utama
- Beranda modern dengan banner promosi dan produk unggulan
- Halaman tentang, katalog produk, detail produk, keranjang, checkout, login, registrasi, riwayat pesanan, dan kontak
- Dashboard admin, manajemen produk, kategori, pelanggan, pesanan, serta laporan penjualan dengan ekspor PDF sederhana
- UI responsif berbasis Bootstrap 5 dengan tema coklat, hitam, putih gading, dan emas
- Fallback demo berbasis session saat database belum diimpor

## Struktur Project
```text
/admin              panel admin
/assets/css         stylesheet custom
/assets/js          interaksi frontend dan chart admin
/classes            logika produk, auth, cart, order, report
/config             konfigurasi aplikasi dan helper
/sql                file database MySQL
/templates          layout frontend dan admin
/uploads/produk     folder upload gambar produk
```

## Cara Menjalankan
1. Salin project ke folder web server PHP, misalnya `htdocs/sepatu-bunut`.
2. Buat database MySQL lalu impor file `sql/sepatu_bunut.sql`.
3. Sesuaikan koneksi database pada `config/app.php` jika username, password, atau nama database berbeda.
4. Jalankan melalui Apache / XAMPP / Laragon atau gunakan server bawaan PHP:

```bash
php -S 127.0.0.1:8000 -t /workspace
```

5. Buka browser ke `http://127.0.0.1:8000`.

## Akun Demo
- Admin: `admin@sepatubunutasahan.id` / `admin123`
- Pelanggan: `rizky@example.com` / `pelanggan123`

## Catatan
- Export PDF laporan dibuat dengan generator PDF sederhana berbasis PHP tanpa dependensi eksternal.
- Jika database belum aktif, aplikasi tetap bisa dipreview menggunakan data demo dari session.
