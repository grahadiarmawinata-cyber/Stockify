<x-app-layout>

    <x-slot name="header">
        <div>
            <h1>Profil Pengguna</h1>
            <p>Kelola informasi akun dan keamanan pengguna Stockify.</p>
        </div>
    </x-slot>

    <div class="page-heading">
        <div>
            <h2>Pengaturan Akun</h2>
            <p>Perbarui informasi pribadi dan pengaturan keamanan akun.</p>
        </div>
    </div>

    {{-- Informasi Profil --}}
    <div class="card" style="max-width:900px;">
        <div style="margin-bottom:20px;">
            <h3 style="font-size:18px;font-weight:700;color:#172554;">
                Informasi Profil
            </h3>
            <p style="font-size:13px;color:#64748b;margin-top:6px;">
                Perbarui nama dan alamat email akun Anda.
            </p>
        </div>

        @include('profile.partials.update-profile-information-form')
    </div>

    {{-- Keamanan Password --}}
    <div class="card" style="max-width:900px;">
        <div style="margin-bottom:20px;">
            <h3 style="font-size:18px;font-weight:700;color:#172554;">
                Keamanan Akun
            </h3>
            <p style="font-size:13px;color:#64748b;margin-top:6px;">
                Ubah password untuk menjaga keamanan akun.
            </p>
        </div>

        @include('profile.partials.update-password-form')
    </div>

    {{-- Penghapusan Akun --}}
    <div class="card" style="max-width:900px;border:1px solid #fecaca;">
        <div style="margin-bottom:20px;">
            <h3 style="font-size:18px;font-weight:700;color:#b91c1c;">
                Hapus Akun
            </h3>
            <p style="font-size:13px;color:#64748b;margin-top:6px;">
                Penghapusan akun merupakan tindakan permanen.
            </p>
        </div>

        @include('profile.partials.delete-user-form')
    </div>

</x-app-layout>
