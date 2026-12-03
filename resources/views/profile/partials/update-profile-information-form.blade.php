<section>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="form-group">
            <label for="name">Nama Pengguna</label>

            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
            >

            @error('name')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
            >

            @error('email')
                <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                    {{ $message }}
                </p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div style="margin-top:12px;padding:13px;background:#eff6ff;border-radius:7px;">
                    <p style="font-size:13px;color:#1e40af;margin-bottom:8px;">
                        Alamat email Anda belum diverifikasi.
                    </p>

                    <button
                        form="send-verification"
                        type="submit"
                        style="background:none;border:none;color:#2563eb;text-decoration:underline;cursor:pointer;font-size:13px;padding:0;"
                    >
                        Kirim ulang email verifikasi
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p style="color:#15803d;font-size:13px;margin-top:8px;">
                            Link verifikasi baru telah dikirim.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div style="display:flex;align-items:center;gap:15px;flex-wrap:wrap;margin-top:25px;">

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <span style="color:#15803d;font-size:13px;font-weight:600;">
                    Perubahan berhasil disimpan.
                </span>
            @endif

        </div>

    </form>

</section>
