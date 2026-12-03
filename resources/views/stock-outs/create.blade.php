<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang Keluar - Stockify</title>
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
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        h2 { margin-top: 0; }
        .form-group { margin-bottom: 18px; }
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        textarea { resize: vertical; }
        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
        .info {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 18px;
        }
        button, a {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }
        button { background: #2563eb; }
        .back { background: #64748b; }
        @media(max-width: 700px) {
            body { padding: 12px; }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Barang Keluar</h2>
    <p>Masukkan informasi barang yang akan dikeluarkan dari inventaris.</p>

    <div class="info">
        Perhatian: Stok produk akan otomatis berkurang setelah transaksi berhasil disimpan.
    </div>

    <form action="{{ route('stock-outs.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Produk</label>
            <select name="product_id" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->code }} - {{ $product->name }}
                        (Stok: {{ $product->stock }} {{ $product->unit }})
                    </option>
                @endforeach
            </select>
            @error('product_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Jumlah Barang Keluar</label>
            <input type="number" name="quantity"
                value="{{ old('quantity') }}"
                min="1" required
                placeholder="Masukkan jumlah barang">
            @error('quantity')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Penerima</label>
            <input type="text" name="recipient"
                value="{{ old('recipient') }}"
                placeholder="Masukkan nama penerima">
            @error('recipient')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Transaksi</label>
            <input type="datetime-local" name="transaction_date"
                value="{{ old('transaction_date', now()->format('Y-m-d\TH:i')) }}"
                required>
            @error('transaction_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="notes" rows="4"
                placeholder="Tambahkan keterangan jika diperlukan">{{ old('notes') }}</textarea>
            @error('notes')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Simpan Transaksi</button>
        <a href="{{ route('stock-outs.index') }}" class="back">Kembali</a>
    </form>
</div>
</body>
</html>
