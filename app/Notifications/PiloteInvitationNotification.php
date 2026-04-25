<?php

namespace App\Notifications;

use App\Models\PiloteInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PiloteInvitationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $invitation;

    public function __construct(PiloteInvitation $invitation)
    {
        $this->invitation = $invitation;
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
        $companyName = $this->invitation->company->name ?? 'Une compagnie';
        
        return (new MailMessage)
            ->subject('Invitation à rejoindre une compagnie')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line("Vous avez reçu une invitation de la compagnie **{$companyName}**.")
            ->when($this->invitation->message, function ($mail) {
                return $mail->line($this->invitation->message);
            })
            ->action('Voir l\'invitation', url('/invitations/' . $this->invitation->token))
            ->line('Vous avez 7 jours pour accepter cette invitation.')
            ->line('Merci !');
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase($notifiable): array
    {
        $companyName = $this->invitation->company->name ?? 'Une compagnie';
        
        return [
            'type' => 'pilote_invitation',
            'title' => 'Nouvelle invitation',
            'message' => "Vous avez reçu une invitation de la compagnie {$companyName}.",
            'invitation_id' => $this->invitation->id,
            'invitation_token' => $this->invitation->token,
            'company_id' => $this->invitation->company_id,
            'company_name' => $companyName,
            'company_logo' => $this->invitation->company->getFirstMediaUrl('company_logo'),
            'message_text' => $this->invitation->message,
            'expires_at' => $this->invitation->expires_at->toISOString(),
            'sent_at' => $this->invitation->created_at->toISOString(),
            'action_url' => '/invitations/' . $this->invitation->token,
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

