document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('register-form');

    // 🔑 CORRECCIÓN: SOLO ejecuta la lógica si el formulario existe
    if (registerForm) {
        registerForm.addEventListener('submit', async function(event) {
            event.preventDefault();

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            // Validación JavaScript: Coincidencia de contraseñas
            if (data.password !== data.password_confirmation) {
                 Swal.fire({
                    title: 'Error de Validación',
                    text: 'Las contraseñas no coinciden.',
                    icon: 'warning',
                    confirmButtonText: 'Entendido'
                 });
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

                const result = await response.json();

                if (response.ok && result.success) {
                    Swal.fire({
                        title: '¡Registro Exitoso!',
                        text: 'Tu cuenta ha sido creada. Serás redirigido para iniciar sesión.',
                        icon: 'success'
                    }).then(() => {
                        // Usar la variable global definida en layout.blade.php
                        window.location.href = result.redirect || window.AppRoutes.login; 
                    });
                } else if (response.status === 422) {
                    const errorMessages = Object.values(result.errors).flat().join('<br>');
                    Swal.fire({
                        title: 'Datos Inválidos',
                        html: errorMessages,
                        icon: 'error',
                        confirmButtonText: 'Corregir'
                    });
                } else {
                    Swal.fire({
                        title: 'Error al Registrar',
                        text: result.message || 'Ocurrió un error inesperado en el servidor.',
                        icon: 'error'
                    });
                }

            } catch (error) {
                Swal.fire({
                    title: 'Error de Conexión',
                    text: 'No se pudo conectar con el servidor. Verifica tu conexión.',
                    icon: 'warning'
                });
            }
        });
    }
});