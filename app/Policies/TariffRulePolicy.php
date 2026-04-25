<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\TariffRule;
use App\Models\User;

class TariffRulePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any tariff-rule');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TariffRule $tariffrule): bool
    {
        return $user->checkContextPermission('view tariff-rule');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create tariff-rule');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TariffRule $tariffrule): bool
    {
        return $user->checkContextPermission('update tariff-rule');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TariffRule $tariffrule): bool
    {
        return $user->checkContextPermission('delete tariff-rule');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any tariff-rule');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TariffRule $tariffrule): bool
    {
        return $user->checkContextPermission('restore tariff-rule');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any tariff-rule');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, TariffRule $tariffrule): bool
    {
        return $user->checkContextPermission('replicate tariff-rule');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder tariff-rule');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TariffRule $tariffrule): bool
    {
        return $user->checkContextPermission('force-delete tariff-rule');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any tariff-rule');
    }
}
