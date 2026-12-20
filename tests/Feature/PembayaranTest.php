<?php

namespace Tests\Feature;

use App\Models\Lapangan;
use App\Models\Olahraga;
use App\Models\Pemesanan;
use App\Models\Pengguna;
use App\Models\TempatOlahraga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $pelanggan;

    private Pemesanan $pemesanan;

    protected function setUp(): void
    {
        parent::setUp();

        $pemilik = Pengguna::create([
            'nama' => 'Owner',
            'email' => 'owner@example.com',
            'password' => 'rahasia123',
            'role' => 'owner',
        ]);

        $this->pelanggan = Pengguna::create([
            'nama' => 'Pelanggan',
            'email' => 'pelanggan@example.com',
            'password' => 'rahasia123',
            'role' => 'customer',
        ]);

        $tempat = TempatOlahraga::create([
            'pengguna_id' => $pemilik->id,
            'nama' => 'Tempat Uji',
            'alamat' => 'Jl. Uji',
            'telepon' => '0812',
        ]);

        $olahraga = Olahraga::create(['nama' => 'Futsal']);

        $lapangan = Lapangan::create([
            'tempat_olahraga_id' => $tempat->id,
            'olahraga_id' => $olahraga->id,
            'nama' => 'Lapangan 1',
            'harga_per_jam' => 100000,
        ]);

        $this->pemesanan = Pemesanan::create([
            'pengguna_id' => $this->pelanggan->id,
            'lapangan_id' => $lapangan->id,
            'tanggal_booking' => now()->addDay()->toDateString(),
            'jam_mulai' => '10:00',
            'jam_selesai' => '11:00',
            'total_harga' => 100000,
            'status' => 'pending',
        ]);
    }

    public function test_bayar_langsung_lunas_dan_pemesanan_terkonfirmasi(): void
    {
        Sanctum::actingAs($this->pelanggan);

        $this->postJson("/api/pemesanan/{$this->pemesanan->id}/pembayaran", [
            'metode_pembayaran' => 'qris',
        ])
            ->assertOk()
            ->assertJsonPath('data.status_pemesanan', 'confirmed')
            ->assertJsonPath('data.pembayaran.status', 'paid')
            ->assertJsonPath('data.pembayaran.jumlah', 100000);

        $this->assertDatabaseHas('pembayaran', [
            'pemesanan_id' => $this->pemesanan->id,
            'metode_pembayaran' => 'qris',
            'status' => 'paid',
        ]);

        $this->assertDatabaseHas('pemesanan', [
            'id' => $this->pemesanan->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_bayar_dua_kali_ditolak(): void
    {
        Sanctum::actingAs($this->pelanggan);

        $this->postJson("/api/pemesanan/{$this->pemesanan->id}/pembayaran", [
            'metode_pembayaran' => 'cash',
        ])->assertOk();

        $this->postJson("/api/pemesanan/{$this->pemesanan->id}/pembayaran", [
            'metode_pembayaran' => 'cash',
        ])->assertStatus(422);
    }

    public function test_pemesanan_batal_tidak_bisa_dibayar(): void
    {
        $this->pemesanan->update(['status' => 'cancelled']);

        Sanctum::actingAs($this->pelanggan);

        $this->postJson("/api/pemesanan/{$this->pemesanan->id}/pembayaran", [
            'metode_pembayaran' => 'transfer_bank',
        ])->assertStatus(422);
    }

    public function test_tidak_bisa_membayar_pemesanan_orang_lain(): void
    {
        $orangLain = Pengguna::create([
            'nama' => 'Orang Lain',
            'email' => 'lain@example.com',
            'password' => 'rahasia123',
            'role' => 'customer',
        ]);

        Sanctum::actingAs($orangLain);

        $this->postJson("/api/pemesanan/{$this->pemesanan->id}/pembayaran", [
            'metode_pembayaran' => 'qris',
        ])->assertForbidden();
    }
}
