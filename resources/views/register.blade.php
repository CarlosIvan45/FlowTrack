<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowTrack - Registro</title>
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
                <h2 class="form-title">Registrarse</h2>
                
                <form id="register-form" action="{{ route('register.store') }}" method="POST">
                    @csrf 

                    {{-- Campo Nombre --}}
                    <div class="input-group">
                        <span class="material-symbols-outlined person-icon">person</span>
                        <input type="text" placeholder="Nombre completo" name="nombre" required>
                    </div>
                    
                    {{-- Campo Correo Electrónico --}}
                    <div class="input-group">
                        <span class="material-symbols-outlined mail-icon">mail</span>
                        <input type="email" placeholder="Correo electrónico" name="email" required>
                    </div>
                    
                    {{-- Campo Contraseña --}}
                    <div class="input-group">
                        <span class="material-symbols-outlined lock-icon">lock</span>
                        <input type="password" placeholder="Contraseña" name="password" required>
                    </div>
                    
                    {{-- Campo Confirmar Contraseña --}}
                    <div class="input-group">
                        <span class="material-symbols-outlined lock-icon">lock</span>
                        <input type="password" placeholder="Confirmar contraseña" name="password_confirmation" required>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="terms-agree" required>
                        <label for="terms-agree">Acepto los términos y condiciones</label>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">Crear Cuenta</button>
                    </div>
                </form>

                <div class="links-footer">
                    <a href="{{ route('login') }}">¿Ya tienes una cuenta? Inicia sesión</a>
                    <span class="material-symbols-outlined qr-code-2">qr_code_2</span>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Define las rutas necesarias para este script (si las usa, sino puedes quitar este bloque)
        window.AppConfig = { loginRoute: "{{ route('login') }}" };
    </script>
    <script src="{{ mix('js/flowtrack.js') }}"></script>
</body>
</html>