<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_terbuka_untuk_tamu(): void
    {
        $this->seed();
        $this->get('/')->assertOk()->assertSee('Pilih dari rak');
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/katalog')->assertRedirect('/masuk');
        $this->get('/admin')->assertRedirect('/masuk');
        $this->get('/peminjaman')->assertRedirect('/masuk');
    }

    public function test_anggota_tidak_bisa_membuka_halaman_admin(): void
    {
        $anggota = User::factory()->create();

        foreach (['/admin', '/admin/peminjaman', '/admin/alat', '/admin/alat/create', '/admin/kategori'] as $url) {
            $this->actingAs($anggota)->get($url)->assertForbidden()->assertSee('Halaman ini bukan untukmu');
        }
    }

    public function test_admin_tidak_bisa_membuka_halaman_anggota(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/katalog')->assertForbidden();
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_masuk_mengarahkan_sesuai_peran(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'a@ransel.test']);
        $anggota = User::factory()->create(['email' => 'b@ransel.test']);

        $this->post('/masuk', ['email' => 'a@ransel.test', 'password' => 'password'])->assertRedirect('/admin');
        $this->post('/keluar');
        $this->post('/masuk', ['email' => 'b@ransel.test', 'password' => 'password'])->assertRedirect('/katalog');
        $this->assertAuthenticatedAs($anggota);
        $this->assertNotNull($admin);
    }

    public function test_kata_sandi_salah_ditolak(): void
    {
        User::factory()->create(['email' => 'b@ransel.test']);

        $this->from('/masuk')->post('/masuk', ['email' => 'b@ransel.test', 'password' => 'salah'])
            ->assertRedirect('/masuk')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_daftar_selalu_menjadi_anggota_walau_mengirim_role_admin(): void
    {
        $this->post('/daftar', [
            'name' => 'nekat',
            'email' => 'nekat@ransel.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ])->assertRedirect('/katalog');

        $this->assertSame('anggota', User::firstWhere('email', 'nekat@ransel.test')->role);
    }

    public function test_semua_halaman_tampil_dengan_data_contoh(): void
    {
        $this->seed();
        $admin = User::firstWhere('email', 'admin@ransel.test');
        $raka = User::firstWhere('email', 'raka@ransel.test');
        $alat = \App\Models\Alat::firstWhere('kode', 'TND-02');
        $menunggu = $raka->peminjaman()->where('status', 'menunggu')->first();

        foreach (['/', '/masuk', '/daftar'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (['/katalog', '/katalog?kategori=1&tersedia=1&cari=tenda', "/katalog/{$alat->id}", '/peminjaman', '/peminjaman?status=ditolak', "/peminjaman/{$menunggu->id}/ubah"] as $url) {
            $this->actingAs($raka)->get($url)->assertOk();
        }
        foreach (['/admin', '/admin/peminjaman', '/admin/peminjaman?status=selesai', '/admin/alat', '/admin/alat?cari=TND', '/admin/alat/create', "/admin/alat/{$alat->id}/edit", '/admin/kategori', '/admin/kategori/1/edit'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->actingAs($admin)->get('/admin')->assertSee('4 pengajuan menunggu keputusanmu.')->assertSee('Satu di antaranya meminta lebih banyak dari stok yang ada.');
    }

    public function test_seluruh_halaman_admin_memakai_middleware_peran(): void
    {
        foreach (app('router')->getRoutes() as $route) {
            if (str_starts_with($route->uri(), 'admin')) {
                $this->assertContains('peran:admin', $route->gatherMiddleware(), $route->uri());
                $this->assertContains('auth', $route->gatherMiddleware(), $route->uri());
            }
        }
    }
}
