<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword implements ShouldQueue
{
    use Queueable;

    /**
     * El correo se envía en segundo plano: la pantalla de recuperación
     * responde al instante. Se despacha después del commit para que el token
     * ya esté guardado cuando el worker procese el envío.
     */
    public function __construct(#[\SensitiveParameter] $token)
    {
        parent::__construct($token);
        $this->afterCommit();
    }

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
