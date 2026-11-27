@extends('layouts.anggota')

@section('title', 'Katalog alat')

@section('konten')
    <div class="kepala-halaman">
        <div>
            <h1 class="judul">Katalog alat</h1>
            <p class="subjudul">Pilih alat, isi tanggal berangkat dan pulang, lalu tunggu admin gudang menyetujui. Alat diambil dan dikembalikan di sekretariat.</p>
        </div>
        <form class="pencarian" method="GET" action="{{ route('katalog') }}" role="search">
            @if ($pilihan)
                <input type="hidden" name="kategori" value="{{ $pilihan->id }}">
            @endif
            <x-isian label="Cari alat" name="cari" type="search" :value="$cari" placeholder="Nama atau kode, misalnya TND" style="flex:1" />
            <button class="tombol tombol-kedua" type="submit">Cari</button>
        </form>
    </div>

    @if ($menunggu)
        <p class="notifikasi notifikasi-tunggu">
            Pengajuanmu untuk {{ $menunggu->alat->nama }} masih menunggu persetujuan admin.
            <a href="{{ route('peminjaman.index', ['status' => 'menunggu']) }}">Lihat status</a>
        </p>
    @endif

    <div class="katalog">
        <aside class="filter" aria-label="Saring katalog">
            <div class="tumpuk-rapat">
                <h2 class="kecil tebal">Kategori</h2>
                <ul class="daftar-kategori">
                    <li>
                        <a href="{{ route('katalog', array_filter(['cari' => $cari])) }}" @if (! $pilihan) aria-current="true" @endif>
                            Semua alat <span class="kecil redup">{{ $totalAlat }}</span>
                        </a>
                    </li>
                    @foreach ($kategori as $item)
                        <li>
                            <a href="{{ route('katalog', array_filter(['kategori' => $item->id, 'cari' => $cari])) }}" @if ($pilihan?->is($item)) aria-current="true" @endif>
                                {{ $item->nama }} <span class="kecil redup">{{ $item->alat_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <form method="GET" action="{{ route('katalog') }}" class="tumpuk-rapat">
                @if ($pilihan)<input type="hidden" name="kategori" value="{{ $pilihan->id }}">@endif
                @if ($cari !== '')<input type="hidden" name="cari" value="{{ $cari }}">@endif
                <h2 class="kecil tebal">Ketersediaan</h2>
                <label class="centang" for="tersedia">
                    <input id="tersedia" type="checkbox" name="tersedia" value="1" @checked(request()->boolean('tersedia')) onchange="this.form.submit()">
                    Hanya yang masih ada stok
                </label>
                <noscript><button class="tombol tombol-kedua" type="submit">Terapkan</button></noscript>
            </form>

            @if ($pilihan || $cari !== '' || request()->boolean('tersedia'))
                <a class="tautan" href="{{ route('katalog') }}">Hapus semua filter</a>
            @endif
        </aside>

        <div class="bagian">
            @if ($alat->isEmpty())
                <div class="kosong">
                    <h2 class="judul-kecil">Tidak ada alat yang cocok</h2>
                    <p>Coba kata kunci lain atau tampilkan semua kategori.</p>
                    <a class="tombol tombol-kedua" href="{{ route('katalog') }}">Tampilkan semua alat</a>
                </div>
            @else
                <div class="grid-alat">
                    @foreach ($alat as $item)
                        <x-kartu-alat :alat="$item" :href="route('katalog.show', $item)" />
                    @endforeach
                </div>
                @include('partials.halaman', ['hasil' => $alat, 'satuan' => 'alat'])
            @endif
        </div>
    </div>
@endsection
