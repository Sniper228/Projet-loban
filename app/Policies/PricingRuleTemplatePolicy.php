<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\PricingRuleTemplate;
use App\Models\User;

class PricingRuleTemplatePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any pricing-rule-template');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PricingRuleTemplate $pricingruletemplate): bool
    {
        return $user->checkContextPermission('view pricing-rule-template');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create pricing-rule-template');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PricingRuleTemplate $pricingruletemplate): bool
    {
        return $user->checkContextPermission('update pricing-rule-template');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PricingRuleTemplate $pricingruletemplate): bool
    {
        return $user->checkContextPermission('delete pricing-rule-template');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any pricing-rule-template');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PricingRuleTemplate $pricingruletemplate): bool
    {
        return $user->checkContextPermission('restore pricing-rule-template');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any pricing-rule-template');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, PricingRuleTemplate $pricingruletemplate): bool
    {
        return $user->checkContextPermission('replicate pricing-rule-template');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder pricing-rule-template');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PricingRuleTemplate $pricingruletemplate): bool
    {
        return $user->checkContextPermission('force-delete pricing-rule-template');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any pricing-rule-template');
    }
}
