<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public const MAKS_HARI = 3;

    public function index(Request $request): View
    {
        $milik = $request->user()->peminjaman();
        $jumlah = (clone $milik)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $status = array_key_exists($request->query('status'), Peminjaman::STATUS) ? $request->query('status') : null;

        $daftar = $milik->with('alat')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()->get();

        return view('peminjaman.index', compact('daftar', 'jumlah', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request, true);
        $alat = Alat::findOrFail($data['alat_id']);
        $this->cekJumlah($alat, (int) $data['jumlah']);

        $peminjaman = new Peminjaman($data);
        $peminjaman->user_id = $request->user()->id;
        $peminjaman->save();

        return redirect()->route('peminjaman.index')
            ->with('pesan', "Pengajuan {$alat->nama} terkirim. Admin akan memeriksa stok dulu sebelum menyetujui.");
    }

    public function edit(Peminjaman $peminjaman): View
    {
        Gate::authorize('update', $peminjaman);
        $peminjaman->load(['alat' => fn ($q) => $q->denganStok()]);

        return view('peminjaman.edit', compact('peminjaman'));
    }

    public function update(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        Gate::authorize('update', $peminjaman);
        $data = $this->validasi($request, false);
        $this->cekJumlah($peminjaman->alat, (int) $data['jumlah']);
        $peminjaman->update($data);

        return redirect()->route('peminjaman.index')->with('pesan', 'Perubahan pengajuan disimpan.');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        Gate::authorize('delete', $peminjaman);
        $nama = $peminjaman->alat->nama;
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('pesan', "Pengajuan {$nama} dibatalkan.");
    }

    private function validasi(Request $request, bool $baru): array
    {
        $rules = [
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam', function ($attr, $value, $fail) use ($request) {
                $mulai = strtotime((string) $request->input('tanggal_pinjam'));
                if ($mulai && Carbon::parse($value)->gt(Carbon::createFromTimestamp($mulai)->addDays(self::MAKS_HARI - 1))) {
                    $fail('Peminjaman paling lama '.self::MAKS_HARI.' hari.');
                }
            }],
            'keperluan' => ['required', 'string', 'max:150'],
        ];
        if ($baru) {
            $rules['alat_id'] = ['required', Rule::exists('alat', 'id')->whereNull('deleted_at')];
        }

        return $request->validate($rules, [
            'tanggal_pinjam.after_or_equal' => 'Tanggal berangkat tidak boleh sebelum hari ini.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus sama dengan atau setelah tanggal berangkat.',
        ]);
    }

    private function cekJumlah(Alat $alat, int $jumlah): void
    {
        if ($jumlah > $alat->stok) {
            throw ValidationException::withMessages(['jumlah' => "Gudang hanya punya {$alat->stok} unit alat ini."]);
        }
    }
}
