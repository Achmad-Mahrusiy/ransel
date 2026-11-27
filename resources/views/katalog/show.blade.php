@extends('layouts.anggota')

@section('title', $alat->nama)

@section('konten')
    @php $sisa = $alat->tersedia(); @endphp
    <nav class="remah" aria-label="Lokasi halaman">
        <a href="{{ route('katalog') }}">Katalog alat</a> <span aria-hidden="true">/</span>
        <a href="{{ route('katalog', ['kategori' => $alat->kategori_id]) }}">{{ $alat->kategori->nama }}</a> <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $alat->nama }}</span>
    </nav>

    <div class="detail">
        <x-foto-alat :alat="$alat" lebar="660" tinggi="620" :utama="true" />

        <div class="tumpuk" style="gap: 20px">
            <x-kode :kode="$alat->kode" />
            <h1 class="judul">{{ $alat->nama }}</h1>

            <dl class="fakta">
                <div><dt class="kecil redup">Stok tersedia</dt><dd class="tebal">{{ $sisa }} dari {{ $alat->stok }}</dd></div>
                <div><dt class="kecil redup">Kondisi</dt><dd class="tebal">{{ $alat->labelKondisi() }}</dd></div>
                <div><dt class="kecil redup">Kategori</dt><dd class="tebal">{{ $alat->kategori->nama }}</dd></div>
            </dl>

            @if ($alat->deskripsi)
                <p class="redup">{{ $alat->deskripsi }}</p>
            @endif

            <form class="kartu tumpuk" method="POST" action="{{ route('peminjaman.store') }}" novalidate>
                @csrf
                <input type="hidden" name="alat_id" value="{{ $alat->id }}">
                <h2 class="judul-kecil">Ajukan peminjaman</h2>

                @if ($sisa === 0)
                    <p class="notifikasi notifikasi-tunggu kecil">Semua unit sedang dipinjam. Kamu tetap bisa mengajukan untuk tanggal setelah alatnya kembali.</p>
                @endif
                @error('alat_id') <p class="notifikasi notifikasi-galat kecil">{{ $message }}</p> @enderror

                <x-isian label="Jumlah" name="jumlah" type="number" value="1" min="1" :max="$alat->stok" required />
                <div class="baris-isian">
                    <x-isian label="Tanggal berangkat" name="tanggal_pinjam" type="date" :min="today()->toDateString()" required />
                    <x-isian label="Tanggal kembali" name="tanggal_kembali" type="date" :min="today()->toDateString()" required />
                </div>
                <x-isian label="Keperluan" name="keperluan" placeholder="Contoh: pendakian Argopuro, 6 orang" maxlength="150" required />

                <button class="tombol tombol-utama tombol-penuh" type="submit">Kirim pengajuan</button>
                <p class="bantuan">Maksimal 3 hari. Selama statusnya masih Menunggu, pengajuan bisa kamu ubah atau batalkan.</p>
            </form>
        </div>
    </div>
@endsection
