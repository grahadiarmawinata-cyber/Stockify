<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Dashboard Inventaris</h1>
            <p>Ringkasan informasi dan aktivitas inventaris Stockify.</p>
        </div>
    </x-slot>

    <style>
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            border-left: 4px solid #2563eb;
        }

        .stat-card p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            color: #1d4ed8;
            font-size: 28px;
            font-weight: 700;
        }

        .section-title {
            color: #172554;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .stock-status {
            display: inline-block;
            padding: 5px 10px;
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .activity-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .activity-item {
            padding: 14px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-item strong {
            display: block;
            color: #334155;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .activity-item small {
            color: #64748b;
            font-size: 12px;
        }

        .stock-in-amount {
            color: #16a34a;
            font-weight: 700;
            font-size: 13px;
        }

        .stock-out-amount {
            color: #dc2626;
            font-weight: 700;
            font-size: 13px;
        }

        @media (max-width: 1000px) {
            .dashboard-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .dashboard-stats,
            .activity-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    {{-- Statistik Inventaris --}}
    <div class="dashboard-stats">

        <div class="card stat-card">
            <p>Total Produk</p>
            <h2>{{ number_format($totalProducts) }}</h2>
        </div>

        <div class="card stat-card">
            <p>Total Kategori</p>
            <h2>{{ number_format($totalCategories) }}</h2>
        </div>

        <div class="card stat-card">
            <p>Total Supplier</p>
            <h2>{{ number_format($totalSuppliers) }}</h2>
        </div>

        <div class="card stat-card">
            <p>Total Stok Barang</p>
            <h2>{{ number_format($totalStock) }}</h2>
        </div>

    </div>

    {{-- Produk dengan stok menipis --}}
    <div class="card">

        <h3 class="section-title">Barang dengan Stok Menipis</h3>

        <div class="table-wrap">
            <table class="data-table">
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
                                <span class="stock-status">
                                    Stok Menipis
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada produk dengan stok menipis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- Aktivitas transaksi --}}
    <div class="activity-grid">

        <div class="card">
            <h3 class="section-title">Barang Masuk Terbaru</h3>

            @forelse ($recentStockIns as $transaction)
                <div class="activity-item">
                    <strong>{{ $transaction->product->name }}</strong>

                    <div class="stock-in-amount">
                        +{{ $transaction->quantity }}
                        {{ $transaction->product->unit }}
                    </div>

                    <small>
                        {{ $transaction->user->name }}
                        ·
                        {{ $transaction->transaction_date->format('d/m/Y H:i') }}
                    </small>
                </div>
            @empty
                <p class="empty-state">
                    Belum ada transaksi barang masuk.
                </p>
            @endforelse
        </div>

        <div class="card">
            <h3 class="section-title">Barang Keluar Terbaru</h3>

            @forelse ($recentStockOuts as $transaction)
                <div class="activity-item">
                    <strong>{{ $transaction->product->name }}</strong>

                    <div class="stock-out-amount">
                        -{{ $transaction->quantity }}
                        {{ $transaction->product->unit }}
                    </div>

                    <small>
                        {{ $transaction->user->name }}
                        ·
                        {{ $transaction->transaction_date->format('d/m/Y H:i') }}
                    </small>
                </div>
            @empty
                <p class="empty-state">
                    Belum ada transaksi barang keluar.
                </p>
            @endforelse
        </div>

    </div>

</x-app-layout>
