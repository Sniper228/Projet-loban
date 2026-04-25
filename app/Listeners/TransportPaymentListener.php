<?php

namespace App\Listeners;

use App\Events\TransportCompleted;
use App\Http\Services\TransportPaymentFactory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class TransportPaymentListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TransportCompleted $event): void
    {
        $processor = TransportPaymentFactory::make($event->transport);
        $processor->handle($event->transport);
    }
}
