// =================================================================
// LÓGICA 1: RELOJ DINÁMICO
// =================================================================

/**
 * Función para actualizar el reloj digital.
 */
function updateClock() {
    const now = new Date();

    // Opciones para el formato de fecha (ej: Jueves, 22 de Junio)
    const dateOptions = { weekday: 'long', day: '2-digit', month: 'long' };
    
    // Formato de hora (ej: 16:03)
    const timeOptions = { hour: '2-digit', minute: '2-digit', hour12: false };

    // Formatear la fecha y capitalizar la primera letra
    const datePart = now.toLocaleDateString('es-ES', dateOptions)
        .replace(/^[a-z]/, (char) => char.toUpperCase())
        .replace(/\bde\b/g, '')
        .replace(/,/g, '');

    const timePart = now.toLocaleTimeString('es-ES', timeOptions);
    
    const clockHTML = `
        <div class="date-part">${datePart}</div>
        <div class="time-part">${timePart}</div>
    `;

    // El ID del reloj ahora está en la top bar
    const clockElement = document.getElementById('live-clock'); 
    if (clockElement) {
        clockElement.innerHTML = clockHTML;
    }
}

// =================================================================
// LÓGICA 2: SWEETALERT DE SESIÓN (ASISTENCIA)
// =================================================================

/**
 * Función para chequear y mostrar mensajes de éxito/error pasados vía sesión.
 */
function checkAndShowSessionAlerts() {
    // Buscamos variables globales que Laravel define en el layout.blade.php
    if (window.AppConfig && window.AppConfig.swalSessionData) {
        const data = window.AppConfig.swalSessionData;

        if (data.type && data.message) {
            Swal.fire({
                title: (data.type === 'swal_success' ? '¡Asistencia Registrada!' : 'Error de Asistencia'),
                text: data.message,
                icon: (data.type === 'swal_success' ? 'success' : 'error'),
                confirmButtonText: 'OK'
            });
            // Eliminar la variable después de mostrarla para que no se repita
            delete window.AppConfig.swalSessionData;
        }
    }
}

// =================================================================
// INICIALIZACIÓN PRINCIPAL
// =================================================================

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar y repetir el reloj
    // El ID live-clock-container es el que envuelve el reloj
    if (document.getElementById('live-clock')) { 
        updateClock();
        setInterval(updateClock, 1000);
    }
    
    // Mostrar alertas de asistencia
    checkAndShowSessionAlerts();
    
    
});