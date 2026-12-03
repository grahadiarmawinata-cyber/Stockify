<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Tambah Kategori</h1>
            <p>Tambahkan kategori barang baru ke inventaris Stockify.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Form Tambah Kategori</h2>
            <p>Masukkan informasi kategori barang yang akan disimpan.</p>
        </div>
    </div>

    <div class="card" style="max-width:750px;">

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">
                    Nama Kategori <span style="color:#dc2626;">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Elektronik"
                    required
                >

                @error('name')
                    <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>

                <textarea
                    id="description"
                    name="description"
                    class="form-control"
                    rows="5"
                    placeholder="Masukkan deskripsi kategori (opsional)"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:25px;">

                <button type="submit" class="btn btn-primary">
                    Simpan Kategori
                </button>

                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</x-app-layout>
