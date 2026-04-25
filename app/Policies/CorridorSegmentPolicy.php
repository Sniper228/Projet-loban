<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\CorridorSegment;
use App\Models\User;

class CorridorSegmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any corridor-segment');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CorridorSegment $corridorsegment): bool
    {
        return $user->checkContextPermission('view corridor-segment');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create corridor-segment');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CorridorSegment $corridorsegment): bool
    {
        return $user->checkContextPermission('update corridor-segment');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CorridorSegment $corridorsegment): bool
    {
        return $user->checkContextPermission('delete corridor-segment');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any corridor-segment');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CorridorSegment $corridorsegment): bool
    {
        return $user->checkContextPermission('restore corridor-segment');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any corridor-segment');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, CorridorSegment $corridorsegment): bool
    {
        return $user->checkContextPermission('replicate corridor-segment');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder corridor-segment');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CorridorSegment $corridorsegment): bool
    {
        return $user->checkContextPermission('force-delete corridor-segment');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any corridor-segment');
    }
}
