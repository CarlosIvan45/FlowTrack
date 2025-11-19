@extends('layout.layout')

@section('content')
    
    @auth
        @if(Auth::user()->rol === 'superadministrador')
            
            {{-- 🔑 REUTILIZADO: Wrapper principal --}}
            <div class="dshb-admin-wrapper">
                
                {{-- 1. Encabezado de la Vista --}}
                {{-- 🔑 REUTILIZADO: dshb-table-header --}}
                <div class="dshb-table-header">
                    <div>
                        {{-- 🔑 REUTILIZADO: dshb-users-title (para consistencia) --}}
                        <h1 class="dshb-users-title">Configuración QR</h1> 
                        <p class="dshb-page-subtitle">Administra las ubicaciones de registro.</p>
                    </div>
                    <button class="dshb-btn-primary" data-bs-toggle="offcanvas" data-bs-target="#modal-crear-qr">
                        <span class="material-symbols-outlined">add</span>
                        Añadir Ubicación
                    </button>
                </div>

                {{-- 2. Contenedor de la Tabla --}}
                {{-- 🔑 REUTILIZADO: dshb-table-wrapper --}}
                <div class="dshb-table-wrapper">
                    <table id="dshb-qr-table" class="table table-hover"> 
                        <thead>
                            <tr>
                                <th>Código Único</th>
                                <th>Ubicación</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                                <th>QR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($locations as $location)
                                <tr data-id="{{ $location->id }}">
                                    <td>{{ $location->codigo_unico }}</td>
                                    <td>{{ $location->ubicacion }}</td>
                                    <td>
                                        @if($location->esta_activo)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{-- 🔑 REUTILIZADO: dshb-action-btn --}}
                                        <button class="dshb-action-btn btn-edit" data-bs-toggle="offcanvas" data-bs-target="#modal-editar-qr">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                        <button class="dshb-action-btn btn-delete" data-bs-toggle="modal" data-bs-target="#modal-eliminar-qr">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                        {{-- 🔑 NUEVO: Botón de Imprimir --}}
                                        <button class="dshb-action-btn btn-print">
                                            <span class="material-symbols-outlined">print</span>
                                        </button>
                                    </td>
                                    </td>
                                    {{-- 🔑 NUEVO CONTENEDOR ( celda ) PARA EL QR --}}
                                    <td>
                                        <div class="qr-code-container" 
                                            data-codigo="{{ $location->codigo_unico }}"
                                            data-ubicacion="{{ $location->ubicacion }}"
                                            id="qr-{{ $location->id }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modal-qr-zoom">
                                            {{-- El JS generará el QR aquí --}}
                                        </div>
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
    {{-- MODAL (OFFCANVAS) PARA CREAR UBICACIÓN --}}
    {{-- =================================================== --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="modal-crear-qr" aria-labelledby="modalCrearQrLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="modalCrearQrLabel">Añadir Nueva Ubicación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        
        <form id="form-crear-qr" novalidate>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="crear-codigo_unico" class="form-label">Código Único</label>
              <input type="text" class="form-control" id="crear-codigo_unico" name="codigo_unico" required>
              <div class="invalid-feedback">El código es requerido (ej. ENTRADA_PRINCIPAL).</div>
            </div>
            <div class="col-md-6 mb-3">
              <label for="crear-ubicacion" class="form-label">Nombre Ubicación</label>
              <input type="text" class="form-control" id="crear-ubicacion" name="ubicacion" required>
              <div class="invalid-feedback">El nombre es requerido.</div>
            </div>
          </div>
          <div class="mb-3">
            <label for="crear-esta_activo" class="form-label">Estado</label>
            <select class="form-select" id="crear-esta_activo" name="esta_activo" required>
              <option value="1" selected>Activo</option>
              <option value="0">Inactivo</option>
            </select>
          </div>
          
          <div class="offcanvas-actions"> 
             <button type="button" class="dshb-btn-secondary" data-bs-dismiss="offcanvas">Cancelar</button>
             <button type="submit" class="dshb-btn-save-primary">Guardar Ubicación</button>
          </div>
        </form>
        
      </div>
    </div>

    {{-- =================================================== --}}
    {{-- MODAL (OFFCANVAS) PARA EDITAR UBICACIÓN --}}
    {{-- =================================================== --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="modal-editar-qr" aria-labelledby="modalEditarQrLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="modalEditarQrLabel">Editar Ubicación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        
        <form id="form-editar-qr" novalidate>
          <input type="hidden" id="edit-location-id" name="id">
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="edit-codigo_unico" class="form-label">Código Único</label>
              <input type="text" class="form-control" id="edit-codigo_unico" name="codigo_unico" required>
              <div class="invalid-feedback">El código es requerido.</div>
            </div>
            <div class="col-md-6 mb-3">
              <label for="edit-ubicacion" class="form-label">Nombre Ubicación</label>
              <input type="text" class="form-control" id="edit-ubicacion" name="ubicacion" required>
              <div class="invalid-feedback">El nombre es requerido.</div>
            </div>
          </div>
          <div class="mb-3">
            <label for="edit-esta_activo" class="form-label">Estado</label>
            <select class="form-select" id="edit-esta_activo" name="esta_activo" required>
              <option value="1">Activo</option>
              <option value="0">Inactivo</option>
            </select>
          </div>
          
          <div class="offcanvas-actions"> 
             <button type="button" class="dshb-btn-secondary" data-bs-dismiss="offcanvas">Cancelar</button>
             <button type="submit" class="dshb-btn-save-primary">Actualizar Ubicación</button>
          </div>
        </form>
        
      </div>
    </div>
    
    {{-- =================================================== --}}
    {{-- MODAL SIMPLE PARA ELIMINAR UBICACIÓN --}}
    {{-- =================================================== --}}
    <div class="modal fade" id="modal-eliminar-qr" tabindex="-1" aria-labelledby="modalEliminarQrLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content" style="background-color: #F8F9FA; color: #212529;">
          <div class="modal-header">
            <h5 class="modal-title" id="modalEliminarQrLabel">Confirmar Eliminación</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>¿Estás seguro de que deseas eliminar esta ubicación?</p>
            <p class="text-danger">Esta acción no se puede deshacer.</p>
          </div>
          <div class="modal-footer">
            <form id="form-eliminar-qr">
                <input type="hidden" id="delete-location-id" name="id">
                <button type="button" class="dshb-btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="dshb-btn-save-primary" style="background-color: #dc3545;">Sí, Eliminar</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    {{-- =================================================== --}}
    {{-- 🔑 NUEVO: MODAL PARA EL ZOOM DEL QR --}}
    {{-- =================================================== --}}
    <div class="modal fade" id="modal-qr-zoom" tabindex="-1" aria-labelledby="modalQrZoomLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-sm"> {{-- modal-sm para tamaño pequeño --}}
        <div class="modal-content" style="background-color: #F8F9FA; color: #212529;">
          <div class="modal-header">
            <h5 class="modal-title" id="modalQrZoomLabel">QR Ubicación</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body d-flex justify-content-center align-items-center" 
               id="modal-qr-zoom-content">
            {{-- El JS generará el QR grande aquí --}}
          </div>
        </div>
      </div>
    </div>

@endsection