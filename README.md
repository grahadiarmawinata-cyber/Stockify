# STOCKIFY
### Sistem Manajemen Inventaris Barang

<p align="center">
  Aplikasi berbasis web untuk membantu pengelolaan inventaris barang secara mudah, terstruktur, dan efisien.
</p>

<p align="center">
  <strong>Laravel 13</strong> · <strong>PHP 8.5</strong> · <strong>MySQL</strong> · <strong>Laravel Breeze</strong>
</p>

---

## Tentang Stockify

**Stockify** merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan inventaris barang. Aplikasi ini menyediakan pengelolaan data produk, kategori, supplier, pencatatan transaksi barang masuk dan barang keluar, serta pemantauan persediaan barang.

Stockify dirancang dengan antarmuka yang sederhana dan terstruktur agar proses pengelolaan inventaris menjadi lebih mudah.

## Fitur Utama

| No. | Fitur | Deskripsi |
|:---:|---|---|
| 1 | Landing Page | Menampilkan informasi dan fitur utama Stockify. |
| 2 | Autentikasi | Login, register, logout, lupa password, dan reset password. |
| 3 | Dashboard | Menampilkan ringkasan data dan aktivitas inventaris. |
| 4 | Data Produk | Mengelola informasi produk inventaris. |
| 5 | Kategori Barang | Mengelola kategori produk. |
| 6 | Supplier | Mengelola informasi pemasok barang. |
| 7 | Barang Masuk | Mencatat penambahan stok barang secara otomatis. |
| 8 | Barang Keluar | Mencatat pengurangan stok barang secara otomatis. |
| 9 | Riwayat Transaksi | Menampilkan catatan transaksi barang masuk dan keluar. |
| 10 | Monitoring Stok | Menampilkan produk yang mencapai batas stok minimum. |
| 11 | Profil Pengguna | Mengubah informasi profil dan password pengguna. |

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.5 | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi web |
| Laravel Breeze 2.4.2 | Sistem autentikasi |
| MySQL | Database |
| Blade | Template engine |
| HTML | Struktur halaman |
| CSS | Desain antarmuka |
| JavaScript | Interaksi frontend |
| Vite | Pengelolaan aset frontend |
| Git | Version control |
| GitHub | Penyimpanan repository |

## Tampilan Aplikasi

Stockify menggunakan kombinasi warna navy, biru, putih, dan abu-abu muda untuk memberikan tampilan yang konsisten pada setiap halaman.

| Elemen | Warna |
|---|---|
| Navy | `#172554` |
| Biru | `#2563eb` |
| Background | `#f1f5f9` |
| Putih | `#ffffff` |

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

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

Buat database MySQL dengan nama:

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

Perintah ini digunakan untuk membuat tabel database berdasarkan migration yang tersedia.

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
│   ├── Reset Password
│   └── Verifikasi Email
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

Pengguna yang melakukan registrasi melalui aplikasi akan mendapatkan role `petugas` secara otomatis.

**Catatan:** Pembatasan hak akses berdasarkan role Admin dan Petugas masih menjadi bagian pengembangan selanjutnya.

## Repository

**GitHub:**  
https://github.com/grahadiarmawinata-cyber/stockify

## Pengembang

**Stockify – Sistem Manajemen Inventaris Barang**

Dikembangkan sebagai proyek pembelajaran pengembangan aplikasi web menggunakan framework Laravel.

---

<p align="center">
  <strong>STOCKIFY</strong><br>
  Sistem Manajemen Inventaris Barang<br>
  © 2026 Stockify. All Rights Reserved.
</p>