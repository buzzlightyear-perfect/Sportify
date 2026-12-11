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

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_mengembalikan_token(): void
    {
        $this->postJson('/api/auth/register', [
            'nama' => 'Uji Coba',
            'email' => 'uji@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])
            ->assertCreated()
            ->assertJsonPath('data.role', 'customer')
            ->assertJsonStructure(['data' => ['id', 'nama', 'email', 'role'], 'token']);

        $this->assertDatabaseHas('pengguna', ['email' => 'uji@example.com']);
    }

    public function test_login_password_salah_ditolak(): void
    {
        Pengguna::create([
            'nama' => 'Uji',
            'email' => 'uji@example.com',
            'password' => 'rahasia123',
            'role' => 'customer',
        ]);

        $this->postJson('/api/auth/login', [
            'email' => 'uji@example.com',
            'password' => 'salah',
        ])->assertStatus(422);
    }

    public function test_me_tanpa_token_401(): void
    {
        $this->getJson('/api/auth/me')->assertUnauthorized();
    }

    public function test_dashboard_butuh_login(): void
    {
        $this->getJson('/api/dashboard')->assertUnauthorized();
    }

    public function test_dashboard_meringkas_pemesanan(): void
    {
        $pengguna = Pengguna::create([
            'nama' => 'Uji',
            'email' => 'uji@example.com',
            'password' => 'rahasia123',
            'role' => 'customer',
        ]);
        $tempat = TempatOlahraga::create([
            'pengguna_id' => $pengguna->id,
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
        Pemesanan::create([
            'pengguna_id' => $pengguna->id,
            'lapangan_id' => $lapangan->id,
            'tanggal_booking' => now()->addDay()->toDateString(),
            'jam_mulai' => '10:00',
            'jam_selesai' => '11:00',
            'total_harga' => 100000,
            'status' => 'pending',
        ]);

        Sanctum::actingAs($pengguna);

        $this->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('data.ringkasan_pemesanan.pending', 1)
            ->assertJsonPath('data.pemesanan_terdekat.lapangan', 'Lapangan 1');
    }

    public function test_olahraga_publik(): void
    {
        Olahraga::create(['nama' => 'Futsal', 'ikon' => 'sports_soccer']);

        $this->getJson('/api/olahraga')
            ->assertOk()
            ->assertJsonPath('data.0.nama', 'Futsal');
    }

    public function test_lapangan_publik_dan_filter_olahraga(): void
    {
        $pengguna = Pengguna::create([
            'nama' => 'Owner',
            'email' => 'owner@example.com',
            'password' => 'rahasia123',
            'role' => 'owner',
        ]);
        $tempat = TempatOlahraga::create([
            'pengguna_id' => $pengguna->id,
            'nama' => 'Tempat Uji',
            'alamat' => 'Jl. Uji',
            'telepon' => '0812',
        ]);
        $futsal = Olahraga::create(['nama' => 'Futsal', 'ikon' => 'sports_soccer']);
        $badminton = Olahraga::create(['nama' => 'Badminton', 'ikon' => 'sports_tennis']);

        Lapangan::create([
            'tempat_olahraga_id' => $tempat->id,
            'olahraga_id' => $futsal->id,
            'nama' => 'Lapangan A',
            'harga_per_jam' => 150000,
        ]);
        Lapangan::create([
            'tempat_olahraga_id' => $tempat->id,
            'olahraga_id' => $badminton->id,
            'nama' => 'Lapangan B',
            'harga_per_jam' => 60000,
        ]);

        $this->getJson('/api/lapangan')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/lapangan?olahraga_id='.$futsal->id)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama', 'Lapangan A')
            ->assertJsonPath('data.0.harga_per_jam', 150000)
            ->assertJsonPath('data.0.tempat.nama', 'Tempat Uji');
    }
}
