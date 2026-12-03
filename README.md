STOCKIFY

Sistem Manajemen Inventaris Barang

Stockify adalah aplikasi berbasis web yang digunakan untuk membantu pengelolaan inventaris barang. Aplikasi ini menyediakan fitur pengelolaan data produk, kategori, supplier, pencatatan barang masuk dan barang keluar, serta pemantauan persediaan barang.

Fitur Utama

1. Autentikasi Pengguna

Login dan logout menggunakan Laravel Breeze.

Registrasi pengguna.

Mendukung role Admin dan Petugas.

Pengguna yang mendaftar melalui form registrasi mendapatkan role Petugas secara otomatis.

2. Dashboard Inventaris

Menampilkan total produk.

Menampilkan total kategori.

Menampilkan total supplier.

Menampilkan total stok barang.

Menampilkan daftar produk dengan stok menipis.

Menampilkan aktivitas transaksi barang masuk dan keluar terbaru.

3. Manajemen Data Master

Mengelola data kategori barang.

Mengelola data supplier.

Mengelola data produk.

Menambahkan, melihat, mengubah, dan menghapus data.

4. Transaksi Barang

Mencatat transaksi barang masuk.

Menambahkan stok produk secara otomatis.

Mencatat transaksi barang keluar.

Mengurangi stok produk secara otomatis.

Mencegah transaksi barang keluar melebihi jumlah stok yang tersedia.

5. Riwayat Transaksi

Menampilkan riwayat barang masuk dan barang keluar.

Menampilkan informasi produk, jumlah transaksi, pengguna, dan tanggal transaksi.

Teknologi yang Digunakan

Teknologi

Kegunaan

PHP 8.5

Bahasa pemrograman backend

Laravel 13

Framework aplikasi web

Laravel Breeze 2.4.2

Autentikasi pengguna

MySQL

Database

Blade

Template engine

HTML & CSS

Tampilan aplikasi

JavaScript

Interaksi frontend

Vite

Pengelolaan aset frontend

Git & GitHub

Version control

Persyaratan Sistem

Pastikan perangkat sudah memiliki:

PHP 8.5 atau versi yang kompatibel.

Composer.

Node.js dan NPM.

MySQL.

Git.

Web browser.

Instalasi

1. Clone Repository

git clone https://github.com/USERNAME/stockify.git

Masuk ke direktori proyek:

cd stockify

2. Install Dependency

Install dependency Laravel:

composer install

Install dependency frontend:

npm install

3. Konfigurasi Environment

Salin file .env.example menjadi .env.

Untuk Windows PowerShell:

Copy-Item .env.example .env

Buat application key:

php artisan key:generate

4. Konfigurasi Database

Buat database dengan nama:

CREATE DATABASE stockify;

Kemudian sesuaikan konfigurasi database pada file .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockify
DB_USERNAME=root
DB_PASSWORD=

Sesuaikan username dan password dengan konfigurasi MySQL pada perangkat masing-masing.

5. Migrasi Database

Jalankan perintah:

php artisan migrate

Perintah tersebut digunakan untuk membuat tabel-tabel database sesuai migration yang tersedia.

6. Build Frontend

Jalankan:

npm run build

7. Jalankan Aplikasi

Jalankan server Laravel:

php artisan serve

Buka aplikasi melalui browser:

http://127.0.0.1:8000

Struktur Menu Aplikasi

Stockify
│
├── Landing Page
│
├── Login
│
└── Dashboard
    ├── Dashboard Inventaris
    │
    ├── Manajemen Inventaris
    │   ├── Data Produk
    │   ├── Kategori Barang
    │   ├── Supplier
    │   └── Data Produk
    │
    └── Transaksi
        ├── Barang Masuk
        ├── Barang Keluar
        └── Riwayat Transaksi

Role Pengguna

Role

Keterangan

Admin

Pengguna dengan hak akses administrator

Petugas

Pengguna yang melakukan pengelolaan inventaris dan transaksi

Pengembang

Stockify – Sistem Manajemen Inventaris Barang

Proyek ini dikembangkan sebagai bagian dari pembelajaran pengembangan aplikasi web menggunakan framework Laravel.

---

© 2026 Stockify. All Rights Reserved.