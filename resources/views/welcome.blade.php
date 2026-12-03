
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stockify - Sistem Manajemen Inventaris</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar {
            height: 76px;
            padding: 0 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .brand {
            color: #172554;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .brand-description {
            color: #64748b;
            font-size: 11px;
            margin-top: 3px;
        }

        .nav-login {
            background: #2563eb;
            color: white;
            padding: 11px 23px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-login:hover,
        .primary-btn:hover {
            background: #1d4ed8;
        }

        /* HERO */

        .hero {
            padding: 85px 8%;
            background: linear-gradient(120deg, #eff6ff, #ffffff);
        }

        .hero-container {
            max-width: 1250px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 65px;
            align-items: center;
        }

        .hero-tag {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .hero h1 {
            font-size: 45px;
            line-height: 1.2;
            color: #172554;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero-description {
            color: #64748b;
            font-size: 15px;
            line-height: 1.9;
            max-width: 570px;
            margin-bottom: 30px;
        }

        .primary-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 14px 24px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            transition: .2s;
        }

        .secondary-text {
            color: #64748b;
            font-size: 12px;
            margin-top: 17px;
        }

        /* PREVIEW DASHBOARD */

        .preview {
            background: white;
            padding: 12px;
            border-radius: 13px;
            box-shadow: 0 15px 45px rgba(23, 37, 84, .12);
            border: 1px solid #e2e8f0;
        }

        .preview-inner {
            display: grid;
            grid-template-columns: 105px 1fr;
            min-height: 320px;
            border-radius: 8px;
            overflow: hidden;
            background: #f1f5f9;
        }

        .preview-sidebar {
            background: #172554;
            color: white;
            padding: 18px 10px;
        }

        .preview-logo {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 27px;
            text-align: center;
        }

        .preview-menu {
            font-size: 10px;
            color: #bfdbfe;
            padding: 10px 7px;
            margin-bottom: 5px;
            border-radius: 5px;
        }

        .preview-menu.active {
            background: #2563eb;
            color: white;
        }

        .preview-content {
            padding: 17px 13px;
            min-width: 0;
        }

        .preview-content h3 {
            color: #172554;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .preview-subtitle {
            font-size: 9px;
            color: #64748b;
            margin-bottom: 18px;
        }

        .preview-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .preview-card {
            background: white;
            padding: 12px 9px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .preview-card small {
            display: block;
            color: #64748b;
            font-size: 9px;
            margin-bottom: 8px;
        }

        .preview-card strong {
            color: #2563eb;
            font-size: 19px;
        }

        .preview-table {
            background: white;
            padding: 12px;
            margin-top: 10px;
            border-radius: 6px;
        }

        .preview-table h4 {
            font-size: 10px;
            color: #172554;
            margin-bottom: 11px;
        }

        .preview-row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
            color: #64748b;
            font-size: 9px;
        }

        .preview-row:last-child {
            border-bottom: none;
        }

        .preview-label {
            background: #dcfce7;
            color: #166534;
            padding: 3px 6px;
            border-radius: 10px;
        }

        /* FEATURES */

        .features {
            max-width: 1250px;
            margin: auto;
            padding: 75px 8%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-heading span {
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-heading h2 {
            color: #172554;
            font-size: 30px;
            margin: 12px 0;
        }

        .section-heading p {
            color: #64748b;
            font-size: 14px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: white;
            padding: 25px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            transition: .2s;
        }

        .feature-card:hover {
            border-color: #93c5fd;
            transform: translateY(-3px);
        }

        .feature-number {
            display: flex;
            width: 42px;
            height: 42px;
            justify-content: center;
            align-items: center;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .feature-card h3 {
            color: #172554;
            font-size: 16px;
            margin-bottom: 11px;
        }

        .feature-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        /* ACCESS SECTION */

        .access {
            padding: 65px 8%;
            background: #172554;
            text-align: center;
        }

        .access h2 {
            color: white;
            font-size: 27px;
            margin-bottom: 14px;
        }

        .access p {
            color: #bfdbfe;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 27px;
        }

        .access .primary-btn {
            background: white;
            color: #1d4ed8;
        }

        .access .primary-btn:hover {
            background: #dbeafe;
        }

        /* FOOTER */

        footer {
            background: #0f1d45;
            color: #bfdbfe;
            padding: 25px 8%;
            text-align: center;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .hero-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero h1 {
                font-size: 38px;
            }

            .preview {
                max-width: 550px;
                width: 100%;
                margin: auto;
            }
        }

        @media (max-width: 650px) {
            .navbar {
                padding: 0 6%;
            }

            .hero {
                padding: 65px 7%;
            }

            .hero h1 {
                font-size: 32px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .features {
                padding: 60px 7%;
            }

            .section-heading h2 {
                font-size: 25px;
            }

            .preview-inner {
                grid-template-columns: 85px 1fr;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div>
            <div class="brand">STOCKIFY</div>
            <div class="brand-description">
                Sistem Manajemen Inventaris Barang
            </div>
        </div>

        <a href="{{ route('login') }}" class="nav-login">
            Masuk
        </a>
    </nav>

    <section class="hero">
        <div class="hero-container">

            <div>
                <span class="hero-tag">
                    SISTEM MANAJEMEN INVENTARIS
                </span>

                <h1>
                    Kelola Inventaris
                    <span>Lebih Mudah dan Terorganisir.</span>
                </h1>

                <p class="hero-description">
                    Stockify membantu pengelolaan inventaris barang
                    melalui satu sistem. Mulai dari pengelolaan produk,
                    kategori, supplier, pencatatan transaksi, hingga
                    pemantauan persediaan barang.
                </p>

                <a href="{{ route('login') }}" class="primary-btn">
                    Masuk ke Sistem -&gt;
                </a>

                <p class="secondary-text">
                    Pengelolaan inventaris dalam satu dashboard.
                </p>
            </div>

            <div class="preview">

                <div class="preview-inner">

                    <aside class="preview-sidebar">
                        <div class="preview-logo">STOCKIFY</div>

                        <div class="preview-menu active">Dashboard</div>
                        <div class="preview-menu">Data Produk</div>
                        <div class="preview-menu">Kategori</div>
                        <div class="preview-menu">Supplier</div>
                        <div class="preview-menu">Barang Masuk</div>
                        <div class="preview-menu">Barang Keluar</div>
                        <div class="preview-menu">Riwayat</div>
                    </aside>

                    <div class="preview-content">
                        <h3>Dashboard Inventaris</h3>
                        <p class="preview-subtitle">
                            Ringkasan informasi inventaris.
                        </p>

                        <div class="preview-stats">
                            <div class="preview-card">
                                <small>Total Produk</small>
                                <strong>--</strong>
                            </div>

                            <div class="preview-card">
                                <small>Total Kategori</small>
                                <strong>--</strong>
                            </div>

                            <div class="preview-card">
                                <small>Total Supplier</small>
                                <strong>--</strong>
                            </div>

                            <div class="preview-card">
                                <small>Total Stok</small>
                                <strong>--</strong>
                            </div>
                        </div>

                        <div class="preview-table">
                            <h4>Aktivitas Inventaris</h4>

                            <div class="preview-row">
                                <span>Barang Masuk</span>
                                <span class="preview-label">Masuk</span>
                            </div>

                            <div class="preview-row">
                                <span>Barang Keluar</span>
                                <span style="color:#dc2626;">Keluar</span>
                            </div>

                            <div class="preview-row">
                                <span>Monitoring Stok</span>
                                <span>Stok Minimum</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <section class="features">

        <div class="section-heading">
            <span>Fitur Aplikasi</span>

            <h2>Pengelolaan Inventaris dalam Satu Sistem</h2>

            <p>
                Fitur utama yang tersedia pada aplikasi Stockify.
            </p>
        </div>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-number">01</div>
                <h3>Dashboard Inventaris</h3>
                <p>
                    Melihat ringkasan jumlah produk, kategori,
                    supplier, total stok, dan aktivitas transaksi terbaru.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-number">02</div>
                <h3>Manajemen Data Master</h3>
                <p>
                    Mengelola data produk, kategori barang,
                    dan supplier sebagai informasi utama inventaris.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-number">03</div>
                <h3>Barang Masuk</h3>
                <p>
                    Mencatat penerimaan barang dan menambahkan
                    jumlah stok produk secara otomatis.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-number">04</div>
                <h3>Barang Keluar</h3>
                <p>
                    Mencatat pengeluaran barang dan mengurangi
                    jumlah persediaan sesuai transaksi.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-number">05</div>
                <h3>Riwayat Transaksi</h3>
                <p>
                    Melihat catatan transaksi barang masuk dan
                    barang keluar beserta informasi petugas.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-number">06</div>
                <h3>Monitoring Stok</h3>
                <p>
                    Memantau jumlah persediaan dan mengetahui
                    produk yang mencapai batas stok minimum.
                </p>
            </div>

        </div>
    </section>

    <section class="access">
        <h2>Mulai Kelola Inventaris dengan Stockify</h2>

        <p>
            Masuk ke sistem untuk mengelola data produk,
            mencatat transaksi, dan memantau persediaan barang.
        </p>

        <a href="{{ route('login') }}" class="primary-btn">
            Login Stockify -&gt;
        </a>
    </section>

    <footer>
        &copy; {{ date('Y') }} Stockify.
        Sistem Manajemen Inventaris Barang.
    </footer>

</body>
</html>
