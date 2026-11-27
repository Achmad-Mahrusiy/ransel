{{-- Satu dialog untuk semua konfirmasi. Isinya diisi public/js/app.js dari atribut data-* tombol pemicu. --}}
@auth
    <dialog id="dialog-konfirmasi" aria-labelledby="judul-dialog">
        <form method="POST" class="tumpuk">
            @csrf
            <input type="hidden" name="_method" value="DELETE">
            <h2 id="judul-dialog" class="judul-kecil" data-bagian="judul">Yakin?</h2>
            <p class="redup" data-bagian="pesan"></p>
            <div class="isian" data-bagian="catatan" hidden>
                <label for="catatan_admin">Catatan untuk anggota</label>
                <textarea id="catatan_admin" name="catatan_admin" maxlength="200" placeholder="Contoh: stok tinggal 1, ajukan 1 unit saja"></textarea>
            </div>
            <div class="aksi">
                <button class="tombol tombol-kedua" type="button" data-tutup>Kembali</button>
                <button class="tombol tombol-tolak" type="submit" data-bagian="kirim">Ya, lanjutkan</button>
            </div>
        </form>
    </dialog>
@endauth
