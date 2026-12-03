<x-guest-layout>

    <div style="text-align:center;margin-bottom:25px;">
        <div style="font-size:42px;margin-bottom:15px;">✉️</div>

        <h2 style="font-size:22px;font-weight:700;color:#172554;margin-bottom:12px;">
            Verifikasi Email
        </h2>

        <p style="font-size:14px;color:#64748b;line-height:1.8;">
            Terima kasih telah mendaftar di Stockify.
            Silakan verifikasi alamat email Anda melalui tautan
            yang telah dikirimkan ke email terdaftar.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div style="background:#dcfce7;color:#166534;padding:13px;border-radius:7px;font-size:13px;margin-bottom:20px;">
            Tautan verifikasi baru berhasil dikirim ke alamat email Anda.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf

        <button
            type="submit"
            class="btn btn-primary"
            style="width:100%;padding:13px;margin-bottom:15px;"
        >
            Kirim Ulang Email Verifikasi
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button
            type="submit"
            style="width:100%;padding:12px;background:white;border:1px solid #cbd5e1;border-radius:7px;color:#475569;cursor:pointer;font-size:14px;"
        >
            Keluar dari Akun
        </button>
    </form>

</x-guest-layout>
