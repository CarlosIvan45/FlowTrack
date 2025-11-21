<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowTrack</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- 1. BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- 2. DATATABLES (Bootstrap 5 + Buttons bundle correcto) --}}
    <link href="https://cdn.datatables.net/v/bs5/dt-2.1.3/b-3.0.2/datatables.min.css" rel="stylesheet">

    {{-- 3. TU CSS PERSONALIZADO --}}
    <link rel="stylesheet" href="{{ mix('css/flowtrack.css') }}">

    {{-- 4. FONTS --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body class="@if(Auth::check() && Auth::user()->rol === 'superadministrador') dshb-layout-admin @else dshb-layout-employee @endif">

    <div class="dshb-app-wrapper">

        {{-- SIDEBAR --}}
        @if(Auth::check() && Auth::user()->rol === 'superadministrador')
        <aside class="dshb-sidebar">
            <div class="dshb-sidebar-header">
                <h2 class="flowtrack-title">
                    <span class="flow-word">FLOW</span><span class="track-word">TRACK</span>
                </h2>
            </div>

            <ul class="dshb-main-menu">
                <li class="dshb-menu-item active">
                    <a href="{{ route('dashboard') }}">
                        <span class="material-symbols-outlined">dashboard</span>Dashboard
                    </a>
                </li>
            </ul>

            <h3 class="dshb-menu-category">ADMINISTRACIÓN</h3>

            <ul class="dshb-sub-menu">
                <li class="dshb-menu-item">
                    <a href="{{ route('admin.users.index') }}"><span class="material-symbols-outlined">groups</span>Usuarios</a>
                </li>

                <li class="dshb-menu-item">
                    <a href="{{ route('admin.reports.index') }}"><span class="material-symbols-outlined">analytics</span>Reportes</a>
                </li>

                <li class="dshb-menu-item">
                    <a href="{{ route('admin.qr.index') }}"><span class="material-symbols-outlined">qr_code_2</span>Configuración QR</a>
                </li>
            </ul>

            <div class="dshb-sidebar-footer">
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dshb-logout-link">
                    <span class="material-symbols-outlined">logout</span>
                    Cerrar Sesión
                </a>
            </div>
        </aside>
        @endif

        {{-- CONTENIDO PRINCIPAL --}}
        <div class="dshb-content-area">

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

            <main class="dshb-page-content">
                @yield('content')
            </main>

        </div>
    </div>

    {{-- LOGOUT --}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    {{-- =================================================== --}}
    {{-- JS GLOBAL --}}
    {{-- =================================================== --}}

    {{-- 1. JQUERY --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- 2. BOOTSTRAP --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- 3. DATATABLES (bundle correcto con Buttons) --}}
    <script src="https://cdn.datatables.net/v/bs5/dt-2.1.3/b-3.0.2/b-html5-3.0.2/b-print-3.0.2/datatables.min.js"></script>

    {{-- Dependencias para Excel/PDF --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    {{-- 4. SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- 5. QR --}}
    <script src="https://cdn.jsdelivr.net/npm/davidshimjs-qrcodejs@0.0.2/qrcode.min.js"></script>

    {{-- 6. APPCONFIG --}}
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
            baseUrl: "{{ url('/') }}",

            @if (session()->has('swal_success') || session()->has('swal_error'))
            swalSessionData: {
                type: '{{ session()->has('swal_success') ? 'swal_success' : 'swal_error' }}',
                message: '{{ session('swal_success') ?? session('swal_error') }}'
            }
            @endif
        };
    </script>

    {{-- 7. JS COMPILADO --}}
    <script src="{{ mix('js/flowtrack.js') }}"></script>

</body>
</html>
