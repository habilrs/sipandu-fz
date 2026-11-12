<?php

namespace App\Policies;

use App\Models\TemplateSurat;
use App\Models\User;

class TemplateSuratPolicy
{
    public function create(User $user): bool
    {
        return $user->can('manage-jenis-izin');
    }

    public function update(User $user, TemplateSurat $templateSurat): bool
    {
        return $user->can('manage-jenis-izin');
    }

    public function delete(User $user, TemplateSurat $templateSurat): bool
    {
        return $user->can('manage-jenis-izin');
    }
}
