<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Data Produk</h1>
            <p>Kelola seluruh data barang inventaris Stockify.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Daftar Produk</h2>
            <p>Informasi produk yang terdaftar dalam inventaris.</p>
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + Tambah Produk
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
                            <td>
                                <strong>{{ $product->name }}</strong>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td>{{ $product->supplier?->name ?? '-' }}</td>
                            <td>
                                {{ $product->stock }} {{ $product->unit }}
                            </td>
                            <td>
                                Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                            </td>
                            <td>
                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                            </td>
                            <td>
                                <div style="display:flex; gap:6px; align-items:center;">
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="btn btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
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
                            <td colspan="9" class="empty-state">
                                Belum ada data produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $products->links() }}
        </div>

    </div>

</x-app-layout>
