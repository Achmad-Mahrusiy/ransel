@extends('layouts.dasar')

@section('body')
    @include('partials.topbar-anggota')

    <main id="isi" class="wadah bagian">
        @include('partials.flash')
        @yield('konten')
    </main>
@endsection
