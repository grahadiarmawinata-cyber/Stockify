<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Stockify</title>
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
            max-width: 1300px;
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
            padding: 9px 13px;
            border-radius: 5px;
            color: white;
            background: #64748b;
            font-size: 14px;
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
        .masuk {
            color: #15803d;
            font-weight: bold;
        }
        .keluar {
            color: #dc2626;
            font-weight: bold;
        }
        .empty {
            text-align: center;
            padding: 25px;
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
            <h2>Riwayat Transaksi</h2>
            <p>Seluruh aktivitas barang masuk dan barang keluar.</p>
        </div>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Jenis Transaksi</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Petugas</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                    <td class="{{ $transaction->type === 'Barang Masuk' ? 'masuk' : 'keluar' }}">
                        {{ $transaction->type }}
                    </td>
                    <td>{{ $transaction->product->code }}</td>
                    <td>{{ $transaction->product->name }}</td>
                    <td>
                        @if($transaction->type === 'Barang Masuk')
                            <span class="masuk">+{{ $transaction->quantity }}</span>
                        @else
                            <span class="keluar">-{{ $transaction->quantity }}</span>
                        @endif
                        {{ $transaction->product->unit }}
                    </td>
                    <td>{{ $transaction->user->name ?? '-' }}</td>
                    <td>
                        {{ $transaction->type === 'Barang Masuk'
                            ? ($transaction->reference_number ?? $transaction->notes ?? '-')
                            : ($transaction->recipient ?? $transaction->notes ?? '-') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">
                        Belum ada riwayat transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
