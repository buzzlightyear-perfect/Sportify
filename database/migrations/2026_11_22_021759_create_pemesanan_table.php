<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->onDelete('cascade');
            $table->foreignId('lapangan_id')->constrained('lapangan')->onDelete('cascade');
            $table->date('tanggal_booking');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->decimal('total_harga', 10, 2);
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->timestamps();

            // Indeks untuk pencarian jadwal lapangan, pengecekan bentrok jadwal dilakukan pada level aplikasi
            $table->index(['lapangan_id', 'tanggal_booking', 'jam_mulai'], 'idx_jadwal_lapangan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
