<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VendorWelcomeNotification extends Notification
{
    use Queueable;

    public function __construct(public string $password)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your vendor account is ready')
            ->greeting('Hello '.$notifiable->name.'!')
            ->line('Your vendor account has been created. Use these details to sign in.')
            ->line('Login email: '.$notifiable->email)
            ->line('Password: '.$this->password)
            ->action('Login', route('login'))
            ->line('After login you will open your vendor dashboard.');
    }
}
