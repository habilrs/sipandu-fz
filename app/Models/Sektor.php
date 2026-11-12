<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sektor extends Model
{
    use HasFactory;

    protected $table = 'sektor';

    protected $fillable = [
        'nama',
        'slug',
        'keterangan',
    ];

    /**
     * Get jenis izin under this sektor.
     */
    public function jenisIzin(): HasMany
    {
        return $this->hasMany(JenisIzin::class);
    }
}
