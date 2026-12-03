<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Keluar - Stockify</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        h2 { margin: 0; }
        a {
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 9px 13px;
            border-radius: 5px;
            color: white;
            font-size: 14px;
        }
        .add { background: #2563eb; }
        .back { background: #64748b; }
        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #dcfce7;
            color: #166534;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th { background: #f1f5f9; }
        .empty { text-align: center; padding: 25px; }
        .pagination { margin-top: 20px; }
        .quantity {
            color: #dc2626;
            font-weight: bold;
        }
        @media(max-width: 700px) {
            body { padding: 12px; }
            .container { overflow-x: auto; }
            .header {
                align-items: flex-start;
                gap: 12px;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h2>Transaksi Barang Keluar</h2>
            <p>Riwayat pengurangan stok barang inventaris.</p>
        </div>
        <div>
            <a href="{{ route('dashboard') }}" class="back">Dashboard</a>
            <a href="{{ route('stock-outs.create') }}" class="add">+ Barang Keluar</a>
        </div>
    </div>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Jumlah Keluar</th>
                <th>Penerima</th>
                <th>Petugas</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockOuts as $stockOut)
                <tr>
                    <td>{{ $stockOuts->firstItem() + $loop->index }}</td>
                    <td>{{ $stockOut->transaction_date->format('d/m/Y H:i') }}</td>
                    <td>{{ $stockOut->product->code }}</td>
                    <td>{{ $stockOut->product->name }}</td>
                    <td class="quantity">
                        -{{ $stockOut->quantity }} {{ $stockOut->product->unit }}
                    </td>
                    <td>{{ $stockOut->recipient ?? '-' }}</td>
                    <td>{{ $stockOut->user->name ?? '-' }}</td>
                    <td>{{ $stockOut->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">
                        Belum ada transaksi barang keluar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $stockOuts->links() }}
    </div>
</div>
</body>
</html>
