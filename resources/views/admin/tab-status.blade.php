{{-- Tab status bersama untuk Antrean dan Semua peminjaman. Butuh: $jumlah, $aktif (null = semua) --}}
<nav class="tab-status nav-tab" aria-label="Saring status">
    <a href="{{ route('admin.peminjaman.index') }}" @if ($aktif === null) aria-current="page" @endif>Semua ({{ $jumlah->sum() }})</a>
    @foreach (\App\Models\Peminjaman::STATUS as $kunci => $label)
        <a href="{{ $kunci === 'menunggu' ? route('admin.antrean') : route('admin.peminjaman.index', ['status' => $kunci]) }}"
           @if ($aktif === $kunci) aria-current="page" @endif>{{ $label }} ({{ $jumlah[$kunci] ?? 0 }})</a>
    @endforeach
</nav>
