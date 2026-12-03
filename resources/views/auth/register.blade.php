<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Nama Lengkap</label>

            <input
                id="name"
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                required
                autofocus
                autocomplete="name"
            >

            @error('name')
                <p style="color:#dc2626;font-size:13px;margin-top:6px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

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
                autocomplete="username"
            >

            @error('email')
                <p style="color:#dc2626;font-size:13px;margin-top:6px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <input
                id="password"
                type="password"
                name="password"
                class="form-control"
                placeholder="Buat password"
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
            <label for="password_confirmation">Konfirmasi Password</label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Masukkan ulang password"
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
            style="width:100%;padding:13px;font-size:14px;"
        >
            Daftar Akun
        </button>

        <div style="text-align:center;margin-top:22px;font-size:13px;color:#64748b;">
            Sudah memiliki akun?

            <a
                href="{{ route('login') }}"
                style="color:#2563eb;font-weight:600;"
            >
                Masuk sekarang
            </a>
        </div>

    </form>

</x-guest-layout>
