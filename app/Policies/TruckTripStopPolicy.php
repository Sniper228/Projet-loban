<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\TruckTripStop;
use App\Models\User;

class TruckTripStopPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any truck-trip-stop');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TruckTripStop $trucktripstop): bool
    {
        return $user->checkContextPermission('view truck-trip-stop');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create truck-trip-stop');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TruckTripStop $trucktripstop): bool
    {
        return $user->checkContextPermission('update truck-trip-stop');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TruckTripStop $trucktripstop): bool
    {
        return $user->checkContextPermission('delete truck-trip-stop');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any truck-trip-stop');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TruckTripStop $trucktripstop): bool
    {
        return $user->checkContextPermission('restore truck-trip-stop');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any truck-trip-stop');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, TruckTripStop $trucktripstop): bool
    {
        return $user->checkContextPermission('replicate truck-trip-stop');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder truck-trip-stop');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TruckTripStop $trucktripstop): bool
    {
        return $user->checkContextPermission('force-delete truck-trip-stop');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any truck-trip-stop');
    }
}
