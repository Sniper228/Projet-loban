<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\PendingCommission;
use App\Models\User;

class PendingCommissionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any pending-commission');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PendingCommission $pendingcommission): bool
    {
        return $user->checkContextPermission('view pending-commission');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create pending-commission');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PendingCommission $pendingcommission): bool
    {
        return $user->checkContextPermission('update pending-commission');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PendingCommission $pendingcommission): bool
    {
        return $user->checkContextPermission('delete pending-commission');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any pending-commission');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PendingCommission $pendingcommission): bool
    {
        return $user->checkContextPermission('restore pending-commission');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any pending-commission');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, PendingCommission $pendingcommission): bool
    {
        return $user->checkContextPermission('replicate pending-commission');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder pending-commission');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PendingCommission $pendingcommission): bool
    {
        return $user->checkContextPermission('force-delete pending-commission');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any pending-commission');
    }
}
