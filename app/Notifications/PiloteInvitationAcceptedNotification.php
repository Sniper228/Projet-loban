<?php

namespace App\Notifications;

use App\Models\PiloteInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PiloteInvitationAcceptedNotification extends Notification implements ShouldQueue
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
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $piloteName = $this->invitation->pilote ? $this->invitation->pilote->full_name : 'Un pilote';
        
        return (new MailMessage)
            ->subject('Invitation acceptée')
            ->greeting('Bonjour,')
            ->line("**{$piloteName}** a accepté votre invitation à rejoindre votre compagnie.")
            ->action('Voir les pilotes', url('/pilotes'))
            ->line('Merci !');
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase($notifiable): array
    {
        $piloteName = $this->invitation->pilote ? $this->invitation->pilote->full_name : 'Un pilote';
        $piloteCode = $this->invitation->pilote ? $this->invitation->pilote->code : null;
        
        return [
            'type' => 'pilote_invitation_accepted',
            'title' => 'Invitation acceptée',
            'message' => "{$piloteName} a accepté votre invitation à rejoindre votre compagnie.",
            'invitation_id' => $this->invitation->id,
            'pilote_id' => $this->invitation->pilote_id,
            'pilote_name' => $piloteName,
            'pilote_code' => $piloteCode,
            'accepted_at' => $this->invitation->accepted_at->toISOString(),
            'action_url' => '/pilotes',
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

