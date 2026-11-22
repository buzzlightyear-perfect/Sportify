<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\Lapangan;
use App\Models\Olahraga;
use App\Models\Pemesanan;
use App\Models\Pengguna;
use App\Models\TempatOlahraga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class SportifyDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_can_authenticate_via_auth_guard(): void
    {
        $pengguna = Pengguna::create([
            'nama' => 'Test User',
            'email' => 'testuser@sportify.com',
            'password' => 'secret123',
            'role' => 'customer',
        ]);

        $attempt = Auth::attempt([
            'email' => 'testuser@sportify.com',
            'password' => 'secret123',
        ]);

        $this->assertTrue($attempt);
        $this->assertEquals($pengguna->id, Auth::id());
        $this->assertEquals('customer', Auth::user()->role);
    }

    public function test_tempat_olahraga_relations_work_correctly(): void
    {
        $owner = Pengguna::create([
            'nama' => 'Owner Test',
            'email' => 'owner@sportify.com',
            'password' => 'secret123',
            'role' => 'owner',
        ]);

        $olahraga = Olahraga::create([
            'nama' => 'Futsal',
            'ikon' => 'soccer',
        ]);

        $tempat = TempatOlahraga::create([
            'pengguna_id' => $owner->id,
            'nama' => 'Arena Futsal',
            'alamat' => 'Jl. Olahraga',
            'telepon' => '0812345678',
            'deskripsi' => 'Deskripsi arena',
        ]);

        $lapangan = Lapangan::create([
            'tempat_olahraga_id' => $tempat->id,
            'olahraga_id' => $olahraga->id,
            'nama' => 'Lapangan 1',
            'harga_per_jam' => 100000.00,
        ]);

        $fasilitas = Fasilitas::create(['nama' => 'WiFi']);
        $tempat->fasilitas()->attach($fasilitas->id);

        $this->assertEquals($owner->id, $tempat->pemilik->id);
        $this->assertCount(1, $tempat->lapangan);
        $this->assertEquals($olahraga->id, $lapangan->olahraga->id);
        $this->assertCount(1, $tempat->fasilitas);
    }
}
