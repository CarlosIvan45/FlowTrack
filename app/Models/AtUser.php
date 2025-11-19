<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// NECESARIO para la funcionalidad de Auth:
use Illuminate\Auth\Passwords\CanResetPassword; 
use Laravel\Sanctum\HasApiTokens; 

class AtUser extends Authenticatable
{
    // Usar los traits necesarios
    use HasApiTokens, HasFactory, Notifiable, CanResetPassword;

    // Nombre de la tabla
    protected $table = 'at_users';

    // Tu tabla no tiene timestamps (created_at/updated_at)
    public $timestamps = false; 

    // Columnas que pueden ser asignadas masivamente
    protected $fillable = [
        'matricula',
        'nombre',
        'email',
        'password',
        'rol',
    ];

    // Columnas que deben ser ocultadas
    protected $hidden = [
        'password',
        'remember_token', // Asegúrate de que esta columna exista en tu DB (por la migración anterior)
    ];
    
    // Indica a Laravel que el password debe ser hasheado
    protected $casts = [
        'password' => 'hashed',
    ];

    // 🔑 MÉTODOS REQUERIDOS POR EL CONTRATO DE RESETEO
    
    /**
     * Get the email address that should be used for password reset.
     * Este método le dice al PasswordBroker qué email usar para buscar el token
     * en la tabla 'password_reset_tokens'. Es OBLIGATORIO para modelos personalizados.
     *
     * @return string
     */
    public function getEmailForPasswordReset(): string
    {
        return $this->email;
    }

    /**
     * Relación: Un empleado tiene muchos registros de asistencia.
     */
    public function registros()
    {
        return $this->hasMany(RegistroAsistencia::class, 'empleado_id');
    }
}