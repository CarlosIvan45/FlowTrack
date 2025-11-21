$(document).ready(function () {

    let usersTable = null;
    let currentRow = null;

    // ===============================================================
    // 1. INICIALIZAR DATATABLE
    // ===============================================================
    if ($('#dshb-users-table').length) {

        if (!$.fn.dataTable.isDataTable('#dshb-users-table')) {

            usersTable = $('#dshb-users-table').DataTable({
                dom: '<"top"f>rt<"bottom"ip><"clear">',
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
            });

            // Ajustar placeholder del buscador
            const searchWrapper = $('#dshb-users-table_filter');
            searchWrapper.find('input')
                .attr('placeholder', 'Buscar en usuarios...')
                .addClass('form-control form-control-sm');
        }
    }

    // ===============================================================
    // 2. CREAR USUARIO (Modal)
    // ===============================================================
    const formCrearUsuario = document.getElementById('form-crear-usuario');
    const modalCrearUsuario = document.getElementById('modal-crear-usuario');

    if (formCrearUsuario) {
        formCrearUsuario.addEventListener('submit', async function(event) {
            event.preventDefault();

            if (!formCrearUsuario.checkValidity()) {
                Swal.fire({
                    title: 'Campos incompletos',
                    text: 'Rellena toda la información requerida.',
                    icon: 'warning',
                    confirmButtonColor: '#427A83'
                });
                formCrearUsuario.classList.add('was-validated');
                return;
            }

            const formData = new FormData(formCrearUsuario);
            const data = Object.fromEntries(formData.entries());
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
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
                    if (response.status === 422) {
                        const errorMessages = Object.values(result.errors).flat().join('<br>');
                        Swal.fire({
                            title: 'Error de validación',
                            html: errorMessages,
                            icon: 'error',
                            confirmButtonColor: '#427A83'
                        });
                    }
                    return;
                }

                Swal.fire({
                    title: '¡Éxito!',
                    text: result.message,
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });

                const newUser = result.user;

                const node = usersTable.row.add([
                    newUser.nombre,
                    newUser.matricula,
                    newUser.email,
                    newUser.rol,
                    `<button class="dshb-action-btn btn-edit" data-bs-toggle="offcanvas" data-bs-target="#modal-editar-usuario">
                        <span class="material-symbols-outlined">edit</span>
                    </button>
                    <button class="dshb-action-btn btn-delete" data-bs-toggle="modal" data-bs-target="#modal-eliminar-usuario">
                        <span class="material-symbols-outlined">delete</span>
                    </button>`
                ]).draw(false).node();

                $(node).attr("data-id", newUser.id);
                bootstrap.Offcanvas.getInstance(modalCrearUsuario).hide();
                formCrearUsuario.reset();
                formCrearUsuario.classList.remove('was-validated');

            } catch (error) {
                Swal.fire({
                    title: 'Error',
                    text: error.message,
                    icon: 'error'
                });
            }
        });
    }

    // ===============================================================
    // 3. EDITAR USUARIO
    // ===============================================================
    // Igual que tu JS actual, solo que sin tocar botones
    const modalEditarUsuario = document.getElementById('modal-editar-usuario');
    const formEditarUsuario = document.getElementById('form-editar-usuario');

    $('#dshb-users-table tbody').on('click', '.btn-edit', function () {
        currentRow = $(this).closest('tr');
        const data = usersTable.row(currentRow).data();
        const userId = $(currentRow).attr("data-id");

        $('#edit-user-id').val(userId);
        $('#edit-nombre').val(data[0]);
        $('#edit-matricula').val(data[1]);
        $('#edit-email').val(data[2]);
        $('#edit-rol').val(data[3].toLowerCase());
        $('#edit-password').val('');

        new bootstrap.Offcanvas(modalEditarUsuario).show();
    });

    if (formEditarUsuario) {
        formEditarUsuario.addEventListener('submit', async function(event) {
            event.preventDefault();
            if (!formEditarUsuario.checkValidity()) {
                Swal.fire({ title: 'Campos incompletos', icon: 'warning' });
                formEditarUsuario.classList.add('was-validated');
                return;
            }

            const formData = new FormData(formEditarUsuario);
            const data = Object.fromEntries(formData.entries());
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const updateUrl = `${window.AppConfig.usersUpdateUrl}/${data.id}`;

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
                if (!response.ok) throw new Error(result.message);

                Swal.fire({
                    title: 'Actualizado',
                    text: result.message,
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });

                const updated = result.user;

                usersTable.row(currentRow).data([
                    updated.nombre,
                    updated.matricula,
                    updated.email,
                    updated.rol,
                    `<button class="dshb-action-btn btn-edit" data-bs-toggle="offcanvas" data-bs-target="#modal-editar-usuario">
                        <span class="material-symbols-outlined">edit</span>
                    </button>
                    <button class="dshb-action-btn btn-delete" data-bs-toggle="modal" data-bs-target="#modal-eliminar-usuario">
                        <span class="material-symbols-outlined">delete</span>
                    </button>`
                ]).draw(false);

                $(usersTable.row(currentRow).node()).attr("data-id", updated.id);
                bootstrap.Offcanvas.getInstance(modalEditarUsuario).hide();

            } catch (error) {
                Swal.fire({ title: 'Error', text: error.message, icon: 'error' });
            }
        });
    }

    // ===============================================================
    // 4. ELIMINAR USUARIO
    // ===============================================================
    const modalEliminarUsuario = document.getElementById('modal-eliminar-usuario');
    const formEliminarUsuario = document.getElementById('form-eliminar-usuario');

    $('#dshb-users-table tbody').on('click', '.btn-delete', function () {
        currentRow = $(this).closest('tr');
        const userId = $(currentRow).attr("data-id");
        $('#delete-user-id').val(userId);
    });

    if (formEliminarUsuario) {
        formEliminarUsuario.addEventListener('submit', async function(event) {
            event.preventDefault();

            const userId = $('#delete-user-id').val();
            const deleteUrl = `${window.AppConfig.usersDeleteUrl}/${userId}`;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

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
                if (!response.ok) throw new Error(result.message);

                Swal.fire({ title: 'Eliminado', text: result.message, icon: 'success', timer: 1500, showConfirmButton: false });
                usersTable.row(currentRow).remove().draw(false);
                bootstrap.Modal.getInstance(modalEliminarUsuario).hide();

            } catch (error) {
                Swal.fire({ title: 'Error', text: error.message, icon: 'error' });
            }
        });
    }

});
