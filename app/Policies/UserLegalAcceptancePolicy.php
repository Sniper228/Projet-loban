<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\UserLegalAcceptance;
use App\Models\User;

class UserLegalAcceptancePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any user-legal-acceptance');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, UserLegalAcceptance $userlegalacceptance): bool
    {
        return $user->checkContextPermission('view user-legal-acceptance');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create user-legal-acceptance');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserLegalAcceptance $userlegalacceptance): bool
    {
        return $user->checkContextPermission('update user-legal-acceptance');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserLegalAcceptance $userlegalacceptance): bool
    {
        return $user->checkContextPermission('delete user-legal-acceptance');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any user-legal-acceptance');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserLegalAcceptance $userlegalacceptance): bool
    {
        return $user->checkContextPermission('restore user-legal-acceptance');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any user-legal-acceptance');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, UserLegalAcceptance $userlegalacceptance): bool
    {
        return $user->checkContextPermission('replicate user-legal-acceptance');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder user-legal-acceptance');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserLegalAcceptance $userlegalacceptance): bool
    {
        return $user->checkContextPermission('force-delete user-legal-acceptance');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any user-legal-acceptance');
    }
}
