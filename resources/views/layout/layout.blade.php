<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowTrack</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{--  1. LIBRERÍAS PRIMERO (Bootstrap y DataTables) --}}    
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/v/bs5/dt-2.1.3/datatables.min.css" rel="stylesheet">

    {{-- 🔑 5. NUEVO: CSS para los Botones de DataTables --}}
    <link href="https://cdn.datatables.net/buttons/3.0.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    {{--  2. TU CSS PERSONALIZADO (AL FINAL, para que sobrescriba a Bootstrap) --}}
    <link rel="stylesheet" href="{{ mix('css/flowtrack.css') }}">

    {{-- Google Fonts y Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    
</head>

{{-- 🔑 CLASE CONDICIONAL EN EL BODY --}}
{{-- Si es Superadmin, aplica "dshb-layout-admin" (Sidebar + Fondo Blanco) --}}
{{-- Si es Empleado, aplica "dshb-layout-employee" (Fondo Oscuro Centrado) --}}
<body class="@if(Auth::check() && Auth::user()->rol === 'superadministrador') dshb-layout-admin @else dshb-layout-employee @endif">
    
    <div class="dshb-app-wrapper"> 
        
        {{-- 1. SIDEBAR (Solo se muestra si es Superadministrador) --}}
        @if(Auth::check() && Auth::user()->rol === 'superadministrador')
            <aside class="dshb-sidebar">
                    <div class="dshb-sidebar-header">
                        <h2 class="flowtrack-title">
                            <span class="flow-word">FLOW</span><span class="track-word">TRACK</span>
                        </h2>
                    </div>
                
                <ul class="dshb-main-menu">
                    <li class="dshb-menu-item active"><a href="{{ route('dashboard') }}"><span class="material-symbols-outlined">dashboard</span>Dashboard</a></li>
                </ul>

                <h3 class="dshb-menu-category">ADMINISTRACIÓN</h3>
                <ul class="dshb-sub-menu">
                    <li class="dshb-menu-item"><a href="{{ route('admin.users.index') }}"><span class="material-symbols-outlined">groups</span>Usuarios</a></li>
                    <li class="dshb-menu-item"><a href="{{ route('admin.reports.index') }}"><span class="material-symbols-outlined">analytics</span>Reportes</a></li>
                    <li class="dshb-menu-item"><a href="{{ route('admin.qr.index') }}"><span class="material-symbols-outlined">qr_code_2</span>Configuración QR</a></li>
                </ul>

                <div class="dshb-sidebar-footer">
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dshb-logout-link">
                        <span class="material-symbols-outlined">logout</span>
                        Cerrar Sesión
                    </a>
                </div>
            </aside>
        @endif
        
        {{-- 2. ÁREA DE CONTENIDO PRINCIPAL --}}
        <div class="dshb-content-area">
            
            {{-- La Top Bar SÓLO aparece para el Superadministrador --}}
            @if(Auth::check() && Auth::user()->rol === 'superadministrador')
                <header class="dshb-top-bar">
                    <div class="dshb-module-title">
                        <h1 class="dshb-module-heading">Dashboard</h1> 
                    </div>
                    <div class="dshb-top-controls ms-auto">
                        <div id="live-clock" class="dshb-clock"></div>
                    </div>
                </header>
            @endif

            {{-- Contenido Específico de la Vista --}}
            <main class="dshb-page-content">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Formulario de Logout (oculto) --}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

   {{-- =================================================== --}}
                        {{-- SCRIPTS  --}}
    {{-- =================================================== --}}

    {{-- 1. JQUERY  --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    {{-- 2. BOOTSTRAP 5 JS  --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- 3. DATATABLES JS  --}}
    <script src="https://cdn.datatables.net/v/bs5/dt-2.1.3/datatables.min.js"></script>

    {{-- 🔑 4. NUEVO: Scripts para Botones (Excel, PDF, Print) --}}
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.print.min.js"></script>

    {{-- 4. SWEETALERT  --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Librería para generar Códigos QR --}}
    <script src="https://cdn.jsdelivr.net/npm/davidshimjs-qrcodejs@0.0.2/qrcode.min.js"></script>
    
    {{-- 5. APPCONFIG --}}
    <script>
        window.AppConfig = {
            loginRoute: "{{ route('login') }}",
            resetViewRoute: "{{ route('password.reset') }}",
            storeUserRoute: "{{ route('admin.users.store') }}",
            usersUpdateUrl: "{{ url('usuarios') }}", 
            usersDeleteUrl: "{{ url('usuarios') }}",
            qrIndexRoute: "{{ route('admin.qr.index') }}",
            qrStoreRoute: "{{ route('admin.qr.store') }}",
            qrUpdateUrl: "{{ url('configuracion-qr') }}",
            qrDeleteUrl: "{{ url('configuracion-qr') }}",
            qrStoreRoute: "{{ route('admin.qr.store') }}",
            qrUpdateUrl: "{{ url('configuracion-qr') }}",
            qrDeleteUrl: "{{ url('configuracion-qr') }}",
            baseUrl: "{{ url('/') }}"
            @if (session()->has('swal_success') || session()->has('swal_error'))
                swalSessionData: {
                    type: '{{ session()->has('swal_success') ? 'swal_success' : 'swal_error' }}',
                    message: '{{ session('swal_success') ?? session('swal_error') }}'
                }
            @endif
        };
    </script>
    
    {{-- 6. TU JS COMPILADO --}}
    <script src="{{ mix('js/flowtrack.js') }}"></script>
</body>
</html>