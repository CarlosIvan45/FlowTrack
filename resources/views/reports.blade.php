@extends('layout.layout')

@section('content')

@auth
@if(Auth::user()->rol === 'superadministrador')

<div class="dshb-admin-wrapper">
    
    {{-- 1. Encabezado de la Vista --}}
    <div class="dshb-table-header">
        <div>
            <h1 class="dshb-users-title">Reportes de Asistencia</h1>
            <p class="dshb-page-subtitle">Exporta todos los registros de entradas y salidas.</p>
        </div>
        
        {{-- 🔑 CORRECCIÓN: Elimina el div #reports-export-buttons --}}
        {{-- DataTables insertará los botones arriba de la tabla --}}

    </div>

    {{-- 2. Contenedor de la Tabla --}}
    <div class="dshb-table-wrapper">
        <table id="dshb-reports-table" class="table table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Empleado</th>
                    <th>Matrícula</th>
                    <th>Tipo</th>
                    <th>Fecha y Hora</th>
                    <th>Ubicación (QR)</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registros as $registro)
                <tr>
                    <td>{{ $registro->id }}</td>
                    <td>{{ $registro->empleado ? $registro->empleado->nombre : 'Usuario eliminado' }}</td>
                    <td>{{ $registro->empleado ? $registro->empleado->matricula : 'N/A' }}</td>
                    <td>
                        @if($registro->tipo_registro == 'ENTRADA')
                            <span class="badge bg-success">Entrada</span>
                        @else
                            <span class="badge bg-secondary">Salida</span>
                        @endif
                    </td>
                    <td>{{ $registro->hora_registro }}</td>
                    <td>{{ $registro->ubicacionQr ? $registro->ubicacionQr->ubicacion : 'Ubicación eliminada' }}</td>
                    <td>{{ $registro->ip_registro }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endif
@endauth

@endsection