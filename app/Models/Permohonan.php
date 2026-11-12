<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Permohonan extends Model
{
    use HasFactory;

    protected $table = 'permohonan';

    protected $fillable = [
        'user_id',
        'jenis_izin_id',
        'no_registrasi',
        'slug',
        'nama_usaha',
        'alamat_usaha',
        'latitude_usaha',
        'longitude_usaha',
        'lokasi_izin',
        'latitude_izin',
        'longitude_izin',
        'catatan_lokasi',
        'data_input',
        'status',
        'catatan',
        'tanggal_pengajuan',
        'tanggal_verifikasi',
        'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'latitude_usaha' => 'decimal:8',
            'longitude_usaha' => 'decimal:8',
            'latitude_izin' => 'decimal:8',
            'longitude_izin' => 'decimal:8',
            'tanggal_pengajuan' => 'datetime',
            'tanggal_verifikasi' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'data_input' => 'array',
        ];
    }

    /**
     * Get computed workflow classification from linked Jenis Izin.
     */
    public function getKlasifikasiAttribute(): string
    {
        return $this->jenisIzin?->klasifikasi_label ?? 'Tanpa Rekomendasi & Tanpa Survey';
    }

    /**
     * Get template category for certificate formatting.
     * Categories: 'kesehatan', 'bangunan', 'reklame', 'umum'
     */
    public function getTemplateCategoryAttribute(): string
    {
        $namaIzin = strtolower($this->jenisIzin?->nama ?? '');
        $slugIzin = strtolower($this->jenisIzin?->slug ?? '');
        $namaOpd = strtolower($this->jenisIzin?->opd?->nama ?? '');
        $namaUsaha = strtolower($this->nama_usaha ?? '');

        // 1. Kategori Kesehatan (SIP Dokter/Bidan/Perawat/ATLM/Farmasi/Klinik/Apotek)
        if (
            str_contains($namaIzin, 'praktik') ||
            str_contains($namaIzin, 'praktek') ||
            str_contains($namaIzin, 'sip') ||
            str_contains($namaIzin, 'atlm') ||
            str_contains($namaIzin, 'dokter') ||
            str_contains($namaIzin, 'bidan') ||
            str_contains($namaIzin, 'perawat') ||
            str_contains($namaIzin, 'kesehatan') ||
            str_contains($namaIzin, 'apotek') ||
            str_contains($namaIzin, 'klinik') ||
            str_contains($namaOpd, 'kesehatan') ||
            str_contains($slugIzin, 'dokter') ||
            str_contains($slugIzin, 'klinik')
        ) {
            return 'kesehatan';
        }

        // 2. Kategori Persetujuan Bangunan Gedung (PBG / SLF)
        if (
            str_contains($namaIzin, 'bangunan') ||
            str_contains($namaIzin, 'gedung') ||
            str_contains($namaIzin, 'pbg') ||
            str_contains($namaIzin, 'slf') ||
            str_contains($namaIzin, 'imb') ||
            str_contains($namaOpd, 'pekerjaan umum')
        ) {
            return 'bangunan';
        }

        // 3. Kategori Penyelenggaraan Reklame
        if (
            str_contains($namaIzin, 'reklame') ||
            str_contains($namaIzin, 'billboard') ||
            str_contains($namaIzin, 'baliho')
        ) {
            return 'reklame';
        }

        // 4. Default: Izin Usaha / Operasional Umum
        return 'umum';
    }

    public function getKategoriTemplateAttribute(): string
    {
        return $this->template_category;
    }

    /**
     * Get health profession title if applicable.
     */
    public function getProfesiKesehatanAttribute(): string
    {
        $haystack = strtolower(($this->jenisIzin?->nama ?? '').' '.($this->nama_usaha ?? ''));

        if (str_contains($haystack, 'atlm') || str_contains($haystack, 'laboratorium')) {
            return 'Ahli Teknologi Laboratorium Medik';
        }
        if (str_contains($haystack, 'dokter spesialis')) {
            return 'Dokter Spesialis';
        }
        if (str_contains($haystack, 'dokter gigi')) {
            return 'Dokter Gigi';
        }
        if (str_contains($haystack, 'dokter')) {
            return 'Dokter';
        }
        if (str_contains($haystack, 'bidan')) {
            return 'Bidan';
        }
        if (str_contains($haystack, 'perawat')) {
            return 'Perawat';
        }
        if (str_contains($haystack, 'apoteker') || str_contains($haystack, 'apotek')) {
            return 'Apoteker';
        }

        return 'Tenaga Kesehatan';
    }

    /**
     * Get acronym for Health Practice Permit (SIP).
     */
    public function getSingkatanSipAttribute(): string
    {
        $profesi = $this->profesi_kesehatan;

        return match ($profesi) {
            'Ahli Teknologi Laboratorium Medik' => 'SIP-ATLM',
            'Dokter' => 'SIP-D',
            'Dokter Gigi' => 'SIP-DG',
            'Dokter Spesialis' => 'SIP-DS',
            'Bidan' => 'SIPB',
            'Perawat' => 'SIPP',
            'Apoteker' => 'SIPA',
            default => 'SIP',
        };
    }

    /**
     * Get health professional organization.
     */
    public function getOrganisasiProfesiAttribute(): string
    {
        $profesi = $this->profesi_kesehatan;

        return match ($profesi) {
            'Ahli Teknologi Laboratorium Medik' => 'Persatuan Ahli Teknologi Laboratorium Medik Indonesia (PATELKI)',
            'Dokter', 'Dokter Spesialis' => 'Ikatan Dokter Indonesia (IDI)',
            'Dokter Gigi' => 'Persatuan Dokter Gigi Indonesia (PDGI)',
            'Bidan' => 'Ikatan Bidan Indonesia (IBI)',
            'Perawat' => 'Persatuan Perawat Nasional Indonesia (PPNI)',
            'Apoteker' => 'Ikatan Apoteker Indonesia (IAI)',
            default => 'Organisasi Profesi Terkait',
        };
    }

    /**
     * Get the applicant user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the jenis izin.
     */
    public function jenisIzin(): BelongsTo
    {
        return $this->belongsTo(JenisIzin::class);
    }

    /**
     * Get uploaded documents for this permohonan.
     */
    public function dokumenPermohonan(): HasMany
    {
        return $this->hasMany(DokumenPermohonan::class);
    }

    /**
     * Get rekomendasi teknis for this permohonan.
     */
    public function rekomendasiTeknis(): HasMany
    {
        return $this->hasMany(RekomendasiTeknis::class);
    }

    /**
     * Get survey lapangan records for this permohonan.
     */
    public function surveyLapangan(): HasMany
    {
        return $this->hasMany(SurveyLapangan::class);
    }

    /**
     * Get audit trail history for this permohonan.
     */
    public function riwayatPermohonan(): HasMany
    {
        return $this->hasMany(RiwayatPermohonan::class)->latest('created_at');
    }

    /**
     * Get issued permit certificate.
     */
    public function izinTerbit(): HasOne
    {
        return $this->hasOne(IzinTerbit::class);
    }
}
