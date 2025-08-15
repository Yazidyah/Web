<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewResetPasswordNotification extends Notification
{
    use Queueable;
    public $token;

    /**
     * Create a new notification instance.
     */
    public function __construct($token)
    {
        $this->token= $token;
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
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('Kamu minta reset password untuk akun yang terkait dengan email ini. Klik link di bawah untuk membuat password baru:')
                    ->action('Reset Password', url('reset-password', $this->token))
                    ->line('Link ini hanya berlaku selama 60 Menit demi keamanan akun kamu. Kalau kamu nggak minta reset password ini, abaikan saja email ini atau hubungi tim support kami kalau ada pertanyaan.')
                    ->line('Catatan: Jangan balas email ini karena ini adalah pesan otomatis.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
