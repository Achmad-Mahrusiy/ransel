@extends('layouts.anggota')

@section('title', 'Ubah pengajuan')

@section('konten')
    <a class="tautan" href="{{ route('peminjaman.index') }}">Kembali ke peminjaman saya</a>
    <h1 class="judul">Ubah pengajuan</h1>

    <div class="dua-kolom">
        <form class="kartu tumpuk" method="POST" action="{{ route('peminjaman.update', $peminjaman) }}" novalidate>
            @csrf
            @method('PUT')
            <h2 class="judul-kecil">Detail pengajuan</h2>
            <x-isian label="Jumlah" name="jumlah" type="number" :value="$peminjaman->jumlah" min="1" :max="$peminjaman->alat->stok" required />
            <div class="baris-isian">
                <x-isian label="Tanggal berangkat" name="tanggal_pinjam" type="date" :value="$peminjaman->tanggal_pinjam->toDateString()" :min="today()->toDateString()" required />
                <x-isian label="Tanggal kembali" name="tanggal_kembali" type="date" :value="$peminjaman->tanggal_kembali->toDateString()" :min="today()->toDateString()" required />
            </div>
            <x-isian label="Keperluan" name="keperluan" :value="$peminjaman->keperluan" maxlength="150" required />
            <div class="aksi">
                <button class="tombol tombol-utama" type="submit">Simpan perubahan</button>
                <a class="tombol tombol-kedua" href="{{ route('peminjaman.index') }}">Batal</a>
            </div>
        </form>

        <aside class="kartu tumpuk" aria-label="Ringkasan alat">
            <x-foto-alat :alat="$peminjaman->alat" lebar="252" tinggi="200" style="aspect-ratio: 252 / 200" />
            <x-kode :kode="$peminjaman->alat->kode" />
            <h2 class="nama-alat">{{ $peminjaman->alat->nama }}</h2>
            <x-status :peminjaman="$peminjaman" />
            <p class="kecil redup">Stok sekarang: sisa {{ $peminjaman->alat->tersedia() }} dari {{ $peminjaman->alat->stok }}</p>
        </aside>
    </div>
@endsection
