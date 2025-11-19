<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AtUser;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FAQRCode\Google2FA;

class TwoFactorAuthController extends Controller
{
    /**
     * Mostrar el QR para activar 2FA
     */
    public function setup(Request $request)
    {
        $user = Auth::user();
        $google2fa = new Google2FA();

        if (!$user->google2fa_secret) {
            $user->google2fa_secret = $google2fa->generateSecretKey();
            $user->save();
        }

        $QR_Image = $google2fa->getQRCodeInline(
            config('app.name'),
            $user->email,
            $user->google2fa_secret
        );

        return view('twofactor.setup', [
            'QR_Image' => $QR_Image,
            'secret'   => $user->google2fa_secret,
        ]);
    }

    /**
     * Activar 2FA después de escanear el QR
     */
    public function enable(Request $request)
    {
        $user = Auth::user();
        $user->is_two_factor_enabled = true;
        $user->two_factor_confirmed_at = now();
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Two-factor authentication enabled.');
    }

    /**
     * Mostrar la pantalla de verificación del código
     */
    public function showVerify()
    {
        return view('twofactor.verify');
    }

    /**
     * Verificar el código ingresado
     */
    public function verifyCode(Request $request)
    {
        $request->validate(['code' => 'required']);

        $user = AtUser::find(session('2fa:user:id'));

        if (!$user) {
            return redirect()->route('login')->withErrors('Session expired, please login again.');
        }

        $google2fa = new Google2FA();
        $isValid = $google2fa->verifyKey($user->google2fa_secret, $request->input('code'));

        if ($isValid) {
            Auth::login($user);
            session()->forget('2fa:user:id');

            // 🔑 Aquí se dispara el evento de asistencia
            event(new \App\Events\UserLoggedIn($user, $request));

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['code' => 'Invalid code, please try again.']);
    }
}
