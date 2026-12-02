<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lapangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tempat_olahraga_id')->constrained('tempat_olahraga')->onDelete('cascade');
            $table->unsignedTinyInteger('olahraga_id');
            $table->foreign('olahraga_id')->references('id')->on('olahraga');
            $table->string('nama', 100);
            $table->decimal('harga_per_jam', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lapangan');
    }
};test