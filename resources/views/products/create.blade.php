<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Tambah Produk</h1>
            <p>Tambahkan data produk baru ke inventaris Stockify.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Form Tambah Produk</h2>
            <p>Lengkapi informasi produk yang akan disimpan.</p>
        </div>
    </div>

    <div class="card" style="max-width: 850px;">

        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Kode Produk <span style="color:#dc2626;">*</span></label>
                <input
                    type="text"
                    name="code"
                    class="form-control"
                    value="{{ old('code') }}"
                    placeholder="Contoh: BRG001"
                    required
                >
                @error('code')
                    <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Produk <span style="color:#dc2626;">*</span></label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama produk"
                    required
                >
                @error('name')
                    <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="product-form-grid">

                <div class="form-group">
                    <label>Kategori <span style="color:#dc2626;">*</span></label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Supplier</label>
                    <select name="supplier_id" class="form-control">
                        <option value="">-- Pilih Supplier --</option>

                        @foreach($suppliers as $supplier)
                            <option
                                value="{{ $supplier->id }}"
                                {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}
                            >
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                        <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

            </div>

            <div class="product-form-grid">

                <div class="form-group">
                    <label>Satuan <span style="color:#dc2626;">*</span></label>
                    <input
                        type="text"
                        name="unit"
                        class="form-control"
                        value="{{ old('unit', 'pcs') }}"
                        placeholder="Contoh: pcs, box, kg"
                        required
                    >
                    @error('unit')
                        <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Stok Minimum <span style="color:#dc2626;">*</span></label>
                    <input
                        type="number"
                        name="minimum_stock"
                        class="form-control"
                        value="{{ old('minimum_stock', 5) }}"
                        min="0"
                        required
                    >
                    @error('minimum_stock')
                        <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

            </div>

            <div class="form-group">
                <label>Harga Beli (Rp) <span style="color:#dc2626;">*</span></label>
                <input
                    type="number"
                    name="purchase_price"
                    class="form-control"
                    value="{{ old('purchase_price') }}"
                    min="0"
                    step="0.01"
                    required
                >
                @error('purchase_price')
                    <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga Jual (Rp) <span style="color:#dc2626;">*</span></label>
                <input
                    type="number"
                    name="selling_price"
                    class="form-control"
                    value="{{ old('selling_price') }}"
                    min="0"
                    step="0.01"
                    required
                >
                @error('selling_price')
                    <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea
                    name="description"
                    class="form-control"
                    rows="4"
                    placeholder="Deskripsi produk (opsional)"
                >{{ old('description') }}</textarea>
                @error('description')
                    <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:25px;">
                <button type="submit" class="btn btn-primary">
                    Simpan Produk
                </button>

                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

    <style>
        .product-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        @media(max-width: 600px) {
            .product-form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>

</x-app-layout>
