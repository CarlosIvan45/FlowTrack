document.addEventListener('DOMContentLoaded', function() {
    const forgotPasswordForm = document.getElementById('forgot-password-form');

    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', async function(event) {
            event.preventDefault();

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            if (!data.email) {
                 Swal.fire({ title: 'Campo Requerido', text: 'Ingresa tu correo electrónico.', icon: 'info' });
                 return;
            }

            try {
                // Usamos el action del formulario para la petición POST
                const response = await fetch(this.action, { 
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest', 
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(data)
                });

                // ... (Manejo de errores HTTP: 401, 422, etc. - El código es correcto) ...
                if (!response.ok) {
                    const errorResult = await response.json();
                    const message = errorResult.message || 'Error al enviar la solicitud. El correo puede no estar registrado.';
                    Swal.fire({ title: 'Error', text: message, icon: 'error' });
                    return;
                }
                
                const result = await response.json();

                if (result.success) {
                    // 🎉 Éxito: Informar que el correo fue enviado
                    Swal.fire({
                        title: 'Código Enviado',
                        text: result.message || 'Revisa tu correo. Ya puedes cerrar esta ventana.',
                        icon: 'success',
                        confirmButtonText: 'Ir a Iniciar Sesión' // Cambiamos el texto del botón
                    }).then(() => {
                        // 🔑 CORRECCIÓN: Redirigimos al LOGIN, no a la vista de reset
                        window.location.href = window.AppRoutes.login; 
                    });
                } else {
                    Swal.fire({
                        title: 'Error de Solicitud',
                        text: result.message || 'Hubo un problema procesando tu solicitud.',
                        icon: 'error'
                    });
                }

            } catch (error) {
                Swal.fire({
                    title: 'Error de Conexión',
                    text: 'No se pudo enviar la solicitud de recuperación. Verifica tu red.',
                    icon: 'warning'
                });
            }
        });
    }
});