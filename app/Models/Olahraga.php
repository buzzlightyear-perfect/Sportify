<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Olahraga extends Model
{
    use HasFactory;

    protected $table = 'olahraga';

    protected $fillable = [
        'nama',
        'ikon',
    ];

    public function lapangan(): HasMany
    {
        return $this->hasMany(Lapangan::class, 'olahraga_id');
    }
}
