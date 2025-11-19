document.addEventListener('DOMContentLoaded', function() {
    const resetPasswordForm = document.getElementById('reset-password-form');

    if (resetPasswordForm) {
        resetPasswordForm.addEventListener('submit', async function(event) {
            event.preventDefault();

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            // ⚠️ Validación JavaScript: Coincidencia de contraseñas
            if (data.password !== data.password_confirmation) {
                 Swal.fire({
                    title: 'Error de Validación',
                    text: 'Las contraseñas no coinciden.',
                    icon: 'warning',
                    confirmButtonText: 'Corregir'
                 });
                 return;
            }

            try {
                // 🛑 La acción del formulario ya apunta a route('password.update')
                const response = await fetch(this.action, { 
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest', 
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(data)
                });

                // 1. Manejo de Errores HTTP (422: Validación, 500: Server)
                if (!response.ok) {
                    const errorResult = await response.json();
                    
                    if (response.status === 422) {
                        // Errores de validación de campos/token de Laravel
                        const errorMessages = Object.values(errorResult.errors).flat().join('<br>');
                        Swal.fire({ title: 'Datos Inválidos', html: errorMessages, icon: 'error' });
                    } else {
                        // Error de token o servidor
                        Swal.fire({ title: 'Error', text: errorResult.message || 'Error al procesar el cambio de contraseña.', icon: 'error' });
                    }
                    return;
                }
                
                const result = await response.json();

                if (result.success) {
                    // 🎉 Éxito: Contraseña cambiada y usuario autenticado (Lógica del PasswordController)
                    Swal.fire({
                        title: '¡Contraseña Actualizada!',
                        text: 'Ahora serás dirigido para iniciar sesión.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // 🔑 Redirigir al LOGIN para que el usuario inicie sesión
                        window.location.href = result.redirect || window.AppRoutes.login; 
                    });
                } else {
                    // Error Lógico (ej: token ya expiró o no existe)
                    Swal.fire({
                        title: 'Error de Reseteo',
                        text: result.message || 'El enlace de recuperación no es válido o ha expirado.',
                        icon: 'error'
                    });
                }

            } catch (error) {
                Swal.fire({
                    title: 'Error de Conexión',
                    text: 'No se pudo conectar con el servidor para cambiar la contraseña.',
                    icon: 'warning'
                });
            }
        });
    }
});