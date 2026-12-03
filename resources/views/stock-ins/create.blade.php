<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang Masuk - Stockify</title>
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
            padding: 30px;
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
        button, a {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }
        button { background: #2563eb; color: white; }
        .back { background: #64748b; color: white; }
        .error { color: #dc2626; font-size: 13px; margin-top: 5px; }
        .required { color: red; }
        .info {
            background: #eff6ff;
            color: #1e40af;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Barang Masuk</h2>
    <p>Catat barang yang diterima untuk menambahkan stok inventaris.</p>

    <div class="info">
        Stok produk akan bertambah otomatis setelah transaksi berhasil disimpan.
    </div>

    <form action="{{ route('stock-ins.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Produk <span class="required">*</span></label>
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
            <label>Jumlah Barang Masuk <span class="required">*</span></label>
            <input type="number" name="quantity"
                   value="{{ old('quantity') }}"
                   min="1" placeholder="Masukkan jumlah barang" required>
            @error('quantity')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nomor Referensi</label>
            <input type="text" name="reference_number"
                   value="{{ old('reference_number') }}"
                   placeholder="Contoh: INV-001">
            @error('reference_number')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Transaksi <span class="required">*</span></label>
            <input type="datetime-local" name="transaction_date"
                   value="{{ old('transaction_date', now()->format('Y-m-d\TH:i')) }}"
                   required>
            @error('transaction_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Catatan</label>
            <textarea name="notes" rows="4"
                      placeholder="Tambahkan catatan jika diperlukan">{{ old('notes') }}</textarea>
            @error('notes')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Simpan Transaksi</button>
        <a href="{{ route('stock-ins.index') }}" class="back">Kembali</a>
    </form>
</div>
</body>
</html>
