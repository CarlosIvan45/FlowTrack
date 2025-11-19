<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowTrack</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- 1. Estilos y Librerías (Copiados del layout) --}}
    <link rel="stylesheet" href="{{ mix('css/flowtrack.css') }}">
    
    {{-- Agrega los enlaces a las fuentes y los íconos --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&family=Exo:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
</head>
<body>
    {{-- 🔑 Aquí comienza el contenido de la sección 'content' --}}
    <div class="main-content"> 
        <div class="login-container">
            <div class="login-card">
                <h1 class="flowtrack-title">
                    <span class="flow-word">FLOW</span><span class="track-word">TRACK</span>
                </h1>
                <h2 class="form-title">Iniciar sesión</h2>
                
                <form id="login-form" action="{{ route('login.authenticate') }}" method="POST">
                    @csrf
                    
                    <div class="input-group">
                        <span class="material-symbols-outlined mail-icon">mail</span>
                        <input type="email" placeholder="Correo electrónico" name="email" required>
                    </div>
                    
                    <div class="input-group">
                        <span class="material-symbols-outlined lock-icon">lock</span>
                        <input type="password" placeholder="Contraseña" name="password" required>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="keep-session" name="remember">
                        <label for="keep-session">Mantener la sesión activa por 30 días</label>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">Iniciar sesión</button>
                        <button 
                            type="button" 
                            class="btn btn-secondary" 
                            onclick="window.location='{{ route('register') }}'"
                        >
                            Registrarse
                        </button>
                    </div>
                </form>

                <div class="links-footer">
                    <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                    <span class="material-symbols-outlined qr-code-icon">qr_code_2</span>
                </div>
            </div>
        </div>
    </div>
    
    {{-- 2. Scripts (Copiados del layout) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Debes definir la variable de ruta aquí, ya que el layout no lo hará
        window.AppConfig = {
            loginRoute: "{{ route('login') }}",
            // Las demás rutas que no se usen aquí se pueden quitar o dejar si no causan error.
        };
    </script>
    <script src="{{ mix('js/flowtrack.js') }}"></script>
</body>
</html>