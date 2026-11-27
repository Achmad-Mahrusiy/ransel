@extends('layouts.dasar')

@section('body')
    <header class="header-publik">
        <a class="merek" href="{{ route('beranda') }}">Ransel</a>
        <nav aria-label="Navigasi utama">
            <a href="{{ route('katalog') }}">Katalog alat</a>
            <a href="{{ route('beranda') }}#aturan">Aturan pinjam</a>
        </nav>
        <div class="aksi-akun">
            @auth
                <a class="link-nav" href="{{ auth()->user()->isAdmin() ? route('admin.antrean') : route('katalog') }}">Buka akun {{ auth()->user()->name }}</a>
            @else
                <a class="link-nav" href="{{ route('login') }}">Masuk</a>
                <a class="tombol tombol-kedua" href="{{ route('daftar') }}">Daftar anggota</a>
            @endauth
        </div>
    </header>

    <main id="isi">
        @yield('konten')
    </main>

    <footer class="footer">
        <a class="merek" href="{{ route('beranda') }}">Ransel</a>
        <p class="kecil redup">Gudang alat Mapala [nama kampus] · Sekretariat [alamat]</p>
        <nav aria-label="Tautan bawah" class="kecil tebal">
            <a href="{{ route('katalog') }}">Katalog alat</a>
            <a href="{{ route('beranda') }}#aturan">Aturan pinjam</a>
            <a href="{{ route('login') }}">Masuk</a>
        </nav>
    </footer>
@endsection
