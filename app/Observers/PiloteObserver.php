<?php

namespace App\Observers;

use App\Models\Pilote;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class PiloteObserver implements ShouldHandleEventsAfterCommit
{
    /**
     * Handle the Pilote "created" event.
     */
    public function created(Pilote $pilote): void
    {
        // Notification::make()
        //     ->success()
        //     ->title('Nouveau pilote ' . $pilote->full_name . ' de la compagnie ' . $pilote->company->name . 'Enregistré')
        //     ->sendToDatabase(User::whereHas('roles', function ($q) {
        //         $q->where('name', 'super admin')->get();
        //     }));
    }

    /**
     * Handle the Pilote "updated" event.
     */
    public function updated(Pilote $pilote): void
    {
        //
    }

    /**
     * Handle the Pilote "deleted" event.
     */
    public function deleted(Pilote $pilote): void
    {
        //
    }

    /**
     * Handle the Pilote "restored" event.
     */
    public function restored(Pilote $pilote): void
    {
        //
    }

    /**
     * Handle the Pilote "force deleted" event.
     */
    public function forceDeleted(Pilote $pilote): void
    {
        //
    }
}
