<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekomendasiTeknis extends Model
{
    use HasFactory;

    protected $table = 'rekomendasi_teknis';

    protected $fillable = [
        'permohonan_id',
        'opd_id',
        'nomor_rekomendasi',
        'file_rekomendasi',
        'status',
        'catatan',
        'tanggal_rekomendasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_rekomendasi' => 'date',
        ];
    }

    /**
     * Get the associated permohonan.
     */
    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    /**
     * Get the OPD instansi.
     */
    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }
}
