<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'opd_id',
        'name',
        'email',
        'phone',
        'password',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'foto',
        'tanda_tangan',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'tanggal_lahir' => 'date',
        ];
    }

    /**
     * Get the user's role.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the user's OPD.
     */
    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    /**
     * Get permohonan submitted by this user.
     */
    public function permohonan(): HasMany
    {
        return $this->hasMany(Permohonan::class);
    }

    /**
     * Get notifications for this user.
     */
    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    /**
     * Check if user is Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role?->name === 'Super Admin';
    }

    /**
     * Check if user is Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role?->name === 'Admin';
    }

    /**
     * Check if user is Petugas DPMPTSP.
     */
    public function isPetugas(): bool
    {
        return $this->role?->name === 'Petugas';
    }

    /**
     * Check if user is OPD Teknis.
     */
    public function isOpd(): bool
    {
        return $this->role?->name === 'OPD';
    }

    /**
     * Check if user is Kepala Bidang.
     */
    public function isKabid(): bool
    {
        return $this->role?->name === 'Kepala Bidang';
    }

    /**
     * Check if user is Kepala Dinas.
     */
    public function isKadis(): bool
    {
        return $this->role?->name === 'Kepala Dinas';
    }

    /**
     * Check if user is Pemohon.
     */
    public function isPemohon(): bool
    {
        return $this->role?->name === 'Pemohon';
    }
}
