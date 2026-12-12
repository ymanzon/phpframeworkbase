
$.ajax({
    url: "/api/inmuebles",
    method: "GET",
    datatype: "json",
    beforeSend: function () {
       $("#propertiesGrid").removeClass("properties-grid");
       togglePreloader(true);
    },
    success: function (response) {
        $("#propertiesGrid").addClass("properties-grid");

        properties = response.data.map((item) => ({
            id: item.id,
            title: item.nombre,
            location: item.ciudad,
            //price: formatDecimal(item.precio),
            price: item.precio,
            type: item.tipo,
            latitud: item.latitud,
            longitud: item.longitud,
            direccion: item.direccion,
            beds: item.numero_cuartos,
            baths: item.numero_banos,
            //area: formatDecimal(item.tamano_terreno),
            area: item.tamano_terreno,
            floors: item.numero_pisos,
            builds: item.tamano_construccion,
            //builds: item.tamano_construccion,
            image:
                item?.fotos?.length > 0
                    ? item.fotos[0]
                    : "https://via.placeholder.com/300",
            featured: item.featured || false,
        }));

        displayProperties();

        // Property filtering (ciudad)
        filterBtns.forEach((btn) => {
            btn.addEventListener("click", () => {
                // Update active button
                filterBtns.forEach((btn) => btn.classList.remove("active"));
                btn.classList.add("active");

                filtrosCatalogo.ciudad = btn.dataset.filter;
                aplicarFiltros();
            });
        });

        // Buscador: operación, precio máximo, recámaras mínimas y orden.
        // Se combinan con el filtro de ciudad y vuelven a dibujar el catálogo.
        const filtroOperacion = document.getElementById("filtroOperacion");
        if (filtroOperacion) {
            filtroOperacion.addEventListener("change", (e) => {
                filtrosCatalogo.operacion = e.target.value;
                aplicarFiltros();
            });
        }
        const filtroPrecioMax = document.getElementById("filtroPrecioMax");
        if (filtroPrecioMax) {
            filtroPrecioMax.addEventListener("input", (e) => {
                filtrosCatalogo.precioMax = e.target.value;
                aplicarFiltros();
            });
        }
        const filtroRecamaras = document.getElementById("filtroRecamaras");
        if (filtroRecamaras) {
            filtroRecamaras.addEventListener("change", (e) => {
                filtrosCatalogo.recamarasMin = e.target.value;
                aplicarFiltros();
            });
        }
        const filtroOrden = document.getElementById("filtroOrden");
        if (filtroOrden) {
            filtroOrden.addEventListener("change", (e) => {
                filtrosCatalogo.orden = e.target.value;
                aplicarFiltros();
            });
        }
        // Tema minimalista: el filtro de ciudad es un <select>
        // (#filtroCiudad) en lugar de los botones .filter-btn.
        const filtroCiudad = document.getElementById("filtroCiudad");
        if (filtroCiudad) {
            filtroCiudad.addEventListener("change", (e) => {
                filtrosCatalogo.ciudad = e.target.value;
                filterBtns.forEach((btn) =>
                    btn.classList.toggle("active", btn.dataset.filter === e.target.value)
                );
                aplicarFiltros();
            });
        }
        const limpiarFiltros = document.getElementById("limpiarFiltros");
        if (limpiarFiltros) {
            limpiarFiltros.addEventListener("click", () => {
                filtrosCatalogo.ciudad = "todo";
                filtrosCatalogo.operacion = "todas";
                filtrosCatalogo.precioMax = "";
                filtrosCatalogo.recamarasMin = "";
                filtrosCatalogo.orden = (window.INMOBILIARIA || {}).orden || "recientes";
                if (filtroOperacion) filtroOperacion.value = "todas";
                if (filtroPrecioMax) filtroPrecioMax.value = "";
                if (filtroRecamaras) filtroRecamaras.value = "";
                if (filtroOrden) filtroOrden.value = filtrosCatalogo.orden;
                if (filtroCiudad) filtroCiudad.value = "todo";
                filterBtns.forEach((btn) =>
                    btn.classList.toggle("active", btn.dataset.filter === "todo")
                );
                aplicarFiltros();
            });
        }
    },
    error: function (error) {
        console.log(error);
    },
    complete: function () {
        console.log("Properties loaded successfully.");
    },
});

