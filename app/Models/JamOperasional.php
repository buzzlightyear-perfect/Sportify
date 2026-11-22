<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JamOperasional extends Model
{
    use HasFactory;

    protected $table = 'jam_operasional';

    protected $fillable = [
        'tempat_olahraga_id',
        'hari',
        'jam_buka',
        'jam_tutup',
    ];

    public function tempatOlahraga(): BelongsTo
    {
        return $this->belongsTo(TempatOlahraga::class, 'tempat_olahraga_id');
    }
}
