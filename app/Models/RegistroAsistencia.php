<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RegistroAsistencia extends Model
{
    use HasFactory;
    
    // Nombre de la tabla
    protected $table = 'registros_asistencia';

    // Si tu tabla no tiene created_at y updated_at
    public $timestamps = false; 

    protected $fillable = [
        'empleado_id',
        'tipo_registro',
        'hora_registro',
        'qr_escaneado_id',
        'ip_registro',
        'log_auditoria',
    ];

    /**
     * Relación: El registro pertenece a un empleado (Clave Foránea).
     */
    public function empleado()
    {
        // El registro pertenece a AtUser, usando empleado_id
        return $this->belongsTo(AtUser::class, 'empleado_id');
    }

    /**
     * Relación: El registro pertenece a una ubicación QR (Clave Foránea).
     */
    public function ubicacionQr()
    {
        // El registro pertenece a QrLocation, usando qr_escaneado_id
        return $this->belongsTo(QrLocation::class, 'qr_escaneado_id');
    }
}