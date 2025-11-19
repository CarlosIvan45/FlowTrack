<?php

namespace App\Listeners;

use App\Events\UserLoggedIn;
use App\Models\RegistroAsistencia;
use App\Models\QrLocation;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException; // 🔑 Importar la Excepción SQL

class RegisterAsistenciaOnLogin
{
    // 🔑 Asegúrate que este valor SÍ EXISTA en tu tabla qr_location
    private const DEFAULT_QR_CODE = 'ENTRADA_PRINCIPAL'; 

    public function handle(UserLoggedIn $event)
    {
        $user = $event->user;
        $request = $event->request;

        Log::info("🔴 [Asistencia Event] Iniciando registro para Usuario ID: {$user->id}");

        // 1. Obtener la ubicación (del QR o la de por defecto)
        $locationId = $request->location_id; 
        $codigoUbicacion = strtoupper($locationId ?? self::DEFAULT_QR_CODE);
        
        $location = QrLocation::where('codigo_unico', $codigoUbicacion)->first();

        if (!$location) {
            Log::error("❌ [Asistencia Event] CÓDIGO QR ({$codigoUbicacion}) NO ENCONTRADO.");
            session()->flash('swal_error', "Error fatal: Ubicación de registro ({$codigoUbicacion}) no encontrada.");
            return;
        }
        
        Log::info("✅ [Asistencia Event] Usando Ubicación ID: {$location->id}");

        // 2. Lógica de Entrada/Salida (Corregida para ENUM)
        $lastRecord = RegistroAsistencia::where('empleado_id', $user->id)
                                        ->orderBy('hora_registro', 'desc')->first();
        $tipoRegistro = ($lastRecord && $lastRecord->tipo_registro === 'ENTRADA') ? 'SALIDA' : 'ENTRADA';
        
        Log::info("📝 [Asistencia Event] Tipo determinado: {$tipoRegistro}.");

        // 3. 🔑 Insertar Registro (CON TRY-CATCH)
        try {
            RegistroAsistencia::create([
                'empleado_id' => $user->id,
                'tipo_registro' => $tipoRegistro, // 'ENTRADA' o 'SALIDA'
                'hora_registro' => now(),
                'qr_escaneado_id' => $location->id, 
                'ip_registro' => $request->ip(),
                'log_auditoria' => "Registro {$tipoRegistro} automático al iniciar sesión.",
            ]);

            $displayTipo = ucfirst(strtolower($tipoRegistro));
            session()->flash('swal_success', "Registro de {$displayTipo} exitoso (Auto-Login).");
            Log::info("🎉 [Asistencia Event] Inserción Exitosa en DB.");

        } catch (QueryException $e) { // Captura errores de Clave Foránea, etc.
             Log::error("🔥 [Asistencia Event] FALLO CRÍTICO DE SQL: " . $e->getMessage());
             session()->flash('swal_error', "Error al registrar asistencia (SQL). Verifique IDs.");
        } catch (\Exception $e) {
             Log::error("🔥 [Asistencia Event] FALLO CRÍTICO DE PHP: " . $e->getMessage());
             session()->flash('swal_error', "Error al registrar asistencia (PHP).");
        }
    }
}