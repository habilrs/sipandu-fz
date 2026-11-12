<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPermohonan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_permohonan';

    public $timestamps = false;

    protected $fillable = [
        'permohonan_id',
        'user_id',
        'status',
        'catatan',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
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
     * Get the actor user who triggered this status change.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
