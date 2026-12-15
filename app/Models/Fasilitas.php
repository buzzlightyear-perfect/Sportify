<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    protected $fillable = [
        'nama',
    ];

    public function tempatOlahraga(): BelongsToMany
    {
        return $this->belongsToMany(TempatOlahraga::class, 'fasilitas_tempat', 'fasilitas_id', 'tempat_olahraga_id');
    }
}
