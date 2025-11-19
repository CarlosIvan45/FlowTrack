@extends('layout.layout')

@section('content')
<div class="main-content"> 
    <div class="login-container">
        <div class="login-card text-center">
            <h1 class="flowtrack-title mb-3">
                <span class="flow-word">FLOW</span><span class="track-word">TRACK</span>
            </h1>
            <h2 class="form-title mb-4">Configurar Two-Factor Authentication</h2>

            <p>Escanea este código QR usando Google Authenticator o Authy:</p>

            <div class="my-4">
                {!! $QR_Image !!}
            </div>

            <p><strong>Clave secreta:</strong> {{ $secret }}</p>

            <form method="POST" action="{{ route('twofactor.enable') }}">
                @csrf
                <div class="button-group mt-3">
                    <button type="submit" class="btn btn-primary w-100">Habilitar 2FA</button>
                </div>
            </form>

            <div class="links-footer mt-3">
                <a href="{{ route('login') }}">Volver a iniciar sesión</a>
            </div>
        </div>
    </div>
</div>
@endsection
