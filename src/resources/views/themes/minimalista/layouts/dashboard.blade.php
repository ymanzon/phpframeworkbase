<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f4f0e8">
    <title>@yield('title', 'Panel - ' . config('inmobiliaria.nombre'))</title>

    <!-- Bootstrap CSS (los formularios, tablas y modales del panel lo usan) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (interruptor claro/oscuro del tema) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="icon" type="image/svg+xml" href="/logo.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('themes/minimalista/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('themes/minimalista/css/panel.css') }}">

    @yield('styles')
</head>
<body class="panel-tema">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 panel-sidebar" id="sidebar">
                <div class="panel-brand">
                    <a href="{{ route('dashboard') }}" aria-label="{{ config('inmobiliaria.nombre') }}, panel">
                        <span class="brand-symbol">{{ strtolower(substr(config('inmobiliaria.logo_texto'), 0, 1)) }}.</span>
                        <span class="brand-name">{{ strtoupper(config('inmobiliaria.nombre')) }}<small>PANEL</small></span>
                    </a>
                </div>

                <nav class="nav flex-column panel-nav">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt me-3"></i>
                        Inicio
                    </a>
                    <a class="nav-link {{ request()->routeIs('inmuebles.*') ? 'active' : '' }}" href="{{ route('inmuebles.index') }}">
                        <i class="fas fa-building me-3"></i>
                        Inmuebles
                    </a>
                    @can('usuarios.ver')
                    <a class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}" href="{{ route('usuarios.index') }}">
                        <i class="fas fa-users me-3"></i>
                        Usuarios
                    </a>
                    @endcan
                    @can('roles.ver')
                    <a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}">
                        <i class="fas fa-user-shield me-3"></i>
                        Roles
                    </a>
                    @endcan
                    @can('leads.ver')
                    <a class="nav-link {{ request()->routeIs('leads.*') ? 'active' : '' }}" href="{{ route('leads.index') }}">
                        <i class="fas fa-inbox me-3"></i>
                        Leads
                    </a>
                    @endcan
                </nav>

                <div class="panel-sidebar-footer">
                    <a class="panel-sidebar-link" href="{{ route('home') }}">
                        <i class="fas fa-globe me-3"></i>
                        Ver sitio web
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="panel-sidebar-link panel-logout">
                            <i class="fas fa-sign-out-alt me-3"></i>
                            Cerrar Sesión
                        </button>
                    </form>
                    <button class="btn btn-outline-secondary d-md-none w-100 mt-2" type="button" onclick="toggleSidebar()">
                        <i class="fas fa-close"></i>
                    </button>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <!-- Top Navbar -->
                <nav class="panel-topbar">
                    <button class="btn btn-outline-secondary d-md-none" type="button" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>

                    <span class="panel-page-title">
                        @yield('page-title', 'Control de inmuebles')
                    </span>

                    <div class="panel-topbar-tools">
                        <button class="theme-toggle" id="themeToggle" type="button" aria-label="Cambiar apariencia">
                            <i class="bi bi-moon-stars" id="themeIcon"></i>
                            <span id="themeLabel">Oscuro</span>
                        </button>
                        <span class="panel-user">
                            <i class="fas fa-user me-2"></i>
                            {{ Auth::user()->name }}
                        </span>
                    </div>
                </nav>

                <!-- Page Content -->
                <div class="panel-main">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('themes/minimalista/js/presentacion.js') }}"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        // Auto-hide toasts
        $(document).ready(function() {
            $('.toast').each(function() {
                setTimeout(() => {
                    $(this).fadeOut();
                }, 5000);
            });
        });
    </script>

    @yield('scripts')

    <!-- Alerts -->
    @if(session('success'))
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
            <div class="toast show" role="alert">
                <div class="toast-header bg-success text-white">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong class="me-auto">Éxito</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('success') }}
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
            <div class="toast show" role="alert">
                <div class="toast-header bg-danger text-white">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong class="me-auto">Error</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('error') }}
                </div>
            </div>
        </div>
    @endif
</body>
</html>
