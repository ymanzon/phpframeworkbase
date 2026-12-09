<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f4f0e8">
    <title>@yield('title', config('inmobiliaria.nombre'))</title>

    <!-- Bootstrap CSS (los formularios de acceso lo usan) -->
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

    @stack('styles')
    @yield('styles')
</head>
<body class="panel-tema auth-tema">

    <header class="auth-header">
        <div class="container auth-header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ config('inmobiliaria.nombre') }}, inicio">
                <span class="brand-symbol">{{ strtolower(substr(config('inmobiliaria.logo_texto'), 0, 1)) }}.</span>
                <span class="brand-name">{{ strtoupper(config('inmobiliaria.nombre')) }}<small>REAL ESTATE</small></span>
            </a>
            <button class="theme-toggle" id="themeToggle" type="button" aria-label="Cambiar apariencia">
                <i class="bi bi-moon-stars" id="themeIcon"></i>
                <span id="themeLabel">Oscuro</span>
            </button>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="auth-footer">
        <div class="container auth-footer-inner">
            <span>© <span id="currentYear"></span> {{ config('inmobiliaria.nombre') }}. {{ config('inmobiliaria.eslogan') }}.</span>
            <span>
                <a href="{{ route('aviso-privacidad') }}">Aviso de privacidad</a>
                ·
                <a href="{{ route('terminos') }}">Términos y condiciones</a>
            </span>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('themes/minimalista/js/presentacion.js') }}"></script>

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
