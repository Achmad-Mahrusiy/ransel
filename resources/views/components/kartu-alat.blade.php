@props(['alat', 'href'])
@php $sisa = $alat->tersedia(); @endphp
<a {{ $attributes->merge(['class' => 'kartu-alat', 'href' => $href]) }}>
    <x-foto-alat :alat="$alat" lebar="336" tinggi="300">
        @if ($sisa > 0)
            <span class="lencana">Sisa {{ $sisa }} dari {{ $alat->stok }}</span>
        @else
            <span class="lencana lencana-habis">Semua sedang dipinjam</span>
        @endif
    </x-foto-alat>
    <div class="info">
        <div>
            <x-kode :kode="$alat->kode" />
            <span class="nama-alat">{{ $alat->nama }}</span>
            <span class="kecil redup info-kategori">{{ $alat->kategori->nama }} · kondisi {{ strtolower($alat->labelKondisi()) }}</span>
        </div>
        <x-panah />
    </div>
</a>
