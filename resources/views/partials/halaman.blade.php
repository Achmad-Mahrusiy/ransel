{{-- Navigasi halaman sederhana untuk hasil paginate(). Butuh: $hasil, $satuan --}}
@if ($hasil->total() > 0)
    <nav class="halaman" aria-label="Halaman">
        <p class="kecil redup">Menampilkan {{ $hasil->count() }} dari {{ $hasil->total() }} {{ $satuan }}</p>
        @if ($hasil->hasPages())
            <div class="aksi">
                @if ($hasil->onFirstPage())
                    <span class="tombol tombol-kedua" aria-disabled="true">Sebelumnya</span>
                @else
                    <a class="tombol tombol-kedua" href="{{ $hasil->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                @endif
                @if ($hasil->hasMorePages())
                    <a class="tombol tombol-kedua" href="{{ $hasil->nextPageUrl() }}" rel="next">Berikutnya</a>
                @else
                    <span class="tombol tombol-kedua" aria-disabled="true">Berikutnya</span>
                @endif
            </div>
        @endif
    </nav>
@endif
