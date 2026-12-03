<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Data Supplier</h1>
            <p>Kelola informasi pemasok barang pada Stockify.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Daftar Supplier</h2>
            <p>Informasi pemasok yang terdaftar dalam inventaris.</p>
        </div>

        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            + Tambah Supplier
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
                        <th>Nama Supplier</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($suppliers as $supplier)
                        <tr>
                            <td>
                                {{ $suppliers->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $supplier->name }}</strong>
                            </td>

                            <td>{{ $supplier->email ?: '-' }}</td>

                            <td>{{ $supplier->phone ?: '-' }}</td>

                            <td>{{ $supplier->address ?: '-' }}</td>

                            <td>
                                <span style="display:inline-block;background:#dbeafe;color:#1d4ed8;padding:6px 10px;border-radius:20px;font-size:12px;font-weight:600;">
                                    {{ $supplier->products_count }} Produk
                                </span>
                            </td>

                            <td>
                                <div style="display:flex;gap:6px;align-items:center;">
                                    <a href="{{ route('suppliers.edit', $supplier) }}"
                                       class="btn btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('suppliers.destroy', $supplier) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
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
                            <td colspan="7" class="empty-state">
                                Belum ada data supplier.
                                Silakan tambahkan supplier pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $suppliers->links() }}
        </div>

    </div>

</x-app-layout>
