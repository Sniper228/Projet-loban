<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\CountryOperator;
use App\Models\User;

class CountryOperatorPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any country-operator');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CountryOperator $countryoperator): bool
    {
        return $user->checkContextPermission('view country-operator');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create country-operator');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CountryOperator $countryoperator): bool
    {
        return $user->checkContextPermission('update country-operator');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CountryOperator $countryoperator): bool
    {
        return $user->checkContextPermission('delete country-operator');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any country-operator');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CountryOperator $countryoperator): bool
    {
        return $user->checkContextPermission('restore country-operator');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any country-operator');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, CountryOperator $countryoperator): bool
    {
        return $user->checkContextPermission('replicate country-operator');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder country-operator');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CountryOperator $countryoperator): bool
    {
        return $user->checkContextPermission('force-delete country-operator');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any country-operator');
    }
}
