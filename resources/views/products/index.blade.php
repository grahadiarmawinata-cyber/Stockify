<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - Stockify</title>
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
        a, button {
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 9px 13px;
            border-radius: 5px;
            color: white;
            font-size: 14px;
        }
        .add { background: #2563eb; }
        .edit { background: #e5a000; }
        .delete { background: #dc2626; }
        .back { background: #64748b; }
        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #dcfce7;
            color: #166534;
        }
        .error-message {
            background: #fee2e2;
            color: #991b1b;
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
        .actions { display: flex; gap: 5px; }
        form { display: inline; }
        .pagination { margin-top: 20px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h2>Data Produk</h2>
            <p>Kelola seluruh data barang inventaris.</p>
        </div>
        <div>
            <a href="{{ route('dashboard') }}" class="back">Dashboard</a>
            <a href="{{ route('products.create') }}" class="add">+ Tambah Produk</a>
        </div>
    </div>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="message error-message">{{ session('error') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th>Stok</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $products->firstItem() + $loop->index }}</td>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>{{ $product->supplier?->name ?? '-' }}</td>
                    <td>{{ $product->stock }} {{ $product->unit }}</td>
                    <td>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('products.edit', $product) }}" class="edit">Edit</a>

                            <form action="{{ route('products.destroy', $product) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="empty">
                        Belum ada data produk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $products->links() }}
    </div>
</div>
</body>
</html>
