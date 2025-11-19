@extends('layout.layout')

@section('content')
<div class="main-content"> 
    <div class="login-container">
        <div class="login-card text-center">
            <h1 class="flowtrack-title mb-3">
                <span class="flow-word">FLOW</span><span class="track-word">TRACK</span>
            </h1>
            <h2 class="form-title mb-4">Verificar Two-Factor Authentication</h2>

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('twofactor.verify.post') }}">
                @csrf
                <div class="input-group mb-3 justify-content-center">
                    <span class="material-symbols-outlined lock-icon">lock</span>
                    <input type="text" name="code" class="form-control text-center" placeholder="Ingresa el código de 6 dígitos" required autofocus>
                </div>
                
                <div class="button-group mt-3">
                    <button type="submit" class="btn btn-success w-100">Verificar</button>
                </div>
            </form>

            <div class="links-footer mt-3">
                <a href="{{ route('login') }}">Volver a iniciar sesión</a>
            </div>
        </div>
    </div>
</div>
@endsection
