@extends('layouts.admin')

@section('title', 'Antrean peminjaman')

@section('konten')
    @php $kurang = $antrean->filter(fn ($p) => $p->jumlah > $p->alat->tersedia())->count(); @endphp
    <div>
        <h1 class="judul">Antrean peminjaman</h1>
        <p class="subjudul">
            @if ($antrean->isEmpty())
                Tidak ada pengajuan yang menunggu keputusanmu.
            @else
                {{ $antrean->count() }} pengajuan menunggu keputusanmu.
                @if ($kurang) {{ $kurang === 1 ? 'Satu' : $kurang }} di antaranya meminta lebih banyak dari stok yang ada. @endif
            @endif
        </p>
    </div>

    @include('admin.tab-status', ['aktif' => 'menunggu'])

    <div class="dua-kolom">
        <section class="tumpuk" style="gap: 12px" aria-label="Daftar pengajuan">
            @forelse ($antrean as $p)
                @php $sisa = $p->alat->tersedia(); $cukup = $p->jumlah <= $sisa; @endphp
                <article @class(['baris-pinjam', 'peringatan' => ! $cukup])>
                    <x-foto-alat :alat="$p->alat" lebar="72" tinggi="72" style="width:72px;height:72px" />
                    <div class="rincian">
                        <p class="kecil tebal">{{ $p->user->name }} · diajukan {{ $p->created_at->diffForHumans() }}</p>
                        <x-kode :kode="$p->alat->kode" />
                        <h2 class="nama-alat">{{ $p->alat->nama }}</h2>
                        <p class="kecil redup">{{ $p->jumlah }} unit · {{ $p->rentang() }} ({{ $p->durasi() }} hari)</p>
                        <p class="kecil">Keperluan: {{ $p->keperluan }}</p>
                    </div>
                    <div class="stok-kolom">
                        <p class="kecil redup">Stok sekarang</p>
                        <p class="tebal" @unless ($cukup) style="color: var(--no-fg)" @endunless>Sisa {{ $sisa }}@unless ($cukup), diminta {{ $p->jumlah }}@endunless</p>
                    </div>
                    <div class="aksi">
                        <form method="POST" action="{{ route('admin.peminjaman.setujui', $p) }}">
                            @csrf @method('PATCH')
                            <button class="tombol tombol-utama" type="submit" @disabled(! $cukup) @unless ($cukup) title="Stok tidak cukup" @endunless>Setujui</button>
                        </form>
                        <button class="tombol tombol-tolak" type="button"
                                data-konfirmasi data-catatan data-method="PATCH"
                                data-action="{{ route('admin.peminjaman.tolak', $p) }}"
                                data-judul="Tolak pengajuan {{ $p->user->name }}?"
                                data-pesan="{{ $p->alat->nama }}, {{ $p->jumlah }} unit untuk {{ $p->rentang() }}. Catatanmu akan muncul di halaman Peminjaman saya milik {{ $p->user->name }}."
                                data-tombol="Tolak pengajuan">Tolak</button>
                    </div>
                </article>
            @empty
                <div class="kosong">
                    <h2 class="judul-kecil">Antrean kosong</h2>
                    <p>Pengajuan baru dari anggota akan muncul di sini.</p>
                    <a class="tombol tombol-kedua" href="{{ route('admin.peminjaman.index') }}">Lihat semua peminjaman</a>
                </div>
            @endforelse
        </section>

        <aside class="kartu tumpuk panel-kembali" aria-labelledby="judul-kembali">
            <h2 id="judul-kembali" class="nama-alat">Harus kembali hari ini</h2>
            <p class="kecil redup">Cocokkan kode label di barang sebelum menandai alat sudah kembali.</p>
            @if ($kembali->isEmpty())
                <p class="kecil">Tidak ada alat yang jatuh tempo hari ini.</p>
            @else
                <ul>
                    @foreach ($kembali as $p)
                        <li>
                            <x-kode :kode="$p->alat->kode" />
                            <p class="kecil tebal">{{ $p->alat->nama }} · {{ $p->jumlah }} unit</p>
                            <p class="kecil redup">
                                Dipinjam oleh {{ $p->user->name }}
                                @if ($p->tanggal_kembali->lt(today())) · <span style="color: var(--no-fg)">terlambat {{ (int) $p->tanggal_kembali->diffInDays(today()) }} hari</span> @endif
                            </p>
                            <form method="POST" action="{{ route('admin.peminjaman.kembali', $p) }}">
                                @csrf @method('PATCH')
                                <button class="tombol tombol-kedua tombol-penuh" type="submit">Tandai sudah kembali</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </aside>
    </div>
@endsection
