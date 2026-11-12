<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SyaratDokumen extends Model
{
    use HasFactory;

    protected $table = 'syarat_dokumen';

    protected $fillable = [
        'jenis_izin_id',
        'nama',
        'keterangan',
        'is_required',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    /**
     * Get jenis izin for this requirement.
     */
    public function jenisIzin(): BelongsTo
    {
        return $this->belongsTo(JenisIzin::class);
    }

    /**
     * Get uploaded documents for this requirement.
     */
    public function dokumenPermohonan(): HasMany
    {
        return $this->hasMany(DokumenPermohonan::class);
    }
}
