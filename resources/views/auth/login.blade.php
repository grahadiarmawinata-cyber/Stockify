<x-guest-layout>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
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
                placeholder="Masukkan password"
                required
                autocomplete="current-password"
            >

            @error('password')
                <p style="color:#dc2626;font-size:13px;margin-top:6px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin:15px 0 25px;">

            <label for="remember_me" style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:400;color:#64748b;">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    value="1"
                    style="width:16px;height:16px;accent-color:#2563eb;"
                >
                Ingat saya
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    style="font-size:13px;color:#2563eb;text-decoration:none;"
                >
                    Lupa password?
                </a>
            @endif

        </div>

        <button
            type="submit"
            class="btn btn-primary"
            style="width:100%;padding:13px;font-size:14px;"
        >
            Masuk ke Stockify
        </button>

        @if (Route::has('register'))
            <div style="text-align:center;margin-top:22px;font-size:13px;color:#64748b;">
                Belum memiliki akun?

                <a
                    href="{{ route('register') }}"
                    style="color:#2563eb;font-weight:600;"
                >
                    Daftar sekarang
                </a>
            </div>
        @endif

    </form>

</x-guest-layout>
