@extends('layouts.dasar')

@section('title', 'Daftar anggota')

@section('body')
    <main class="auth" id="isi">
        @include('auth.panel-foto')

        <div class="area-form">
            <form method="POST" action="{{ route('daftar') }}" class="tumpuk" novalidate>
                @csrf
                <a class="tautan redup" href="{{ route('beranda') }}">Kembali ke beranda</a>
                <h1 class="judul">Daftar anggota</h1>
                <p class="redup">Satu akun untuk satu anggota. Data ini dipakai admin untuk mencocokkan peminjam.</p>

                <x-isian label="Nama lengkap" name="name" placeholder="Sesuai kartu anggota" autocomplete="name" required autofocus />
                <x-isian label="Email" name="email" type="email" placeholder="nama@email.com" autocomplete="email" required />
                <x-isian label="Kata sandi" name="password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required />
                <x-isian label="Ulangi kata sandi" name="password_confirmation" type="password" placeholder="Ketik ulang kata sandi" autocomplete="new-password" required />

                <p class="catatan">Akun baru otomatis berperan Anggota. Peran Admin hanya diberikan oleh pengurus gudang.</p>

                <button class="tombol tombol-utama tombol-penuh" type="submit">Buat akun anggota</button>
                <p class="redup">Sudah punya akun? <a class="tautan" href="{{ route('login') }}">Masuk</a></p>
            </form>
        </div>
    </main>
@endsection