// DOM Elements
const header = document.getElementById("header");
const mobileMenuBtn = document.getElementById("mobileMenuBtn");
const navLinks = document.getElementById("navLinks");
const loginBtn = document.getElementById("loginBtn");
const loginModal = document.getElementById("loginModal");
const closeModal = document.getElementById("closeModal");
const propertiesGrid = document.getElementById("propertiesGrid");
const filterBtns = document.querySelectorAll(".filter-btn");
const testimonials = document.querySelectorAll(".testimonial");
const dots = document.querySelectorAll(".dot");
const contactForm = document.getElementById("contactForm");
const loginForm = document.getElementById("loginForm");

// Header scroll effect (el tema minimalista usa #siteHeader y su propio
// JS de presentación; aquí solo actúa si existe #header).
if (header) {
    window.addEventListener("scroll", () => {
        if (window.scrollY > 50) {
            header.classList.add("scrolled");
        } else {
            header.classList.remove("scrolled");
        }
    });
}

// Mobile menu toggle (si el layout trae #mobileMenuBtn; el tema
// minimalista usa #menuToggle con su propio JS).
if (mobileMenuBtn && navLinks) {
    mobileMenuBtn.addEventListener("click", () => {
        navLinks.classList.toggle("active");
        mobileMenuBtn.innerHTML = navLinks.classList.contains("active")
            ? '<i class="fas fa-times"></i>'
            : '<i class="fas fa-bars"></i>';
    });
}

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();

        if (this.getAttribute("href") === "#") return;

        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            window.scrollTo({
                top: target.offsetTop - 80,
                behavior: "smooth",
            });

            // Close mobile menu if open
            if (navLinks && navLinks.classList.contains("active")) {
                navLinks.classList.remove("active");
                if (mobileMenuBtn) mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            }
        }
    });
});

// Login modal
/*loginBtn.addEventListener("click", (e) => {
    e.preventDefault();
    loginModal.style.display = "flex";
});*/

window.addEventListener("click", (e) => {
    if (e.target === loginModal) {
        loginModal.style.display = "none";
    }
});

// Filtros del buscador (welcome.blade.php): ciudad, operación (tipo Venta/
// Renta), precio máximo, recámaras mínimas y orden. El orden inicial sale
// del config (orden_propiedades) y el select lo puede cambiar.
const filtrosCatalogo = {
    ciudad: "todo",
    operacion: "todas",
    precioMax: "",
    recamarasMin: "",
    orden: (window.INMOBILIARIA || {}).orden || "recientes",
};

// Cuántas tarjetas se muestran: arranca en propiedades_por_pagina y el
// botón "Ver más propiedades" suma otra página. Al cambiar cualquier
// filtro vuelve al inicio (aplicarFiltros).
let limiteCatalogo = null;
function aplicarFiltros() {
    limiteCatalogo = null;
    displayProperties();
}

// La columna ciudad guarda el valor sin acento (Merida, es el valor del
// filtro y del enum); al mostrarla se escribe como se lee: Mérida.
function ciudadVisible(ciudad) {
    return ciudad === "Merida" ? "Mérida" : ciudad;
}

// Foto de una propiedad: si ya es una URL (http, ej. Unsplash) se usa tal
// cual; si es un nombre de archivo, vive en storage/ (subido desde el panel).
function fotoUrl(foto) {
    if (!foto) return "https://via.placeholder.com/300";
    return foto.indexOf("http") === 0 ? foto : "storage/" + foto;
}

