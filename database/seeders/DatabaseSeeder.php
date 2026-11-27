<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Akun uji (kata sandi semua: password):
     * - admin@ransel.test  (Admin gudang)
     * - raka@ransel.test   (Anggota, plus salsa, bagas, tiara, dimas, nadia @ransel.test)
     */
    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'admin.gudang', 'email' => 'admin@ransel.test']);

        $anggota = [];
        foreach (['raka', 'salsa', 'bagas', 'tiara', 'dimas', 'nadia'] as $nama) {
            $anggota[$nama] = User::factory()->create(['name' => $nama, 'email' => $nama.'@ransel.test']);
        }

        $kategori = [];
        foreach ([
            'Tenda' => 'Tenda dome dan ultralight',
            'Carrier & daypack' => 'Carrier 40 sampai 60 liter',
            'Alat masak' => 'Kompor, nesting, dan perlengkapan dapur',
            'Alat tidur' => 'Sleeping bag dan matras',
            'Penerangan' => 'Headlamp dan lampu tenda',
            'Air & filter' => 'Belum ada alat',
        ] as $nama => $ket) {
            $kategori[$nama] = Kategori::create(['nama' => $nama, 'keterangan' => $ket]);
        }

        $alat = [];
        foreach ([
            ['TDR-01', 'Matras spons', 'Alat tidur', 10, null, 'Matras spons gulung, tebal 8 mm.'],
            ['PNR-01', 'Lampu tenda LED', 'Penerangan', 4, null, 'Lampu gantung dengan tiga tingkat terang. Baterai AA.'],
            ['CRR-02', 'Daypack 30 liter', 'Carrier & daypack', 4, null, 'Untuk tektok atau summit attack.'],
            ['TND-02', 'Tenda dome 4 orang', 'Tenda', 5, 'tenda', 'Tenda dua lapis dengan rangka aluminium. Muat 4 orang dan masih ada teras kecil untuk carrier. Pasak dan tali sudah lengkap di dalam tas.'],
            ['TDR-04', 'Sleeping bag polar', 'Alat tidur', 8, 'tidur', 'Bahan polar, nyaman sampai suhu sekitar 10 derajat.'],
            ['MSK-03', 'Kompor lipat dan nesting', 'Alat masak', 2, 'masak', 'Satu kompor lipat dengan satu set nesting tiga panci.'],
            ['PNR-02', 'Headlamp 300 lumen', 'Penerangan', 10, 'lampu', 'Headlamp dengan mode merah untuk di dalam tenda.'],
            ['CRR-01', 'Carrier 60 liter', 'Carrier & daypack', 6, 'carrier', 'Carrier 60 liter dengan rain cover di kantong bawah.'],
            ['TND-05', 'Tenda ultralight 2 orang', 'Tenda', 2, 'tenda_ul', 'Tenda ringan untuk dua orang, cocok untuk pendakian cepat.'],
        ] as [$kode, $nama, $kat, $stok, $foto, $desk]) {
            $alat[$kode] = Alat::create([
                'kategori_id' => $kategori[$kat]->id,
                'kode' => $kode,
                'nama' => $nama,
                'stok' => $stok,
                'kondisi' => 'baik',
                'deskripsi' => $desk,
                'foto' => $foto ? "images/alat/{$foto}.jpg" : null,
            ]);
        }

        $hari = fn (int $n) => today()->addDays($n);
        $pinjam = function (string $user, string $kode, int $jumlah, int $mulai, string $perlu, string $status, ?string $catatan = null) use ($anggota, $alat, $hari) {
            $p = new Peminjaman([
                'alat_id' => $alat[$kode]->id,
                'jumlah' => $jumlah,
                'tanggal_pinjam' => $hari($mulai),
                'tanggal_kembali' => $hari($mulai + 2),
                'keperluan' => $perlu,
            ]);
            $p->user_id = $anggota[$user]->id;
            $p->status = $status;
            $p->catatan_admin = $catatan;
            if ($status === Peminjaman::SELESAI) {
                $p->dikembalikan_pada = $hari($mulai + 2);
            }
            $p->save();
        };

        $pinjam('raka', 'CRR-01', 2, 8, 'Pendakian Argopuro bersama 5 anggota', Peminjaman::MENUNGGU);
        $pinjam('salsa', 'TND-02', 1, 9, 'Kemah pelantikan anggota baru di Rembangan', Peminjaman::MENUNGGU);
        $pinjam('bagas', 'TND-05', 2, 10, 'Latihan navigasi darat', Peminjaman::MENUNGGU);
        $pinjam('tiara', 'PNR-02', 4, 14, 'Survei jalur Raung', Peminjaman::MENUNGGU);
        $pinjam('dimas', 'TDR-04', 2, -2, 'Camp di Rembangan', Peminjaman::DISETUJUI);
        $pinjam('nadia', 'MSK-03', 2, -2, 'Masak bersama di camp', Peminjaman::DISETUJUI);
        $pinjam('tiara', 'TND-05', 1, 2, 'Pendakian Semeru', Peminjaman::DISETUJUI);
        $pinjam('raka', 'TDR-04', 1, -20, 'Camp Rembangan', Peminjaman::SELESAI);
        $pinjam('raka', 'MSK-03', 1, -12, 'Masak bersama di camp', Peminjaman::DITOLAK, 'Semua unit dipakai latihan gabungan di tanggal itu.');
    }
}
