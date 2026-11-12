<?php

namespace App\Policies;

use App\Models\JenisIzin;
use App\Models\User;

class JenisIzinPolicy
{
    public function create(User $user): bool
    {
        return $user->can('manage-jenis-izin');
    }

    public function update(User $user, JenisIzin $jenisIzin): bool
    {
        return $user->can('manage-jenis-izin');
    }

    public function delete(User $user, JenisIzin $jenisIzin): bool
    {
        return $user->can('manage-jenis-izin');
    }

    public function toggleActive(User $user, JenisIzin $jenisIzin): bool
    {
        return $user->can('manage-jenis-izin');
    }
}
