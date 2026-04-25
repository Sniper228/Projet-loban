<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\LegalDocument;
use App\Models\User;

class LegalDocumentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkContextPermission('view-any legal-document');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, LegalDocument $legaldocument): bool
    {
        return $user->checkContextPermission('view legal-document');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create legal-document');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, LegalDocument $legaldocument): bool
    {
        return $user->checkContextPermission('update legal-document');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LegalDocument $legaldocument): bool
    {
        return $user->checkContextPermission('delete legal-document');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any legal-document');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, LegalDocument $legaldocument): bool
    {
        return $user->checkContextPermission('restore legal-document');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any legal-document');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, LegalDocument $legaldocument): bool
    {
        return $user->checkContextPermission('replicate legal-document');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder legal-document');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, LegalDocument $legaldocument): bool
    {
        return $user->checkContextPermission('force-delete legal-document');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any legal-document');
    }
}
