@props(['peminjaman'])
<span {{ $attributes->merge(['class' => 'status status-'.$peminjaman->status]) }}>{{ $peminjaman->labelStatus() }}</span>
