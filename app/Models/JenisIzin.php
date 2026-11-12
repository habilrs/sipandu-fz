<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class JenisIzin extends Model
{
    use HasFactory;

    protected $table = 'jenis_izin';

    protected $fillable = [
        'sektor_id',
        'opd_id',
        'nama',
        'slug',
        'keterangan',
        'masa_berlaku',
        'estimasi_waktu',
        'masa_berlaku_jumlah',
        'masa_berlaku_satuan',
        'estimasi_waktu_jumlah',
        'estimasi_waktu_satuan',
        'biaya',
        'butuh_rekomendasi',
        'butuh_survey',
        'is_active',
        'field_definitions',
    ];

    protected function casts(): array
    {
        return [
            'biaya' => 'decimal:2',
            'butuh_rekomendasi' => 'boolean',
            'butuh_survey' => 'boolean',
            'is_active' => 'boolean',
            'field_definitions' => 'array',
            'masa_berlaku_jumlah' => 'integer',
            'estimasi_waktu_jumlah' => 'integer',
        ];
    }

    /**
     * Get human readable workflow classification label.
     */
    public function getKlasifikasiLabelAttribute(): string
    {
        if ($this->butuh_rekomendasi && $this->butuh_survey) {
            return 'Dengan Rekomendasi & Survey';
        }

        if ($this->butuh_rekomendasi && ! $this->butuh_survey) {
            return 'Dengan Rekomendasi Tanpa Survey';
        }

        return 'Tanpa Rekomendasi & Tanpa Survey';
    }

    public function getEstimasiWaktuLabelAttribute(): string
    {
        if ($this->estimasi_waktu_jumlah && $this->estimasi_waktu_satuan) {
            return $this->estimasi_waktu_jumlah.' '.ucfirst($this->estimasi_waktu_satuan);
        }

        return $this->estimasi_waktu ?: 'Sesuai SOP';
    }

    public function getMasaBerlakuLabelAttribute(): string
    {
        if ($this->masa_berlaku_jumlah && $this->masa_berlaku_satuan) {
            return $this->masa_berlaku_jumlah.' '.ucfirst($this->masa_berlaku_satuan);
        }

        return $this->masa_berlaku ?: 'Tidak ditentukan';
    }

    public function calculateTanggalExpired(Carbon $tanggalTerbit): ?Carbon
    {
        $jumlah = $this->masa_berlaku_jumlah;

        if (! $jumlah || ! $this->masa_berlaku_satuan) {
            return null;
        }

        return match ($this->masa_berlaku_satuan) {
            'hari' => $tanggalTerbit->copy()->addDays($jumlah),
            'bulan' => $tanggalTerbit->copy()->addMonthsNoOverflow($jumlah),
            'tahun' => $tanggalTerbit->copy()->addYearsNoOverflow($jumlah),
            default => null,
        };
    }

    /**
     * Get the sektor for this izin.
     */
    public function sektor(): BelongsTo
    {
        return $this->belongsTo(Sektor::class);
    }

    /**
     * Get the OPD for this izin.
     */
    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    /**
     * Get document requirements for this izin.
     */
    public function syaratDokumen(): HasMany
    {
        return $this->hasMany(SyaratDokumen::class)->orderBy('urutan');
    }

    /**
     * Get permohonan for this jenis izin.
     */
    public function permohonan(): HasMany
    {
        return $this->hasMany(Permohonan::class);
    }

    public function templateSurat(): HasOne
    {
        return $this->hasOne(TemplateSurat::class);
    }

    /**
     * Snapshot configured form values with their query metadata for the issued document.
     *
     * @param  array<string, mixed>  $values
     * @param  array<string, array{label?: string, query?: string, type?: string, value?: mixed}>  $previousData
     * @return array<string, array{label: string, query: string, type: string, value: mixed}>
     */
    public function snapshotInputData(array $values, array $previousData = []): array
    {
        foreach ($this->field_definitions ?? [] as $field) {
            $id = $field['id'] ?? null;
            $label = $field['label'] ?? null;
            $query = $field['query'] ?? null;

            if (! is_string($id) || ! is_string($label) || ! is_string($query)) {
                continue;
            }

            $previousData[$id] = [
                'label' => $label,
                'query' => $query,
                'type' => $field['type'] ?? 'text',
                'value' => $values[$id] ?? $previousData[$id]['value'] ?? null,
            ];
        }

        return $previousData;
    }
}
