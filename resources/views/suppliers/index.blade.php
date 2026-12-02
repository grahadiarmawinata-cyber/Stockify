<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Supplier - Stockify</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #263248;
            padding: 35px;
        }

        .container {
            max-width: 1150px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #778196;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-primary {
            background: #3155b5;
            color: white;
        }

        .btn-secondary {
            background: #e8edf6;
            color: #3155b5;
        }

        .btn-edit {
            background: #fff4dc;
            color: #a66b00;
        }

        .btn-delete {
            background: #ffe8e8;
            color: #d13b3b;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success {
            background: #e4f7eb;
            color: #207544;
        }

        .error {
            background: #ffe8e8;
            color: #bd3030;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 750px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        th {
            color: #778196;
            background: #f8f9fc;
        }

        .badge {
            background: #eaf0ff;
            color: #3155b5;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions form {
            display: inline;
        }

        .empty {
            text-align: center;
            color: #8993a5;
            padding: 35px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <div>
                <h1>Data Supplier</h1>
                <p class="subtitle">
                    Kelola informasi pemasok barang pada Stockify.
                </p>
            </div>

            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
                    + Tambah Supplier
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <h3>Daftar Supplier</h3>

            <div class="table-wrapper">
                <table>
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
                                    <span class="badge">
                                        {{ $supplier->products_count }} Produk
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a href="{{ route('suppliers.edit', $supplier) }}"
                                           class="btn btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('suppliers.destroy', $supplier) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada data supplier.
                                    Silakan tambahkan supplier pertama.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $suppliers->links() }}
            </div>
        </div>

    </div>
</body>
</html>
