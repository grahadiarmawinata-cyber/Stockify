<section>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="form-group">
            <label for="update_password_current_password">
                Password Saat Ini
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="form-control"
                autocomplete="current-password"
                placeholder="Masukkan password saat ini"
            >

            @error('current_password', 'updatePassword')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label for="update_password_password">
                Password Baru
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                class="form-control"
                autocomplete="new-password"
                placeholder="Masukkan password baru"
            >

            @error('password', 'updatePassword')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label for="update_password_password_confirmation">
                Konfirmasi Password Baru
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="form-control"
                autocomplete="new-password"
                placeholder="Ulangi password baru"
            >

            @error('password_confirmation', 'updatePassword')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div style="display:flex;align-items:center;gap:15px;flex-wrap:wrap;margin-top:25px;">

            <button type="submit" class="btn btn-primary">
                Simpan Password
            </button>

            @if (session('status') === 'password-updated')
                <span style="color:#15803d;font-size:13px;font-weight:600;">
                    Password berhasil diperbarui.
                </span>
            @endif

        </div>

    </form>

</section>
