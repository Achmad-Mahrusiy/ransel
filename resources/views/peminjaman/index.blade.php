@extends('layouts.anggota')

@section('title', 'Peminjaman saya')

@section('konten')
    <div>
        <h1 class="judul">Peminjaman saya</h1>
        <p class="subjudul">Pengajuan yang masih Menunggu bisa diubah atau dibatalkan. Setelah disetujui, ambil alatnya di sekretariat.</p>
    </div>

    <nav class="tab-status nav-tab" aria-label="Saring status">
        <a href="{{ route('peminjaman.index') }}" @if (! $status) aria-current="page" @endif>Semua ({{ $jumlah->sum() }})</a>
        @foreach (\App\Models\Peminjaman::STATUS as $kunci => $label)
            <a href="{{ route('peminjaman.index', ['status' => $kunci]) }}" @if ($status === $kunci) aria-current="page" @endif>{{ $label }} ({{ $jumlah[$kunci] ?? 0 }})</a>
        @endforeach
    </nav>

    @if ($daftar->isEmpty())
        <div class="kosong">
            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" aria-hidden="true" style="color: var(--muted-600)"><path d="M2.5 20.5 12 4l9.5 16.5H2.5Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/><path d="M12 4v16.5M8.5 20.5 12 14l3.5 6.5" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
            <h2 class="judul-kecil">{{ $status ? 'Tidak ada yang berstatus '.strtolower(\App\Models\Peminjaman::STATUS[$status]) : 'Belum ada peminjaman' }}</h2>
            <p>Alat yang kamu ajukan akan muncul di sini lengkap dengan statusnya, dari Menunggu sampai Selesai.</p>
            <a class="tombol tombol-utama" href="{{ route('katalog') }}">Cari alat di katalog</a>
        </div>
    @else
        <ul class="tumpuk" style="gap: 12px; padding: 0; list-style: none">
            @foreach ($daftar as $p)
                <li class="baris-pinjam">
                    <x-foto-alat :alat="$p->alat" lebar="96" tinggi="96" />
                    <div class="rincian">
                        <x-kode :kode="$p->alat->kode" />
                        <h2 class="nama-alat">{{ $p->alat->nama }}</h2>
                        <p class="kecil redup">{{ $p->jumlah }} unit · {{ $p->rentang() }} ({{ $p->durasi() }} hari)</p>
                        <p class="kecil">Keperluan: {{ $p->keperluan }}</p>
                        @if ($p->status === 'disetujui')
                            <p class="kecil" style="color: var(--ok-fg)">Ambil di sekretariat paling lambat {{ $p->tanggal_pinjam->translatedFormat('j M') }}. Tunjukkan halaman ini ke pengurus.</p>
                        @elseif ($p->status === 'selesai')
                            <p class="kecil redup">Dikembalikan {{ $p->dikembalikan_pada?->translatedFormat('j M Y') }}.</p>
                        @elseif ($p->status === 'ditolak')
                            <p class="kecil" style="color: var(--no-fg)">{{ $p->catatan_admin ? 'Catatan admin: '.$p->catatan_admin : 'Ditolak admin tanpa catatan.' }}</p>
                        @endif
                    </div>
                    <div class="kanan">
                        <x-status :peminjaman="$p" />
                        @can('update', $p)
                            <div class="aksi">
                                <a class="tombol tombol-kedua" href="{{ route('peminjaman.edit', $p) }}">Ubah</a>
                                <button class="tombol tombol-tolak" type="button"
                                        data-konfirmasi data-action="{{ route('peminjaman.destroy', $p) }}"
                                        data-judul="Batalkan pengajuan?"
                                        data-pesan="Pengajuan {{ $p->alat->nama }} untuk {{ $p->rentang() }} akan dihapus. Kalau ternyata masih butuh, kamu perlu mengajukan ulang."
                                        data-tombol="Ya, batalkan">Batalkan</button>
                            </div>
                        @endcan
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
