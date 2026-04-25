<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\AgencyPricingRule;
use App\Models\User;

class AgencyPricingRulePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any agency-pricing-rule');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, AgencyPricingRule $agencypricingrule): bool
    {
        return $user->checkContextPermission('view agency-pricing-rule');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create agency-pricing-rule');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AgencyPricingRule $agencypricingrule): bool
    {
        return $user->checkContextPermission('update agency-pricing-rule');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AgencyPricingRule $agencypricingrule): bool
    {
        return $user->checkContextPermission('delete agency-pricing-rule');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any agency-pricing-rule');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, AgencyPricingRule $agencypricingrule): bool
    {
        return $user->checkContextPermission('restore agency-pricing-rule');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any agency-pricing-rule');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, AgencyPricingRule $agencypricingrule): bool
    {
        return $user->checkContextPermission('replicate agency-pricing-rule');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder agency-pricing-rule');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, AgencyPricingRule $agencypricingrule): bool
    {
        return $user->checkContextPermission('force-delete agency-pricing-rule');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any agency-pricing-rule');
    }
}
