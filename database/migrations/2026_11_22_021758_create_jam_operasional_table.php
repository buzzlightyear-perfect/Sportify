<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jam_operasional', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tempat_olahraga_id')->constrained('tempat_olahraga')->onDelete('cascade');
            $table->tinyInteger('hari')->comment('0 = Minggu, 1 = Senin, dst.');
            $table->time('jam_buka');
            $table->time('jam_tutup');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jam_operasional');
    }
};