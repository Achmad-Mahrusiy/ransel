<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        return view('admin.kategori', ['kategori' => $this->daftar(), 'ubah' => null]);
    }

    public function edit(Kategori $kategori): View
    {
        return view('admin.kategori', ['kategori' => $this->daftar(), 'ubah' => $kategori]);
    }

    public function store(Request $request): RedirectResponse
    {
        Kategori::create($this->validasi($request));

        return redirect()->route('admin.kategori.index')->with('pesan', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $kategori->update($this->validasi($request, $kategori));

        return redirect()->route('admin.kategori.index')->with('pesan', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        // termasuk alat yang sudah dihapus, karena riwayatnya masih menunjuk ke kategori ini
        if ($kategori->alat()->withTrashed()->exists()) {
            return back()->with('galat', "Kategori {$kategori->nama} masih berisi alat. Pindahkan dulu alatnya ke kategori lain.");
        }
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('pesan', "Kategori {$kategori->nama} dihapus.");
    }

    private function daftar()
    {
        return Kategori::withCount(['alat', 'alat as alat_total' => fn ($q) => $q->withTrashed()])->orderBy('nama')->get();
    }

    private function validasi(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:60', Rule::unique('kategori', 'nama')->ignore($kategori)],
            'keterangan' => ['nullable', 'string', 'max:120'],
        ]);
    }
}