// Display properties
// Lee los valores del config desde window.INMOBILIARIA (lo pone el layout
// landing con config/inmobiliaria.php): estilo de tarjeta, propiedades por
// página, orden y mostrar/ocultar precio. Sin eso, usa los valores de antes.
function displayProperties() {
    propertiesGrid.innerHTML = "";
    const verMasAnterior = document.getElementById("verMasPropiedades");
    if (verMasAnterior) {
        verMasAnterior.remove();
    }
    const cfg = window.INMOBILIARIA || {};

    let filteredProperties = properties.filter((property) => {
        if (
            filtrosCatalogo.ciudad !== "todo" &&
            property.location !== filtrosCatalogo.ciudad
        )
            return false;
        // Operación: el campo tipo de la tabla es Venta o Renta.
        if (
            filtrosCatalogo.operacion !== "todas" &&
            property.type !== filtrosCatalogo.operacion
        )
            return false;
        if (
            filtrosCatalogo.precioMax !== "" &&
            Number(property.price) > Number(filtrosCatalogo.precioMax)
        )
            return false;
        if (
            filtrosCatalogo.recamarasMin !== "" &&
            Number(property.beds) < Number(filtrosCatalogo.recamarasMin)
        )
            return false;
        return true;
    });

    if (filtrosCatalogo.orden === "precio_menor") {
        filteredProperties.sort((a, b) => a.price - b.price);
    } else if (filtrosCatalogo.orden === "precio_mayor") {
        filteredProperties.sort((a, b) => b.price - a.price);
    }

    // Avisa al mapa del catálogo (public/js/mapa-catalogo.js) qué
    // propiedades quedaron tras el filtro y qué filtro se aplicó.
    // Se llama aquí (tras filtrar y ordenar) para que el mapa también
    // se actualice cuando el filtro no deja resultados.
    if (typeof window.actualizarMapaCatalogo === "function") {
        window.actualizarMapaCatalogo(filteredProperties, filtrosCatalogo.ciudad);
    }

    // Tema minimalista: contador y estado vacío del diseño (en lugar
    // del párrafo genérico) y tarjetas con la maquetación del diseñador.
    const esTemaMinimalista = cfg.tema === "minimalista";
    const catalogCount = esTemaMinimalista ? document.getElementById("catalogCount") : null;
    const emptyProperties = esTemaMinimalista ? document.getElementById("emptyProperties") : null;
    if (catalogCount) {
        catalogCount.textContent =
            filteredProperties.length +
            (filteredProperties.length === 1 ? " propiedad disponible" : " propiedades disponibles");
    }
    if (emptyProperties) {
        emptyProperties.hidden = filteredProperties.length > 0;
    }
    if (filteredProperties.length === 0) {
        if (!esTemaMinimalista) {
            propertiesGrid.innerHTML =
                '<p class="text-center" style="grid-column: 1 / -1; padding: 40px 0;">No hay propiedades que coincidan con los filtros. Prueba quitar alguno.</p>';
        }
        return;
    }
    const totalFiltradas = filteredProperties.length;
    const porPagina = cfg.porPagina || totalFiltradas;
    if (limiteCatalogo === null) {
        limiteCatalogo = porPagina;
    }
    filteredProperties = filteredProperties.slice(0, limiteCatalogo);
    if (cfg.estiloTarjeta) {
        propertiesGrid.classList.add("tarjeta-" + cfg.estiloTarjeta);
    }

    filteredProperties.forEach((property) => {
        if (esTemaMinimalista) {
            propertiesGrid.appendChild(tarjetaMinimalista(property, cfg));
            return;
        }
        const priceHtml =
            cfg.mostrarPrecio === false
                ? ""
                : `<div class="property-price">$${formatNumber(
                      property.price
                  )} <span>/ ${property.type}</span></div>`;
        
        const propertyCard = document.createElement("div");
        propertyCard.className = "property-card";
        propertyCard.innerHTML = `
                    <div class="property-img">
                    <a href="inmueble/detail/${property.id}" target="_black" >
<img src="${fotoUrl(property.image)}" alt="${property.title}">${property.featured? '<span class="property-badge">Destacado</span>': ""}
                    </a></div>
                    <div class="property-info">
                        ${priceHtml}
                        <h3 class="property-title">${property.title}</h3>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt"></i> ${ciudadVisible(
                                property.location
                            )}
                        </div>
                        <div class="property-features" style="font-size:13px">
                            <span><i class="fas fa-building"></i> ${property.floors} Pisos</span>
                            <span><i class="fas fa-bed"></i> ${property.beds} ${typeof property.beds === "number" ? "Camas" : property.beds}</span>
                            <span><i class="fas fa-bath"></i> ${ formatNumberwhiouthDecimals(property.baths)} Baños</span>
                            <span><i class="fas fa-ruler-combined"></i> ${formatNumber(property.builds)} m²</span>
                        </div>
                        <div class="property-features" style="font-size:13px">
                            <span><i class="fas fa-maximize"></i> ${formatNumber(property.area)} m²</span>
                        </div>
                        <a href="https://wa.me/${(window.INMOBILIARIA || {}).whatsapp || ''}?text=Estoy%20interesado%20en%20${encodeURIComponent(
                            property.title
                        )}%20por%20$${formatNumber(
            property.price
        )}" class="whatsapp-btn" target="_blank">
                            <i class="fab fa-whatsapp"></i> Contactar agente
                        </a>
                        <a href="inmueble/detail/${property.id}#calculadora" class="calc-btn">
                            <i class="fas fa-calculator"></i> Calcular mi crédito
                        </a>
                    </div>
                `;
        propertiesGrid.appendChild(propertyCard);
    });

    // Sin esto, las propiedades que pasan de propiedades_por_pagina no
    // se podían ver en el catálogo (solo salían con algún filtro).
    if (totalFiltradas > filteredProperties.length) {
        const verMas = document.createElement("button");
        verMas.id = "verMasPropiedades";
        verMas.type = "button";
        verMas.className = "filter-reset";
        verMas.style.cssText = "display:block;margin:24px auto 0;";
        verMas.textContent =
            "Ver más propiedades (" +
            filteredProperties.length +
            " de " +
            totalFiltradas +
            ")";
        verMas.addEventListener("click", () => {
            limiteCatalogo += porPagina;
            displayProperties();
        });
        propertiesGrid.after(verMas);
    }

    // Las tarjetas nuevas del tema minimalista también reciben la
    // animación de entrada del diseño.
    if (esTemaMinimalista && typeof window.inicializarRevelaciones === "function") {
        window.inicializarRevelaciones();
    }
}

