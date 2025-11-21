<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class PasswordController extends Controller
{
    /**
     * @var string La ruta a la que redirigir después de un cambio exitoso.
     */
    protected $redirectTo = '/'; 

    // =================================================================
    // 1. LÓGICA PARA ENVÍO DE CÓDIGO (password.email)
    // =================================================================
    
    public function sendResetLink(Request $request)
    {
        // Validación
        $request->validate(['email' => 'required|email']);

        // Envío de correo
        $response = Password::broker('users')->sendResetLink( // Usar el broker correcto
            $request->only('email')
        );

        if ($response == Password::RESET_LINK_SENT) {
            return response()->json([
                'success' => true,
                'message' => 'El código de verificación ha sido enviado a tu correo.',
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => trans($response), 
            ], 422); 
        }
    }
    
    // =================================================================
    // 2. LÓGICA PARA RESTABLECER CONTRASEÑA (password.update)
    // =================================================================

    public function resetPassword(Request $request)
    {
        // 1. Ejecutar Validación
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);
        
        if ($validator->fails()) {
             return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        // 2. Ejecutar la lógica de restablecimiento usando el Password Broker
        $credentials = $request->only('email', 'password', 'password_confirmation', 'token');
        
        
        // El método broker()->reset() contiene la lógica que necesitamos sin depender de traits.
        $response = Password::broker('users')->reset(
            $credentials, 
            function ($user, $password) {
                // Lógica de actualización de tu modelo AtUser
                $user->password = $password; 
                $user->setRememberToken(null);
                $user->save();
                
                event(new \Illuminate\Auth\Events\PasswordReset($user));
            }
        );

        // 3. Manejar la respuesta
        if ($response == Password::PASSWORD_RESET) {
            
            // Éxito: Loguear al usuario con las nuevas credenciales
            $loginSuccess = Auth::guard('web')->attempt($request->only('email', 'password'));

            return response()->json([
                'success' => true,
                'message' => 'Contraseña cambiada exitosamente.',
                'redirect' => $this->redirectTo 
            ], 200);
        }
        
        
        return response()->json([
            'success' => false,
            'message' => trans($response),
        ], 422);
    }
    
    // =================================================================
    // MÉTODOS AUXILIARES
    // =================================================================
    
    
    protected function credentials(Request $request)
    {
        return $request->only(
            'email', 'password', 'password_confirmation', 'token'
        );
    }
    
    /**
     * Obtiene la ruta a la que se redirige después de un cambio exitoso.
     */
    public function redirectPath()
    {
        return $this->redirectTo;
    }
}