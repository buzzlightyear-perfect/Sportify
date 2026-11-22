<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_tempat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tempat_olahraga_id')->constrained('tempat_olahraga')->onDelete('cascade');
            $table->string('url_foto');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_tempat');
    }
};