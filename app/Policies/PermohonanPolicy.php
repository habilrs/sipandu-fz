<?php

namespace App\Policies;

use App\Models\Permohonan;
use App\Models\User;

class PermohonanPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isPemohon()
            || $user->isOpd()
            || $user->isPetugas()
            || $user->isAdmin()
            || $user->isSuperAdmin()
            || $user->isKabid()
            || $user->isKadis();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Permohonan $permohonan): bool
    {
        if ($user->isPemohon()) {
            return (int) $permohonan->user_id === (int) $user->id;
        }

        if ($user->isOpd()) {
            return $user->opd_id !== null
                && (int) $user->opd_id === (int) $permohonan->jenisIzin?->opd_id;
        }

        return $user->isAdmin()
            || $user->isPetugas()
            || $user->isSuperAdmin()
            || $user->isKabid()
            || $user->isKadis();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isPemohon();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Permohonan $permohonan): bool
    {
        if ($user->isPemohon()) {
            return (int) $permohonan->user_id === (int) $user->id
                && in_array($permohonan->status, ['Diajukan', 'Perlu Revisi Dokumen'], true);
        }

        return ($permohonan->status === 'Pengecekan Akhir' && ($user->isAdmin() || $user->isSuperAdmin()))
            || ($permohonan->status === 'Approval Kabid' && $user->isKabid())
            || (in_array($permohonan->status, ['Menunggu Tanda Tangan Kepala Dinas', 'Menunggu TTE Kepala Dinas'], true) && $user->isKadis());
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Permohonan $permohonan): bool
    {
        return $user->isPemohon()
            && (int) $permohonan->user_id === (int) $user->id
            && in_array($permohonan->status, ['Diajukan', 'Perlu Revisi Dokumen'], true);
    }

    public function viewDocuments(User $user, Permohonan $permohonan): bool
    {
        return $this->view($user, $permohonan);
    }

    public function viewTechnicalRecommendation(User $user, Permohonan $permohonan): bool
    {
        return ! $user->isPetugas() && $this->view($user, $permohonan);
    }

    public function uploadRecommendation(User $user, Permohonan $permohonan): bool
    {
        if (! $user->isOpd() || $user->opd_id === null || (int) $user->opd_id !== (int) $permohonan->jenisIzin?->opd_id) {
            return false;
        }

        $latestRecommendation = $permohonan->rekomendasiTeknis()->latest()->first();

        return $permohonan->status === 'Survei Lapangan'
            || ($permohonan->status === 'Pengecekan Akhir' && ! $latestRecommendation?->file_rekomendasi);
    }

    public function submitSurvey(User $user, Permohonan $permohonan): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        $jenisIzin = $permohonan->jenisIzin;

        return $user->isOpd()
            && $user->opd_id !== null
            && $jenisIzin?->opd_id !== null
            && $jenisIzin->opd !== null
            && (int) $user->opd_id === (int) $jenisIzin->opd_id;
    }

    public function reviewAdministration(User $user, Permohonan $permohonan): bool
    {
        return ($user->isAdmin() || $user->isSuperAdmin())
            && in_array($permohonan->status, ['Diajukan', 'Perlu Revisi Dokumen'], true);
    }

    public function createDraft(User $user, Permohonan $permohonan): bool
    {
        return ($user->isAdmin() || $user->isSuperAdmin())
            && $permohonan->status === 'Pengecekan Akhir';
    }

    public function approveDraft(User $user, Permohonan $permohonan): bool
    {
        return $user->isKabid()
            && $permohonan->status === 'Approval Kabid'
            && $permohonan->izinTerbit !== null
            && ! $permohonan->izinTerbit->hasSignature();
    }

    public function sign(User $user, Permohonan $permohonan): bool
    {
        return $user->isKadis()
            && in_array($permohonan->status, ['Menunggu Tanda Tangan Kepala Dinas', 'Menunggu TTE Kepala Dinas'], true)
            && $permohonan->izinTerbit !== null
            && ! $permohonan->izinTerbit->hasSignature();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Permohonan $permohonan): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Permohonan $permohonan): bool
    {
        return false;
    }
}
