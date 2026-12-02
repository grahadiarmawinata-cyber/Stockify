<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Stockify</title>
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
        .form-group { margin-bottom: 16px; }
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
        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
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
        @media(max-width: 600px) {
            .row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Produk</h2>
    <p>Perbarui informasi produk di bawah ini.</p>

    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Produk <span class="required">*</span></label>
            <input type="text" name="code"
                   value="{{ old('code', $product->code) }}" required>
            @error('code') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Nama Produk <span class="required">*</span></label>
            <input type="text" name="name"
                   value="{{ old('name', $product->name) }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="form-group">
                <label>Kategori <span class="required">*</span></label>
                <select name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Supplier</label>
                <select name="supplier_id">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                            {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
                @error('supplier_id') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Satuan <span class="required">*</span></label>
                <input type="text" name="unit"
                       value="{{ old('unit', $product->unit) }}" required>
                @error('unit') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Stok Minimum <span class="required">*</span></label>
                <input type="number" name="minimum_stock"
                       value="{{ old('minimum_stock', $product->minimum_stock) }}"
                       min="0" required>
                @error('minimum_stock') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label>Harga Beli (Rp) <span class="required">*</span></label>
            <input type="number" name="purchase_price"
                   value="{{ old('purchase_price', $product->purchase_price) }}"
                   min="0" step="0.01" required>
            @error('purchase_price') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Harga Jual (Rp) <span class="required">*</span></label>
            <input type="number" name="selling_price"
                   value="{{ old('selling_price', $product->selling_price) }}"
                   min="0" step="0.01" required>
            @error('selling_price') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('products.index') }}" class="back">Kembali</a>
    </form>
</div>
</body>
</html>
