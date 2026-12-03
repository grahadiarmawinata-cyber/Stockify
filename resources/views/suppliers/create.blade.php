<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Tambah Supplier</h1>
            <p>Tambahkan informasi pemasok barang baru ke Stockify.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Form Tambah Supplier</h2>
            <p>Masukkan informasi pemasok barang yang akan disimpan.</p>
        </div>
    </div>

    <div class="card" style="max-width:750px;">

        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">
                    Nama Supplier <span style="color:#dc2626;">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Contoh: PT Sumber Makmur"
                    required
                >

                @error('name')
                    <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="supplier@email.com"
                >

                @error('email')
                    <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Nomor Telepon</label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="{{ old('phone') }}"
                    placeholder="Contoh: 081234567890"
                >

                @error('phone')
                    <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="form-group">
                <label for="address">Alamat Supplier</label>

                <textarea
                    id="address"
                    name="address"
                    class="form-control"
                    rows="4"
                    placeholder="Masukkan alamat lengkap supplier"
                >{{ old('address') }}</textarea>

                @error('address')
                    <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:25px;">

                <button type="submit" class="btn btn-primary">
                    Simpan Supplier
                </button>

                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</x-app-layout>
