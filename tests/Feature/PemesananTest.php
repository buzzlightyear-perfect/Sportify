<?php

namespace Tests\Feature;

use App\Models\JamOperasional;
use App\Models\Lapangan;
use App\Models\Olahraga;
use App\Models\Pemesanan;
use App\Models\Pengguna;
use App\Models\TempatOlahraga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PemesananTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $pelanggan;

    private Lapangan $lapangan;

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

        foreach (range(0, 6) as $hari) {
            JamOperasional::create([
                'tempat_olahraga_id' => $tempat->id,
                'hari' => $hari,
                'jam_buka' => '08:00:00',
                'jam_tutup' => '22:00:00',
            ]);
        }

        $olahraga = Olahraga::create(['nama' => 'Futsal', 'ikon' => 'sports_soccer']);

        $this->lapangan = Lapangan::create([
            'tempat_olahraga_id' => $tempat->id,
            'olahraga_id' => $olahraga->id,
            'nama' => 'Lapangan 1',
            'harga_per_jam' => 100000,
        ]);
    }

    public function test_pemesanan_baru_menghitung_total_harga(): void
    {
        Sanctum::actingAs($this->pelanggan);

        $this->postJson('/api/pemesanan', [
            'lapangan_id' => $this->lapangan->id,
            'tanggal_booking' => now()->addDay()->toDateString(),
            'jam_mulai' => '10:00',
            'jam_selesai' => '11:30',
        ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.total_harga', 150000);

        $this->assertDatabaseHas('pemesanan', [
            'pengguna_id' => $this->pelanggan->id,
            'lapangan_id' => $this->lapangan->id,
            'status' => 'pending',
        ]);
    }

    public function test_jadwal_bentrok_ditolak(): void
    {
        Pemesanan::create([
            'pengguna_id' => $this->pelanggan->id,
            'lapangan_id' => $this->lapangan->id,
            'tanggal_booking' => now()->addDay()->toDateString(),
            'jam_mulai' => '10:00',
            'jam_selesai' => '12:00',
            'total_harga' => 200000,
            'status' => 'pending',
        ]);

        Sanctum::actingAs($this->pelanggan);

        $this->postJson('/api/pemesanan', [
            'lapangan_id' => $this->lapangan->id,
            'tanggal_booking' => now()->addDay()->toDateString(),
            'jam_mulai' => '11:00',
            'jam_selesai' => '13:00',
        ])->assertStatus(422);

        $this->assertDatabaseCount('pemesanan', 1);
    }

    public function test_di_luar_jam_operasional_ditolak(): void
    {
        Sanctum::actingAs($this->pelanggan);

        $this->postJson('/api/pemesanan', [
            'lapangan_id' => $this->lapangan->id,
            'tanggal_booking' => now()->addDay()->toDateString(),
            'jam_mulai' => '07:00',
            'jam_selesai' => '09:00',
        ])->assertStatus(422);
    }

    public function test_batal_hanya_pemilik_pemesanan(): void
    {
        $pemesanan = Pemesanan::create([
            'pengguna_id' => $this->pelanggan->id,
            'lapangan_id' => $this->lapangan->id,
            'tanggal_booking' => now()->addDay()->toDateString(),
            'jam_mulai' => '10:00',
            'jam_selesai' => '11:00',
            'total_harga' => 100000,
            'status' => 'pending',
        ]);

        $orangLain = Pengguna::create([
            'nama' => 'Orang Lain',
            'email' => 'lain@example.com',
            'password' => 'rahasia123',
            'role' => 'customer',
        ]);

        Sanctum::actingAs($orangLain);
        $this->postJson("/api/pemesanan/{$pemesanan->id}/batal")->assertForbidden();

        Sanctum::actingAs($this->pelanggan);
        $this->postJson("/api/pemesanan/{$pemesanan->id}/batal")
            ->assertOk()
            ->assertJsonPath('data.status', 'cancelled');

        $this->assertDatabaseHas('pemesanan', ['id' => $pemesanan->id, 'status' => 'cancelled']);
    }
}
