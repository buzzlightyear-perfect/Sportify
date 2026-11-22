<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->onDelete('cascade');
            $table->foreignId('tempat_olahraga_id')->constrained('tempat_olahraga')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['pengguna_id', 'tempat_olahraga_id'], 'unik_favorit_pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorit');
    }
};