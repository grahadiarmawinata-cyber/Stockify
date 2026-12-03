<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Transaksi Barang Keluar</h1>
            <p>Kelola dan pantau pengurangan stok barang inventaris.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Riwayat Barang Keluar</h2>
            <p>Daftar transaksi pengeluaran barang yang telah dicatat.</p>
        </div>

        <a href="{{ route('stock-outs.create') }}" class="btn btn-primary">
            + Barang Keluar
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
                        <th>Jumlah Keluar</th>
                        <th>Penerima</th>
                        <th>Petugas</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($stockOuts as $stockOut)
                        <tr>
                            <td>
                                {{ $stockOuts->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $stockOut->transaction_date->format('d/m/Y H:i') }}
                            </td>

                            <td>{{ $stockOut->product->code }}</td>

                            <td>
                                <strong>{{ $stockOut->product->name }}</strong>
                            </td>

                            <td style="color:#dc2626;font-weight:700;">
                                -{{ $stockOut->quantity }}
                                {{ $stockOut->product->unit }}
                            </td>

                            <td>{{ $stockOut->recipient ?? '-' }}</td>

                            <td>{{ $stockOut->user->name ?? '-' }}</td>

                            <td>{{ $stockOut->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                Belum ada transaksi barang keluar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $stockOuts->links() }}
        </div>

    </div>

</x-app-layout>
