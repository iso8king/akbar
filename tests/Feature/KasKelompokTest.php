<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasKelompokTest extends TestCase
{
    use RefreshDatabase;

    public function test_bendahara_dapat_input_transaksi_dan_melihat_rekap(): void
    {
        $bendahara = User::factory()->create([
            'role' => 'bendahara',
        ]);

        $this->actingAs($bendahara)->post('/kas/transaksi', [
            'kode' => 'KAS-01',
            'tanggal' => '2026-12-01',
            'keterangan' => 'Iuran Awal',
            'kategori' => 'Pemasukan',
            'nominal' => 100000,
        ])->assertRedirect('/kas/laporan');

        $this->actingAs($bendahara)->post('/kas/transaksi', [
            'kode' => 'KAS-02',
            'tanggal' => '2026-12-02',
            'keterangan' => 'Beli Kertas',
            'kategori' => 'Pengeluaran',
            'nominal' => 25000,
        ])->assertRedirect('/kas/laporan');

        $response = $this->actingAs($bendahara)->get('/kas/laporan');
        $response->assertStatus(200);
        $response->assertSee('Iuran Awal');
        $response->assertSee('Beli Kertas');
        $response->assertSee('75.000');
    }

    public function test_role_anggota_tidak_boleh_input_transaksi_dan_validasi_nominal_berjalan(): void
    {
        $anggota = User::factory()->create([
            'role' => 'anggota',
        ]);

        $this->actingAs($anggota)->post('/kas/transaksi', [
            'kode' => 'KAS-99',
            'tanggal' => '2026-12-02',
            'keterangan' => 'Coba Input Anggota',
            'kategori' => 'Pemasukan',
            'nominal' => 50000,
        ])->assertStatus(403);

        $bendahara = User::factory()->create([
            'role' => 'bendahara',
        ]);

        $this->actingAs($bendahara)->post('/kas/transaksi', [
            'kode' => 'KAS-03',
            'tanggal' => '2026-12-02',
            'keterangan' => 'Nominal Minus',
            'kategori' => 'Pengeluaran',
            'nominal' => -5000,
        ])->assertInvalid(['nominal']);

        $this->assertDatabaseMissing('transaksis', [
            'kode' => 'KAS-03',
        ]);
    }

    public function test_halaman_404_muncul_saat_id_transaksi_tidak_ditemukan(): void
    {
        $user = User::factory()->create([
            'role' => 'anggota',
        ]);

        $response = $this->actingAs($user)->get('/kas/transaksi/9999');
        $response->assertStatus(404);
        $response->assertSee('404');
    }
}