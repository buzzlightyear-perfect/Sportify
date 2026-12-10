<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Pengguna extends Authenticatable
{
    
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke TempatOlahraga (jika pengguna adalah pemilik/owner tempat olahraga)
     */
    public function tempatOlahraga(): HasMany
    {
        return $this->hasMany(TempatOlahraga::class, 'pengguna_id');
    }

    /**
     * Relasi ke Pemesanan (pemesanan yang dibuat oleh pengguna ini)
     */
    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'pengguna_id');
    }

    /**
     * Relasi ke TempatOlahraga yang difavoritkan pengguna
     */
    public function favoritTempat(): BelongsToMany
    {
        return $this->belongsToMany(TempatOlahraga::class, 'favorit', 'pengguna_id', 'tempat_olahraga_id')
            ->withTimestamps();
    }
}
