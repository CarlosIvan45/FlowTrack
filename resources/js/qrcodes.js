$(document).ready(function() {
    
    let qrTable;
    let currentRow; 
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // =================================================================
    // 🔑 LÓGICA 1: GENERACIÓN DE CÓDIGO QR (Añadida)
    // =================================================================

    /**
     * Función Helper para generar un QR en un div específico.
     * Acepta un tamaño (size)
     */
    function generateQrCode(elementId, codigoUnico, size = 64) { // Default 64px
        // Lee la URL base desde el objeto AppConfig (definido en layout.blade.php)
        const baseUrl = window.AppConfig?.baseUrl || ''; 
        const url = `${baseUrl}/?location_id=${codigoUnico}`;
        
        const qrElement = document.getElementById(elementId);
        
        if(qrElement) {
            qrElement.innerHTML = ""; // Limpia el QR anterior
            // Asegúrate de que la librería qrcode.min.js esté cargada en layout.blade.php
            new QRCode(qrElement, {
                text: url,
                width: size,
                height: size,
                colorDark : "#000000",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.H
            });
        }
    }

    /**
     * Función para inicializar TODOS los QRs visibles en la tabla (pequeños).
     */
    function initializeAllQrCodes() {
        $('.qr-code-container').each(function() {
            const el = $(this);
            const id = el.attr('id');
            const codigo = el.data('codigo');
            
            if (codigo && el.children().length === 0) { 
                generateQrCode(id, codigo, 64); // Genera el QR de 64px
            }
        });
    }

    // =================================================================
    // 🔑 GRUPO PRINCIPAL: Solo ejecuta si la tabla de QR existe
    // =================================================================
    if ($('#dshb-qr-table').length) {
        
        // 1. Inicialización de DataTable
        if (!$.fn.dataTable.isDataTable('#dshb-qr-table')) {
            qrTable = $('#dshb-qr-table').DataTable({
                    language: {
                        processing:     "Procesando...",
                        search:         "Buscar:",
                        lengthMenu:     "Mostrar _MENU_ registros",
                        info:           "Mostrando _START_ a _END_ de _TOTAL_ resultados",
                        infoEmpty:      "Mostrando 0 a 0 de 0 resultados",
                        infoFiltered:   "(filtrado de _MAX_ resultados totales)",
                        infoPostFix:    "",
                        loadingRecords: "Cargando...",
                        zeroRecords:    "No se encontraron resultados",
                        emptyTable:     "Ningún dato disponible en esta tabla",
                        paginate: {
                            first:      "Primero",
                            previous:   "<span class='material-symbols-outlined'>chevron_left</span>",
                            next:       "<span class='material-symbols-outlined'>chevron_right</span>",
                            last:       "Último"
                        },
                        aria: {
                            sortAscending:  ": activar para ordenar la columna ascendente",
                            sortDescending: ": activar para ordenar la columna descendente"
                        }
                    },
                    paging: true,
                    lengthChange: false,
                    searching: true,
                    ordering: true,
                    responsive: true,
                    autoWidth: false,
                    info: true,
                    pagingType: "simple_numbers",
                    columns: [
                        { data: "codigo_unico" },
                        { data: "ubicacion" },
                        { data: "esta_activo" },
                        { data: "acciones" },
                        { data: "qr", orderable: false, searchable: false }
                    ],
                    initComplete: initializeAllQrCodes,
                    drawCallback: initializeAllQrCodes
                });
        }

        // =================================================================
        // 2. LÓGICA DE CREAR UBICACIÓN
        // =================================================================
        const formCrearQr = document.getElementById('form-crear-qr');
        const modalCrearQr = document.getElementById('modal-crear-qr');
        
        if (formCrearQr) {
            formCrearQr.addEventListener('submit', handleAjaxCreate);
            modalCrearQr.addEventListener('hidden.bs.offcanvas', function () {
                formCrearQr.reset();
                formCrearQr.classList.remove('was-validated');
            });
        }

        // =================================================================
        // 3. LÓGICA DE EDITAR UBICACIÓN
        // =================================================================
        const modalEditarQr = document.getElementById('modal-editar-qr');
        const formEditarQr = document.getElementById('form-editar-qr');

        $('#dshb-qr-table tbody').on('click', '.btn-edit', function() {
            currentRow = $(this).closest('tr');
            const data = qrTable.row(currentRow).data(); // 🔑 data() devuelve un Objeto
            const locationId = currentRow.data('id'); 
            
            // 🔑 Lee el HTML del badge para determinar el valor (Columna 'esta_activo')
            const estadoVal = $(data.esta_activo).text() === 'Activo' ? '1' : '0'; 

            $('#edit-location-id').val(locationId);
            $('#edit-codigo_unico').val(data.codigo_unico); // Usar data.propiedad
            $('#edit-ubicacion').val(data.ubicacion); // Usar data.propiedad
            $('#edit-esta_activo').val(estadoVal);
        });

        if (formEditarQr) {
            formEditarQr.addEventListener('submit', handleAjaxUpdate);
        }

        // =================================================================
        // 4. LÓGICA DE ELIMINAR UBICACIÓN
        // =================================================================
        const modalEliminarQr = document.getElementById('modal-eliminar-qr');
        const formEliminarQr = document.getElementById('form-eliminar-qr');

        $('#dshb-qr-table tbody').on('click', '.btn-delete', function() {
            currentRow = $(this).closest('tr');
            const locationId = currentRow.data('id');
            $('#delete-location-id').val(locationId);
        });

        if (formEliminarQr) {
            formEliminarQr.addEventListener('submit', handleAjaxDelete);
        }

        // =================================================================
        // 🔑 5. NUEVA LÓGICA: ZOOM DEL QR
        // =================================================================
        $('#dshb-qr-table tbody').on('click', '.qr-code-container', function() {
            const codigo = $(this).data('codigo');
            const ubicacion = $(this).data('ubicacion');

            const modalBody = document.getElementById('modal-qr-zoom-content');
            modalBody.innerHTML = '';
            
            document.getElementById('modalQrZoomLabel').textContent = 'QR: ' + ubicacion;
            
            // Genera el QR (grande) dentro del modal
            generateQrCode('modal-qr-zoom-content', codigo, 250); // Tamaño 250x250
        });
        
       // =================================================================
        // 🔑 LÓGICA DE IMPRIMIR QR (VERSIÓN FINAL ESTABLE)
        // =================================================================
        $('#dshb-qr-table tbody').on('click', '.btn-print', function () {
            const currentRow = $(this).closest('tr');
            const qrContainer = currentRow.find('.qr-code-container');
            const codigo = qrContainer.data('codigo');
            const ubicacion = qrContainer.data('ubicacion') || '';

            // 🔸 Evita problemas de foco y cierra el modal si está abierto
            document.activeElement.blur();
            $('#modal-qr-zoom').modal('hide');

            // 🔸 Crear contenedor temporal fuera de pantalla
            const tempDiv = document.createElement('div');
            tempDiv.id = 'temp-print-qr';
            tempDiv.style.position = 'absolute';
            tempDiv.style.left = '-9999px';
            document.body.appendChild(tempDiv);

            // 🔸 Generar QR
            generateQrCode('temp-print-qr', codigo, 300);

            // 🔸 Esperar a que el QR esté renderizado
            setTimeout(() => {
                const canvas = tempDiv.querySelector('canvas');
                let qrHtml = '';

                if (canvas && typeof canvas.toDataURL === 'function') {
                    const dataUrl = canvas.toDataURL('image/png');
                    qrHtml = `<img src="${dataUrl}" alt="QR" style="max-width:100%;height:auto;">`;
                } else {
                    const img = tempDiv.querySelector('img');
                    qrHtml = img ? `<img src="${img.src}" alt="QR" style="max-width:100%;height:auto;">` : tempDiv.innerHTML;
                }

                // 🔸 Abrir la ventana de impresión
                const printWindow = window.open('', '', 'height=600,width=600');
                if (!printWindow) {
                    Swal.fire({
                        title: 'Ventana bloqueada',
                        text: 'Tu navegador bloqueó la ventana de impresión. Permite ventanas emergentes para este sitio.',
                        icon: 'warning'
                    });
                    document.body.removeChild(tempDiv);
                    return;
                }

                // 🔸 Escribir contenido del documento de impresión
                printWindow.document.open();
                printWindow.document.write(`
                    <html>
                        <head>
                            <meta charset="utf-8">
                            <title>Imprimir QR: ${ubicacion}</title>
                            <style>
                                body { text-align: center; font-family: sans-serif; margin-top: 50px; }
                                h2 { margin-bottom: 20px; }
                            </style>
                        </head>
                        <body>
                            <h2>${ubicacion}</h2>
                            ${qrHtml}
                        </body>
                    </html>
                `);
                printWindow.document.close();

                // 🔸 Esperar a que el documento termine de cargarse antes de imprimir
                printWindow.onload = function () {
                    printWindow.focus();
                    setTimeout(() => {
                        printWindow.print();
                        printWindow.close();
                        document.body.removeChild(tempDiv);
                    }, 300); // Espera breve para asegurar render completo
                };
            }, 500); // Espera a que el QR se genere correctamente
        });

    } // <-- FIN DEL GRUPO PRINCIPAL if ($('#dshb-qr-table').length)

    
    // =================================================================
    // FUNCIONES AJAX (Mantenidas afuera para legibilidad)
    // =================================================================

    async function handleAjaxCreate(event) {
        event.preventDefault();
        const form = event.target;
        if (!form.checkValidity()) {
            Swal.fire({ title: 'Campos Incompletos', text: 'Rellena la información requerida.', icon: 'warning' });
            form.classList.add('was-validated');
            return;
        }

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch(window.AppConfig.qrStoreRoute, { 
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (!response.ok) {
                if (response.status === 422) {
                    const errorMessages = Object.values(result.errors).flat().join('<br>');
                    Swal.fire({ title: 'Error de Validación', html: errorMessages, icon: 'error' });
                } else { throw new Error(result.message || 'Error del servidor'); }
                return;
            }

            Swal.fire({ title: '¡Éxito!', text: result.message, icon: 'success', timer: 1500, showConfirmButton: false });

            const newLocation = result.location;
            
            // 🔑 CORRECCIÓN: Añadir la fila como un Objeto
            const newRowNode = qrTable.row.add({
                "codigo_unico": newLocation.codigo_unico,
                "ubicacion": newLocation.ubicacion,
                "esta_activo": newLocation.esta_activo == 1 ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>',
                "acciones": `<button class="dshb-action-btn btn-edit" data-bs-toggle="offcanvas" data-bs-target="#modal-editar-qr"><span class="material-symbols-outlined">edit</span></button>
                             <button class="dshb-action-btn btn-delete" data-bs-toggle="modal" data-bs-target="#modal-eliminar-qr"><span class="material-symbols-outlined">delete</span></button>
                             <button class="dshb-action-btn btn-print"><span class="material-symbols-outlined">print</span></button>`,
                "qr": `<div class="qr-code-container" 
                          data-codigo="${newLocation.codigo_unico}" 
                          data-ubicacion="${newLocation.ubicacion}"
                          id="qr-${newLocation.id}"
                          data-bs-toggle="modal" 
                          data-bs-target="#modal-qr-zoom"></div>`
            }).draw(false).node(); 

            $(newRowNode).attr('data-id', newLocation.id);
            
            // Genera el QR para la nueva fila
            generateQrCode(`qr-${newLocation.id}`, newLocation.codigo_unico);

            bootstrap.Offcanvas.getInstance(document.getElementById('modal-crear-qr')).hide();

        } catch (error) {
            Swal.fire({ title: 'Error', text: 'Error de JS: ' + error.message, icon: 'error' });
        }
    }

    async function handleAjaxUpdate(event) {
        event.preventDefault();
        const form = event.target;
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        const locationId = data.id;
        const updateUrl = `${window.AppConfig.qrUpdateUrl}/${locationId}`; 

        try {
            const response = await fetch(updateUrl, { 
                method: 'POST', 
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ ...data, _method: 'PATCH' })
            });

            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Error del servidor');

            Swal.fire({ title: '¡Actualizado!', text: result.message, icon: 'success', timer: 1500, showConfirmButton: false });

            const updatedLocation = result.location;
            
            // 🔑 CORRECCIÓN: Actualizar la fila como un Objeto
            qrTable.row(currentRow).data({
                "codigo_unico": updatedLocation.codigo_unico,
                "ubicacion": updatedLocation.ubicacion,
                "esta_activo": updatedLocation.esta_activo == 1 ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>',
                "acciones": `<button class="dshb-action-btn btn-edit" data-bs-toggle="offcanvas" data-bs-target="#modal-editar-qr"><span class="material-symbols-outlined">edit</span></button>
                             <button class="dshb-action-btn btn-delete" data-bs-toggle="modal" data-bs-target="#modal-eliminar-qr"><span class="material-symbols-outlined">delete</span></button>
                             <button class="dshb-action-btn btn-print"><span class="material-symbols-outlined">print</span></button>`,
                "qr": `<div class="qr-code-container" 
                          data-codigo="${updatedLocation.codigo_unico}" 
                          data-ubicacion="${updatedLocation.ubicacion}"
                          id="qr-${updatedLocation.id}"
                          data-bs-toggle="modal" 
                          data-bs-target="#modal-qr-zoom"></div>`
            }).draw(false);

            // Generar el QR actualizado
            generateQrCode(`qr-${updatedLocation.id}`, updatedLocation.codigo_unico);
            bootstrap.Offcanvas.getInstance(document.getElementById('modal-editar-qr')).hide();

        } catch (error) {
            Swal.fire({ title: 'Error', text: error.message, icon: 'error' });
        }
    }

    async function handleAjaxDelete(event) {
        event.preventDefault();
        const locationId = $('#delete-location-id').val();
        const deleteUrl = `${window.AppConfig.qrDeleteUrl}/${locationId}`;

        try {
            const response = await fetch(deleteUrl, { 
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });

            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Error del servidor');

            Swal.fire({ title: 'Eliminado', text: result.message, icon: 'success', timer: 1500, showConfirmButton: false });
            qrTable.row(currentRow).remove().draw(false);
            bootstrap.Modal.getInstance(document.getElementById('modal-eliminar-qr')).hide();

        } catch (error) {
            Swal.fire({ title: 'Error', text: error.message, icon: 'error' });
        }
    }
});