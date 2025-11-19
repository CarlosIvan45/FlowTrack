document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('login-form');

    if (loginForm) {
        loginForm.addEventListener('submit', async function(event) {
            event.preventDefault();

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            // ⚠️ Validación rápida de campos vacíos
            if (!data.email || !data.password) {
                Swal.fire({ title: 'Campos Vacíos', text: 'Ingresa correo y contraseña.', icon: 'info' });
                return;
            }

            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(data)
                });

                // 1. Manejo del Error HTTP 401 (Credenciales Inválidas)
                if (response.status === 401) {
                    const errorResult = await response.json();
                    Swal.fire({ 
                        title: 'Acceso Denegado', 
                        text: errorResult.message || 'Credenciales inválidas. Verifica tu correo y contraseña.', 
                        icon: 'error' 
                    });
                    return; // Detiene la ejecución para no proceder
                }
                
                // 2. Manejo de otros Errores HTTP (404, 500)
                if (!response.ok) {
                    const errorStatus = response.status;
                    let errorMessage = `Error de Servidor: ${errorStatus}.`;
                    
                    try {
                        const errorData = await response.json();
                        errorMessage = errorData.message || errorMessage;
                    } catch (e) {
                        // Ignorar si la respuesta no es JSON
                    }

                    Swal.fire({ 
                        title: 'Error de Servidor', 
                        text: errorMessage, 
                        icon: 'error' 
                    });
                    return;
                }

                // 3. Manejo de Respuesta Exitosa (Status 200, 201)
                const result = await response.json();

                if (result.success) {
                    Swal.fire({ title: '¡Bienvenido!', text: 'Sesión iniciada.', icon: 'success' }).then(() => {
                        // Redirección al dashboard
                        window.location.href = result.redirect || '/dashboard'; 
                    });
                } else {
                    // Error Lógico devuelto por el controlador (success: false)
                    Swal.fire({ title: 'Error', text: result.message || 'Error inesperado.', icon: 'error' });
                }

            } catch (error) {
                // 4. Manejo de Error de Red o Conexión
                Swal.fire({ 
                    title: 'Error de Conexión', 
                    text: 'No se pudo conectar con el servidor. Verifica tu red.', 
                    icon: 'warning' 
                });
            }
        });
    }
});