<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    /**
     * Correo de recuperación con el diseño propio de VigiFact en lugar del
     * template genérico de Laravel.
     */
    public function toMail($notifiable): MailMessage
    {
        $minutos = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

        return (new MailMessage)
            ->subject('Restablece tu contraseña · VigiFact')
            ->view('mail.reset-password', [
                'url' => $this->resetUrl($notifiable),
                'nombre' => $notifiable->name ?? '',
                'expira' => $minutos,
            ]);
    }
}
