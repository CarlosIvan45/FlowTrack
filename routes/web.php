<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController; 
use App\Http\Controllers\Auth\RegisterController; 
use App\Http\Controllers\Auth\PasswordController; 
use App\Http\Controllers\UserController; 
use App\Http\Controllers\QrLocationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\TwoFactorAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- RUTAS PÚBLICAS (AUTENTICACIÓN) ---

Route::get('/', function (Request $request) {
    
    // 🔑 1. VERIFICA SI EL USUARIO YA TIENE SESIÓN (Cookie "Remember Me")
    if (Auth::check()) {
        
        $locationId = $request->input('location_id');
        $user = Auth::user();

        // 2. Si es un empleado (no admin)...
        if ($user->rol !== 'superadministrador') {
            
            // 3. 🔑 CORRECCIÓN: DISPARAMOS EL EVENTO DE ASISTENCIA
            // (Ya sea que haya escaneado QR o no, el Listener lo maneja)
            event(new \App\Events\UserLoggedIn($user, $request));
        }
        
        // 4. ...Y REDIRIGE AL DASHBOARD.
        return redirect()->route('dashboard');
    }

    // 5. Si no está "recordado", muestra la vista de login
    $locationId = $request->input('location_id');
    return view('login', compact('locationId'));

})->name('login');

// 2. RUTA POST para manejar la LÓGICA de Login
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate'); 

// 3. RUTA GET para cargar la VISTA de Registro
Route::get('/register', function () {
    return view('register');
})->name('register');

// 4. RUTA POST para manejar la LÓGICA de Registro
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// 5. RUTA GET para la VISTA de recuperación de contraseña (Ingresar email)
Route::get('/forgot-password', function () {
    return view('forgot-password');
})->name('password.request'); 

// 6. RUTA POST para ENVIAR el correo de recuperación
Route::post('/forgot-password', [PasswordController::class, 'sendResetLink'])->name('password.email');

// 7. RUTA GET para la VISTA de restablecimiento (Ingresar nueva contraseña)
Route::get('/reset-password', function () {
    return view('reset-password');
})->name('password.reset'); 

// 8. RUTA POST para ACTUALIZAR la contraseña
Route::post('/reset-password-update', [PasswordController::class, 'resetPassword'])->name('password.update');

Route::get('/twofactor/verify', [TwoFactorAuthController::class, 'showVerify'])->name('twofactor.verify');
Route::post('/twofactor/verify', [TwoFactorAuthController::class, 'verifyCode'])->name('twofactor.verify.post');


// --- RUTAS PROTEGIDAS (ASISTENCIA Y DASHBOARD) ---

Route::middleware(['auth:web'])->group(function () {
    

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // 10. RUTA GET que dispara la lógica de registro después del login (El trigger)
    Route::get('/asistencia/trigger', [AsistenciaController::class, 'triggerRegistro'])->name('asistencia.trigger');

    // 11. RUTA POST que contiene la lógica real de registro de asistencia (Solo para llamadas internas)
    Route::post('/asistencia/registrar', [AsistenciaController::class, 'registrarAsistencia'])->name('asistencia.registrar');

    Route::get('/usuarios', [UserController::class, 'index'])->name('admin.users.index');

    Route::post('/usuarios', [UserController::class, 'store'])->name('admin.users.store');

    Route::patch('/usuarios/{id}', [UserController::class, 'update'])->name('admin.users.update');

    Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    Route::get('/configuracion-qr', [QrLocationController::class, 'index'])->name('admin.qr.index');
    Route::post('/configuracion-qr', [QrLocationController::class, 'store'])->name('admin.qr.store');
    Route::patch('/configuracion-qr/{id}', [QrLocationController::class, 'update'])->name('admin.qr.update');
    Route::delete('/configuracion-qr/{id}', [QrLocationController::class, 'destroy'])->name('admin.qr.destroy');

    Route::get('/reportes', [ReportesController::class, 'index'])->name('admin.reports.index');

    // 12. RUTA DE LOGOUT (Necesaria para cerrar sesión)
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    Route::get('/twofactor/setup', [TwoFactorAuthController::class, 'setup'])->name('twofactor.setup');
    Route::post('/twofactor/enable', [TwoFactorAuthController::class, 'enable'])->name('twofactor.enable');
});