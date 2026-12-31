<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordIdNotification extends Notification
{
    use Queueable;

    public function __construct(public string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Reset Password — My Daily')
            ->greeting('Halo, ' . ($notifiable->first_name ?? $notifiable->name) . '!')
            ->line('Kami menerima permintaan untuk mereset password akun My Daily milikmu.')
            ->action('Reset Password Sekarang', $url)
            ->line('Tautan reset password ini berlaku selama 60 menit.')
            ->line('Jika kamu tidak merasa meminta reset password, abaikan saja email ini.');
    }
}
