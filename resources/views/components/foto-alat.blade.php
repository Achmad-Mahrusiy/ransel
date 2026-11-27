@props(['alat', 'lebar' => 400, 'tinggi' => 360, 'utama' => false])
<div {{ $attributes->merge(['class' => 'foto-alat']) }}>
    @if ($alat->fotoUrl())
        <img src="{{ $alat->fotoUrl() }}" alt="Foto {{ $alat->nama }}" width="{{ $lebar }}" height="{{ $tinggi }}"
             @if ($utama) fetchpriority="high" @else loading="lazy" @endif>
    @else
        <div class="foto-kosong">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 20.5 12 4l9.5 16.5H2.5Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/><path d="M12 4v16.5M8.5 20.5 12 14l3.5 6.5" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
            <span>Belum ada foto</span>
        </div>
    @endif
    {{ $slot }}
</div>