// Tarjeta del tema minimalista (diseño Habita): misma maquetación del
// diseñador, con los campos de la API del sistema (nombre, ciudad,
// precio, tipo, recámaras, baños, m² de construcción y de terreno,
// fotos). El botón .calc-btn abre la ficha de esa propiedad ya en la
// calculadora.
function tarjetaMinimalista(property, cfg) {
    const card = document.createElement("article");
    card.className = "property-card reveal";
    const precio =
        "$" + formatNumber(property.price) + (property.type === "Renta" ? " / mes" : "");
    const precioHtml =
        cfg.mostrarPrecio === false
            ? ""
            : '<div class="property-price">' + precio + "</div>";
    const meta = [];
    if (property.beds) {
        meta.push('<span><i class="bi bi-door-open"></i> ' + property.beds + " rec.</span>");
    }
    if (property.baths) {
        meta.push(
            '<span><i class="bi bi-droplet"></i> ' +
                formatNumberwhiouthDecimals(property.baths) +
                " baños</span>"
        );
    }
    if (property.builds) {
        meta.push(
            '<span><i class="bi bi-bounding-box"></i> ' +
                formatNumber(property.builds) +
                " m²</span>"
        );
    }
    if (property.area) {
        meta.push(
            '<span><i class="bi bi-tree"></i> ' + formatNumber(property.area) + " m² terreno</span>"
        );
    }
    card.innerHTML = `
        <a class="property-image" href="inmueble/detail/${property.id}" aria-label="Ver ${property.title}">
            <img src="${fotoUrl(property.image)}" alt="${property.title}" loading="lazy">
            <span class="property-badge">${property.type}</span>
        </a>
        <div class="property-info">
            <div class="property-location"><i class="bi bi-geo-alt"></i> ${ciudadVisible(property.location)}</div>
            <h3>${property.title}</h3>
            ${precioHtml}
            <div class="property-meta">${meta.join("")}</div>
            <div class="property-card-footer">
                <span class="eyebrow">${property.type}</span>
                <a href="inmueble/detail/${property.id}">Explorar <i class="bi bi-arrow-up-right"></i></a>
            </div>
            <a href="inmueble/detail/${property.id}#calculadora" class="calc-btn">
                <i class="bi bi-calculator"></i> Calcular mi crédito
            </a>
        </div>`;
    return card;
}

if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
        e.preventDefault();
        alert("Login functionality would be implemented here.");
        if (loginModal) loginModal.style.display = "none";
        loginForm.reset();
    });
}

function formatNumber(price) {
    const formatter = new Intl.NumberFormat("en-US", {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    });
    result = formatter.format(price);

    return result;
}

function formatNumberwhiouthDecimals(value) {
    const formatter = new Intl.NumberFormat("en-US", {
        minimumFractionDigits: 1,
        maximumFractionDigits: 1,
    });
    result = formatter.format(value);

    return result;
}

function togglePreloader(show = true) {
  if (show) {
    $('#preloader').addClass('active');
  } else {
    $('#preloader').removeClass('active');
  }
}


//omitir la cantidad del decimal en las cantidades numericas
function formatDecimal(value) {
    const str = value.toString();
    const parts = str.split(".");
    if (parts.length > 1) {
        return parts[0]; // Retorna solo la parte entera
    }
    return str; // Si no hay parte decimal, retorna el valor original
}