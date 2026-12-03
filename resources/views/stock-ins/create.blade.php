<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Tambah Barang Masuk</h1>
            <p>Catat penambahan stok barang inventaris.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Form Barang Masuk</h2>
            <p>Lengkapi informasi barang yang diterima.</p>
        </div>
    </div>

    <div class="card" style="max-width:800px;">

        <div style="background:#eff6ff;color:#1e40af;padding:15px;border-radius:8px;margin-bottom:25px;font-size:14px;line-height:1.6;">
            <strong>Informasi:</strong>
            Stok produk akan bertambah otomatis setelah transaksi berhasil disimpan.
        </div>

        <form action="{{ route('stock-ins.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>
                    Produk <span style="color:#dc2626;">*</span>
                </label>

                <select name="product_id" class="form-control" required>
                    <option value="">-- Pilih Produk --</option>

                    @foreach($products as $product)
                        <option
                            value="{{ $product->id }}"
                            {{ old('product_id') == $product->id ? 'selected' : '' }}
                        >
                            {{ $product->code }} - {{ $product->name }}
                            (Stok: {{ $product->stock }} {{ $product->unit }})
                        </option>
                    @endforeach
                </select>

                @error('product_id')
                    <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    Jumlah Barang Masuk <span style="color:#dc2626;">*</span>
                </label>

                <input
                    type="number"
                    name="quantity"
                    class="form-control"
                    value="{{ old('quantity') }}"
                    min="1"
                    placeholder="Masukkan jumlah barang"
                    required
                >

                @error('quantity')
                    <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nomor Referensi</label>

                <input
                    type="text"
                    name="reference_number"
                    class="form-control"
                    value="{{ old('reference_number') }}"
                    placeholder="Contoh: INV-001"
                >

                @error('reference_number')
                    <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    Tanggal Transaksi <span style="color:#dc2626;">*</span>
                </label>

                <input
                    type="datetime-local"
                    name="transaction_date"
                    class="form-control"
                    value="{{ old('transaction_date', now()->format('Y-m-d\TH:i')) }}"
                    required
                >

                @error('transaction_date')
                    <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label>Catatan</label>

                <textarea
                    name="notes"
                    class="form-control"
                    rows="4"
                    placeholder="Tambahkan catatan jika diperlukan"
                >{{ old('notes') }}</textarea>

                @error('notes')
                    <div style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:25px;">

                <button type="submit" class="btn btn-primary">
                    Simpan Transaksi
                </button>

                <a href="{{ route('stock-ins.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</x-app-layout>
