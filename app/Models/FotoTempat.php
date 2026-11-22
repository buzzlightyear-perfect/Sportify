<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoTempat extends Model
{
    use HasFactory;

    protected $table = 'foto_tempat';

    protected $fillable = [
        'tempat_olahraga_id',
        'url_foto',
    ];

    public function tempatOlahraga(): BelongsTo
    {
        return $this->belongsTo(TempatOlahraga::class, 'tempat_olahraga_id');
    }
}
