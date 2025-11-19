<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\UserLoggedIn;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        // 1. Validar las credenciales
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Obtener credenciales y estado del checkbox
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        // 3. Intentar loguear al usuario
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // 🔹 Escenario 1: Superadministrador no requiere 2FA
            if ($user->rol === 'superadministrador') {
                return response()->json([
                    'success' => true,
                    'message' => 'Login de administrador exitoso.',
                    'redirect' => route('dashboard')
                ], 200);
            }

            // 🔹 Escenario 2: Usuario sin 2FA configurada
            if (!$user->is_two_factor_enabled || !$user->google2fa_secret) {
                return response()->json([
                    'success' => true,
                    'message' => 'Debe configurar Two-Factor Authentication.',
                    'redirect' => route('twofactor.setup')
                ], 200);
            }

            // 🔹 Escenario 3: Usuario con 2FA habilitada
            session(['2fa:user:id' => $user->id]);
            Auth::logout(); // Esperamos a que ingrese el código

            return response()->json([
                'success' => true,
                'message' => 'Two-Factor Authentication required.',
                'redirect' => route('twofactor.verify')
            ], 200);
        }

        // Fallo de autenticación
        return response()->json([
            'success' => false,
            'message' => 'Credenciales inválidas. Verifica tu correo y contraseña.',
        ], 401);
    }
}
