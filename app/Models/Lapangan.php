<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lapangan extends Model
{
    use HasFactory;

    protected $table = 'lapangan';

    protected $fillable = [
        'tempat_olahraga_id',
        'olahraga_id',
        'nama',
        'harga_per_jam',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_jam' => 'decimal:2',
        ];
    }

    public function tempatOlahraga(): BelongsTo
    {
        return $this->belongsTo(TempatOlahraga::class, 'tempat_olahraga_id');
    }

    public function olahraga(): BelongsTo
    {
        return $this->belongsTo(Olahraga::class, 'olahraga_id');
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'lapangan_id');
    }
}
