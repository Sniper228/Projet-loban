<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\VehicleAssignment;
use App\Models\User;

class VehicleAssignmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any vehicle-assignment');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, VehicleAssignment $vehicleassignment): bool
    {
        return $user->checkContextPermission('view vehicle-assignment');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create vehicle-assignment');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, VehicleAssignment $vehicleassignment): bool
    {
        return $user->checkContextPermission('update vehicle-assignment');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, VehicleAssignment $vehicleassignment): bool
    {
        return $user->checkContextPermission('delete vehicle-assignment');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any vehicle-assignment');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, VehicleAssignment $vehicleassignment): bool
    {
        return $user->checkContextPermission('restore vehicle-assignment');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any vehicle-assignment');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, VehicleAssignment $vehicleassignment): bool
    {
        return $user->checkContextPermission('replicate vehicle-assignment');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder vehicle-assignment');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, VehicleAssignment $vehicleassignment): bool
    {
        return $user->checkContextPermission('force-delete vehicle-assignment');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any vehicle-assignment');
    }
}
