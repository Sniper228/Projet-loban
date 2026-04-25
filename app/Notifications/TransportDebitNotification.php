<?php

namespace App\Notifications;

use App\Models\Transport;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class TransportDebitNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $transport;
    protected $amount;
    protected $companyName;

    public function __construct(Transport $transport, $amount, $companyName)
    {
        $this->transport = $transport;
        $this->amount = $amount;
        $this->companyName = $companyName;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['database']; // Vous pouvez ajouter 'mail', 'sms', etc.
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Débit de votre portefeuille - Transport')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Votre portefeuille a été débité pour votre course.')
            ->line('**Montant débité :** ' . number_format($this->amount, 2) . ' FCFA')
            ->line('**Entreprise :** ' . $this->companyName)
            ->line('**Destination :** ' . $this->transport->arrival_address)
            ->line('**Date :** ' . $this->transport->created_at->format('d/m/Y à H:i'))
            ->action('Voir mes transports', url('/transports'))
            ->line('Merci de nous faire confiance !');
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'transport_debit',
            'title' => 'Débit de portefeuille',
            'message' => "Votre portefeuille a été débité de " . number_format($this->amount, 2) . " FCFA pour votre course vers " . $this->transport->arrival_address,
            'amount' => $this->amount,
            'company_name' => $this->companyName,
            'transport_id' => $this->transport->id,
            'transport_destination' => $this->transport->arrival_address,
            'transport_date' => $this->transport->created_at->toISOString(),
        ];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
