<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Stockify') }} - Autentikasi</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        /* FORM AUTENTIKASI */

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 11px 13px;
            color: #1e293b;
            background: white;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .auth-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .brand-panel {
            background: linear-gradient(145deg, #172554, #1d4ed8);
            color: white;
            padding: 65px 12%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-logo {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .brand-caption {
            color: #bfdbfe;
            font-size: 14px;
            margin-bottom: 65px;
        }

        .brand-panel h1 {
            font-size: 40px;
            line-height: 1.25;
            margin-bottom: 20px;
        }

        .brand-panel h1 span {
            color: #93c5fd;
        }

        .brand-description {
            color: #dbeafe;
            line-height: 1.8;
            font-size: 15px;
            max-width: 470px;
            margin-bottom: 35px;
        }

        .brand-features {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #eff6ff;
            font-size: 14px;
        }

        .feature-check {
            width: 25px;
            height: 25px;
            background: rgba(255,255,255,.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 25px;
        }

        .auth-container {
            width: 100%;
            max-width: 440px;
        }

        .mobile-logo {
            display: none;
        }

        .auth-heading {
            margin-bottom: 28px;
        }

        .auth-heading h2 {
            font-size: 28px;
            color: #172554;
            margin-bottom: 9px;
            font-weight: 700;
        }

        .auth-heading p {
            color: #64748b;
            font-size: 14px;
        }

        .auth-card {
            background: white;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, .06);
            border: 1px solid #e2e8f0;
        }

        .auth-footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 850px) {
            .auth-page {
                grid-template-columns: 1fr;
            }

            .brand-panel {
                padding: 35px 8%;
            }

            .brand-caption {
                margin-bottom: 25px;
            }

            .brand-panel h1 {
                font-size: 30px;
            }

            .brand-description {
                margin-bottom: 0;
            }

            .brand-features {
                display: none;
            }

            .form-panel {
                padding: 35px 20px;
            }
        }

        @media (max-width: 480px) {
            .brand-panel {
                padding: 30px 25px;
            }

            .brand-panel h1 {
                font-size: 26px;
            }

            .auth-card {
                padding: 25px 20px;
            }

            .auth-heading h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-page">

        <section class="brand-panel">
            <div class="brand-logo">STOCKIFY</div>

            <div class="brand-caption">
                SISTEM MANAJEMEN INVENTARIS BARANG
            </div>

            <h1>
                Kelola Inventaris
                <span>Lebih Mudah.</span>
            </h1>

            <p class="brand-description">
                Satu platform untuk mengelola data produk,
                memantau persediaan, dan mencatat setiap
                transaksi barang secara terorganisir.
            </p>

            <div class="brand-features">
                <div class="brand-feature">
                    <span class="feature-check">✓</span>
                    Manajemen produk, kategori, dan supplier
                </div>

                <div class="brand-feature">
                    <span class="feature-check">✓</span>
                    Pencatatan barang masuk dan barang keluar
                </div>

                <div class="brand-feature">
                    <span class="feature-check">✓</span>
                    Monitoring stok dan riwayat transaksi
                </div>
            </div>
        </section>

        <main class="form-panel">
            <div class="auth-container">

                <div class="mobile-logo">
                    <div class="brand-logo">STOCKIFY</div>
                </div>

                <div class="auth-heading">
                    <h2>Selamat Datang!</h2>
                    <p>Silakan masuk atau daftar untuk mengakses Stockify.</p>
                </div>

                <div class="auth-card">
                    {{ $slot }}
                </div>

                <div class="auth-footer">
                    &copy; {{ date('Y') }} Stockify. All Rights Reserved.
                </div>

            </div>
        </main>

    </div>
</body>
</html>
