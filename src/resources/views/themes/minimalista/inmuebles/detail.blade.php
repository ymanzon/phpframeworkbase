@extends('layouts.detail')

@section('title', 'Detalle de Propiedad')

@section('content')
<main class="detail-top">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ url('/') }}">Inicio</a>
            <span>/</span>
            <a href="{{ url('/') }}#propiedades">Propiedades</a>
            <span>/</span>
            <span id="breadcrumbTitle">Detalle</span>
        </div>

        <div id="detailNotFound" class="empty-state" hidden>
            <i class="bi bi-house-exclamation"></i>
            <h3>Propiedad no encontrada</h3>
            <p>El inmueble solicitado no está disponible o el enlace es incorrecto.</p>
            <a href="{{ url('/') }}#propiedades" class="button button-dark">Volver a propiedades</a>
        </div>

        <div id="detailContent">
            <!-- El contenido se carga por JavaScript desde /api/inmuebles -->
        </div>
    </div>
</main>

<section class="properties-section section-space" id="seccionRelacionadas">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">DESCUBRE MÁS</span>
                <h2>Otros espacios <em>seleccionados.</em></h2>
            </div>
            <a href="{{ url('/') }}#propiedades" class="text-link">Ver catálogo completo <i class="bi bi-arrow-up-right"></i></a>
        </div>
        <div class="properties-grid" id="relatedProperties"></div>
    </div>
</section>

