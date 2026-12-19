<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** The "reset your password" email for a storefront customer. */
class CustomerResetPassword extends Notification
{
    public function __construct(public string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $store = setting('store_name', 'dooo');
        $url = route('account.password.reset', ['token' => $this->token, 'email' => $notifiable->email]);
        $minutes = config('auth.passwords.customers.expire', 60);

        return (new MailMessage)
            ->subject("Reset your {$store} password")
            ->greeting('Hello '.str($notifiable->name)->before(' ').',')
            ->line("We received a request to reset the password for your {$store} account ({$notifiable->phone}).")
            ->action('Choose a new password', $url)
            ->line("This link works for {$minutes} minutes and can be used once.")
            ->line('If you did not ask for this, you can ignore this email. Your password will not change.')
            ->salutation("— {$store}, ".setting('tagline', 'Fashionably Elegant'));
    }
}
