<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanTest extends TestCase
{
    use RefreshDatabase;

    private User $anggota;

    private Alat $alat;

    protected function setUp(): void
    {
        parent::setUp();
        $this->anggota = User::factory()->create(['name' => 'raka']);
        $this->alat = Alat::create(['kategori_id' => Kategori::create(['nama' => 'Tenda'])->id, 'kode' => 'TND-02', 'nama' => 'Tenda dome', 'stok' => 2, 'kondisi' => 'baik']);
    }

    private function data(array $ubah = []): array
    {
        return $ubah + [
            'alat_id' => $this->alat->id,
            'jumlah' => 1,
            'tanggal_pinjam' => today()->addDays(2)->toDateString(),
            'tanggal_kembali' => today()->addDays(4)->toDateString(),
            'keperluan' => 'Pendakian Argopuro',
        ];
    }

    private function pinjaman(User $user, string $status = Peminjaman::MENUNGGU, int $jumlah = 1): Peminjaman
    {
        $p = new Peminjaman($this->data(['jumlah' => $jumlah]));
        $p->user_id = $user->id;
        $p->status = $status;
        $p->save();

        return $p;
    }

    public function test_anggota_bisa_mengajukan_peminjaman(): void
    {
        $this->actingAs($this->anggota)->post('/peminjaman', $this->data())->assertRedirect('/peminjaman');
        $this->assertDatabaseHas('peminjaman', ['user_id' => $this->anggota->id, 'status' => 'menunggu']);
        $this->actingAs($this->anggota)->get('/peminjaman')->assertSee('Tenda dome')->assertSee('Menunggu');
    }

    public function test_aturan_tanggal_dan_jumlah_dicek(): void
    {
        $kirim = fn ($ubah) => $this->actingAs($this->anggota)->post('/peminjaman', $this->data($ubah));

        $kirim(['tanggal_kembali' => today()->addDays(5)->toDateString()])->assertSessionHasErrors('tanggal_kembali');
        $kirim(['tanggal_kembali' => today()->addDay()->toDateString()])->assertSessionHasErrors('tanggal_kembali');
        $kirim(['tanggal_pinjam' => today()->subDay()->toDateString()])->assertSessionHasErrors('tanggal_pinjam');
        $kirim(['jumlah' => 3])->assertSessionHasErrors('jumlah');
        $this->assertDatabaseCount('peminjaman', 0);
    }

    public function test_anggota_hanya_bisa_mengubah_dan_membatalkan_milik_sendiri(): void
    {
        $lain = User::factory()->create();
        $milikLain = $this->pinjaman($lain);

        $this->actingAs($this->anggota)->get("/peminjaman/{$milikLain->id}/ubah")->assertForbidden();
        $this->actingAs($this->anggota)->put("/peminjaman/{$milikLain->id}", $this->data())->assertForbidden();
        $this->actingAs($this->anggota)->delete("/peminjaman/{$milikLain->id}")->assertForbidden();
        $this->assertModelExists($milikLain);

        $milikSendiri = $this->pinjaman($this->anggota);
        $this->actingAs($this->anggota)->put("/peminjaman/{$milikSendiri->id}", $this->data(['keperluan' => 'Latihan navigasi']))->assertRedirect('/peminjaman');
        $this->assertSame('Latihan navigasi', $milikSendiri->fresh()->keperluan);
        $this->actingAs($this->anggota)->delete("/peminjaman/{$milikSendiri->id}")->assertRedirect('/peminjaman');
        $this->assertModelMissing($milikSendiri);
    }

    public function test_pengajuan_yang_sudah_disetujui_tidak_bisa_diubah(): void
    {
        $p = $this->pinjaman($this->anggota, Peminjaman::DISETUJUI);
        $this->actingAs($this->anggota)->put("/peminjaman/{$p->id}", $this->data())->assertForbidden();
        $this->actingAs($this->anggota)->delete("/peminjaman/{$p->id}")->assertForbidden();
    }

    public function test_admin_menyetujui_lalu_menandai_kembali(): void
    {
        $admin = User::factory()->admin()->create();
        $p = $this->pinjaman($this->anggota, Peminjaman::MENUNGGU, 2);

        $this->actingAs($admin)->patch("/admin/peminjaman/{$p->id}/setujui")->assertSessionHas('pesan');
        $this->assertSame('disetujui', $p->fresh()->status);
        $this->assertSame(0, $this->alat->fresh()->tersedia());

        $this->actingAs($admin)->patch("/admin/peminjaman/{$p->id}/kembali")->assertSessionHas('pesan');
        $this->assertSame('selesai', $p->fresh()->status);
        $this->assertSame(2, $this->alat->fresh()->tersedia());
    }

    public function test_persetujuan_ditolak_server_jika_stok_kurang(): void
    {
        $admin = User::factory()->admin()->create();
        $this->pinjaman(User::factory()->create(), Peminjaman::DISETUJUI, 1);
        $p = $this->pinjaman($this->anggota, Peminjaman::MENUNGGU, 2);

        $this->actingAs($admin)->patch("/admin/peminjaman/{$p->id}/setujui")->assertSessionHas('galat');
        $this->assertSame('menunggu', $p->fresh()->status);
    }

    public function test_admin_menolak_dengan_catatan_yang_terlihat_anggota(): void
    {
        $admin = User::factory()->admin()->create();
        $p = $this->pinjaman($this->anggota);

        $this->actingAs($admin)->patch("/admin/peminjaman/{$p->id}/tolak", ['catatan_admin' => 'Stok dipakai latihan gabungan'])->assertSessionHas('pesan');
        $this->assertSame('ditolak', $p->fresh()->status);
        $this->actingAs($this->anggota)->get('/peminjaman')->assertSee('Catatan admin: Stok dipakai latihan gabungan');
    }

    public function test_admin_hanya_bisa_menghapus_riwayat_yang_sudah_selesai(): void
    {
        $admin = User::factory()->admin()->create();
        $selesai = $this->pinjaman($this->anggota, Peminjaman::SELESAI);
        $berjalan = $this->pinjaman($this->anggota, Peminjaman::DISETUJUI);

        $this->actingAs($admin)->delete("/admin/peminjaman/{$selesai->id}")->assertSessionHas('pesan');
        $this->assertModelMissing($selesai);
        $this->actingAs($admin)->delete("/admin/peminjaman/{$berjalan->id}")->assertSessionHas('galat');
        $this->assertModelExists($berjalan);
    }

    public function test_pesan_tanggal_lampau_mudah_dibaca(): void
    {
        $this->actingAs($this->anggota)->post('/peminjaman', $this->data(['tanggal_pinjam' => today()->subDay()->toDateString()]))
            ->assertSessionHasErrors(['tanggal_pinjam' => 'Tanggal berangkat tidak boleh sebelum hari ini.']);
    }

    public function test_antrean_admin_menghitung_dari_database(): void
    {
        $admin = User::factory()->admin()->create();
        $this->pinjaman($this->anggota);
        $this->pinjaman($this->anggota);

        $this->actingAs($admin)->get('/admin')->assertOk()
            ->assertSee('2 pengajuan menunggu keputusanmu.')
            ->assertSee('Menunggu (2)');
    }
}
