<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\PhoneOtp;
use App\Models\User;

class PhoneOtpPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any phone-otp');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PhoneOtp $phoneotp): bool
    {
        return $user->checkContextPermission('view phone-otp');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create phone-otp');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PhoneOtp $phoneotp): bool
    {
        return $user->checkContextPermission('update phone-otp');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PhoneOtp $phoneotp): bool
    {
        return $user->checkContextPermission('delete phone-otp');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any phone-otp');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PhoneOtp $phoneotp): bool
    {
        return $user->checkContextPermission('restore phone-otp');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any phone-otp');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, PhoneOtp $phoneotp): bool
    {
        return $user->checkContextPermission('replicate phone-otp');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder phone-otp');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PhoneOtp $phoneotp): bool
    {
        return $user->checkContextPermission('force-delete phone-otp');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any phone-otp');
    }
}
