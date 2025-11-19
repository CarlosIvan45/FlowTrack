@extends('layout.layout')

@section('content')
    
    @auth
        {{-- 🔑 LÓGICA DE AUTORIZACIÓN --}}
        @if(Auth::user()->rol === 'superadministrador')
            
            {{-- 1. CONTENIDO DEL SUPERADMINISTRADOR (Fondo Claro) --}}
            <div class="dshb-admin-wrapper">
                
                <h1 class="dshb-page-title">Bienvenido, {{ Auth::user()->nombre }}</h1>

                <div class="dshb-quick-access-wrapper">
                    <h2 class="dshb-section-title">Acceso rápido</h2>
                    
                    <div class="dshb-quick-access-grid">
                        
                        {{-- CARD 1: CONSULTAR USUARIOS --}}
                        <a href="{{ route('admin.users.index') }}" class="dshb-quick-card">
                            <span class="material-symbols-outlined dshb-card-icon">groups</span>
                            <div class="dshb-card-content">
                                <h3 class="dshb-card-title">Consultar usuarios</h3>
                                <p class="dshb-card-description">Crea, consulta y elimina usuarios de la base de datos</p>
                            </div>
                            <span class="material-symbols-outlined dshb-card-arrow">chevron_right</span>
                        </a>
                        
                        {{-- CARD 2: REPORTES --}}
                        <a href="{{ route('admin.reports.index') }}" class="dshb-quick-card">
                            <span class="material-symbols-outlined dshb-card-icon">description</span>
                            <div class="dshb-card-content">
                                <h3 class="dshb-card-title">Reportes</h3>
                                <p class="dshb-card-description">Exporta reportes en formato PDF o Excel</p>
                            </div>
                            <span class="material-symbols-outlined dshb-card-arrow">chevron_right</span>
                        </a>

                        {{-- CARD 3: Configuración QR --}}
                        <a href="{{ route('admin.qr.index') }}" class="dshb-quick-card">
                            <span class="material-symbols-outlined dshb-card-icon">qr_code_2</span>
                            <div class="dshb-card-content">
                                <h3 class="dshb-card-title">Configuración QR</h3>
                                <p class="dshb-card-description">Administra las ubicaciones de registro.</p>
                            </div>
                            <span class="material-symbols-outlined dshb-card-arrow">chevron_right</span>
                        </a>
                    </div>
                </div>
            </div>
            
        @else
        
            {{-- 2. 🔑 CONTENIDO DEL EMPLEADO (Tarjeta de Asistencia Centrada) --}}
<div class="employee-view-wrapper">
    <div class="login-card assistance-card">
        <h1 class="flowtrack-title">
            <span class="flow-word">FLOW</span><span class="track-word">TRACK</span>
        </h1>

        @php
            \Carbon\Carbon::setLocale('es');

            // Determinar el texto del último registro
            $ultimoTexto = $ultimoRegistro
                ? ($ultimoRegistro->tipo_registro === 'ENTRADA'
                    ? 'Entrada registrada a las ' . \Carbon\Carbon::parse($ultimoRegistro->hora_registro)->timezone('America/Mexico_City')->format('H:i') . ' hrs'
                    : 'Salida registrada a las ' . \Carbon\Carbon::parse($ultimoRegistro->hora_registro)->timezone('America/Mexico_City')->format('H:i') . ' hrs')
                : 'No hay registros recientes';
        @endphp

        <h2 class="assistance-title">{{ $ultimoTexto }}</h2>

        <p class="assistance-subtitle">
            {{-- Mostrar la última fecha registrada si existe --}}
            @if($ultimoRegistro)
                Último registro el {{ \Carbon\Carbon::parse($ultimoRegistro->hora_registro)->timezone('America/Mexico_City')->translatedFormat('l d \d\e F \d\e Y')}}
            @else
                Aún no tienes registros de asistencia.
            @endif
        </p>

        {{-- Reloj en vivo --}}
        <div id="live-clock" class="live-clock"></div>

        <div class="assistance-icon-wrapper">
            <span class="material-symbols-outlined check-icon">check_circle</span>
        </div>

            {{-- 🔑 NUEVO: ENLACE PARA CERRAR SESIÓN (Otra Cuenta) --}}
            <div class="assistance-actions">
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="assistance-logout-link">
                    Iniciar sesión con otra cuenta
                </a>
            </div>
    </div>
</div>
        @endif
    @endauth
    
@endsection