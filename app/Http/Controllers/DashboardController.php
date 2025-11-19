<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RegistroAsistencia;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Si es empleado, buscamos su último registro
        $ultimoRegistro = null;
        if ($user->rol === 'empleado') {
            $ultimoRegistro = RegistroAsistencia::where('empleado_id', $user->id)
                ->orderBy('hora_registro', 'desc')
                ->first();
        }

        // Retornamos la vista con el usuario y su registro más reciente
        return view('dashboard', compact('user', 'ultimoRegistro'));
    }
}
