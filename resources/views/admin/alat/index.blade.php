@extends('layouts.admin')

@section('title', 'Data alat')

@section('konten')
    <div class="kepala-halaman">
        <div>
            <h1 class="judul">Data alat</h1>
            <p class="subjudul">{{ $alat->total() }} alat di {{ $kategori->count() }} kategori. Kolom stok menunjukkan unit yang belum dipinjam.</p>
        </div>
        <a class="tombol tombol-utama" href="{{ route('admin.alat.create') }}">Tambah alat</a>
    </div>

    <form class="baris-isian" method="GET" action="{{ route('admin.alat.index') }}" role="search" style="grid-template-columns: 1fr 1fr auto; align-items: end">
        <x-isian label="Cari alat" name="cari" type="search" :value="$cari" placeholder="Nama atau kode" />
        <x-isian label="Kategori" name="kategori" type="select">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected($pilihan?->is($k))>{{ $k->nama }}</option>
            @endforeach
        </x-isian>
        <button class="tombol tombol-kedua" type="submit">Terapkan</button>
    </form>

    @if ($alat->isEmpty())
        <div class="kosong">
            <h2 class="judul-kecil">Tidak ada alat</h2>
            <p>{{ $cari !== '' || $pilihan ? 'Tidak ada alat yang cocok dengan saringan ini.' : 'Gudang masih kosong. Tambahkan alat pertama.' }}</p>
            <a class="tombol tombol-utama" href="{{ route('admin.alat.create') }}">Tambah alat</a>
        </div>
    @else
        <div class="tabel">
            <table>
                <thead>
                    <tr><th scope="col">Alat</th><th scope="col">Kategori</th><th scope="col">Stok</th><th scope="col">Kondisi</th><th scope="col">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($alat as $a)
                        @php $sisa = $a->tersedia(); @endphp
                        <tr>
                            <td>
                                <div class="sel-alat">
                                    <x-foto-alat :alat="$a" lebar="52" tinggi="52" />
                                    <div class="tumpuk-rapat" style="gap:4px">
                                        <x-kode :kode="$a->kode" />
                                        <span class="tebal">{{ $a->nama }}</span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Kategori">{{ $a->kategori->nama }}</td>
                            <td data-label="Stok" class="tebal" @if ($sisa === 0) style="color: var(--no-fg)" @endif>{{ $sisa }} dari {{ $a->stok }}</td>
                            <td><span class="status status-{{ $a->kondisi }}">{{ $a->labelKondisi() }}</span></td>
                            <td>
                                <div class="aksi">
                                    <a class="tombol tombol-kedua" href="{{ route('admin.alat.edit', $a) }}">Ubah</a>
                                    <button class="tombol tombol-tolak" type="button"
                                            data-konfirmasi data-action="{{ route('admin.alat.destroy', $a) }}"
                                            data-judul="Hapus alat {{ $a->kode }}?"
                                            data-pesan="{{ $a->nama }} akan hilang dari katalog anggota. Riwayat peminjaman lama untuk alat ini tetap tersimpan."
                                            data-tombol="Ya, hapus alat">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @include('partials.halaman', ['hasil' => $alat, 'satuan' => 'alat'])
    @endif
@endsection
