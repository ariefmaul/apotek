# Sistem Manajemen Apotek

Sistem Manajemen Apotek adalah aplikasi web berbasis PHP yang dirancang untuk mengelola operasi sehari-hari di apotek. Sistem ini memungkinkan pengelolaan pengguna, barang, transaksi, dan pencatatan aktivitas dengan peran pengguna yang berbeda (Admin, Gudang, dan Kasir).

## Fitur Utama

### Admin
- **Kelola Pengguna**: Tambah, edit, dan hapus akun pengguna dengan peran Admin, Gudang, atau Kasir.
- **Kelola Barang**: Tambah, edit, dan hapus data barang (nama, kode, tanggal kadaluarsa, jumlah, satuan, harga).
- **Lihat Aktivitas**: Monitor log aktivitas pengguna seperti login dan logout.

### Gudang
- **Kelola Barang**: Tambah, edit, dan hapus data barang untuk mengelola inventaris.

### Kasir
- **Transaksi Penjualan**: Pilih barang, tentukan jumlah, hitung total, dan proses pembayaran.
- **Pencarian Barang**: Cari barang berdasarkan nama untuk memudahkan transaksi.

## Teknologi yang Digunakan

- **Bahasa Pemrograman**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS, JavaScript, Bootstrap 5, FontAwesome
- **Library**: jQuery
- **Server**: XAMPP (Apache, MySQL, PHP)

## Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web server (Apache)
- Browser web modern

## Cara Instalasi

### Langkah 1: Persiapan Lingkungan
1. Pastikan XAMPP terinstal di komputer Anda. Jika belum, unduh dari [situs resmi XAMPP](https://www.apachefriends.org/).
2. Jalankan XAMPP Control Panel dan start modul Apache dan MySQL.

### Langkah 2: Setup Proyek
1. Clone atau unduh repositori ini ke direktori `htdocs` di XAMPP (biasanya `C:\xampp\htdocs\`).
   ```
   git clone https://github.com/username/sistem-apotek.git
   ```
   Atau ekstrak file ZIP ke `C:\xampp\htdocs\apotek\`.

2. Buka phpMyAdmin melalui browser (http://localhost/phpmyadmin).

3. Buat database baru dengan nama `apotik`.

4. Import file `apotik.sql` yang terdapat di root proyek ke database `apotik`:
   - Pilih database `apotik`.
   - Klik tab "Import".
   - Pilih file `apotik.sql` dan klik "Go".

### Langkah 3: Konfigurasi Koneksi Database
1. Buka file `config/koneksi.php`.
2. Pastikan konfigurasi sesuai dengan setup MySQL Anda:
   ```php
   $host = 'localhost';
   $user = 'root';
   $ps = '';  // Kosongkan jika tidak ada password
   $dbname = 'apotik';
   ```
   Jika Anda menggunakan password untuk MySQL, ubah `$ps` sesuai.

### Langkah 4: Jalankan Aplikasi
1. Buka browser dan akses `http://localhost/apotek/`.
2. Anda akan diarahkan ke halaman login.

## Akun Default

Setelah import database, akun default yang tersedia:

- **Admin**:
  - Username: `arief`
  - Password: `arief123`

- **Kasir**:
  - Username: `rasha`
  - Password: `rasha123`

- **Gudang**:
  - Username: `nanada`
  - Password: `nanda123`

## Cara Penggunaan

1. **Login**: Masukkan username dan password sesuai peran Anda.
2. **Admin**:
   - Akses menu User untuk mengelola akun.
   - Akses menu Barang untuk mengelola inventaris.
   - Akses menu Aktivitas untuk melihat log.
3. **Gudang**:
   - Akses menu Barang untuk menambah atau mengedit stok.
4. **Kasir**:
   - Klik "Transaksi" untuk memulai penjualan.
   - Cari dan pilih barang.
   - Masukkan jumlah dan tambahkan ke keranjang.
   - Klik "Bayar" untuk menyelesaikan transaksi.

## Struktur Database

- `tbl_user`: Menyimpan data pengguna (id, tipe, nama, alamat, telepon, username, password).
- `tbl_barang`: Menyimpan data barang (id, kode, nama, expired_date, jumlah, satuan, harga).
- `tbl_transaksi`: Menyimpan data transaksi (id, no_transaksi, id_barang, tgl, jumlah_beli, total_bayar).
- `tbl_log`: Menyimpan log aktivitas (id, waktu, aktivitas, id_user).

## Kontribusi

Kontribusi sangat diterima! Silakan fork repositori ini dan buat pull request untuk perbaikan atau fitur baru.

## Lisensi

Proyek ini menggunakan lisensi MIT. Lihat file LICENSE untuk detail lebih lanjut.

## Dukungan

Jika Anda mengalami masalah atau memiliki pertanyaan, silakan buat issue di repositori GitHub ini.