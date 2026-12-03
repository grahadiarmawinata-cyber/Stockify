<x-guest-layout>

    <div style="font-size:14px;color:#64748b;line-height:1.7;margin-bottom:25px;">
        Masukkan alamat email yang terdaftar pada Stockify.
        Kami akan mengirimkan tautan untuk mengatur ulang password Anda.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label for="email">Alamat Email</label>

            <input
                id="email"
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="Masukkan alamat email"
                required
                autofocus
                autocomplete="email"
            >

            @error('email')
                <p style="color:#dc2626;font-size:13px;margin-top:6px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <button
            type="submit"
            class="btn btn-primary"
            style="width:100%;padding:13px;"
        >
            Kirim Tautan Reset Password
        </button>

        <div style="text-align:center;margin-top:22px;">
            <a
                href="{{ route('login') }}"
                style="font-size:13px;color:#2563eb;font-weight:600;"
            >
                ← Kembali ke Login
            </a>
        </div>

    </form>

</x-guest-layout>
