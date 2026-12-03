<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stockify - Sistem Manajemen Inventaris</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f8fafc;
            color: #1e293b;
        }

        nav {
            height: 75px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        .logo {
            color: #1e40af;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-btn {
            text-decoration: none;
            background: #1d4ed8;
            color: white;
            padding: 11px 23px;
            border-radius: 7px;
            font-size: 14px;
        }

        .hero {
            padding: 100px 10%;
            background: linear-gradient(120deg, #eff6ff, white);
        }

        .hero-content {
            max-width: 700px;
        }

        .tag {
            display: inline-block;
            padding: 9px 15px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.2;
            color: #172554;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero p {
            color: #64748b;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .primary-btn {
            display: inline-block;
            background: #1d4ed8;
            color: white;
            text-decoration: none;
            padding: 15px 25px;
            border-radius: 8px;
            font-weight: bold;
        }

        .primary-btn:hover,
        .nav-btn:hover {
            background: #1e40af;
        }

        .features {
            padding: 75px 8%;
            text-align: center;
        }

        .features h2 {
            font-size: 30px;
            color: #172554;
            margin-bottom: 12px;
        }

        .features-desc {
            color: #64748b;
            margin-bottom: 40px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: white;
            padding: 28px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            text-align: left;
        }

        .feature-icon {
            font-size: 30px;
            margin-bottom: 18px;
        }

        .feature-card h3 {
            color: #1e3a8a;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .access {
            padding: 65px 8%;
            background: #eff6ff;
            text-align: center;
        }

        .access h2 {
            color: #172554;
            margin-bottom: 15px;
        }

        .access p {
            color: #64748b;
            margin-bottom: 25px;
            line-height: 1.7;
        }

        footer {
            padding: 23px;
            background: #172554;
            color: #bfdbfe;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 75px 7%;
            }

            .hero h1 {
                font-size: 36px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            nav {
                padding: 0 6%;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">STOCKIFY</div>
        <a href="{{ route('login') }}" class="nav-btn">Masuk</a>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <span class="tag">Sistem Manajemen Inventaris Barang</span>

            <h1>
                Pengelolaan Inventaris
                <span>Lebih Mudah dan Teratur.</span>
            </h1>

            <p>
                Stockify merupakan sistem manajemen inventaris yang
                membantu pengelolaan data produk, kategori, supplier,
                serta pencatatan transaksi barang masuk dan barang keluar.
                Seluruh informasi persediaan dapat dipantau melalui
                satu dashboard.
            </p>

            <a href="{{ route('login') }}" class="primary-btn">
                Masuk ke Sistem →
            </a>
        </div>
    </section>

    <section class="features">
        <h2>Fitur Utama Stockify</h2>
        <p class="features-desc">
            Fitur pengelolaan inventaris yang tersedia dalam Stockify.
        </p>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Dashboard Inventaris</h3>
                <p>
                    Menampilkan ringkasan jumlah produk, kategori,
                    supplier, total stok, dan aktivitas transaksi terbaru.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📦</div>
                <h3>Data Master</h3>
                <p>
                    Mengelola data produk, kategori barang,
                    dan supplier sebagai informasi utama inventaris.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📥</div>
                <h3>Barang Masuk</h3>
                <p>
                    Mencatat transaksi penambahan barang
                    dan memperbarui jumlah stok produk.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📤</div>
                <h3>Barang Keluar</h3>
                <p>
                    Mencatat transaksi pengeluaran barang
                    serta memperbarui persediaan secara otomatis.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Riwayat Transaksi</h3>
                <p>
                    Melihat catatan transaksi barang masuk
                    dan barang keluar yang telah dilakukan.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⚠️</div>
                <h3>Monitoring Stok</h3>
                <p>
                    Memantau persediaan barang dan mengetahui
                    produk yang jumlah stoknya mencapai batas minimum.
                </p>
            </div>

        </div>
    </section>

    <section class="access">
        <h2>Mulai Kelola Inventaris Anda</h2>
        <p>
            Masuk ke Stockify untuk mengelola data dan memantau
            aktivitas persediaan barang.
        </p>

        <a href="{{ route('login') }}" class="primary-btn">
            Login Stockify →
        </a>
    </section>

    <footer>
        &copy; {{ date('Y') }} Stockify - Sistem Manajemen Inventaris Barang.
    </footer>

</body>
</html>
