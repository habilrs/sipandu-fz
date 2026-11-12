<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPermohonan extends Model
{
    use HasFactory;

    protected $table = 'dokumen_permohonan';

    protected $fillable = [
        'permohonan_id',
        'syarat_dokumen_id',
        'nama_file',
        'file_path',
        'status',
        'catatan',
    ];

    /**
     * Get the associated permohonan.
     */
    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    /**
     * Get the requirement rule.
     */
    public function syaratDokumen(): BelongsTo
    {
        return $this->belongsTo(SyaratDokumen::class);
    }
}
