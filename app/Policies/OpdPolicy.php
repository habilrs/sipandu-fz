<?php

namespace App\Policies;

use App\Models\Opd;
use App\Models\User;

class OpdPolicy
{
    public function create(User $user): bool
    {
        return $user->can('manage-opd');
    }

    public function update(User $user, Opd $opd): bool
    {
        return $user->can('manage-opd');
    }

    public function delete(User $user, Opd $opd): bool
    {
        return $user->can('manage-opd');
    }
}
