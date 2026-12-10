<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class ForgotPassword extends Component
{
    public string $email = '';

    public string $status = '';

    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        try {
            $status = Password::broker()->sendResetLink(['email' => $this->email]);
        } catch (\Throwable $e) {
            // El fallo suele ser de configuración SMTP, no del usuario.
            report($e);
            $this->addError('email', 'No se pudo enviar el correo de recuperación. Revisa la configuración de correo e inténtalo de nuevo.');

            return;
        }

        if ($status === Password::RESET_THROTTLED) {
            $this->addError('email', 'Espera unos minutos antes de volver a solicitar el enlace.');

            return;
        }

        // Mensaje genérico por seguridad (User Enumeration prevention):
        // se muestra igual exista o no la cuenta.
        $this->status = 'Si el correo existe en nuestro sistema, te hemos enviado un enlace para restablecer la contraseña.';
        $this->email = '';
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
