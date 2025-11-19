<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RegistroAsistencia; 
use App\Models\QrLocation; 
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB; 

class AsistenciaController extends Controller
{
    /**
     * Lógica de Registro (Endpoint POST).
     * ⚠️ Cambiado a private/protected, ya que el Listener lo llamará internamente.
     */
    protected function registrarAsistencia(Request $request)
    {
        // 1. Obtener datos y validar
        $user = Auth::user(); 
        $request->validate(['codigo_ubicacion' => 'required|string|max:255']);
        $codigoUbicacion = strtoupper($request->codigo_ubicacion); 
        
        // 2. Buscar la Ubicación
        $location = QrLocation::where('codigo_unico', $codigoUbicacion)->first();

        if (!$location) {
            // Este error será capturado por el Listener, no por el frontend
            throw new \Exception("La ubicación QR ({$codigoUbicacion}) no es válida.");
        }

        // 3. Determinar si es ENTRADA o SALIDA
        $lastRecord = RegistroAsistencia::where('empleado_id', $user->id)
                                        ->orderBy('hora_registro', 'desc')
                                        ->first();
        $tipoRegistro = 'ENTRADA'; 
        if ($lastRecord && $lastRecord->tipo_registro === 'ENTRADA') {
            $tipoRegistro = 'SALIDA';
        }

        // 4. Inserción
        $dataToInsert = [
            'empleado_id' => $user->id,
            'tipo_registro' => $tipoRegistro,
            'hora_registro' => now(), 
            'qr_escaneado_id' => $location->id,
            'ip_registro' => $request->ip(),
            'log_auditoria' => "Registro de {$tipoRegistro} por Login/QR.",
        ];

        // Usar la inserción sin transacciones para evitar conflictos
        RegistroAsistencia::create($dataToInsert); 
        
        // Retornar el mensaje de éxito para que el Listener lo guarde en la sesión
        $displayTipo = ucfirst(strtolower($tipoRegistro));
        return "Registro de {$displayTipo} exitoso en {$location->ubicacion}.";
    }
    
    
}