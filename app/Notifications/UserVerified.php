<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserVerified extends Notification
{


    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Verification Successful')
            ->greeting("Hello {$notifiable->name},")
            ->line('Your account has been successfully verified.')
            ->line('You can now log in and use all features.')
            ->salutation('Best regards, Support Team');
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'Verification Successful',
            'message' => 'Your account has been successfully verified.',
            'type' => 'success',
        ];
    }
}
