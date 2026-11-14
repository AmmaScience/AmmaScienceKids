<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public string $token)
    {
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
        $email = method_exists($notifiable, 'getEmailForPasswordReset')
            ? $notifiable->getEmailForPasswordReset()
            : $notifiable->email;

        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $email,
        ]);

        $expire = (int) config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->subject('Permintaan Reset Kata Sandi - Amma Science Kids')
            ->greeting('Halo' . (! empty($notifiable->name) ? ', ' . $notifiable->name : '') . '!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Amma Science Kids Anda.')
            ->action('Atur Ulang Kata Sandi', $url)
            ->line("Tautan ini hanya berlaku selama {$expire} menit.")
            ->line('Jika Anda tidak merasa meminta pengaturan ulang kata sandi, Anda dapat mengabaikan email ini dengan aman.')
            ->salutation("Salam hangat,\nTim Amma Science Kids");
    }
}
