<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlatController extends Controller
{
    // disimpan langsung di public/ (bukan storage:link) supaya tetap jalan walau folder project dipindah
    private const FOLDER_UNGGAHAN = 'uploads/alat';

    public function index(Request $request): View
    {
        $kategori = Kategori::orderBy('nama')->get();
        $cari = trim((string) $request->query('cari'));
        $pilihan = $kategori->firstWhere('id', $request->integer('kategori'));

        $alat = Alat::with('kategori')->denganStok()
            ->when($pilihan, fn ($q) => $q->where('kategori_id', $pilihan->id))
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q->where('nama', 'like', "%{$cari}%")->orWhere('kode', 'like', "%{$cari}%")))
            ->orderBy('kode')->paginate(10)->withQueryString();

        return view('admin.alat.index', compact('alat', 'kategori', 'cari', 'pilihan'));
    }

    public function create(): View
    {
        return view('admin.alat.form', ['alat' => new Alat(['kondisi' => 'baik']), 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['foto'] = $this->simpanFoto($request);
        $alat = Alat::create($data);

        return redirect()->route('admin.alat.index')->with('pesan', "{$alat->nama} ditambahkan ke gudang.");
    }

    public function edit(Alat $alat): View
    {
        return view('admin.alat.form', ['alat' => $alat, 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function update(Request $request, Alat $alat): RedirectResponse
    {
        $data = $this->validasi($request, $alat);
        // input file kosong terkirim sebagai null; jangan sampai menghapus foto lama
        unset($data['foto']);
        if ($foto = $this->simpanFoto($request)) {
            $this->hapusFoto($alat);
            $data['foto'] = $foto;
        }
        $alat->update($data);

        return redirect()->route('admin.alat.index')->with('pesan', "{$alat->nama} diperbarui.");
    }

    public function destroy(Alat $alat): RedirectResponse
    {
        $berjalan = $alat->peminjaman()->whereIn('status', [Peminjaman::MENUNGGU, Peminjaman::DISETUJUI])->exists();
        if ($berjalan) {
            return back()->with('galat', "{$alat->nama} masih punya pengajuan atau sedang dipinjam, jadi belum bisa dihapus.");
        }
        $alat->delete();

        return redirect()->route('admin.alat.index')->with('pesan', "{$alat->nama} dihapus dari katalog. Riwayat peminjamannya tetap tersimpan.");
    }

    private function validasi(Request $request, ?Alat $alat = null): array
    {
        $dipinjam = $alat ? $alat->stok - $alat->tersedia() : 0;

        return $request->validate([
            'nama' => ['required', 'string', 'max:80'],
            'kode' => ['required', 'string', 'max:20', 'regex:/^[A-Z]{3}-\d{2,3}$/', Rule::unique('alat', 'kode')->ignore($alat)],
            'kategori_id' => ['required', Rule::exists('kategori', 'id')],
            'stok' => ['required', 'integer', 'min:'.max(1, $dipinjam), 'max:999'],
            'kondisi' => ['required', Rule::in(array_keys(Alat::KONDISI))],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'kode.regex' => 'Format kode: tiga huruf kapital, tanda hubung, lalu angka. Contoh: TND-06.',
            'stok.min' => $dipinjam ? "Stok tidak bisa kurang dari {$dipinjam}, karena sebanyak itu sedang dipinjam." : 'Stok minimal 1.',
        ]);
    }

    private function simpanFoto(Request $request): ?string
    {
        if (! $request->hasFile('foto')) {
            return null;
        }
        $file = $request->file('foto');
        $nama = Str::uuid().'.'.$file->extension();
        $file->move(public_path(self::FOLDER_UNGGAHAN), $nama);

        return self::FOLDER_UNGGAHAN.'/'.$nama;
    }

    private function hapusFoto(Alat $alat): void
    {
        // foto contoh bawaan (images/alat) tidak ikut dihapus
        if ($alat->foto && str_starts_with($alat->foto, self::FOLDER_UNGGAHAN)) {
            File::delete(public_path($alat->foto));
        }
    }
}
