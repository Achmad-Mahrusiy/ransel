# Ransel

Ransel adalah web peminjaman alat camping untuk gudang alat Mapala. Anggota melihat katalog, mengajukan peminjaman dengan tanggal berangkat dan kembali, lalu memantau statusnya. Admin gudang menyetujui atau menolak pengajuan, menandai alat yang sudah kembali, dan mengelola data alat serta kategorinya.

Dibuat dengan Laravel 13, MySQL, dan CSS biasa tanpa starter kit. Desain dan prototype ada di Figma (halaman "Prototype" dan "Komponen & aset").

## Fitur menurut kriteria

**CRUD dengan database**
- Tabel `kategori`, `alat`, `peminjaman`, dan `users` saling terhubung lewat foreign key. Kategori memiliki banyak alat, sedangkan alat dan anggota memiliki banyak peminjaman.
- Admin bisa menambah, melihat, mengubah, dan menghapus kategori serta alat, termasuk unggah foto.
- Anggota bisa membuat, melihat, mengubah, dan membatalkan peminjamannya sendiri selama masih berstatus Menunggu.
- Semua angka di tampilan, seperti stok tersisa, jumlah per status, dan lencana antrean, dihitung dari database.

**Blade layouting**
- `layouts/dasar` adalah kerangka HTML. Tiga layout lain memakai `@extends` darinya: `layouts/publik`, `layouts/anggota`, dan `layouts/admin`.
- Halaman mengisi konten dengan `@section`, lalu layout menampilkannya dengan `@yield`.
- Bagian bersama dipanggil dengan `@include`, misalnya topbar, sidebar, notifikasi, dialog konfirmasi, dan navigasi halaman.
- Komponen Blade dipakai untuk kode alat, status, foto, kartu alat, dan isian form.

**Middleware**
- Middleware `auth` mengunci katalog, peminjaman, dan seluruh halaman admin. Tamu diarahkan ke `/masuk`.
- Middleware `guest` mengarahkan user yang sudah login keluar dari halaman masuk dan daftar.

**Role dan hak akses**
- Ada dua peran, `admin` dan `anggota`, yang disimpan di kolom `users.role`.
- Middleware `peran` (`app/Http/Middleware/CekPeran.php`) membatasi rute. Contohnya, `/admin/*` hanya untuk admin dan `/katalog` hanya untuk anggota. Peran yang salah mendapat halaman 403.
- `PeminjamanPolicy` memastikan anggota hanya bisa mengubah atau membatalkan pengajuan miliknya sendiri, dan hanya selama statusnya Menunggu.
- Pendaftaran selalu membuat akun Anggota. Akun Admin hanya dibuat lewat seeder atau oleh pengurus.

## Aturan yang dicek di server

- Lama peminjaman maksimal 3 hari, dan tanggal berangkat tidak boleh di masa lalu.
- Admin tidak bisa menyetujui pengajuan yang melebihi stok tersisa.
- Kategori yang masih berisi alat tidak bisa dihapus.
- Alat yang masih dipinjam tidak bisa dihapus. Alat yang dihapus memakai soft delete, jadi riwayat peminjamannya tetap tampil.
- Foto alat harus JPG atau PNG, maksimal 2 MB, dan disimpan di `public/uploads/alat`.

## Menjalankan project

Nyalakan MySQL (di Laragon: Start All), lalu:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database `ransel` di MySQL, lalu:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Akun uji dari seeder, semuanya dengan kata sandi `password`:

| Peran | Email |
| --- | --- |
| Admin | `admin@ransel.test` |
| Anggota | `raka@ransel.test` (juga salsa, bagas, tiara, dimas, nadia) |

Untuk mengembalikan data contoh ke kondisi awal, jalankan `php artisan migrate:fresh --seed`.

## Tes

```bash
php artisan test
```

Tes memakai SQLite di memori, jadi tidak menyentuh database MySQL. Cakupannya:

- Pengalihan tamu dan halaman 403 untuk peran yang salah.
- Kepemilikan pengajuan dan aturan tanggal.
- Pengecekan stok saat persetujuan.
- CRUD kategori dan alat, termasuk unggah foto.
- Riwayat setelah alat dihapus.
- Semua halaman tampil dengan data contoh.

## Catatan

- Foto alat dan foto pemandangan adalah gambar contoh buatan Figma AI. Ganti dengan foto asli lewat halaman Ubah alat.
- Aturan gudang di Beranda serta `[nama kampus]` dan `[alamat]` di footer masih draf.
