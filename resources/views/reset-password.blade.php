<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowTrack - Restablecer Contraseña</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- Estilos y Librerías --}}
    <link rel="stylesheet" href="{{ mix('css/flowtrack.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&family=Exo:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
</head>
<body>
    <div class="main-content">
        <div class="login-container">
            <div class="login-card">
                
                <h1 class="flowtrack-title">
                    <span class="flow-word">FLOW</span><span class="track-word">TRACK</span>
                </h1>
                
                <h2 class="form-title">Restablecer contraseña</h2>
                
                <form id="reset-password-form" action="{{ route('password.update') }}" method="POST">
                    @csrf
                    
                    {{-- 🔑 CAPTURA DEL TOKEN Y EMAIL DESDE LA URL --}}
                    <input type="hidden" name="token" value="{{ request()->token }}"> 
                    <input type="hidden" name="email" value="{{ request()->email }}"> 
                    
                    {{-- Campo para la NUEVA Contraseña --}}
                    <div class="input-group">
                        <span class="material-symbols-outlined lock-icon">lock</span>
                        <input type="password" placeholder="Contraseña nueva" name="password" required>
                    </div>
                    
                    {{-- Campo para Confirmar Contraseña (name="password_confirmation" es obligatorio) --}}
                    <div class="input-group">
                        <span class="material-symbols-outlined lock-icon">lock</span>
                        <input type="password" placeholder="Confirmar Contraseña" name="password_confirmation" required>
                    </div>
                    
                    <div class="button-group single-button-group">
                        <button type="submit" class="btn btn-primary">Cambiar contraseña</button>
                    </div>
                </form>

                <div class="links-footer centered-link">
                    <a href="{{ route('login') }}" class="back-to-login">Regresar al inicio</a>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Define las rutas necesarias para este script
        window.AppConfig = { loginRoute: "{{ route('login') }}" };
    </script>
    <script src="{{ mix('js/flowtrack.js') }}"></script>
</body>
</html>