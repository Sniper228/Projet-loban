<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\AgencyVehicleSetting;
use App\Models\User;

class AgencyVehicleSettingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any agency-vehicle-setting');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, AgencyVehicleSetting $agencyvehiclesetting): bool
    {
        return $user->checkContextPermission('view agency-vehicle-setting');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create agency-vehicle-setting');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AgencyVehicleSetting $agencyvehiclesetting): bool
    {
        return $user->checkContextPermission('update agency-vehicle-setting');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AgencyVehicleSetting $agencyvehiclesetting): bool
    {
        return $user->checkContextPermission('delete agency-vehicle-setting');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any agency-vehicle-setting');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, AgencyVehicleSetting $agencyvehiclesetting): bool
    {
        return $user->checkContextPermission('restore agency-vehicle-setting');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any agency-vehicle-setting');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, AgencyVehicleSetting $agencyvehiclesetting): bool
    {
        return $user->checkContextPermission('replicate agency-vehicle-setting');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder agency-vehicle-setting');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, AgencyVehicleSetting $agencyvehiclesetting): bool
    {
        return $user->checkContextPermission('force-delete agency-vehicle-setting');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any agency-vehicle-setting');
    }
}
