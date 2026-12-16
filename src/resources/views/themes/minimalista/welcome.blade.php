@extends('layouts.landing')

@section('title', config('inmobiliaria.nombre'))

@section('content')
    @if(config('inmobiliaria.secciones.destacadas'))
    <!-- PROPIEDADES -->
    <section class="properties-section section-space" id="propiedades">
        <div class="container">
            <div class="section-heading reveal">
                <div>
                    <span class="eyebrow">02 — SELECCIÓN {{ strtoupper(config('inmobiliaria.nombre')) }}</span>
                    <h2>Espacios <em>destacados.</em></h2>
                </div>
                <p>Una selección de propiedades con personalidad, pensadas para vivir e invertir.</p>
            </div>

            @if(config('inmobiliaria.secciones.buscador'))
            <div class="catalog-toolbar reveal">
                <div class="catalog-count" id="catalogCount">Propiedades seleccionadas</div>
                <div class="filter-controls">
                    <label class="filter-select">
                        <span>Ubicación</span>
                        <select id="filtroCiudad">
                            <option value="todo">Todas las ubicaciones</option>
                            <option value="Merida">Mérida</option>
                            <option value="Progreso">Progreso</option>
                            <option value="Monterrey">Monterrey</option>
                            <option value="Campeche">Campeche</option>
                        </select>
                    </label>
                    <label class="filter-select">
                        <span>Operación</span>
                        <select id="filtroOperacion">
                            <option value="todas">Todas</option>
                            <option value="Venta">Venta</option>
                            <option value="Renta">Renta</option>
                        </select>
                    </label>
                    <label class="filter-select">
                        <span>Precio máximo</span>
                        <select id="filtroPrecioMax">
                            <option value="">Sin límite</option>
                            <option value="2000000">$2,000,000</option>
                            <option value="3500000">$3,500,000</option>
                            <option value="5000000">$5,000,000</option>
                            <option value="8000000">$8,000,000</option>
                        </select>
                    </label>
                    <label class="filter-select">
                        <span>Recámaras mínimas</span>
                        <select id="filtroRecamaras">
                            <option value="">Todas</option>
                            <option value="1">1+ recámaras</option>
                            <option value="2">2+ recámaras</option>
                            <option value="3">3+ recámaras</option>
                            <option value="4">4+ recámaras</option>
                        </select>
                    </label>
                    <label class="filter-select">
                        <span>Ordenar por</span>
                        <select id="filtroOrden">
                            <option value="recientes" @selected(config('inmobiliaria.orden_propiedades') === 'recientes')>Más recientes</option>
                            <option value="precio_menor" @selected(config('inmobiliaria.orden_propiedades') === 'precio_menor')>Menor precio</option>
                            <option value="precio_mayor" @selected(config('inmobiliaria.orden_propiedades') === 'precio_mayor')>Mayor precio</option>
                        </select>
                    </label>
                    <button class="filter-reset" id="limpiarFiltros" type="button">Limpiar filtros <i class="bi bi-arrow-counterclockwise"></i></button>
                </div>
            </div>
            @endif

            <div id="mapaCatalogo"></div>
            <div class="properties-grid" id="propertiesGrid"></div>
            <div class="empty-state" id="emptyProperties" hidden>
                <i class="bi bi-search"></i>
                <h3>No encontramos propiedades</h3>
                <p>Prueba con otros filtros para descubrir más espacios.</p>
            </div>

            <div class="catalog-bottom">
                <span>Una selección que evoluciona constantemente.</span>
                <a href="#contacto" class="text-link">¿Buscas algo especial? <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </div>
    </section>
    @endif
@endsection
