<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\FotoTempat;
use App\Models\JamOperasional;
use App\Models\Lapangan;
use App\Models\Olahraga;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Pengguna;
use App\Models\TempatOlahraga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SportifySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Pengguna (Admin, Pemilik/Owner, Pelanggan/Customer)
        $admin = Pengguna::updateOrCreate(
            ['email' => 'admin@sportify.com'],
            [
                'nama' => 'Admin Sportify',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $ownerBudi = Pengguna::create([
            'nama' => 'Budi Santoso (Owner)',
            'email' => 'budi.owner@sportify.com',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        $ownerSiti = Pengguna::create([
            'nama' => 'Siti Aminah (Owner)',
            'email' => 'siti.owner@sportify.com',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        $customerAndi = Pengguna::create([
            'nama' => 'Andi Pratama',
            'email' => 'andi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $customerRina = Pengguna::create([
            'nama' => 'Rina Wijaya',
            'email' => 'rina@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        // 2. Seed Olahraga
        $futsal = Olahraga::create(['nama' => 'Futsal', 'ikon' => 'sports_soccer']);
        $badminton = Olahraga::create(['nama' => 'Badminton', 'ikon' => 'sports_tennis']);
        $basket = Olahraga::create(['nama' => 'Basket', 'ikon' => 'sports_basketball']);
        $tenis = Olahraga::create(['nama' => 'Tenis Lapangan', 'ikon' => 'sports_volleyball']);
        $miniSoccer = Olahraga::create(['nama' => 'Mini Soccer', 'ikon' => 'stadium']);

        // 3. Seed Fasilitas
        $fasilitasWifi = Fasilitas::create(['nama' => 'WiFi Gratis']);
        $fasilitasParkir = Fasilitas::create(['nama' => 'Area Parkir Luas']);
        $fasilitasKantin = Fasilitas::create(['nama' => 'Kantin / Kafe']);
        $fasilitasToilet = Fasilitas::create(['nama' => 'Kamar Mandi & Toilet']);
        $fasilitasGanti = Fasilitas::create(['nama' => 'Ruang Ganti']);
        $fasilitasMusholla = Fasilitas::create(['nama' => 'Musholla']);
        $fasilitasTribun = Fasilitas::create(['nama' => 'Tribun Penonton']);

        // 4. Seed Tempat Olahraga #1
        $tempat1 = TempatOlahraga::create([
            'pengguna_id' => $ownerBudi->id,
            'nama' => 'Champion Futsal & Badminton Center',
            'alamat' => 'Jl. Sudirman No. 45, Jakarta Selatan',
            'telepon' => '081234567890',
            'deskripsi' => 'Pusat sarana olahraga futsal dan bulu tangkis bertaraf nasional dengan lantai vinyl impor dan pencahayaan LED profesional.',
        ]);

        // Attach Fasilitas ke Tempat #1
        $tempat1->fasilitas()->attach([
            $fasilitasWifi->id,
            $fasilitasParkir->id,
            $fasilitasKantin->id,
            $fasilitasToilet->id,
            $fasilitasGanti->id,
            $fasilitasMusholla->id,
        ]);

        // Jam Operasional Tempat #1 (0 = Minggu, 1 = Senin, ... 6 = Sabtu)
        for ($hari = 0; $hari <= 6; $hari++) {
            JamOperasional::create([
                'tempat_olahraga_id' => $tempat1->id,
                'hari' => $hari,
                'jam_buka' => '08:00:00',
                'jam_tutup' => '23:00:00',
            ]);
        }

        // Lapangan di Tempat #1
        $lapanganFutsal1 = Lapangan::create([
            'tempat_olahraga_id' => $tempat1->id,
            'olahraga_id' => $futsal->id,
            'nama' => 'Lapangan Futsal Vinyl A',
            'harga_per_jam' => 150000.00,
        ]);

        $lapanganBadminton1 = Lapangan::create([
            'tempat_olahraga_id' => $tempat1->id,
            'olahraga_id' => $badminton->id,
            'nama' => 'Lapangan Badminton Karpet 1',
            'harga_per_jam' => 60000.00,
        ]);

        $lapanganTenis1 = Lapangan::create([
            'tempat_olahraga_id' => $tempat1->id,
            'olahraga_id' => $tenis->id,
            'nama' => 'Lapangan Tenis Outdoor A',
            'harga_per_jam' => 100000.00,
        ]);


        // Foto Tempat #1
        FotoTempat::create([
            'tempat_olahraga_id' => $tempat1->id,
            'url_foto' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=800',
        ]);

        // 5. Seed Tempat Olahraga #2
        $tempat2 = TempatOlahraga::create([
            'pengguna_id' => $ownerSiti->id,
            'nama' => 'Starlight Mini Soccer & Basketball Arena',
            'alamat' => 'Jl. Merdeka Barat No. 12, Bandung',
            'telepon' => '087812345678',
            'deskripsi' => 'Arena mini soccer rumput sintetis standar FIFA dan lapangan basket indoor dengan lantai kayu parquet premium.',
        ]);

        $tempat2->fasilitas()->attach([
            $fasilitasParkir->id,
            $fasilitasToilet->id,
            $fasilitasMusholla->id,
            $fasilitasTribun->id,
        ]);

        for ($hari = 0; $hari <= 6; $hari++) {
            JamOperasional::create([
                'tempat_olahraga_id' => $tempat2->id,
                'hari' => $hari,
                'jam_buka' => '07:00:00',
                'jam_tutup' => '24:00:00',
            ]);
        }

        $lapanganSoccer = Lapangan::create([
            'tempat_olahraga_id' => $tempat2->id,
            'olahraga_id' => $miniSoccer->id,
            'nama' => 'Mini Soccer Field 7 vs 7',
            'harga_per_jam' => 350000.00,
        ]);

        $lapanganBasket = Lapangan::create([
            'tempat_olahraga_id' => $tempat2->id,
            'olahraga_id' => $basket->id,
            'nama' => 'Basketball Court Parquet Indoor',
            'harga_per_jam' => 120000.00,
        ]);

        FotoTempat::create([
            'tempat_olahraga_id' => $tempat2->id,
            'url_foto' => 'https://images.unsplash.com/photo-1521537634581-0dced2fee2ef?w=800',
        ]);

        // 6. Contoh Pemesanan & Pembayaran
        $booking = Pemesanan::create([
            'pengguna_id' => $customerAndi->id,
            'lapangan_id' => $lapanganFutsal1->id,
            'tanggal_booking' => now()->addDay()->toDateString(),
            'jam_mulai' => '19:00:00',
            'jam_selesai' => '21:00:00',
            'total_harga' => 300000.00,
            'status' => 'confirmed',
        ]);

        Pembayaran::create([
            'pemesanan_id' => $booking->id,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'jumlah' => 300000.00,
            'status' => 'paid',
            'dibayar_pada' => now(),
        ]);

        // 7. Contoh Favorit
        $customerAndi->favoritTempat()->attach($tempat1->id);
        $customerRina->favoritTempat()->attach($tempat2->id);
    }
}
