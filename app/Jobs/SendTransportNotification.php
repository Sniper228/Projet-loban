<?php

namespace App\Jobs;

use App\Models\Transport;
use Illuminate\Bus\Queueable;
use App\Http\Services\FcmService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendTransportNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Le transport pour lequel envoyer la notification.
     *
     * @var Transport
     */
    protected $transport;

    /**
     * Les données de notification.
     * ['client_title', 'client_body', 'pilote_title', 'pilote_body', 'data']
     * @var array
     */
    protected $notificationData;

    /**
     * Créer une nouvelle instance du job.
     *
     * @param Transport $transport
     * @param array $notificationData
     * @return void
     */
    public function __construct(Transport $transport, array $notificationData)
    {
        $this->transport = $transport->load('customer', 'pilote');
        $this->notificationData = $notificationData;
    }

    /**
     * Exécuter le job.
     *
     * @param FcmService $fcmService
     * @return void
     */
    public function handle(FcmService $fcmService)
    {
        $data = $this->notificationData;
        $transport = $this->transport;

        if ($transport->customer && $transport->customer->device_token) {
            $fcmService->sendToUser(
                $transport->customer->device_token,
                $data['client_title'],
                $data['client_body'],
                [...$data['data'], 'navigate' => 'true', 'page' => 'order_details', 'id' => $transport->id,'type' => 'notification']
            );
        }

        if (isset($data['pilote_title']) && $transport->pilote && $transport->pilote->user->device_token) {
            $fcmService->sendToUser(
                $transport->pilote->user->device_token,
                $data['pilote_title'],
                $data['pilote_body'],
                [...$data['data'], 'navigate' => 'true', 'page' => 'mission', 'id' => $transport->id,'type' => 'call']
            );
        }
    }
}
