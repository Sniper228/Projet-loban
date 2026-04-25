<?php

namespace App\Jobs;

use App\Helpers\NotificationHelper;
use App\Http\Services\FcmService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessOrderPending implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $trip;

    public function __construct($trip)
    {
        $this->trip = $trip;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $tokens = NotificationHelper::getPilotesTokensForTransport($this->trip);
        $fcm = new FcmService;
        $data = [
            'navigate' => 'true',
            'page' => 'trip',
            'id' => (string) $this->trip,
            'type' => 'call',
        ];
        $title = 'Course en attente';
        $body = 'Une nouvelle course à été lancé';
        $fcm->sendToMultipleUsers($tokens, $title, $body, $data);
    }
}
