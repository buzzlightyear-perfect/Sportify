<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas_tempat', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('fasilitas_id');
            $table->foreign('fasilitas_id')->references('id')->on('fasilitas')->onDelete('cascade');
            $table->foreignId('tempat_olahraga_id')->constrained('tempat_olahraga')->onDelete('cascade');
            $table->unique(['tempat_olahraga_id', 'fasilitas_id'], 'unik_fasilitas_tempat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas_tempat');
    }
};
