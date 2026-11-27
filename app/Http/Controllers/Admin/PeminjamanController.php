<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function antrean(): View
    {
        $antrean = Peminjaman::with(['user', 'alat' => fn ($q) => $q->denganStok()])
            ->where('status', Peminjaman::MENUNGGU)->oldest()->get();

        $kembali = Peminjaman::with(['user', 'alat'])
            ->where('status', Peminjaman::DISETUJUI)
            ->whereDate('tanggal_kembali', '<=', today())
            ->orderBy('tanggal_kembali')->get();

        return view('admin.antrean', ['antrean' => $antrean, 'kembali' => $kembali, 'jumlah' => $this->jumlahPerStatus()]);
    }

    public function index(Request $request): View
    {
        $status = array_key_exists($request->query('status'), Peminjaman::STATUS) ? $request->query('status') : null;

        $daftar = Peminjaman::with(['user', 'alat'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()->paginate(12)->withQueryString();

        return view('admin.peminjaman', ['daftar' => $daftar, 'status' => $status, 'jumlah' => $this->jumlahPerStatus()]);
    }

    public function setujui(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->status !== Peminjaman::MENUNGGU) {
            return back()->with('galat', 'Pengajuan ini sudah diproses.');
        }

        // stok dicek ulang di server: tombol yang dinonaktifkan di tampilan bukan pengaman
        $hasil = DB::transaction(function () use ($peminjaman) {
            $alat = $peminjaman->alat()->lockForUpdate()->first();
            if ($peminjaman->jumlah > $alat->tersedia()) {
                return "Stok {$alat->nama} tinggal {$alat->tersedia()} unit, tidak cukup untuk {$peminjaman->jumlah} unit.";
            }
            $peminjaman->status = Peminjaman::DISETUJUI;
            $peminjaman->save();

            return null;
        });

        return $hasil
            ? back()->with('galat', $hasil)
            : back()->with('pesan', "Pengajuan {$peminjaman->user->name} disetujui.");
    }

    public function tolak(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $data = $request->validate(['catatan_admin' => ['nullable', 'string', 'max:200']]);
        if ($peminjaman->status !== Peminjaman::MENUNGGU) {
            return back()->with('galat', 'Pengajuan ini sudah diproses.');
        }
        $peminjaman->status = Peminjaman::DITOLAK;
        $peminjaman->catatan_admin = $data['catatan_admin'] ?? null;
        $peminjaman->save();

        return back()->with('pesan', "Pengajuan {$peminjaman->user->name} ditolak.");
    }

    public function kembali(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->status !== Peminjaman::DISETUJUI) {
            return back()->with('galat', 'Hanya alat yang sedang dipinjam yang bisa ditandai kembali.');
        }
        $peminjaman->status = Peminjaman::SELESAI;
        $peminjaman->dikembalikan_pada = now();
        $peminjaman->save();

        return back()->with('pesan', "{$peminjaman->alat->nama} sudah kembali ke gudang.");
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        if (! in_array($peminjaman->status, [Peminjaman::SELESAI, Peminjaman::DITOLAK], true)) {
            return back()->with('galat', 'Peminjaman yang masih berjalan tidak bisa dihapus.');
        }
        $peminjaman->delete();

        return back()->with('pesan', 'Riwayat peminjaman dihapus.');
    }

    private function jumlahPerStatus()
    {
        return Peminjaman::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
    }
}
