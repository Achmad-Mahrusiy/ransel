<header class="topbar">
    <div class="kiri">
        <a class="merek" href="{{ route('katalog') }}">Ransel</a>
        <nav class="nav-tab" aria-label="Navigasi anggota">
            <a href="{{ route('katalog') }}" @if (request()->routeIs('katalog*')) aria-current="page" @endif>Katalog alat</a>
            <a href="{{ route('peminjaman.index') }}" @if (request()->routeIs('peminjaman.*')) aria-current="page" @endif>Peminjaman saya</a>
        </nav>
    </div>

    <div class="akun">
        <span class="avatar" aria-hidden="true">{{ auth()->user()->inisial() }}</span>
        <span class="nama-akun">
            <span class="tebal kecil" style="display:block">{{ auth()->user()->name }}</span>
            <span class="kecil redup">Anggota</span>
        </span>
        <form method="POST" action="{{ route('keluar') }}">
            @csrf
            <button class="tombol-teks" type="submit">Keluar</button>
        </form>
    </div>
</header>
