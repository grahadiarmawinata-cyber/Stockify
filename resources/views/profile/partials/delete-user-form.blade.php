<section>

    <div style="margin-bottom:18px;">
        <p style="font-size:14px;color:#64748b;line-height:1.7;">
            Penghapusan akun akan menghapus akun pengguna secara permanen.
            Pastikan Anda benar-benar ingin melakukan tindakan ini.
        </p>
    </div>

    <button
        type="button"
        class="btn btn-danger"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        Hapus Akun
    </button>

    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable
    >
        <form method="post" action="{{ route('profile.destroy') }}" style="padding:25px;">
            @csrf
            @method('delete')

            <h2 style="font-size:18px;font-weight:700;color:#172554;margin-bottom:12px;">
                Konfirmasi Penghapusan Akun
            </h2>

            <p style="font-size:14px;color:#64748b;line-height:1.7;">
                Apakah Anda yakin ingin menghapus akun ini?
                Tindakan ini bersifat permanen dan tidak dapat dibatalkan.
                Masukkan password untuk melanjutkan.
            </p>

            <div class="form-group" style="margin-top:20px;">
                <label for="delete_password">Password Saat Ini</label>

                <input
                    id="delete_password"
                    name="password"
                    type="password"
                    class="form-control"
                    placeholder="Masukkan password untuk konfirmasi"
                    autocomplete="current-password"
                >

                @error('password', 'userDeletion')
                    <p style="color:#dc2626;font-size:13px;margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:25px;">

                <button
                    type="button"
                    class="btn btn-secondary"
                    x-on:click="$dispatch('close')"
                >
                    Batal
                </button>

                <button type="submit" class="btn btn-danger">
                    Ya, Hapus Akun
                </button>

            </div>
        </form>
    </x-modal>

</section>
