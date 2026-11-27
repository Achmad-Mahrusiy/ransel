@php
    $user = auth()->user();
    $layout = ! $user ? 'layouts.publik' : ($user->isAdmin() ? 'layouts.admin' : 'layouts.anggota');
@endphp
@extends($layout)

@section('title', 'Akses ditolak')

@section('konten')
    <div class="galat-halaman">
        <p class="judul-hero">403</p>
        @if ($user && $user->isAdmin())
            <h1 class="judul-kecil">Halaman ini khusus anggota</h1>
            <p>Kamu masuk sebagai admin ({{ $user->name }}). Pengajuan anggota dikelola dari panel admin.</p>
            <a class="tombol tombol-utama" href="{{ route('admin.antrean') }}">Buka antrean</a>
        @elseif ($user)
            <h1 class="judul-kecil">Halaman ini bukan untukmu</h1>
            <p>Kamu masuk sebagai anggota ({{ $user->name }}). Halaman ini khusus admin gudang, atau berisi pengajuan milik anggota lain. Kalau seharusnya punya akses admin, minta pengurus gudang mengubah peranmu.</p>
            <a class="tombol tombol-utama" href="{{ route('katalog') }}">Kembali ke katalog</a>
        @else
            <h1 class="judul-kecil">Akses ditolak</h1>
            <a class="tombol tombol-utama" href="{{ route('login') }}">Masuk</a>
        @endif
    </div>
@endsection
