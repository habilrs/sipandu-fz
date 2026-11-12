<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function create(User $viewer): bool
    {
        return $viewer->can('manage-users');
    }

    public function update(User $viewer, User $subject): bool
    {
        return (int) $viewer->id === (int) $subject->id || $viewer->can('manage-users');
    }

    public function delete(User $viewer, User $subject): bool
    {
        return $viewer->can('manage-users') && (int) $viewer->id !== (int) $subject->id;
    }

    public function toggleActive(User $viewer, User $subject): bool
    {
        return $this->delete($viewer, $subject);
    }

    public function viewPhoto(User $viewer, User $subject): bool
    {
        return (int) $viewer->id === (int) $subject->id || $viewer->can('manage-users');
    }
}
