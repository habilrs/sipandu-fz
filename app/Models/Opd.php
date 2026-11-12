<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opd extends Model
{
    use HasFactory;

    protected $table = 'opds';

    protected $fillable = [
        'nama',
        'singkatan',
        'alamat',
        'telepon',
        'email',
    ];

    /**
     * Get users belonging to this OPD.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get jenis izin associated with this OPD.
     */
    public function jenisIzin(): HasMany
    {
        return $this->hasMany(JenisIzin::class);
    }

    /**
     * Get rekomendasi teknis by this OPD.
     */
    public function rekomendasiTeknis(): HasMany
    {
        return $this->hasMany(RekomendasiTeknis::class);
    }
}
