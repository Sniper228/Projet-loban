<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\DriverContract;
use App\Models\User;

class DriverContractPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any driver-contract');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DriverContract $drivercontract): bool
    {
        return $user->checkContextPermission('view driver-contract');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create driver-contract');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DriverContract $drivercontract): bool
    {
        return $user->checkContextPermission('update driver-contract');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DriverContract $drivercontract): bool
    {
        return $user->checkContextPermission('delete driver-contract');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any driver-contract');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, DriverContract $drivercontract): bool
    {
        return $user->checkContextPermission('restore driver-contract');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any driver-contract');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, DriverContract $drivercontract): bool
    {
        return $user->checkContextPermission('replicate driver-contract');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder driver-contract');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, DriverContract $drivercontract): bool
    {
        return $user->checkContextPermission('force-delete driver-contract');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any driver-contract');
    }
}
