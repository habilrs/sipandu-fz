<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IzinTerbit extends Model
{
    use HasFactory;

    protected $table = 'izin_terbit';

    protected $fillable = [
        'permohonan_id',
        'nomor_izin',
        'tanggal_terbit',
        'tanggal_expired',
        'file_izin',
        'isi_surat_terbit',
        'ditandatangani_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'tanggal_expired' => 'date',
            'ditandatangani_pada' => 'datetime',
        ];
    }

    public function hasSignature(): bool
    {
        return $this->ditandatangani_pada !== null
            || filled($this->isi_surat_terbit)
            || filled($this->file_izin);
    }

    /**
     * Get the associated permohonan.
     */
    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }
}