{{-- Calculadora hipotecaria con el precio de esta propiedad --}}
@include('sections.calculadora')
@endsection

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="../../js/calculadora.js"></script>
    @php
        // Datos del formulario de la ficha tras un envío con errores o
        // con éxito: el formulario se dibuja por JavaScript, así que
        // llegan aquí para prellenarlo y mostrar los mensajes.
        $fichaForm = [
            'errores' => $errors->any() ? $errors->messages() : [],
            'old' => [
                'nombre' => old('nombre', ''),
                'correo' => old('correo', ''),
                'telefono' => old('telefono', ''),
                'mensaje' => old('mensaje', 'Me interesa esta propiedad. ¿Me pueden dar más información?'),
            ],
            'exito' => session('success'),
        ];
    @endphp
    <script>
    // Ficha del tema minimalista: datos de la API (/api/inmuebles) con la
    // maquetación del diseñador. El formulario de la ficha envía
    // a la ruta del sistema (contacto.enviar) con el id de la propiedad.
    const CONTACTO_URL = "{{ route('contacto.enviar') }}";
    const CSRF_TOKEN = "{{ csrf_token() }}";
    const WHATSAPP_NUMERO = "{{ config('inmobiliaria.whatsapp') }}";
    const FICHA_FORM = @json($fichaForm);

    function getPropertyIdFromUrl() {
        return {{ $id }};
    }

    // Foto: si ya es una URL (http, ej. Unsplash) se usa tal cual;
    // si es un nombre de archivo, vive en storage/ (subido desde el panel).
    function fotoUrl(foto) {
        if (!foto) return '';
        return foto.indexOf('http') === 0 ? foto : '/storage/' + foto;
    }

    // Galería de ejemplo del diseño, cuando la propiedad no tiene fotos.
    const IMAGENES_FALLBACK = [
        'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1400&q=85',
        'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=900&q=85',
        'https://images.unsplash.com/photo-1600607687644-c7171b42498f?auto=format&fit=crop&w=900&q=85',
    ];

    function escHtml(valor) {
        return String(valor == null ? '' : valor)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function formatNumber(price) {
        return new Intl.NumberFormat("en-US", {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        }).format(price);
    }

    function formatNumberwhiouthDecimals(value) {
        return new Intl.NumberFormat("en-US", {
            minimumFractionDigits: 1,
            maximumFractionDigits: 1,
        }).format(value);
    }

    function stringToHtml(jsonString) {
        let text;
        try {
            let parsed = JSON.parse(jsonString);
            text = (typeof parsed === 'string') ? parsed : jsonString;
        } catch (e) {
            text = jsonString;
        }
        text = text.trim().replace(/\r\n|\r/g, '\n');
        return text
            .split('\n')
            .filter(line => line.trim().length > 0)
            .map(line => `<p>${escHtml(line.trim())}</p>`)
            .join('\n');
    }

    function precioPropiedad(property) {
        const precio = '$' + formatNumber(property.precio);
        return property.tipo === 'Renta' ? precio + ' / mes' : precio;
    }

    function displayPropertyDetail(property) {
        const contentDiv = document.getElementById('detailContent');
        const notFound = document.getElementById('detailNotFound');
        const breadcrumbTitle = document.getElementById('breadcrumbTitle');

        if (!property) {
            contentDiv.hidden = true;
            notFound.hidden = false;
            document.title = 'Propiedad no encontrada - {{ config('inmobiliaria.nombre') }}';
            return;
        }

        contentDiv.hidden = false;
        notFound.hidden = true;

        document.title = property.nombre + ' - {{ config('inmobiliaria.nombre') }}';
        breadcrumbTitle.textContent = property.nombre;

        // Botón "Calcular mi crédito": solo si la sección calculadora está en la página.
        const calcBtnHtml = document.getElementById('calculadora')
            ? `<a href="#calculadora" class="calc-btn" onclick="document.getElementById('calculadora').scrollIntoView({behavior:'smooth'}); return false;">
                   <i class="bi bi-calculator"></i>
                   Calcular mi crédito
               </a>`
            : '';

        // Galería: fotos de la API; si no hay, las 3 de ejemplo del diseño.
        let imagenes = (property.fotos || []).map(fotoUrl).filter(Boolean);
        if (imagenes.length === 0) imagenes = IMAGENES_FALLBACK.slice();
        while (imagenes.length < 3) imagenes.push(imagenes[0]);
        imagenes = imagenes.slice(0, 3);
        const galeriaHtml = imagenes.map((img, index) => `
            <img src="${escHtml(img)}" alt="${escHtml(property.nombre)} · fotografía ${index + 1}"
                 class="${index === 0 ? 'gallery-main' : ''}" loading="${index === 0 ? 'eager' : 'lazy'}">
        `).join('');

        // Características: tipo, recámaras, baños, construcción y terreno.
        const caracteristicas = [
            { icono: 'bi-house', valor: escHtml(property.tipo), nombre: 'Tipo' },
            { icono: 'bi-door-open', valor: property.numero_cuartos || '—', nombre: 'Recámaras' },
            { icono: 'bi-droplet', valor: property.numero_banos ? formatNumberwhiouthDecimals(property.numero_banos) : '—', nombre: 'Baños' },
            { icono: 'bi-bounding-box', valor: property.tamano_construccion ? formatNumber(property.tamano_construccion) + ' m²' : '—', nombre: 'Construcción' },
        ];
        if (property.tamano_terreno) {
            caracteristicas.push({ icono: 'bi-tree', valor: formatNumber(property.tamano_terreno) + ' m²', nombre: 'Terreno' });
        }
        const caracteristicasHtml = caracteristicas.map(dato => `
            <div class="detail-feature">
                <i class="bi ${dato.icono}"></i>
                <strong>${dato.valor}</strong>
                <span>${dato.nombre}</span>
            </div>
        `).join('');

        // Mapa: real con Leaflet si hay coordenadas; si no, el recuadro del diseño.
        const direccion = property.direccion || property.ciudad;
        const mapaHtml = (property.latitud && property.longitud)
            ? `<p>${escHtml(direccion)}</p><div id="mapaDetalle"></div>`
            : `<div class="detail-map">
                   <div>
                       <i class="bi bi-geo-alt"></i>
                       <p>${escHtml(direccion)}</p>
                       <small>Solicita a nuestro equipo información sobre la ubicación y visita.</small>
                   </div>
               </div>`;

        // Formulario de la ficha: valores y errores del envío anterior, si los hay.
        const errores = FICHA_FORM.errores || {};
        const old = FICHA_FORM.old || {};
        const errorHtml = (campo) => errores[campo] ? `<small class="form-error">${escHtml(errores[campo][0])}</small>` : '';
        const exitoHtml = FICHA_FORM.exito ? `<div class="alert-success">${escHtml(FICHA_FORM.exito)}</div>` : '';

        const mensajeWa = `Hola, me interesa la propiedad "${property.nombre}" por $${formatNumber(property.precio)}. ¿Me pueden dar más información?`;
        const waUrl = `https://wa.me/${WHATSAPP_NUMERO}?text=${encodeURIComponent(mensajeWa)}`;

        contentDiv.innerHTML = `
            <div class="detail-heading">
                <div>
                    <span class="eyebrow" id="fichaOperacion">${escHtml(String(property.tipo).toUpperCase())}</span>
                    <h1 id="fichaTitulo">${escHtml(property.nombre)}</h1>
                    <p id="fichaUbicacion">${escHtml(property.ciudad)}</p>
                </div>
                <div class="detail-price">
                    <span>PRECIO DE LA PROPIEDAD</span>
                    <strong id="fichaPrecio">${precioPropiedad(property)}</strong>
                </div>
            </div>

            <div class="detail-gallery" id="fichaGaleria">
                ${galeriaHtml}
            </div>

            <div class="detail-layout">
                <article class="detail-content">
                    <span class="eyebrow">LA PROPIEDAD</span>
                    <h2>Un espacio con <em>identidad.</em></h2>

                    <div class="detail-features" id="fichaCaracteristicas">
                        ${caracteristicasHtml}
                    </div>

                    <h3>Descripción</h3>
                    <p id="fichaDescripcion">${property.descripcion ? stringToHtml(property.descripcion) : 'No hay descripción disponible.'}</p>

                    ${mapaHtml}

                    <div class="detail-extra">
                        <span class="eyebrow">UNA VISITA PUEDE CAMBIARLO TODO</span>
                        <h3>Conoce este espacio en persona.</h3>
                        <p>Agenda una visita con nuestro equipo y descubre cada detalle de la propiedad.</p>
                        <a href="#fichaContacto" class="text-link">Solicitar una visita <i class="bi bi-arrow-down-right"></i></a>
                    </div>
                </article>

                <aside class="detail-contact-card" id="fichaContacto">
                    <span class="eyebrow">CONTACTO PRIVADO</span>
                    <h3>Hablemos de esta propiedad.</h3>
                    <p>Comparte tus datos y un asesor se pondrá en contacto contigo para darte más información.</p>

                    ${exitoHtml}
                    <form id="fichaContactForm" method="POST" action="${CONTACTO_URL}">
                        <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                        <input type="hidden" name="inmueble_id" value="${property.id}">
                        <input type="hidden" name="origen" value="ficha">

                        <label class="form-field">
                            <span>Nombre completo</span>
                            <input type="text" name="nombre" required maxlength="100" placeholder="Tu nombre" value="${escHtml(old.nombre || '')}">
                            ${errorHtml('nombre')}
                        </label>

                        <label class="form-field">
                            <span>Correo electrónico</span>
                            <input type="email" name="correo" required maxlength="150" placeholder="nombre@correo.com" value="${escHtml(old.correo || '')}">
                            ${errorHtml('correo')}
                        </label>

                        <label class="form-field">
                            <span>Teléfono</span>
                            <input type="tel" name="telefono" maxlength="30" placeholder="+52" value="${escHtml(old.telefono || '')}">
                            ${errorHtml('telefono')}
                        </label>

                        <label class="form-field">
                            <span>Mensaje</span>
                            <textarea name="mensaje" rows="3" required maxlength="1000" placeholder="Me gustaría conocer más sobre esta propiedad...">${escHtml(old.mensaje || '')}</textarea>
                            ${errorHtml('mensaje')}
                        </label>

                        <button class="button button-dark button-block" type="submit">
                            Solicitar información <i class="bi bi-arrow-up-right"></i>
                        </button>
                    </form>

                    <a href="${waUrl}" class="button button-outline button-block" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp"></i> Consultar por WhatsApp
                    </a>
                    ${calcBtnHtml}
                    <div style="margin-top:16px; text-align:center;">
                        <div style="font-size:.85rem; margin-bottom:8px;">Compartir esta propiedad</div>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}" target="_blank" rel="noopener" class="button button-outline"><i class="bi bi-facebook"></i> Facebook</a>
                        <a href="https://wa.me/?text=${encodeURIComponent(property.nombre + ' ' + window.location.href)}" target="_blank" rel="noopener" class="button button-outline"><i class="bi bi-whatsapp"></i> WhatsApp</a>
                        <button type="button" class="button button-outline" onclick="navigator.clipboard.writeText(window.location.href); this.textContent='Enlace copiado';"><i class="bi bi-link-45deg"></i> Copiar enlace</button>
                    </div>
                </aside>
            </div>
        `;

        // Mapa de ubicación (el div #mapaDetalle ya existe, se pintó arriba)
        initDetailMap(property);
    }

    // Mapa de ubicación en la ficha (Leaflet, solo si hay coordenadas)
    function initDetailMap(property) {
        var div = document.getElementById('mapaDetalle');
        if (!div || typeof L === 'undefined') return;
        var lat = parseFloat(property.latitud), lng = parseFloat(property.longitud);
        if (isNaN(lat) || isNaN(lng)) return;
        var map = L.map('mapaDetalle').setView([lat, lng], 15);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map).bindPopup(property.nombre).openPopup();
    }

    // Tarjeta del tema minimalista para las propiedades relacionadas
    // (misma maquetación que el catálogo: ver public/js/script.js).
    function tarjetaTemaMin(p) {
        const card = document.createElement('article');
        card.className = 'property-card reveal';
        const precio = '$' + formatNumber(p.precio) + (p.tipo === 'Renta' ? ' / mes' : '');
        const imagen = (p.fotos && p.fotos.length > 0) ? fotoUrl(p.fotos[0]) : IMAGENES_FALLBACK[0];
        const meta = [];
        if (p.numero_cuartos) meta.push(`<span><i class="bi bi-door-open"></i> ${p.numero_cuartos} rec.</span>`);
        if (p.numero_banos) meta.push(`<span><i class="bi bi-droplet"></i> ${formatNumberwhiouthDecimals(p.numero_banos)} baños</span>`);
        if (p.tamano_construccion) meta.push(`<span><i class="bi bi-bounding-box"></i> ${formatNumber(p.tamano_construccion)} m²</span>`);
        if (p.tamano_terreno) meta.push(`<span><i class="bi bi-tree"></i> ${formatNumber(p.tamano_terreno)} m² terreno</span>`);
        card.innerHTML = `
            <a class="property-image" href="inmueble/detail/${p.id}" aria-label="Ver ${escHtml(p.nombre)}">
                <img src="${escHtml(imagen)}" alt="${escHtml(p.nombre)}" loading="lazy">
                <span class="property-badge">${escHtml(p.tipo)}</span>
            </a>
            <div class="property-info">
                <div class="property-location"><i class="bi bi-geo-alt"></i> ${escHtml(p.ciudad)}</div>
                <h3>${escHtml(p.nombre)}</h3>
                <div class="property-price">${precio}</div>
                <div class="property-meta">${meta.join('')}</div>
                <div class="property-card-footer">
                    <span class="eyebrow">${escHtml(p.tipo)}</span>
                    <a href="inmueble/detail/${p.id}">Explorar <i class="bi bi-arrow-up-right"></i></a>
                </div>
                <a href="inmueble/detail/${p.id}#calculadora" class="calc-btn">
                    <i class="bi bi-calculator"></i> Calcular mi crédito
                </a>
            </div>`;
        return card;
    }

    // Propiedades relacionadas: las primeras 3 del catálogo, sin la actual.
    function cargarRelacionadas(idActual) {
        $.ajax({
            url: '/api/inmuebles',
            method: 'GET',
            success: function (response) {
                const lista = (response.data || []).filter(p => String(p.id) !== String(idActual)).slice(0, 3);
                const seccion = document.getElementById('seccionRelacionadas');
                const contenedor = document.getElementById('relatedProperties');
                if (!contenedor) return;
                if (lista.length === 0) {
                    if (seccion) seccion.hidden = true;
                    return;
                }
                contenedor.innerHTML = '';
                lista.forEach(p => contenedor.appendChild(tarjetaTemaMin(p)));
                if (typeof window.inicializarRevelaciones === 'function') {
                    window.inicializarRevelaciones();
                }
            }
        });
    }

    // Initialize page
    document.addEventListener('DOMContentLoaded', () => {
        $.ajax({
            url: '/api/inmuebles/' + getPropertyIdFromUrl(),
            method: 'GET',
            success: function (request) {
                displayPropertyDetail(request.data);
                // La calculadora de abajo se prellena con este precio.
                if (window.prellevarCalculadora) {
                    window.prellevarCalculadora(request.data.precio);
                }
                cargarRelacionadas(request.data.id);
            },
            error: function () {
                document.getElementById('detailContent').hidden = true;
                document.getElementById('detailNotFound').hidden = false;
            }
        });
    });
    </script>
@endsection
