$(document).ready(function () {

    if ($('#dshb-users-table').length) {

        if (!$.fn.dataTable.isDataTable('#dshb-users-table')) {

            const usersTable = $('#dshb-users-table').DataTable({
                dom: '<"top"f>rt<"bottom"ip><"clear">',
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: '<span class="material-symbols-outlined">description</span> Excel',
                        className: 'btn dshb-btn-export'
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<span class="material-symbols-outlined">picture_as_pdf</span> PDF',
                        className: 'btn dshb-btn-export',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        exportOptions: { columns: ':visible' },
                        customize: function (doc) {
                            doc.styles.tableHeader.alignment = 'left';
                            doc.defaultStyle.fontSize = 10;
                            doc.styles.tableHeader.fontSize = 11;
                            doc.content[1].table.widths =
                                Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                        }
                    },
                    {
                        extend: 'print',
                        text: '<span class="material-symbols-outlined">print</span> Imprimir',
                        className: 'btn dshb-btn-export'
                    }
                ],
                language: {
                    sProcessing: "Procesando...",
                    sLengthMenu: "Mostrar _MENU_ registros",
                    sZeroRecords: "No se encontraron resultados",
                    sEmptyTable: "Ningún dato disponible en esta tabla",
                    sInfo: "Mostrando _START_ al _END_ de _TOTAL_ registros",
                    sInfoEmpty: "Mostrando 0 al 0 de 0 registros",
                    sInfoFiltered: "(filtrado de _MAX_ registros)",
                    sSearch: " Buscar:",
                    oPaginate: {
                        sFirst: "<",
                        sLast: ">",
                        sNext: "<span class='material-symbols-outlined'>chevron_right</span>",
                        sPrevious: "<span class='material-symbols-outlined'>chevron_left</span>"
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
                pageLength: 3,
                order: [[0, "asc"]],
                initComplete: function () {
                    // Si quieres botones arriba, los movemos a un contenedor
                    usersTable.buttons().container().appendTo('.dshb-export-btns');

                    // Personaliza el buscador
                    const searchWrapper = $('#dshb-users-table_filter');
                    searchWrapper.find('input')
                        .attr('placeholder', 'Buscar en usuarios...')
                        .addClass('form-control form-control-sm');
                }
            });
        }

    }    

    // =================================================================
    // 🔑 LÓGICA DEL MODAL (OFFCANVAS) PARA CREAR USUARIO
    // =================================================================

    const formCrearUsuario = document.getElementById('form-crear-usuario');
    const modalCrearUsuario = document.getElementById('modal-crear-usuario');
    
    if (formCrearUsuario) {
        
        // --- A. Validación y Envío ---
        formCrearUsuario.addEventListener('submit', async function(event) {
            event.preventDefault();
            event.stopPropagation();

            if (!formCrearUsuario.checkValidity()) {
                // Muestra alerta de campos faltantes (Validación de Bootstrap)
                Swal.fire({
                    title: 'Campos Incompletos',
                    text: 'Por favor, rellena toda la información requerida.',
                    icon: 'warning',
                    confirmButtonColor: '#427A83' // Tu color de acento
                });
                formCrearUsuario.classList.add('was-validated');
                return;
            }

            // Si la validación pasa, enviamos por AJAX
            await handleAjaxSubmit(formCrearUsuario);
        });

        // --- B. Limpiar modal al cerrar ---
        modalCrearUsuario.addEventListener('hidden.bs.offcanvas', function () {
            formCrearUsuario.reset();
            formCrearUsuario.classList.remove('was-validated');
        });
    }


    /**
     * Función de envío AJAX (Fetch) para crear usuario
     */
    async function handleAjaxSubmit(form) {
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
            // 🛑 Asegúrate de que esta ruta 'admin.users.store' exista en web.php
            const response = await fetch(window.AppConfig.storeUserRoute, { 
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
                // Manejo de errores de validación del servidor (422)
                if (response.status === 422) {
                    const errorMessages = Object.values(result.errors).flat().join('<br>');
                    Swal.fire({
                        title: 'Error de Validación', 
                        html: errorMessages, 
                        icon: 'error',
                        confirmButtonColor: '#427A83'
                    });
                } else {
                    throw new Error(result.message || 'Error del servidor');
                }
                return;
            }

            // 4. ÉXITO: Alerta de éxito y actualización de la tabla
            Swal.fire({
                title: '¡Éxito!',
                text: result.message, // "Empleado creado exitosamente."
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });

            // 5. "Pintar en la tabla" (Actualizar DataTable)
            const newUserRow = result.user; // El controlador debe devolver el usuario

            usersTable.row.add([
                newUserRow.nombre,
                newUserRow.matricula,
                newUserRow.email,
                newUserRow.rol,
                // HTML para los botones de acciones
                `<button class="dshb-action-btn btn-edit"><span class="material-symbols-outlined">edit</span></button>
                 <button class="dshb-action-btn btn-delete"><span class="material-symbols-outlined">delete</span></button>`
            ]).draw(false); // .draw(false) actualiza la vista sin cambiar la paginación

            // Cerrar el modal (Offcanvas)
            const modal = bootstrap.Offcanvas.getInstance(modalCrearUsuario);
            modal.hide();

        } catch (error) {
            Swal.fire({
                title: 'Error de Conexión', 
                text: 'No se pudo conectar con el servidor: ' + error.message, 
                icon: 'error',
                confirmButtonColor: '#427A83'
            });
        }
    }

    // =================================================================
    // 🔑 3. LÓGICA DE EDITAR USUARIO (NUEVO)
    // =================================================================
    const modalEditarUsuario = document.getElementById('modal-editar-usuario');
    const formEditarUsuario = document.getElementById('form-editar-usuario');

    // --- A. Abrir Modal de Edición y Poblar Datos ---
    $('#dshb-users-table tbody').on('click', '.btn-edit', function() {
        // Guardar la fila actual para actualizarla después
        currentRow = $(this).closest('tr');
        
        // Obtener datos de la fila de DataTable
        const data = usersTable.row(currentRow).data();
        const userId = currentRow.data('id'); // Obtener el ID de la fila

        // Poblar el formulario de edición
        $('#edit-user-id').val(userId);
        $('#edit-nombre').val(data[0]); // Columna Nombre
        $('#edit-matricula').val(data[1]); // Columna Matrícula
        $('#edit-email').val(data[2]); // Columna Email
        $('#edit-rol').val(data[3].toLowerCase()); // Columna Rol (asegura minúsculas)
        $('#edit-password').val(''); // Limpiar campo de contraseña
    });

    // --- B. Enviar Formulario de Edición (AJAX) ---
    if (formEditarUsuario) {
        formEditarUsuario.addEventListener('submit', async function(event) {
            event.preventDefault();
            event.stopPropagation();

            if (!formEditarUsuario.checkValidity()) {
                Swal.fire({ title: 'Campos Incompletos', text: 'Revisa los campos.', icon: 'warning' });
                formEditarUsuario.classList.add('was-validated');
                return;
            }

            await handleAjaxUpdate(formEditarUsuario);
        });
    }

    // --- C. Limpiar Modal de Edición al Cerrar ---
    modalEditarUsuario.addEventListener('hidden.bs.offcanvas', function () {
        formEditarUsuario.reset();
        formEditarUsuario.classList.remove('was-validated');
    });

    /**
     * Función de envío AJAX (Fetch) para ACTUALIZAR
     */
    async function handleAjaxUpdate(form) {
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const userId = data.id;
        
        // 🛑 Ruta de actualización: /usuarios/{id}
        const updateUrl = `${window.AppConfig.usersUpdateUrl}/${userId}`; 

        try {
            const response = await fetch(updateUrl, { 
                method: 'POST', // Usamos POST y simulamos PATCH/PUT con _method
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    ...data,
                    _method: 'PATCH' 
                })
            });

            const result = await response.json();

            if (!response.ok) {
                // ... (Manejo de errores 422, similar al de 'store') ...
                throw new Error(result.message || 'Error del servidor');
            }

            // ÉXITO: Alerta y actualización de la tabla
            Swal.fire({ title: '¡Éxito!', text: result.message, icon: 'success', timer: 1500, showConfirmButton: false });

            const updatedUser = result.user;

            // Actualizar la fila en DataTables
            usersTable.row(currentRow).data([
                updatedUser.nombre,
                updatedUser.matricula,
                updatedUser.email,
                updatedUser.rol,
                // Regenerar los botones
                `<button class="dshb-action-btn btn-edit" data-bs-toggle="offcanvas" data-bs-target="#modal-editar-usuario"><span class="material-symbols-outlined">edit</span></button>
                 <button class="dshb-action-btn btn-delete" data-bs-toggle="modal" data-bs-target="#modal-eliminar-usuario"><span class="material-symbols-outlined">delete</span></button>`
            ]).draw(false);

            const modal = bootstrap.Offcanvas.getInstance(modalEditarUsuario);
            modal.hide();

        } catch (error) {
            Swal.fire({ title: 'Error', text: error.message, icon: 'error' });
        }
    }


    // =================================================================
    // 🔑 4. LÓGICA DE ELIMINAR USUARIO (NUEVO)
    // =================================================================
    const modalEliminarUsuario = document.getElementById('modal-eliminar-usuario');
    const formEliminarUsuario = document.getElementById('form-eliminar-usuario');

    // --- A. Abrir Modal de Eliminación y Pasar ID ---
    $('#dshb-users-table tbody').on('click', '.btn-delete', function() {
        currentRow = $(this).closest('tr');
        const userId = currentRow.data('id');
        $('#delete-user-id').val(userId);
    });

    // --- B. Enviar Formulario de Eliminación (AJAX) ---
    if (formEliminarUsuario) {
        formEliminarUsuario.addEventListener('submit', async function(event) {
            event.preventDefault();
            
            const userId = $('#delete-user-id').val();
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            // 🛑 Ruta de eliminación: /usuarios/{id}
            const deleteUrl = `${window.AppConfig.usersDeleteUrl}/${userId}`;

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

                if (!response.ok) {
                    throw new Error(result.message || 'Error del servidor');
                }

                // ÉXITO: Alerta y eliminación de la fila
                Swal.fire({ title: 'Eliminado', text: result.message, icon: 'success', timer: 1500, showConfirmButton: false });

                usersTable.row(currentRow).remove().draw(false);

                const modal = bootstrap.Modal.getInstance(modalEliminarUsuario);
                modal.hide();

            } catch (error) {
                Swal.fire({ title: 'Error', text: error.message, icon: 'error' });
            }
        });
    }

});