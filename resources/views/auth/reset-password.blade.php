<x-guest-layout>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="form-group">
            <label for="email">Alamat Email</label>

            <input
                id="email"
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email', $request->email) }}"
                placeholder="Masukkan alamat email"
                required
                autofocus
                autocomplete="username"
            >

            @error('email')
                <p style="color:#dc2626;font-size:13px;margin-top:6px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password Baru</label>

            <input
                id="password"
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password baru"
                required
                autocomplete="new-password"
            >

            @error('password')
                <p style="color:#dc2626;font-size:13px;margin-top:6px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password Baru</label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Masukkan ulang password baru"
                required
                autocomplete="new-password"
            >

            @error('password_confirmation')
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
            Simpan Password Baru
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
