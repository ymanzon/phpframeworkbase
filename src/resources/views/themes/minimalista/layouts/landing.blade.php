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
    <meta property="og:image" content="{{ config('inmobiliaria.hero.imagen') }}">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('inmobiliaria.seo.titulo') }}">
    <meta name="twitter:description" content="{{ config('inmobiliaria.seo.descripcion') }}">
    <meta name="twitter:image" content="{{ config('inmobiliaria.hero.imagen') }}">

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
            <a class="brand" href="#inicio" aria-label="{{ config('inmobiliaria.nombre') }}, inicio">
                <span class="brand-symbol">{{ strtolower(substr(config('inmobiliaria.logo_texto'), 0, 1)) }}.</span>
                <span class="brand-name">{{ strtoupper(config('inmobiliaria.nombre')) }}<small>REAL ESTATE</small></span>
            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>

            <nav class="main-nav" id="mainNav">
                <a href="#inicio">Inicio</a>
                <a href="#propiedades">Propiedades</a>
                <a href="#filosofia">Filosofía</a>
                <a href="#contacto">Contacto</a>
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
                <a class="button button-dark header-cta" href="#contacto">Hablemos <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </div>
    </header>

    <main>
        @if(config('inmobiliaria.secciones.hero'))
        <!-- HERO EDITORIAL -->
        <section class="hero" id="inicio">
            <div class="hero-image-wrap">
                <img
                    class="hero-image"
                    src="{{ config('inmobiliaria.hero.imagen') }}"
                    alt="Residencia contemporánea de arquitectura minimalista"
                    fetchpriority="high"
                >
                <div class="hero-shade"></div>
            </div>

            <div class="container hero-content">
                <div class="hero-copy reveal">
                    <span class="eyebrow light-eyebrow"><span></span> ESPACIOS CON IDENTIDAD</span>
                    <h1>{{ config('inmobiliaria.hero.titulo') }}</h1>
                    <p>{{ config('inmobiliaria.hero.subtitulo') }}</p>
                    <div class="hero-actions">
                        <a href="#propiedades" class="button button-light">{{ config('inmobiliaria.hero.texto_boton_principal') }} <i class="bi bi-arrow-down-right"></i></a>
                        <a href="#filosofia" class="text-link light-link">Conoce nuestra esencia <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>

                <div class="hero-caption">
                    <span>01 / 04</span>
                    <span>ARQUITECTURA · ESTILO DE VIDA · INVERSIÓN</span>
                </div>
            </div>

            <div class="hero-side-note">HABITAR ES SENTIRSE EN CASA</div>
        </section>

        <!-- INTRO -->
        <section class="intro-section section-space">
            <div class="container intro-grid">
                <div class="intro-index reveal">
                    <span class="eyebrow">01 — NUESTRA VISIÓN</span>
                    <span class="vertical-line"></span>
                    <span class="small-note">UNA FORMA DISTINTA DE ELEGIR</span>
                </div>
                <div class="intro-copy reveal">
                    <h2>Más que encontrar una propiedad, buscamos <em>el lugar correcto.</em></h2>
                    <p>Creemos que cada espacio cuenta una historia. Por eso reunimos propiedades que destacan por su diseño, ubicación y potencial, acompañándote con criterio y atención en cada decisión.</p>
                    <a href="#filosofia" class="text-link">Descubre nuestra filosofía <i class="bi bi-arrow-up-right"></i></a>
                </div>
            </div>
        </section>
        @endif

        <!-- Contenido principal -->
        @yield('content')

        <!-- FILOSOFÍA -->
        <section class="philosophy-section" id="filosofia">
            <div class="philosophy-image">
                <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1400&q=85" alt="Interior cálido de residencia contemporánea" loading="lazy">
            </div>
            <div class="philosophy-content">
                <span class="eyebrow">03 — LA FILOSOFÍA {{ strtoupper(config('inmobiliaria.nombre')) }}</span>
                <h2>La belleza está en los detalles. <em>La confianza, en el proceso.</em></h2>
                <p>Entendemos que elegir un inmueble es una decisión importante. Nuestra forma de trabajar combina sensibilidad estética, conocimiento del mercado y acompañamiento cercano.</p>
                <a href="#contacto" class="button button-outline">Conversemos <i class="bi bi-arrow-up-right"></i></a>
                <span class="philosophy-number">{{ strtoupper(substr(config('inmobiliaria.logo_texto'), 0, 1)) }} / {{ date('Y') }}</span>
            </div>
        </section>

        <!-- CIFRAS -->
        <section class="numbers-section section-space">
            <div class="container numbers-grid">
                <div class="numbers-intro reveal">
                    <span class="eyebrow">04 — NUESTRO COMPROMISO</span>
                    <h2>Decisiones con <em>perspectiva.</em></h2>
                </div>
                <div class="number-item reveal">
                    <strong data-count="100" data-suffix="%">0%</strong>
                    <span>Atención personalizada</span>
                </div>
                <div class="number-item reveal">
                    <strong data-count="360" data-suffix="°">0°</strong>
                    <span>Acompañamiento integral</span>
                </div>
                <div class="number-item reveal">
                    <strong data-count="1" data-suffix=" a 1">0</strong>
                    <span>Relación cercana</span>
                </div>
            </div>
        </section>
    </main>

    @include('sections.calculadora')

    @if(config('inmobiliaria.secciones.contacto'))
    @include('sections.contact')
    @endif

    <footer class="site-footer">
        <div class="container footer-main">
            <div class="footer-brand">
                <a class="brand" href="#inicio"><span class="brand-symbol">{{ strtolower(substr(config('inmobiliaria.logo_texto'), 0, 1)) }}.</span><span class="brand-name">{{ strtoupper(config('inmobiliaria.nombre')) }}<small>REAL ESTATE</small></span></a>
                <p>Espacios con identidad.<br>Decisiones con perspectiva.</p>
            </div>
            <div class="footer-column"><span>EXPLORA</span><a href="#inicio">Inicio</a><a href="#propiedades">Propiedades</a><a href="#filosofia">Filosofía</a></div>
            <div class="footer-column"><span>CONTACTO</span><a href="mailto:{{ config('inmobiliaria.correo') }}">{{ config('inmobiliaria.correo') }}</a><a href="tel:{{ str_replace(' ', '', config('inmobiliaria.telefono')) }}">{{ config('inmobiliaria.telefono') }}</a><span>{{ config('inmobiliaria.ciudad') }}</span></div>
            <div class="footer-column"><span>SÍGUENOS</span>@if(config('inmobiliaria.redes.instagram'))<a href="https://instagram.com/{{ ltrim(config('inmobiliaria.redes.instagram'), '@') }}" target="_blank" rel="noopener">Instagram <i class="bi bi-arrow-up-right"></i></a>@endif @if(config('inmobiliaria.redes.facebook'))<a href="https://facebook.com{{ config('inmobiliaria.redes.facebook') }}" target="_blank" rel="noopener">Facebook <i class="bi bi-arrow-up-right"></i></a>@endif</div>
        </div>
        <div class="container footer-bottom"><span>© <span id="currentYear"></span> {{ config('inmobiliaria.nombre') }}. Todos los derechos reservados.</span><span><a href="{{ route('aviso-privacidad') }}">Aviso de privacidad</a> · <a href="{{ route('terminos') }}">Términos y condiciones</a></span><a href="#inicio">Volver arriba ↑</a></div>
    </footer>

    {{-- Botón flotante de WhatsApp en toda la página --}}
    @if(config('inmobiliaria.whatsapp'))
    <a href="https://wa.me/{{ config('inmobiliaria.whatsapp') }}?text={{ urlencode(config('inmobiliaria.whatsapp_mensaje_generico')) }}" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp"><i class="bi bi-whatsapp"></i></a>
    @endif

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Valores del config para el JavaScript del catálogo -->
    @php
        $inmobiliariaJs = [
            'whatsapp' => config('inmobiliaria.whatsapp'),
            'mensajeGenerico' => config('inmobiliaria.whatsapp_mensaje_generico'),
            'estiloTarjeta' => config('inmobiliaria.estilo_tarjeta'),
            'radioBordes' => config('inmobiliaria.radio_bordes'),
            'porPagina' => config('inmobiliaria.propiedades_por_pagina'),
            'orden' => config('inmobiliaria.orden_propiedades'),
            'mostrarPrecio' => config('inmobiliaria.mostrar_precio'),
            'moneda' => config('inmobiliaria.moneda'),
            'ciudades' => config('inmobiliaria.ciudades'),
            'tema' => config('inmobiliaria.tema'),
        ];
    @endphp
    <script>
    window.INMOBILIARIA = @json($inmobiliariaJs);
    </script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/mapa-catalogo.js') }}"></script>
    <script src="{{ asset('js/calculadora.js') }}"></script>
    <script src="{{ asset('themes/minimalista/js/presentacion.js') }}"></script>

    @stack('scripts')
    @include('partials.widget-interiacore')
</body>
</html>
