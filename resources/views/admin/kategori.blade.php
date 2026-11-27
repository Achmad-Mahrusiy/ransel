@extends('layouts.admin')

@section('title', 'Kategori')

@section('konten')
    <div>
        <h1 class="judul">Kategori</h1>
        <p class="subjudul">Kategori menentukan rak dan filter di katalog anggota.</p>
    </div>

    <div class="dua-kolom lebar-kanan">
        <div class="tabel">
            <table>
                <thead>
                    <tr><th scope="col">Nama kategori</th><th scope="col">Jumlah alat</th><th scope="col">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $k)
                        <tr>
                            <td>
                                <span class="tebal" style="display:block">{{ $k->nama }}</span>
                                @if ($k->keterangan) <span class="kecil redup">{{ $k->keterangan }}</span> @endif
                            </td>
                            <td data-label="Jumlah alat" class="tebal">{{ $k->alat_count }}</td>
                            <td>
                                <div class="aksi">
                                    <a class="tombol tombol-kedua" href="{{ route('admin.kategori.edit', $k) }}">Ubah</a>
                                    @if ($k->alat_total > 0)
                                        <button class="tombol" type="button" disabled title="Masih berisi alat">Hapus</button>
                                    @else
                                        <button class="tombol tombol-tolak" type="button"
                                                data-konfirmasi data-action="{{ route('admin.kategori.destroy', $k) }}"
                                                data-judul="Hapus kategori {{ $k->nama }}?"
                                                data-pesan="Kategori ini belum berisi alat, jadi aman dihapus. Rak ini tidak akan muncul lagi di katalog."
                                                data-tombol="Ya, hapus kategori">Hapus</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="redup">Belum ada kategori. Tambahkan lewat form di samping.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form class="kartu tumpuk" method="POST" action="{{ $ubah ? route('admin.kategori.update', $ubah) : route('admin.kategori.store') }}" novalidate>
            @csrf
            @if ($ubah) @method('PUT') @endif
            <h2 class="judul-kecil">{{ $ubah ? 'Ubah kategori' : 'Tambah kategori' }}</h2>
            <x-isian label="Nama kategori" name="nama" :value="$ubah?->nama" placeholder="Contoh: Air & filter" maxlength="60" required />
            <x-isian label="Keterangan" name="keterangan" :value="$ubah?->keterangan" placeholder="Isi singkat rak ini" maxlength="120" />
            <button class="tombol tombol-utama tombol-penuh" type="submit">Simpan kategori</button>
            @if ($ubah)
                <a class="tombol tombol-kedua tombol-penuh" href="{{ route('admin.kategori.index') }}">Batal mengubah</a>
            @endif
            <p class="bantuan">Kategori yang masih berisi alat tidak bisa dihapus. Pindahkan dulu alatnya ke kategori lain.</p>
        </form>
    </div>
@endsection
