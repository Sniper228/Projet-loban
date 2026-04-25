<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\WithdrawalRequest;
use App\Models\User;

class WithdrawalRequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any withdrawal-request');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WithdrawalRequest $withdrawalrequest): bool
    {
        return $user->checkContextPermission('view withdrawal-request');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create withdrawal-request');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WithdrawalRequest $withdrawalrequest): bool
    {
        return $user->checkContextPermission('update withdrawal-request');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WithdrawalRequest $withdrawalrequest): bool
    {
        return $user->checkContextPermission('delete withdrawal-request');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any withdrawal-request');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WithdrawalRequest $withdrawalrequest): bool
    {
        return $user->checkContextPermission('restore withdrawal-request');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any withdrawal-request');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, WithdrawalRequest $withdrawalrequest): bool
    {
        return $user->checkContextPermission('replicate withdrawal-request');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder withdrawal-request');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WithdrawalRequest $withdrawalrequest): bool
    {
        return $user->checkContextPermission('force-delete withdrawal-request');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any withdrawal-request');
    }
}
