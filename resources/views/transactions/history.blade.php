<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Riwayat Transaksi</h1>
            <p>Pantau seluruh aktivitas barang masuk dan barang keluar.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Seluruh Riwayat Transaksi</h2>
            <p>Catatan aktivitas persediaan barang dalam Stockify.</p>
        </div>
    </div>

    <div class="card">

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Jenis Transaksi</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Jumlah</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $transaction->transaction_date->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @if($transaction->type === 'Barang Masuk')
                                    <span style="background:#dcfce7;color:#166534;padding:6px 10px;border-radius:20px;font-size:12px;font-weight:600;">
                                        Barang Masuk
                                    </span>
                                @else
                                    <span style="background:#fee2e2;color:#991b1b;padding:6px 10px;border-radius:20px;font-size:12px;font-weight:600;">
                                        Barang Keluar
                                    </span>
                                @endif
                            </td>

                            <td>{{ $transaction->product->code }}</td>

                            <td>
                                <strong>{{ $transaction->product->name }}</strong>
                            </td>

                            <td>
                                @if($transaction->type === 'Barang Masuk')
                                    <span style="color:#16a34a;font-weight:700;">
                                        +{{ $transaction->quantity }}
                                    </span>
                                @else
                                    <span style="color:#dc2626;font-weight:700;">
                                        -{{ $transaction->quantity }}
                                    </span>
                                @endif

                                {{ $transaction->product->unit }}
                            </td>

                            <td>{{ $transaction->user->name ?? '-' }}</td>

                            <td>
                                {{ $transaction->type === 'Barang Masuk'
                                    ? ($transaction->reference_number ?? $transaction->notes ?? '-')
                                    : ($transaction->recipient ?? $transaction->notes ?? '-') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</x-app-layout>
