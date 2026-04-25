<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Corridor;
use App\Models\User;

class CorridorPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any corridor');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Corridor $corridor): bool
    {
        return $user->checkContextPermission('view corridor');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create corridor');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Corridor $corridor): bool
    {
        return $user->checkContextPermission('update corridor');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Corridor $corridor): bool
    {
        return $user->checkContextPermission('delete corridor');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any corridor');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Corridor $corridor): bool
    {
        return $user->checkContextPermission('restore corridor');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any corridor');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Corridor $corridor): bool
    {
        return $user->checkContextPermission('replicate corridor');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder corridor');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Corridor $corridor): bool
    {
        return $user->checkContextPermission('force-delete corridor');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any corridor');
    }
}
