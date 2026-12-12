<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f0e8">
    <meta name="description" content="{{ config('inmobiliaria.seo.descripcion') }}">
    <meta name="keywords" content="{{ config('inmobiliaria.seo.keywords') }}">
    <meta name="author" content="{{ config('inmobiliaria.nombre') }}">
    <meta name="robots" content="index, follow">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="{{ config('inmobiliaria.seo.titulo') }}">
    <meta property="og:description" content="{{ config('inmobiliaria.seo.descripcion') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ config('app.url') }}">
    <meta property="og:image" content="{{ config('app.url') }}{{ config('inmobiliaria.logo') }}">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('inmobiliaria.seo.titulo') }}">
    <meta name="twitter:description" content="{{ config('inmobiliaria.seo.descripcion') }}">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ config('app.url') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/logo.svg">

    <title>@yield('title', config('inmobiliaria.nombre'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="{{ asset('themes/minimalista/css/styles.css') }}">
    @yield('styles')
</head>

<body>
    <div class="announcement">
        <div class="container announcement-inner">
            <span>REAL ESTATE · {{ strtoupper(config('inmobiliaria.estado')) }}, {{ strtoupper(config('inmobiliaria.pais')) }}</span>
            <span>Una selección de espacios extraordinarios</span>
        </div>
    </div>

    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a class="brand" href="{{ url('/') }}" aria-label="{{ config('inmobiliaria.nombre') }}, inicio">
                <span class="brand-symbol">{{ strtolower(substr(config('inmobiliaria.logo_texto'), 0, 1)) }}.</span>
                <span class="brand-name">{{ strtoupper(config('inmobiliaria.nombre')) }}<small>REAL ESTATE</small></span>
            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>

            <nav class="main-nav" id="mainNav">
                <a href="{{ url('/') }}#inicio">Inicio</a>
                <a href="{{ url('/') }}#propiedades">Propiedades</a>
                <a href="{{ url('/') }}#filosofia">Filosofía</a>
                <a href="{{ url('/') }}#contacto">Contacto</a>
                @auth
                <a href="{{ route('dashboard') }}">Panel</a>
                @else
                <a href="{{ route('login') }}">Iniciar sesión</a>
                @endauth
            </nav>

            <div class="header-tools">
                <button class="theme-toggle" id="themeToggle" type="button" aria-label="Cambiar apariencia">
                    <i class="bi bi-moon-stars" id="themeIcon"></i>
                    <span id="themeLabel">Oscuro</span>
                </button>
                <a class="button button-dark header-cta" href="{{ url('/') }}#contacto">Hablemos <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </div>
    </header>

    <!-- Contenido principal -->
    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-main">
            <div class="footer-brand">
                <a class="brand" href="{{ url('/') }}"><span class="brand-symbol">{{ strtolower(substr(config('inmobiliaria.logo_texto'), 0, 1)) }}.</span><span class="brand-name">{{ strtoupper(config('inmobiliaria.nombre')) }}<small>REAL ESTATE</small></span></a>
                <p>Espacios con identidad.<br>Decisiones con perspectiva.</p>
            </div>
            <div class="footer-column"><span>EXPLORA</span><a href="{{ url('/') }}#inicio">Inicio</a><a href="{{ url('/') }}#propiedades">Propiedades</a><a href="{{ url('/') }}#filosofia">Filosofía</a></div>
            <div class="footer-column"><span>CONTACTO</span><a href="mailto:{{ config('inmobiliaria.correo') }}">{{ config('inmobiliaria.correo') }}</a><a href="tel:{{ str_replace(' ', '', config('inmobiliaria.telefono')) }}">{{ config('inmobiliaria.telefono') }}</a><span>{{ config('inmobiliaria.ciudad') }}</span></div>
            <div class="footer-column"><span>SÍGUENOS</span>@if(config('inmobiliaria.redes.instagram'))<a href="https://instagram.com/{{ ltrim(config('inmobiliaria.redes.instagram'), '@') }}" target="_blank" rel="noopener">Instagram <i class="bi bi-arrow-up-right"></i></a>@endif @if(config('inmobiliaria.redes.facebook'))<a href="https://facebook.com{{ config('inmobiliaria.redes.facebook') }}" target="_blank" rel="noopener">Facebook <i class="bi bi-arrow-up-right"></i></a>@endif</div>
        </div>
        <div class="container footer-bottom"><span>© <span id="currentYear"></span> {{ config('inmobiliaria.nombre') }}. Todos los derechos reservados.</span><span><a href="{{ route('aviso-privacidad') }}">Aviso de privacidad</a> · <a href="{{ route('terminos') }}">Términos y condiciones</a></span><a href="{{ url('/') }}#inicio">Volver arriba ↑</a></div>
    </footer>

    {{-- Botón flotante de WhatsApp en toda la página --}}
    @if(config('inmobiliaria.whatsapp'))
    <a href="https://wa.me/{{ config('inmobiliaria.whatsapp') }}?text={{ urlencode(config('inmobiliaria.whatsapp_mensaje_generico')) }}" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp"><i class="bi bi-whatsapp"></i></a>
    @endif

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('themes/minimalista/js/presentacion.js') }}"></script>

    @yield('scripts')
    @stack('scripts')
</body>
</html>
