<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Stockify</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            position: fixed;
            width: 245px;
            height: 100vh;
            background: #172554;
            color: white;
            padding: 28px 20px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand-desc {
            color: #bfdbfe;
            font-size: 12px;
            margin-bottom: 40px;
        }

        .menu-title {
            color: #93c5fd;
            font-size: 11px;
            margin: 25px 10px 12px;
            text-transform: uppercase;
        }

        .menu {
            display: block;
            color: #dbeafe;
            text-decoration: none;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .menu.active,
        .menu:hover {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #64748b;
            font-size: 13px;
        }

        .user-info {
            text-align: right;
            font-size: 13px;
        }

        .user-info strong {
            display: block;
            margin-bottom: 5px;
        }

        .logout {
            display: inline-block;
            margin-top: 9px;
            padding: 9px 15px;
            border: none;
            border-radius: 6px;
            background: #dc2626;
            color: white;
            cursor: pointer;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .card p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .card h2 {
            font-size: 28px;
            color: #1d4ed8;
        }

        .section {
            background: white;
            padding: 23px;
            border-radius: 10px;
            margin-bottom: 23px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .section h3 {
            margin-bottom: 18px;
            font-size: 17px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            text-align: left;
            padding: 13px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            color: #94a3b8;
            text-align: center;
            padding: 20px;
        }

        .activity-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .activity-item {
            padding: 13px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .activity-item strong {
            display: block;
            margin-bottom: 5px;
        }

        .activity-item small {
            color: #64748b;
        }

        .green {
            color: #16a34a;
            font-weight: bold;
        }

        .red {
            color: #dc2626;
            font-weight: bold;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .stats,
            .activity-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .user-info {
                text-align: left;
            }

            .section {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">STOCKIFY</div>
        <div class="brand-desc">Sistem Manajemen Inventaris</div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}" class="menu active">
            Dashboard
        </a>

        <div class="menu-title">Manajemen Inventaris</div>

        <a href="{{ route('products.index') }}" class="menu">Data Produk</a>
        <a href="{{ route('categories.index') }}" class="menu">Kategori</a>
       <a href="{{ route('suppliers.index') }}" class="menu">Supplier</a>
       

        <div class="menu-title">Transaksi</div>

        <a href="{{ route('stock-ins.index') }}" class="menu">Barang Masuk</a>
        <a href="{{ route('stock-outs.index') }}" class="menu">Barang Keluar</a>
        <a href="{{ route('transactions.history') }}" class="menu">Riwayat Transaksi</a>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p class="subtitle">
                    Ringkasan informasi inventaris Stockify.
                </p>
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                {{ ucfirst(auth()->user()->role) }}

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="stats">

            <div class="card">
                <p>Total Produk</p>
                <h2>{{ number_format($totalProducts) }}</h2>
            </div>

            <div class="card">
                <p>Total Kategori</p>
                <h2>{{ number_format($totalCategories) }}</h2>
            </div>

            <div class="card">
                <p>Total Supplier</p>
                <h2>{{ number_format($totalSuppliers) }}</h2>
            </div>

            <div class="card">
                <p>Total Stok Barang</p>
                <h2>{{ number_format($totalStock) }}</h2>
            </div>

        </div>

        <div class="section">
            <h3>Barang dengan Stok Menipis</h3>

            <table>
                <thead>
                    <tr>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Minimal Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($lowStockProducts as $product)
                        <tr>
                            <td>{{ $product->code }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td>{{ $product->stock }} {{ $product->unit }}</td>
                            <td>{{ $product->minimum_stock }}</td>
                            <td>
                                <span class="status">Stok Menipis</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada produk dengan stok menipis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="activity-grid">

            <div class="section">
                <h3>Barang Masuk Terbaru</h3>

                @forelse ($recentStockIns as $transaction)
                    <div class="activity-item">
                        <strong>{{ $transaction->product->name }}</strong>

                        <span class="green">
                            +{{ $transaction->quantity }}
                            {{ $transaction->product->unit }}
                        </span>

                        <br>

                        <small>
                            {{ $transaction->user->name }}
                            ·
                            {{ $transaction->transaction_date->format('d/m/Y H:i') }}
                        </small>
                    </div>
                @empty
                    <p class="empty">Belum ada transaksi barang masuk.</p>
                @endforelse
            </div>

            <div class="section">
                <h3>Barang Keluar Terbaru</h3>

                @forelse ($recentStockOuts as $transaction)
                    <div class="activity-item">
                        <strong>{{ $transaction->product->name }}</strong>

                        <span class="red">
                            -{{ $transaction->quantity }}
                            {{ $transaction->product->unit }}
                        </span>

                        <br>

                        <small>
                            {{ $transaction->user->name }}
                            ·
                            {{ $transaction->transaction_date->format('d/m/Y H:i') }}
                        </small>
                    </div>
                @empty
                    <p class="empty">Belum ada transaksi barang keluar.</p>
                @endforelse
            </div>

        </div>

    </main>

</body>
</html>
