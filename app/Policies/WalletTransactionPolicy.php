<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\WalletTransaction;
use App\Models\User;

class WalletTransactionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any wallet-transaction');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WalletTransaction $wallettransaction): bool
    {
        return $user->checkContextPermission('view wallet-transaction');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create wallet-transaction');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WalletTransaction $wallettransaction): bool
    {
        return $user->checkContextPermission('update wallet-transaction');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WalletTransaction $wallettransaction): bool
    {
        return $user->checkContextPermission('delete wallet-transaction');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any wallet-transaction');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WalletTransaction $wallettransaction): bool
    {
        return $user->checkContextPermission('restore wallet-transaction');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any wallet-transaction');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, WalletTransaction $wallettransaction): bool
    {
        return $user->checkContextPermission('replicate wallet-transaction');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder wallet-transaction');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WalletTransaction $wallettransaction): bool
    {
        return $user->checkContextPermission('force-delete wallet-transaction');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any wallet-transaction');
    }
}
