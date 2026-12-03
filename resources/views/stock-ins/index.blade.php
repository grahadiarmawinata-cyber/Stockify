<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Transaksi Barang Masuk</h1>
            <p>Kelola dan pantau penambahan stok barang inventaris.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Riwayat Barang Masuk</h2>
            <p>Daftar transaksi penambahan stok yang telah dicatat.</p>
        </div>

        <a href="{{ route('stock-ins.create') }}" class="btn btn-primary">
            + Barang Masuk
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Jumlah Masuk</th>
                        <th>Nomor Referensi</th>
                        <th>Petugas</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($stockIns as $stockIn)
                        <tr>
                            <td>
                                {{ $stockIns->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $stockIn->transaction_date->format('d/m/Y H:i') }}
                            </td>

                            <td>{{ $stockIn->product->code }}</td>

                            <td>
                                <strong>{{ $stockIn->product->name }}</strong>
                            </td>

                            <td style="color:#16a34a;font-weight:700;">
                                +{{ $stockIn->quantity }}
                                {{ $stockIn->product->unit }}
                            </td>

                            <td>{{ $stockIn->reference_number ?? '-' }}</td>

                            <td>{{ $stockIn->user->name ?? '-' }}</td>

                            <td>{{ $stockIn->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                Belum ada transaksi barang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $stockIns->links() }}
        </div>

    </div>

</x-app-layout>
