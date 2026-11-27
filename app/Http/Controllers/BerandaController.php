<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(Request $request): View
    {
        $kategori = Kategori::withCount('alat')->orderByDesc('alat_count')->get()->where('alat_count', '>', 0)->values();
        $pilihan = $kategori->firstWhere('id', $request->integer('kategori'));

        $baru = Alat::with('kategori')->denganStok()
            ->when($pilihan, fn ($q) => $q->where('kategori_id', $pilihan->id))
            ->latest()->take(4)->get();

        // foto ubin kategori diambil dari alat berfoto pertama di kategori itu
        $fotoKategori = Alat::whereNotNull('foto')->orderBy('id')->get()->groupBy('kategori_id')->map(fn ($g) => $g->first()->fotoUrl());

        return view('beranda', compact('kategori', 'pilihan', 'baru', 'fotoKategori'));
    }
}
