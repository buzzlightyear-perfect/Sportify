<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TempatOlahraga extends Model
{
    use HasFactory;

    protected $table = 'tempat_olahraga';

    protected $fillable = [
        'pengguna_id',
        'nama',
        'alamat',
        'telepon',
        'deskripsi',
    ];

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function lapangan(): HasMany
    {
        return $this->hasMany(Lapangan::class, 'tempat_olahraga_id');
    }

    public function jamOperasional(): HasMany
    {
        return $this->hasMany(JamOperasional::class, 'tempat_olahraga_id');
    }

    public function fotoTempat(): HasMany
    {
        return $this->hasMany(FotoTempat::class, 'tempat_olahraga_id');
    }

    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(Fasilitas::class, 'fasilitas_tempat', 'tempat_olahraga_id', 'fasilitas_id');
    }

    public function penggunaFavorit(): BelongsToMany
    {
        return $this->belongsToMany(Pengguna::class, 'favorit', 'tempat_olahraga_id', 'pengguna_id')
            ->withTimestamps();
    }
}
