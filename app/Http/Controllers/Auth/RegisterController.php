<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AtUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    // Función para generar matrícula temporal
    private function generateMatricula()
    {
        return 'FT' . date('Y') . str_pad(AtUser::count() + 1, 4, '0', STR_PAD_LEFT);
    }

    public function store(Request $request)
    {
        // 1. Validación
        $validator = Validator::make($request->all(), [
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:at_users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], 
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        // 2. Crear usuario con 2FA deshabilitado por defecto
        $user = AtUser::create([
            'matricula' => $this->generateMatricula(),
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => $request->password,
            'rol' => 'empleado',
            'is_two_factor_enabled' => false,
        ]);

        // 3. Redirigir a setup de 2FA inmediatamente después del registro
        return response()->json([
            'success' => true,
            'message' => 'Usuario registrado exitosamente. Configure Two-Factor Authentication.',
            'redirect' => route('twofactor.setup')
        ], 201);
    }
}
