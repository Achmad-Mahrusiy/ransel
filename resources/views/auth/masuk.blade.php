@extends('layouts.dasar')

@section('title', 'Masuk')

@section('body')
    <main class="auth" id="isi">
        @include('auth.panel-foto')

        <div class="area-form">
            <form method="POST" action="{{ route('login') }}" class="tumpuk" novalidate>
                @csrf
                <a class="tautan redup" href="{{ route('beranda') }}">Kembali ke beranda</a>
                <h1 class="judul">Masuk</h1>
                <p class="redup">Pakai email yang kamu daftarkan sebagai anggota Mapala.</p>

                <x-isian label="Email" name="email" type="email" placeholder="nama@email.com" autocomplete="email" required autofocus />
                <x-isian label="Kata sandi" name="password" type="password" placeholder="Minimal 8 karakter" autocomplete="current-password" required />

                <label class="centang kecil" for="ingat">
                    <input id="ingat" type="checkbox" name="ingat" value="1"> Ingat saya di perangkat ini
                </label>

                <button class="tombol tombol-utama tombol-penuh" type="submit">Masuk</button>
                <p class="redup">Belum punya akun? <a class="tautan" href="{{ route('daftar') }}">Daftar jadi anggota</a></p>
            </form>
        </div>
    </main>
@endsection
