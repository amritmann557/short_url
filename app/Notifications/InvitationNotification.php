<?php

namespace App\Notifications;

use App\Models\Invitation;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class InvitationNotification extends Notification
{
    public function __construct(public Invitation $invitation) {}

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('You are invited')
            ->line('You have been invited to join a company.')
            ->action('Accept Invitation', url('/invitations/accept/'.$this->invitation->token))
            ->line('This invitation expires in 7 days.');
    }
}
