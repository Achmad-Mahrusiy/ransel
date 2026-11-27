@extends('layouts.admin')

@section('title', 'Semua peminjaman')

@section('konten')
    <div>
        <h1 class="judul">Semua peminjaman</h1>
        <p class="subjudul">Riwayat lengkap pengajuan anggota. Tandai alat yang sudah kembali agar stoknya bertambah lagi.</p>
    </div>

    @include('admin.tab-status', ['aktif' => $status])

    @if ($daftar->isEmpty())
        <div class="kosong">
            <h2 class="judul-kecil">Belum ada data</h2>
            <p>Belum ada peminjaman dengan status ini.</p>
        </div>
    @else
        <div class="tabel">
            <table>
                <thead>
                    <tr><th scope="col">Peminjam</th><th scope="col">Alat</th><th scope="col">Tanggal</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($daftar as $p)
                        <tr>
                            <td class="tebal">{{ $p->user->name }}</td>
                            <td>
                                <div class="sel-alat">
                                    <x-foto-alat :alat="$p->alat" lebar="44" tinggi="44" style="width:44px;height:44px" />
                                    <div class="tumpuk-rapat" style="gap:4px">
                                        <x-kode :kode="$p->alat->kode" />
                                        <span>{{ $p->alat->nama }} · {{ $p->jumlah }} unit</span>
                                        @if ($p->alat->trashed()) <span class="kecil redup">Alat sudah dihapus dari katalog</span> @endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="Tanggal">{{ $p->rentang() }}</td>
                            <td><x-status :peminjaman="$p" /></td>
                            <td>
                                @if ($p->status === 'menunggu')
                                    <a class="tombol tombol-kedua" href="{{ route('admin.antrean') }}">Buka antrean</a>
                                @elseif ($p->status === 'disetujui')
                                    <form method="POST" action="{{ route('admin.peminjaman.kembali', $p) }}">
                                        @csrf @method('PATCH')
                                        <button class="tombol tombol-kedua" type="submit">Tandai sudah kembali</button>
                                    </form>
                                @else
                                    <button class="tombol tombol-tolak" type="button"
                                            data-konfirmasi data-action="{{ route('admin.peminjaman.destroy', $p) }}"
                                            data-judul="Hapus riwayat ini?"
                                            data-pesan="Riwayat {{ $p->alat->nama }} milik {{ $p->user->name }} ({{ $p->rentang() }}) akan dihapus permanen."
                                            data-tombol="Ya, hapus riwayat">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @include('partials.halaman', ['hasil' => $daftar, 'satuan' => 'peminjaman'])
    @endif
@endsection
