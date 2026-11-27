@extends('layouts.publik')

@section('title', 'Pinjam alat camping Mapala')

@section('konten')
    <section class="hero" aria-labelledby="judul-hero">
        <img class="hero-foto" src="{{ asset('images/hero.jpg') }}" alt="" width="1600" height="900" fetchpriority="high">
        <h1 id="judul-hero" class="judul-hero">Alat lengkap,<br>tinggal berangkat.</h1>
        <div class="hero-bawah">
            <p>Gudang alat Mapala untuk kegiatan anggota. Pinjam tenda, carrier, sampai kompor tanpa biaya, selama stoknya masih ada di rak.</p>
            <div class="aksi">
                <a class="tombol tombol-utama" href="{{ route('katalog') }}">Lihat katalog alat</a>
                @guest
                    <a class="tombol tombol-hantu" href="{{ route('login') }}">Masuk untuk meminjam</a>
                @endguest
            </div>
        </div>
    </section>

    @if ($kategori->isNotEmpty())
        <section class="seksi" aria-labelledby="judul-rak">
            <div class="kepala-seksi">
                <h2 id="judul-rak" class="judul-seksi">Pilih dari rak</h2>
                <p class="redup">Alat dikelompokkan seperti di rak gudang. Buka satu kategori untuk melihat stok dan kondisi tiap barang.</p>
            </div>

            <div class="ubin-grid">
                @foreach ($kategori->take(5) as $item)
                    <a @class(['ubin', 'ubin-besar' => $loop->first]) href="{{ route('katalog', ['kategori' => $item->id]) }}">
                        <div class="teks-ubin">
                            <div>
                                <h3 @class(['judul-ubin' => $loop->first, 'judul-kecil' => ! $loop->first])>{{ $item->nama }}</h3>
                                <p class="kecil redup">{{ $item->alat_count }} jenis alat</p>
                            </div>
                            @unless ($loop->first)
                                <x-panah />
                            @endunless
                        </div>
                        @if ($fotoKategori->has($item->id))
                            <img class="foto-ubin" src="{{ $fotoKategori[$item->id] }}" alt="" width="300" height="260" loading="lazy">
                        @endif
                        @if ($loop->first)
                            <x-panah />
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="seksi" id="baru" aria-labelledby="judul-baru">
        <div class="kepala-seksi">
            <h2 id="judul-baru" class="judul-seksi">Baru masuk gudang</h2>
            <nav class="saring" aria-label="Saring alat baru">
                <a href="{{ route('beranda') }}#baru" @if (! $pilihan) aria-current="true" @endif>Semua</a>
                @foreach ($kategori as $item)
                    <a href="{{ route('beranda', ['kategori' => $item->id]) }}#baru" @if ($pilihan?->is($item)) aria-current="true" @endif>{{ $item->nama }}</a>
                @endforeach
            </nav>
        </div>

        @if ($baru->isEmpty())
            <div class="kosong">
                <h3 class="judul-kecil">Rak ini masih kosong</h3>
                <p>Admin gudang belum menambahkan alat di kategori ini.</p>
            </div>
        @else
            <div class="grid-alat grid-baru">
                @foreach ($baru as $item)
                    <x-kartu-alat :alat="$item" :href="route('katalog.show', $item)" />
                @endforeach
            </div>
        @endif
    </section>

    <section class="aturan" id="aturan" aria-labelledby="judul-aturan">
        <div>
            <h2 id="judul-aturan" class="judul-seksi">Aturan gudang</h2>
            <p style="margin-top: 20px">Supaya alat tetap awet dan bisa dipakai bergiliran oleh semua anggota.</p>
            <img src="{{ asset('images/hero.jpg') }}" alt="" width="520" height="320" loading="lazy">
        </div>
        <div>
            <ol>
                <li>
                    <span class="nomor">01</span>
                    <div class="tumpuk-rapat">
                        <h3>Maksimal 3 hari per peminjaman</h3>
                        <p>Butuh lebih lama? Tulis alasannya di kolom keperluan, nanti admin yang menimbang.</p>
                    </div>
                </li>
                <li>
                    <span class="nomor">02</span>
                    <div class="tumpuk-rapat">
                        <h3>Ambil dan kembalikan di sekretariat</h3>
                        <p>Tunjukkan status Disetujui di akunmu waktu mengambil alat.</p>
                    </div>
                </li>
                <li>
                    <span class="nomor">03</span>
                    <div class="tumpuk-rapat">
                        <h3>Cocokkan kode label</h3>
                        <p>Setiap barang punya kode seperti TND-02. Pastikan kodenya sama dengan yang tertulis di pengajuanmu.</p>
                    </div>
                </li>
                <li>
                    <span class="nomor">04</span>
                    <div class="tumpuk-rapat">
                        <h3>Laporkan kerusakan saat mengembalikan</h3>
                        <p>Lebih baik bilang dari awal daripada alat rusak terbawa anggota berikutnya.</p>
                    </div>
                </li>
            </ol>
            @guest
                <a class="tombol tombol-utama" href="{{ route('daftar') }}" style="margin-top: 12px">Daftar jadi anggota</a>
            @endguest
        </div>
    </section>
@endsection
