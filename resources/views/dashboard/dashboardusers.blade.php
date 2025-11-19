@extends('layout.layout')

@section('content')
    
    @auth
        @if(Auth::user()->rol === 'superadministrador')
            
            <div class="dshb-admin-wrapper">
                
                {{-- 1. Encabezado de la Vista --}}
                <div class="dshb-table-header">
                    <div>
                        <h1 class="dshb-users-title">Listado de usuarios</h1>
                        <p class="dshb-page-subtitle">Crea y administra todos tus empleados.</p>
                    </div>
                    {{-- 🔑 CAMBIO: Añadido data-bs-toggle y data-bs-target --}}
                    <button class="dshb-btn-primary" data-bs-toggle="offcanvas" data-bs-target="#modal-crear-usuario">
                        <span class="material-symbols-outlined">add</span>
                        Añadir nuevo empleado
                    </button>
                </div>

                {{-- 2. Contenedor de la Tabla (DataTables) --}}
                <div class="dshb-table-wrapper">
                    <table id="dshb-users-table" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Matrícula</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- El controlador pasa la variable $empleados --}}
                            @foreach($empleados as $empleado)
                                <tr data-id="{{ $empleado->id }}">
                                    <td>{{ $empleado->nombre }}</td>
                                    <td>{{ $empleado->matricula }}</td>
                                    <td>{{ $empleado->email }}</td>
                                    <td>{{ $empleado->rol }}</td>
                                    <td>
                                        <button class="dshb-action-btn btn-edit" data-bs-toggle="offcanvas" data-bs-target="#modal-editar-usuario">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                        <button class="dshb-action-btn btn-delete" data-bs-toggle="modal" data-bs-target="#modal-eliminar-usuario">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
        @else
            {{-- (Vista de Empleado - No se toca) --}}
            <div class="employee-view-wrapper">
                {{-- ... --}}
            </div>
        @endif
    @endauth

    {{-- =================================================== --}}
    {{-- MODAL (OFFCANVAS) PARA CREAR USUARIO --}}
    {{-- =================================================== --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="modal-crear-usuario" aria-labelledby="modalCrearUsuarioLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="modalCrearUsuarioLabel">Añadir Nuevo Empleado</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        
        <form id="form-crear-usuario" novalidate>
          @csrf
          
          {{-- 🔑 CAMBIO: Usando row y col para estructura de 2 columnas --}}
          <div class="row">
            {{-- Columna para Nombre Completo --}}
            <div class="col-md-6 mb-3">
              <label for="nombre" class="form-label">Nombre Completo</label>
              <input type="text" class="form-control" id="nombre" name="nombre" required>
              <div class="invalid-feedback">El nombre es requerido.</div>
            </div>
            {{-- Columna para Matrícula --}}
            <div class="col-md-6 mb-3">
              <label for="matricula" class="form-label">Matrícula</label>
              <input type="text" class="form-control" id="matricula" name="matricula" required>
              <div class="invalid-feedback">La matrícula es requerida (ej. FT2025001).</div>
            </div>
          </div> {{-- Fin row --}}

          <div class="row">
            {{-- Columna para Email --}}
            <div class="col-md-6 mb-3">
              <label for="email" class="form-label">Correo Electrónico</label>
              <input type="email" class="form-control" id="email" name="email" required>
              <div class="invalid-feedback">El email es inválido o requerido.</div>
            </div>
            {{-- Columna para Contraseña --}}
            <div class="col-md-6 mb-3">
              <label for="password" class="form-label">Contraseña</label>
              <input type="password" class="form-control" id="password" name="password" required minlength="8">
              <div class="invalid-feedback">La contraseña es requerida (mín. 8 caracteres).</div>
            </div>
          </div> {{-- Fin row --}}
          
          {{-- Campo Rol (picker) - ocupa todo el ancho --}}
          <div class="mb-3">
            <label for="rol" class="form-label">Rol</label>
            <select class="form-select" id="rol" name="rol" required>
              <option value="" selected disabled>Seleccionar un rol...</option>
              <option value="empleado">Empleado</option>
              <option value="superadministrador">Superadministrador</option>
            </select>
            <div class="invalid-feedback">Debe seleccionar un rol.</div>
          </div>
          
          {{-- 🔑 CAMBIO: Footer de botones según tu imagen --}}
          <div class="offcanvas-actions"> 
             <button type="button" class="dshb-btn-secondary" data-bs-dismiss="offcanvas">Cancelar</button>
             <button type="submit" class="dshb-btn-save-primary">Guardar Empleado</button>
          </div>
        </form>
        
      </div>
    </div>

    {{-- =================================================== --}}
    {{-- 🔑 NUEVO: MODAL (OFFCANVAS) PARA EDITAR USUARIO --}}
    {{-- =================================================== --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="modal-editar-usuario" aria-labelledby="modalEditarUsuarioLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="modalEditarUsuarioLabel">Editar Empleado</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        
        {{-- Formulario para EDITAR --}}
        <form id="form-editar-usuario" novalidate>
          @csrf
          @method('PATCH') {{-- Importante para la ruta de update --}}
          <input type="hidden" id="edit-user-id" name="id">
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="edit-nombre" class="form-label">Nombre Completo</label>
              <input type="text" class="form-control" id="edit-nombre" name="nombre" required>
              <div class="invalid-feedback">El nombre es requerido.</div>
            </div>
            <div class="col-md-6 mb-3">
              <label for="edit-matricula" class="form-label">Matrícula</label>
              <input type="text" class="form-control" id="edit-matricula" name="matricula" required>
              <div class="invalid-feedback">La matrícula es requerida.</div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="edit-email" class="form-label">Correo Electrónico</label>
              <input type="email" class="form-control" id="edit-email" name="email" required>
              <div class="invalid-feedback">El email es inválido o requerido.</div>
            </div>
            <div class="col-md-6 mb-3">
              <label for="edit-password" class="form-label">Nueva Contraseña</label>
              <input type="password" class="form-control" id="edit-password" name="password" minlength="8">
              <small class="form-text text-muted">Dejar en blanco para no cambiar la contraseña.</small>
              <div class="invalid-feedback">La contraseña debe tener mín. 8 caracteres.</div>
            </div>
          </div>
          
          <div class="mb-3">
            <label for="edit-rol" class="form-label">Rol</label>
            <select class="form-select" id="edit-rol" name="rol" required>
              <option value="" disabled>Seleccionar un rol...</option>
              <option value="empleado">Empleado</option>
              <option value="colaborador">Colaborador</option>
              <option value="superadministrador">Superadministrador</option>
            </select>
            <div class="invalid-feedback">Debe seleccionar un rol.</div>
          </div>
          
          <div class="offcanvas-actions"> 
             <button type="button" class="dshb-btn-secondary" data-bs-dismiss="offcanvas">Cancelar</button>
             <button type="submit" class="dshb-btn-save-primary">Actualizar Empleado</button>
          </div>
        </form>
        
      </div>
    </div>
    
    {{-- =================================================== --}}
    {{-- 🔑 NUEVO: MODAL SIMPLE PARA ELIMINAR USUARIO --}}
    {{-- =================================================== --}}
    <div class="modal fade" id="modal-eliminar-usuario" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content" style="background-color: #F8F9FA; color: #212529;">
          <div class="modal-header">
            <h5 class="modal-title" id="modalEliminarLabel">Confirmar Eliminación</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>¿Estás seguro de que deseas eliminar a este empleado?</p>
            <p class="text-danger">Esta acción no se puede deshacer.</p>
          </div>
          <div class="modal-footer">
            <form id="form-eliminar-usuario">
                <input type="hidden" id="delete-user-id" name="id">
                <button type="button" class="dshb-btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="dshb-btn-save-primary" style="background-color: #dc3545;">Sí, Eliminar</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    
@endsection