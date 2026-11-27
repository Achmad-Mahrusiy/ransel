<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = Kategori::withCount('alat')->orderBy('nama')->get();
        $pilihan = $kategori->firstWhere('id', $request->integer('kategori'));
        $cari = trim((string) $request->query('cari'));

        $alat = Alat::with('kategori')->denganStok()
            ->when($pilihan, fn ($q) => $q->where('kategori_id', $pilihan->id))
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q->where('nama', 'like', "%{$cari}%")->orWhere('kode', 'like', "%{$cari}%")))
            ->when($request->boolean('tersedia'), fn ($q) => $q->whereRaw(
                'alat.stok > (select coalesce(sum(p.jumlah), 0) from peminjaman p where p.alat_id = alat.id and p.status = ?)',
                [Peminjaman::DISETUJUI]
            ))
            ->orderBy('nama')
            ->paginate(9)->withQueryString();

        $menunggu = $request->user()->peminjaman()->with('alat')->where('status', Peminjaman::MENUNGGU)->latest()->first();

        return view('katalog.index', [
            'kategori' => $kategori,
            'pilihan' => $pilihan,
            'alat' => $alat,
            'cari' => $cari,
            'menunggu' => $menunggu,
            'totalAlat' => $kategori->sum('alat_count'),
        ]);
    }

    public function show(Alat $alat): View
    {
        $alat->load('kategori')->loadSum(['peminjaman as dipinjam' => fn ($q) => $q->where('status', Peminjaman::DISETUJUI)], 'jumlah');

        return view('katalog.show', compact('alat'));
    }
}
