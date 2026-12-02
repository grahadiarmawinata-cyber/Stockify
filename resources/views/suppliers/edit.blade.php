<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier - Stockify</title>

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
            max-width: 750px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #778196;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1eb;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #3155b5;
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        .error-text {
            color: #d13b3b;
            font-size: 12px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            text-decoration: none;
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

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">

            <h1>Edit Supplier</h1>

            <p class="subtitle">
                Perbarui informasi supplier yang sudah terdaftar.
            </p>

            <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Supplier</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $supplier->name) }}"
                        placeholder="Contoh: PT Sumber Makmur"
                        required
                    >

                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $supplier->email) }}"
                        placeholder="supplier@email.com"
                    >

                    @error('email')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $supplier->phone) }}"
                        placeholder="Contoh: 081234567890"
                    >

                    @error('phone')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address">Alamat Supplier</label>

                    <textarea
                        id="address"
                        name="address"
                        placeholder="Masukkan alamat lengkap supplier"
                    >{{ old('address', $supplier->address) }}</textarea>

                    @error('address')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('suppliers.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</body>
</html>
