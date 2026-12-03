# STOCKIFY
### Sistem Manajemen Inventaris Barang

Stockify merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan inventaris barang secara terstruktur. Aplikasi ini menyediakan pengelolaan data produk, kategori, supplier, pencatatan transaksi barang masuk dan barang keluar, serta pemantauan persediaan barang.

## Fitur Utama

### 1. Landing Page
- Menampilkan informasi aplikasi Stockify.
- Menampilkan fitur utama aplikasi.
- Menyediakan akses menuju halaman login.

### 2. Autentikasi Pengguna
- Login dan logout menggunakan Laravel Breeze.
- Registrasi pengguna.
- Fitur lupa dan reset password.
- Pengelolaan profil pengguna.
- Mendukung role Admin dan Petugas.

### 3. Dashboard Inventaris
- Menampilkan total produk.
- Menampilkan total kategori.
- Menampilkan total supplier.
- Menampilkan total stok barang.
- Menampilkan produk dengan stok menipis.
- Menampilkan aktivitas barang masuk dan barang keluar terbaru.

### 4. Manajemen Data Master
- Mengelola data kategori barang.
- Mengelola data supplier.
- Mengelola data produk.
- Menambahkan, melihat, mengubah, dan menghapus data.

### 5. Transaksi Barang
- Mencatat transaksi barang masuk.
- Menambahkan jumlah stok produk secara otomatis.
- Mencatat transaksi barang keluar.
- Mengurangi jumlah stok produk secara otomatis.
- Memvalidasi ketersediaan stok sebelum transaksi barang keluar disimpan.

### 6. Riwayat Transaksi
- Menampilkan riwayat barang masuk.
- Menampilkan riwayat barang keluar.
- Menampilkan tanggal transaksi.
- Menampilkan informasi produk dan jumlah transaksi.
- Menampilkan nama petugas dan keterangan transaksi.

### 7. Profil Pengguna
- Mengubah nama dan email.
- Mengubah password.
- Menyediakan fitur penghapusan akun.

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.5 | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi web |
| Laravel Breeze 2.4.2 | Autentikasi pengguna |
| MySQL | Database |
| Blade | Template engine |
| HTML | Struktur halaman |
| CSS | Desain dan tampilan aplikasi |
| JavaScript | Interaksi frontend |
| Vite | Pengelolaan aset frontend |
| Git | Version control |
| GitHub | Penyimpanan repository |

## Tampilan Aplikasi

Aplikasi Stockify menggunakan kombinasi warna berikut:

- Navy: `#172554`
- Biru: `#2563eb`
- Latar belakang: `#f1f5f9`
- Putih: `#ffffff`

Desain aplikasi dibuat responsif dan menggunakan layout yang konsisten pada halaman dashboard, data master, transaksi, serta profil pengguna.

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

- PHP 8.5 atau versi yang kompatibel.
- Composer.
- Node.js dan NPM.
- MySQL.
- Git.
- Web browser.

## Instalasi dan Konfigurasi

### 1. Clone Repository

```bash
git clone https://github.com/grahadiarmawinata-cyber/stockify.git
```

Masuk ke direktori proyek:

```bash
cd stockify
```

### 2. Install Dependency

Install dependency Laravel:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buat database dengan nama:

```sql
CREATE DATABASE stockify;
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
APP_NAME=Stockify
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockify
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada perangkat masing-masing.

### 5. Migrasi Database

Jalankan perintah:

```bash
php artisan migrate
```

Perintah tersebut digunakan untuk membuat tabel database berdasarkan migration yang tersedia.

### 6. Build Frontend

Jalankan:

```bash
npm run build
```

### 7. Jalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Struktur Menu Aplikasi

```text
STOCKIFY
│
├── Landing Page
│
├── Autentikasi
│   ├── Login
│   ├── Register
│   ├── Lupa Password
│   └── Reset Password
│
└── Dashboard
    │
    ├── Dashboard Inventaris
    │
    ├── Manajemen Inventaris
    │   ├── Data Produk
    │   ├── Kategori Barang
    │   └── Supplier
    │
    ├── Transaksi
    │   ├── Barang Masuk
    │   ├── Barang Keluar
    │   └── Riwayat Transaksi
    │
    └── Profil Pengguna
        ├── Informasi Profil
        ├── Ubah Password
        └── Hapus Akun
```

## Role Pengguna

Stockify memiliki dua jenis role pengguna:

| Role | Keterangan |
|---|---|
| Admin | Disiapkan untuk pengelolaan sistem dan data inventaris. |
| Petugas | Pengguna yang melakukan aktivitas pengelolaan inventaris dan transaksi. |

Pengguna yang melakukan registrasi melalui aplikasi akan mendapatkan role Petugas secara otomatis. Pembatasan akses berdasarkan role akan dikembangkan pada tahap berikutnya.

## Repository

GitHub: https://github.com/grahadiarmawinata-cyber/stockify

## Pengembang

**Stockify – Sistem Manajemen Inventaris Barang**

Proyek ini dikembangkan sebagai bagian dari pembelajaran pengembangan aplikasi web menggunakan framework Laravel.

---

© 2026 Stockify. All Rights Reserved.