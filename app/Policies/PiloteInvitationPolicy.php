<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\PiloteInvitation;
use App\Models\User;

class PiloteInvitationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any pilote-invitation');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PiloteInvitation $piloteinvitation): bool
    {
        return $user->checkContextPermission('view pilote-invitation');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create pilote-invitation');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PiloteInvitation $piloteinvitation): bool
    {
        return $user->checkContextPermission('update pilote-invitation');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PiloteInvitation $piloteinvitation): bool
    {
        return $user->checkContextPermission('delete pilote-invitation');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any pilote-invitation');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PiloteInvitation $piloteinvitation): bool
    {
        return $user->checkContextPermission('restore pilote-invitation');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any pilote-invitation');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, PiloteInvitation $piloteinvitation): bool
    {
        return $user->checkContextPermission('replicate pilote-invitation');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder pilote-invitation');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PiloteInvitation $piloteinvitation): bool
    {
        return $user->checkContextPermission('force-delete pilote-invitation');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any pilote-invitation');
    }
}
