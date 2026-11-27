@extends('layouts.admin')

@php $baru = ! $alat->exists; @endphp

@section('title', $baru ? 'Tambah alat' : 'Ubah alat')

@section('konten')
    <a class="tautan" href="{{ route('admin.alat.index') }}">Kembali ke data alat</a>
    <h1 class="judul">{{ $baru ? 'Tambah alat' : 'Ubah alat' }}</h1>

    <form method="POST" action="{{ $baru ? route('admin.alat.store') : route('admin.alat.update', $alat) }}" enctype="multipart/form-data" novalidate class="dua-kolom lebar-kanan">
        @csrf
        @unless ($baru) @method('PUT') @endunless

        <div class="kartu tumpuk">
            <x-isian label="Nama alat" name="nama" :value="$alat->nama" placeholder="Contoh: Tenda dome 4 orang" maxlength="80" required />
            <div class="baris-isian">
                <x-isian label="Kode alat" name="kode" :value="$alat->kode" placeholder="Contoh: TND-06" maxlength="20" bantuan="Tiga huruf kapital, tanda hubung, lalu angka." required />
                <x-isian label="Kategori" name="kategori_id" type="select" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" @selected(old('kategori_id', $alat->kategori_id) == $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </x-isian>
            </div>
            <div class="baris-isian">
                <x-isian label="Stok total" name="stok" type="number" :value="$alat->stok" placeholder="Jumlah unit di gudang" min="1" max="999" required />
                <x-isian label="Kondisi" name="kondisi" type="select" required>
                    @foreach (\App\Models\Alat::KONDISI as $kunci => $label)
                        <option value="{{ $kunci }}" @selected(old('kondisi', $alat->kondisi) === $kunci)>{{ $label }}</option>
                    @endforeach
                </x-isian>
            </div>
            <x-isian label="Deskripsi" name="deskripsi" type="textarea" :value="$alat->deskripsi" placeholder="Isi, ukuran, atau catatan perawatan" maxlength="500" />
            <div class="aksi">
                <button class="tombol tombol-utama" type="submit">Simpan alat</button>
                <a class="tombol tombol-kedua" href="{{ route('admin.alat.index') }}">Batal</a>
            </div>
        </div>

        <div class="kartu tumpuk">
            <h2 class="nama-alat">Foto alat</h2>
            <x-foto-alat :alat="$alat" lebar="292" tinggi="240" class="foto-pratinjau" />
            <x-isian label="{{ $alat->foto ? 'Ganti foto' : 'Pilih foto' }}" name="foto" type="file" accept="image/jpeg,image/png" bantuan="JPG atau PNG, maksimal 2 MB. Foto dengan latar polos paling mudah dikenali." />
        </div>
    </form>
@endsection
