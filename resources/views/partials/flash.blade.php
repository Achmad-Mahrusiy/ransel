@if (session('pesan'))
    <p class="notifikasi notifikasi-ok" role="status">{{ session('pesan') }}</p>
@endif
@if (session('galat'))
    <p class="notifikasi notifikasi-galat" role="alert">{{ session('galat') }}</p>
@endif
