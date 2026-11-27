@php
    $menu = [
        ['admin.antrean', 'admin.antrean', 'Antrean'],
        ['admin.peminjaman.index', 'admin.peminjaman.*', 'Semua peminjaman'],
        ['admin.alat.index', 'admin.alat.*', 'Data alat'],
        ['admin.kategori.index', 'admin.kategori.*', 'Kategori'],
    ];
@endphp
<aside class="sidebar">
    <div>
        <div class="merek-admin">
            <div>
                <a class="merek" href="{{ route('admin.antrean') }}">Ransel</a>
                <p class="kecil" style="color: var(--pine-muted)">Admin gudang</p>
            </div>
            <button class="tombol-menu" type="button" aria-expanded="false" aria-controls="menu-admin" aria-label="Buka menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
        </div>

        <nav id="menu-admin" aria-label="Navigasi admin">
            <ul>
                @foreach ($menu as [$rute, $pola, $label])
                    <li>
                        <a href="{{ route($rute) }}" @if (request()->routeIs($pola)) aria-current="page" @endif>
                            {{ $label }}
                            @if ($rute === 'admin.antrean' && $jumlahMenunggu > 0)
                                <span class="jumlah" aria-label="{{ $jumlahMenunggu }} menunggu">{{ $jumlahMenunggu }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>

    <div class="akun">
        <span class="avatar" aria-hidden="true">{{ auth()->user()->inisial() }}</span>
        <div>
            <p class="tebal kecil">{{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('keluar') }}">
                @csrf
                <button class="tombol-teks kecil" type="submit">Keluar</button>
            </form>
        </div>
    </div>
</aside>
