<?php

namespace App\Policies;

use App\Models\Transport;
use App\Models\User;

class TransportPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {

        return $user->checkContextPermission('view-any transport');

    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Transport $transport): bool
    {
        return $user->checkContextPermission('view transport');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkContextPermission('create transport');
    }

    /**
     * Determine whether the user can update the model.
     */
    // public function update(User $user, Transport $transport): bool
    // {
    //     if ($user->checkContextPermission('update transport')) {
    //         return true;
    //     }
    //     if ($user->hasRole('user') || $user->hasRole('pilote')) {
    //         return $transport->pilote_id === ($user->pilote->id ?? null);
    //     }

    //     return false;
    // }
    public function update(User $user, Transport $transport): bool
    {
        // Super-admin ou permission spéciale
        if ($user->checkContextPermission('update transport')) {
            return true;
        }

        // Client propriétaire (peut annuler)
        if ($user->hasRole('user') && $transport->customer_id === $user->id) {
            return true;
        }

        // Pilote assigné
        if ($user->hasRole('pilote') && $transport->pilote_id === ($user->pilote->id ?? null)) {
            return true;
        }

        return false;
    }

    // public function cancel(User $user, Transport $transport): bool
    // {
    //     return $user->checkContextPermission('update transport')
    //         || $transport->customer_id === $user->id;
    // }

    // public function accept(User $user, Transport $transport): bool
    // {
    //     return $user->hasRole('pilote')
    //         && $transport->pilote_id === null
    //         && in_array($transport->status, ['pending', 'searching']);
    // }

    // public function complete(User $user, Transport $transport): bool
    // {
    //     return $user->hasRole('pilote')
    //         && $transport->pilote_id === ($user->pilote->id ?? null)
    //         && $transport->status === 'in_progress';
    // }
    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Transport $transport): bool
    {
        return $user->checkContextPermission('delete transport');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkContextPermission('delete-any transport');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Transport $transport): bool
    {
        return $user->checkContextPermission('restore transport');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkContextPermission('restore-any transport');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Transport $transport): bool
    {
        return $user->checkContextPermission('replicate transport');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkContextPermission('reorder transport');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Transport $transport): bool
    {
        return $user->checkContextPermission('force-delete transport');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkContextPermission('force-delete-any transport');
    }


     public function accept(User $user, Transport $transport): bool
    {
        if (!$user->pilote) {
            return false;
        }
        if ($transport->status !== 'pending') {
            return false;
        }
        return $user->pilote->company_id === $transport->company_id;
    }

    public function start(User $user, Transport $transport): bool
    {
        if (!$user->pilote || $user->pilote->id !== $transport->pilote_id) {
            return false;
        }
        return $transport->status === 'accepted';
    }

    public function complete(User $user, Transport $transport): bool
    {
        // Seul le pilote assigné peut terminer
        if (!$user->pilote || $user->pilote->id !== $transport->pilote_id) {
            return false;
        }

        // Le transport doit être en cours
        return $transport->status === 'in_progress';
    }

    public function cancel(User $user, Transport $transport): bool
    {
        if ($user->id === $transport->customer_id) {
            return in_array($transport->status, ['pending', 'accepted']);
        }

        // Le pilote assigné peut annuler
        if ($user->pilote && $user->pilote->id === $transport->pilote_id) {
            return in_array($transport->status, ['accepted', 'in_progress']);
        }

        // Admin de la company peut annuler
        if ($user->company && $user->company->id === $transport->company_id) {
            return $transport->status !== 'completed';
        }

        return false;
    }
}
