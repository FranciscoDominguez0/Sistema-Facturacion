<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'last_login_at', 'activo', 'avatar_path'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function vendedor()
    {
        return $this->hasOne(Vendedor::class);
    }

    /**
     * Facturas emitidas por este usuario (como vendedor).
     */
    public function facturas(): HasMany
    {
        return $this->hasMany(Factura::class, 'vendedor_id');
    }

    /**
     * Gastos registrados por este usuario.
     */
    public function gastosRegistrados(): HasMany
    {
        return $this->hasMany(Gasto::class, 'registrado_por');
    }

    /**
     * Usa el correo de recuperación con el diseño propio de VigiFact en vez
     * del template por defecto de Laravel.
     */
    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
