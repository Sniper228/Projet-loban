<?php
namespace App\Observers;

use App\Events\TransportAccepted;
use App\Events\TransportCanceled;
use App\Events\TransportCompleted;
use App\Events\TransportStarted;
use App\Models\Transport;

class TransportObserver
{
    /**
     * Handle the Transport "created" event.
     */
    public function created(Transport $transport): void
    {
        //
    }

    /**
     * Handle the Transport "updated" event.
     */
    public function updated(Transport $transport): void
    {
        if ($transport->wasChanged('status')) {
            match ($transport->status) {
                'accepted' => event(new TransportAccepted($transport)),
                'in progress' => event(new TransportStarted($transport)),
                'completed' => event(new TransportCompleted($transport)),
                'canceled' => event(new TransportCanceled($transport)),
                default => null
            };
        }
    }

    /**
     * Handle the Transport "deleted" event.
     */
    public function deleted(Transport $transport): void
    {
        //
    }

    /**
     * Handle the Transport "restored" event.
     */
    public function restored(Transport $transport): void
    {
        //
    }

    /**
     * Handle the Transport "force deleted" event.
     */
    public function forceDeleted(Transport $transport): void
    {
        //
    }
}
