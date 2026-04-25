<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\PaymentOperator;
use App\Models\User;

class PaymentOperatorPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any payment-operator');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PaymentOperator $paymentoperator): bool
    {
        return $user->checkContextPermission('view payment-operator');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create payment-operator');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PaymentOperator $paymentoperator): bool
    {
        return $user->checkContextPermission('update payment-operator');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PaymentOperator $paymentoperator): bool
    {
        return $user->checkContextPermission('delete payment-operator');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any payment-operator');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PaymentOperator $paymentoperator): bool
    {
        return $user->checkContextPermission('restore payment-operator');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any payment-operator');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, PaymentOperator $paymentoperator): bool
    {
        return $user->checkContextPermission('replicate payment-operator');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder payment-operator');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PaymentOperator $paymentoperator): bool
    {
        return $user->checkContextPermission('force-delete payment-operator');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any payment-operator');
    }
}
