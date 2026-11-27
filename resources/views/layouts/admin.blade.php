@extends('layouts.dasar')

@section('body')
    <div class="admin">
        @include('partials.sidebar-admin')

        <main id="isi" class="isi-admin">
            @include('partials.flash')
            @yield('konten')
        </main>
    </div>
@endsection
