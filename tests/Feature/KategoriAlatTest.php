<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class KategoriAlatTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    private function alat(array $isi = []): Alat
    {
        $kategori = $isi['kategori_id'] ?? Kategori::create(['nama' => 'Tenda '.uniqid()])->id;

        return Alat::create($isi + ['kategori_id' => $kategori, 'kode' => 'TND-'.random_int(10, 99), 'nama' => 'Tenda uji', 'stok' => 3, 'kondisi' => 'baik']);
    }

    public function test_kategori_bisa_dibuat_diubah_dan_dihapus(): void
    {
        $this->actingAs($this->admin)->post('/admin/kategori', ['nama' => 'Air & filter'])->assertRedirect('/admin/kategori');
        $k = Kategori::firstWhere('nama', 'Air & filter');

        $this->actingAs($this->admin)->get("/admin/kategori/{$k->id}/edit")->assertOk()->assertSee('Ubah kategori');
        $this->actingAs($this->admin)->put("/admin/kategori/{$k->id}", ['nama' => 'Air dan filter'])->assertRedirect();
        $this->assertSame('Air dan filter', $k->fresh()->nama);

        $this->actingAs($this->admin)->delete("/admin/kategori/{$k->id}")->assertRedirect();
        $this->assertModelMissing($k);
    }

    public function test_kategori_berisi_alat_tidak_bisa_dihapus(): void
    {
        $alat = $this->alat();
        $this->actingAs($this->admin)->delete("/admin/kategori/{$alat->kategori_id}")->assertSessionHas('galat');
        $this->assertModelExists($alat->kategori);
    }

    public function test_alat_bisa_ditambah_dengan_foto_lalu_diubah(): void
    {
        $k = Kategori::create(['nama' => 'Tenda']);
        $this->actingAs($this->admin)->post('/admin/alat', [
            'nama' => 'Tenda uji', 'kode' => 'TND-77', 'kategori_id' => $k->id, 'stok' => 4, 'kondisi' => 'baik',
            'foto' => UploadedFile::fake()->image('tenda.jpg', 400, 400),
        ])->assertRedirect('/admin/alat');

        $alat = Alat::firstWhere('kode', 'TND-77');
        $this->assertNotNull($alat->foto);
        $this->assertFileExists(public_path($alat->foto));

        // browser mengirim input file kosong sebagai null: foto lama harus tetap ada
        $this->actingAs($this->admin)->put("/admin/alat/{$alat->id}", [
            'nama' => 'Tenda uji besar', 'kode' => 'TND-77', 'kategori_id' => $k->id, 'stok' => 6, 'kondisi' => 'perlu_dicek', 'foto' => null,
        ])->assertRedirect('/admin/alat');
        $this->assertSame(6, $alat->fresh()->stok);
        $this->assertSame($alat->foto, $alat->fresh()->foto);

        File::delete(public_path($alat->foto));
    }

    public function test_foto_selain_jpg_png_atau_lebih_dari_2mb_ditolak(): void
    {
        $k = Kategori::create(['nama' => 'Tenda']);
        $data = ['nama' => 'X', 'kode' => 'TND-78', 'kategori_id' => $k->id, 'stok' => 1, 'kondisi' => 'baik'];

        $this->actingAs($this->admin)->post('/admin/alat', $data + ['foto' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')])->assertSessionHasErrors('foto');
        $this->actingAs($this->admin)->post('/admin/alat', $data + ['foto' => UploadedFile::fake()->image('b.jpg')->size(3000)])->assertSessionHasErrors('foto');
    }

    public function test_alat_terhapus_hilang_dari_katalog_tetapi_riwayatnya_tetap_tampil(): void
    {
        $alat = $this->alat(['nama' => 'Kompor lama']);
        $anggota = User::factory()->create(['name' => 'raka']);
        $p = new Peminjaman(['alat_id' => $alat->id, 'jumlah' => 1, 'tanggal_pinjam' => today()->subDays(5), 'tanggal_kembali' => today()->subDays(4), 'keperluan' => 'camp']);
        $p->user_id = $anggota->id;
        $p->status = Peminjaman::SELESAI;
        $p->save();

        $this->actingAs($this->admin)->delete("/admin/alat/{$alat->id}")->assertRedirect('/admin/alat');
        $this->assertSoftDeleted($alat);
        $this->flushSession(); // buang pesan flash milik admin sebelum berpindah ke anggota

        $this->actingAs($anggota)->get('/katalog')->assertDontSee('Kompor lama');
        $this->actingAs($anggota)->get("/katalog/{$alat->id}")->assertNotFound();
        $this->actingAs($anggota)->get('/peminjaman')->assertOk()->assertSee('Kompor lama');
        $this->actingAs($this->admin)->get('/admin/peminjaman')->assertOk()->assertSee('Alat sudah dihapus dari katalog');
    }

    public function test_daftar_alat_lebih_dari_satu_halaman_punya_tautan_berikutnya(): void
    {
        $k = Kategori::create(['nama' => 'Tenda']);
        foreach (range(10, 21) as $n) {
            $this->alat(['kategori_id' => $k->id, 'kode' => "TND-{$n}"]);
        }

        $this->actingAs($this->admin)->get('/admin/alat')->assertSee('Menampilkan 10 dari 12 alat')->assertSee('page=2', false);
    }

    public function test_alat_yang_sedang_dipinjam_tidak_bisa_dihapus(): void
    {
        $alat = $this->alat();
        $p = new Peminjaman(['alat_id' => $alat->id, 'jumlah' => 1, 'tanggal_pinjam' => today(), 'tanggal_kembali' => today()->addDay(), 'keperluan' => 'camp']);
        $p->user_id = User::factory()->create()->id;
        $p->status = Peminjaman::DISETUJUI;
        $p->save();

        $this->actingAs($this->admin)->delete("/admin/alat/{$alat->id}")->assertSessionHas('galat');
        $this->assertNotSoftDeleted($alat);
    }
}
