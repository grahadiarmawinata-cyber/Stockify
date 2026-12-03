<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Data Kategori</h1>
            <p>Kelola kategori barang pada inventaris Stockify.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Daftar Kategori Barang</h2>
            <p>Informasi kategori yang digunakan untuk mengelompokkan produk.</p>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $category->name }}</strong>
                            </td>

                            <td>{{ $category->description ?: '-' }}</td>

                            <td>
                                <span style="display:inline-block;background:#dbeafe;color:#1d4ed8;padding:6px 10px;border-radius:20px;font-size:12px;font-weight:600;">
                                    {{ $category->products_count }} Produk
                                </span>
                            </td>

                            <td>
                                <div style="display:flex;gap:6px;align-items:center;">
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="btn btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $category) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                Belum ada kategori barang.
                                Silakan tambahkan kategori pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $categories->links() }}
        </div>

    </div>

</x-app-layout>
