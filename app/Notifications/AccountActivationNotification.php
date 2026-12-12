<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use App\Mail\AccountActivationMail;
use Illuminate\Support\Facades\URL;
use Illuminate\Notifications\Notification;

class AccountActivationNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $token,
    ) {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): AccountActivationMail
    {
        $url = URL::route('activation.show', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new AccountActivationMail(
            user: $notifiable,
            url: $url,
            expiresInMinutes: (int) config('auth.passwords.users.expire'),
        ))->to($notifiable->getEmailForPasswordReset());
    }
}
