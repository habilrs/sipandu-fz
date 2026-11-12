<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyLapangan extends Model
{
    use HasFactory;

    protected $table = 'survey_lapangan';

    protected $fillable = [
        'permohonan_id',
        'petugas_id',
        'tanggal_survey',
        'hasil_survey',
        'catatan',
        'file_bap',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_survey' => 'date',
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
     * Get the petugas who conducted the survey.
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
