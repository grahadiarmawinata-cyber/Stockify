STOCKIFY
Sistem Manajemen Inventaris Barang berbasis web untuk membantu pencatatan dan pemantauan persediaan barang dalam satu aplikasi.

Stockify menyediakan pengelolaan data produk, kategori, dan supplier; pencatatan barang masuk dan barang keluar; serta ringkasan dan riwayat aktivitas inventaris.
Fitur
1. Landing Page
- Halaman awal yang memperkenalkan aplikasi Stockify.
- Tombol masuk menuju halaman login.
- Ringkasan fitur yang tersedia di dalam aplikasi.
2. Autentikasi Pengguna
- Registrasi akun.
- Login dan logout menggunakan Laravel Breeze.
- Fitur ingat sesi login.
- Fitur lupa dan reset password melalui mekanisme Laravel.
- Pengelolaan profil, email, dan password.
3. Dashboard Inventaris
- Ringkasan total produk.
- Ringkasan total kategori.
- Ringkasan total supplier.
- Ringkasan total stok barang.
- Daftar produk dengan stok menipis.
- Aktivitas barang masuk dan barang keluar terbaru.
4. Data Master
- Mengelola kategori barang.
- Mengelola data supplier.
- Mengelola data produk.
- Menambah, melihat, mengubah, dan menghapus data sesuai aturan aplikasi.
5. Transaksi Inventaris
- Mencatat transaksi barang masuk.
- Menambah stok produk secara otomatis setelah transaksi barang masuk berhasil.
- Mencatat transaksi barang keluar.
- Mengurangi stok produk secara otomatis setelah transaksi barang keluar berhasil.
- Memvalidasi jumlah barang keluar agar tidak melebihi stok yang tersedia.
- Menyimpan informasi tanggal, petugas, dan keterangan transaksi.
6. Riwayat Transaksi
- Menampilkan riwayat barang masuk dan barang keluar.
- Menampilkan informasi tanggal, jenis transaksi, produk, jumlah, petugas, dan keterangan.
7. Tampilan Aplikasi
- Menggunakan identitas visual biru navy, biru, putih, dan abu-abu muda.
- Layout utama dengan navigasi sidebar untuk halaman setelah login.
- Tampilan responsif untuk berbagai ukuran layar.
Teknologi
Teknologi	Kegunaan
PHP 8.5	Bahasa pemrograman backend
Laravel 13	Framework aplikasi web
Laravel Breeze 2.4.2	Scaffolding autentikasi
MySQL	Sistem manajemen basis data
Blade	Template engine Laravel
HTML dan CSS	Struktur dan tampilan antarmuka
JavaScript	Interaksi antarmuka dan aset frontend
Vite	Pengelolaan dan build aset frontend
Git dan GitHub	Version control dan penyimpanan repository


Persyaratan
Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:
- PHP 8.5 (atau versi yang kompatibel dengan dependency proyek).
- Composer.
- MySQL.
- Node.js dan NPM.
- Git.
Instalasi
1. Clone repository
git clone https://github.com/grahadiarmawinata-cyber/stockify.git
cd stockify
2. Install dependency backend
composer install
3. Install dependency frontend
npm install
4. Siapkan file environment
Pada Windows PowerShell:
Copy-Item .env.example .env
Buat application key:
php artisan key:generate
5. Buat dan konfigurasi database
Buat database MySQL dengan nama stockify:
CREATE DATABASE stockify;
Atur koneksi database pada file .env sesuai konfigurasi MySQL lokal:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockify
DB_USERNAME=root
DB_PASSWORD=
Ganti DB_USERNAME dan DB_PASSWORD sesuai konfigurasi MySQL pada perangkat masing-masing.
6. Jalankan migrasi
php artisan migrate
Perintah ini membuat tabel berdasarkan migration yang tersedia. Jangan menggunakan migrate:fresh pada database yang sudah berisi data karena perintah tersebut menghapus tabel beserta datanya sebelum migrasi ulang.
7. Build aset frontend
npm run build
8. Jalankan aplikasi
php artisan serve
Buka alamat berikut melalui browser:
http://127.0.0.1:8000
Halaman utama Stockify akan ditampilkan. Gunakan menu Masuk untuk menuju halaman login.
Struktur Menu
Stockify
│
├── Landing Page
├── Login
├── Register
│
└── Dashboard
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
Role Pengguna
Database pengguna telah menyiapkan nilai role admin dan petugas. Akun yang dibuat melalui halaman registrasi mendapatkan role petugas secara otomatis.

Catatan pengembangan: pembatasan akses halaman dan tindakan berdasarkan role Admin/Petugas masih menjadi pekerjaan pengembangan berikutnya. Karena itu, keberadaan kolom role tidak berarti seluruh aturan hak akses tersebut sudah diterapkan.
Catatan Keamanan
- Jangan mengunggah file .env ke repository.
- Jangan menyimpan password, application key, atau kredensial database di dalam source code.
- Gunakan konfigurasi database masing-masing pada file .env.
- Untuk penggunaan publik/produksi, nonaktifkan atau batasi registrasi publik sesuai kebutuhan pengelola aplikasi.
Repository
GitHub - grahadiarmawinata-cyber/stockify
© 2026 Stockify — Sistem Manajemen Inventaris Barang.
