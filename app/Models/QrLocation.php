<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QrLocation extends Model
{
    use HasFactory;
    
    // Nombre de la tabla
    protected $table = 'qr_location'; 

    // Si tu tabla no tiene created_at y updated_at
    public $timestamps = false; 

    // Columnas permitidas para creación/actualización
    protected $fillable = [
        'codigo_unico',
        'ubicacion',
        'esta_activo',
    ];

    /**
     * Relación: Una ubicación QR tiene muchos registros de asistencia.
     */
    public function registros()
    {
        // Se relaciona con RegistroAsistencia, usando qr_escaneado_id como clave foránea
        return $this->hasMany(RegistroAsistencia::class, 'qr_escaneado_id');
    }
}