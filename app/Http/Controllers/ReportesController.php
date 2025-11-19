<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegistroAsistencia; 

class ReportesController extends Controller
{
    /**
     * Muestra la vista de reportes de asistencia.
     */
    public function index()
    {
        // 🔑 Obtenemos los registros y cargamos las relaciones 'empleado' y 'ubicacionQr'
        // Esto evita el problema de "N+1" y es muy eficiente.
        $registros = RegistroAsistencia::with(['empleado', 'ubicacionQr'])
                                ->orderBy('hora_registro', 'desc') // Mostrar los más recientes primero
                                ->get();
        
        // Retornamos la vista y pasamos la variable 'registros'
        return view('reports', compact('registros'));
    }
}