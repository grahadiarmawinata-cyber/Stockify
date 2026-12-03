<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Stockify - Sistem Manajemen Inventaris</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #172554;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .sidebar-brand {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 2px;
            padding: 5px 10px;
        }

        .sidebar-description {
            color: #bfdbfe;
            font-size: 12px;
            padding: 0 10px;
            margin-top: 4px;
            margin-bottom: 35px;
        }

        .menu-title {
            color: #93c5fd;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 10px;
            margin: 20px 0 10px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-menu a {
            display: block;
            color: #dbeafe;
            padding: 12px 13px;
            border-radius: 7px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .user-box {
            background: rgba(255,255,255,.08);
            border-radius: 9px;
            padding: 13px;
            margin-bottom: 12px;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: white;
        }

        .user-role {
            font-size: 12px;
            color: #bfdbfe;
            margin-top: 4px;
        }

        .logout-button {
            width: 100%;
            padding: 11px;
            border: 1px solid rgba(255,255,255,.2);
            background: transparent;
            color: #fecaca;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-button:hover {
            background: #991b1b;
            color: white;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 20px 32px;
            min-height: 85px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .topbar h1 {
            font-size: 21px;
            color: #172554;
            margin: 0;
            font-weight: 700;
        }

        .topbar p {
            color: #64748b;
            font-size: 13px;
            margin: 5px 0 0;
        }

        .content {
            padding: 30px 32px;
        }

        .content-inner {
            max-width: 1450px;
            margin: auto;
        }

        /* GENERAL COMPONENTS */

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .page-heading h2 {
            font-size: 23px;
            color: #172554;
            margin: 0;
        }

        .page-heading p {
            font-size: 13px;
            color: #64748b;
            margin: 7px 0 0;
        }

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 2px 8px rgba(15,23,42,.03);
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .data-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            white-space: nowrap;
        }

        .data-table th,
        .data-table td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table tr:hover td {
            background: #f8fafc;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .form-control {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            background: white;
            outline: none;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .empty-state {
            text-align: center;
            padding: 25px;
            color: #94a3b8;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .sidebar-description {
                margin-bottom: 15px;
            }

            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar-bottom {
                margin-top: 15px;
                padding-top: 10px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 18px 20px;
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .sidebar-menu {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 15px;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="sidebar-brand">STOCKIFY</div>

        <div class="sidebar-description">
            Sistem Manajemen Inventaris
        </div>

        <div class="menu-title">Menu Utama</div>

        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                📊 Dashboard
            </a>
        </div>

        <div class="menu-title">Manajemen Inventaris</div>

        <div class="sidebar-menu">
            <a href="{{ route('products.index') }}"
               class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                📦 Data Produk
            </a>

            <a href="{{ route('categories.index') }}"
               class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                🗂️ Kategori Barang
            </a>

            <a href="{{ route('suppliers.index') }}"
               class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                🏢 Supplier
            </a>
        </div>

        <div class="menu-title">Transaksi</div>

        <div class="sidebar-menu">
            <a href="{{ route('stock-ins.index') }}"
               class="{{ request()->routeIs('stock-ins.*') ? 'active' : '' }}">
                📥 Barang Masuk
            </a>

            <a href="{{ route('stock-outs.index') }}"
               class="{{ request()->routeIs('stock-outs.*') ? 'active' : '' }}">
                📤 Barang Keluar
            </a>

            <a href="{{ route('transactions.history') }}"
               class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                📋 Riwayat Transaksi
            </a>
        </div>

        <div class="sidebar-bottom">

            <div class="user-box">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">
                    {{ ucfirst(auth()->user()->role) }}
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="logout-button">
                    Keluar dari Sistem
                </button>
            </form>

        </div>

    </aside>

    <div class="main">

        <header class="topbar">
            <div>
                {{ $header ?? 'Dashboard Inventaris' }}

                @if (!isset($header))
                    <p>Selamat datang di sistem Stockify.</p>
                @endif
            </div>
        </header>

        <main class="content">
            <div class="content-inner">
                {{ $slot }}
            </div>
        </main>

    </div>

</body>
</html>
