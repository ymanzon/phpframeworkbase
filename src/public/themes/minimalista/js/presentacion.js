// Presentación del tema minimalista: interruptor claro/oscuro, menú
// móvil, animaciones al desplazarse, contadores y año del pie.
// Solo presentación: el catálogo, los filtros, la ficha, la
// calculadora, los formularios y el login/panel los maneja el
// JavaScript del sistema (script.js, calculadora.js, mapa-catalogo.js
// y la API /api/inmuebles). Adaptado de app.js del diseñador: se
// conservan solo estas funciones y la clave de localStorage se
// renombró a una genérica (antes con el prefijo del diseñador).
(function () {
    const $ = (selector, context = document) =>
        context.querySelector(selector);

    const $$ = (selector, context = document) =>
        [...context.querySelectorAll(selector)];

    // Clave genérica para recordar la apariencia (claro/oscuro) del tema.
    const CLAVE_APARIENCIA = "plantilla_apariencia";

    /* ---------------------------------------------------------
       TEMA CLARO Y OSCURO
    --------------------------------------------------------- */

    function inicializarTema() {
        const boton = $("#themeToggle");
        const icono = $("#themeIcon");
        const etiqueta = $("#themeLabel");

        let tema = "light";

        try {
            tema = localStorage.getItem(CLAVE_APARIENCIA) || "light";
        } catch (error) {
            console.warn("No se pudo recuperar el tema.");
        }

        function aplicarTema(nuevoTema) {
            tema = nuevoTema === "dark" ? "dark" : "light";

            document.documentElement.setAttribute("data-theme", tema);

            if (icono) {
                icono.className = tema === "dark"
                    ? "bi bi-sun"
                    : "bi bi-moon-stars";
            }

            if (etiqueta) {
                etiqueta.textContent = tema === "dark" ? "Claro" : "Oscuro";
            }

            const meta = $('meta[name="theme-color"]');
            if (meta) {
                meta.content = tema === "dark" ? "#191a18" : "#f4f0e8";
            }

            try {
                localStorage.setItem(CLAVE_APARIENCIA, tema);
            } catch (error) {
                console.warn("No se pudo guardar el tema.");
            }
        }

        aplicarTema(tema);

        boton?.addEventListener("click", () => {
            aplicarTema(tema === "dark" ? "light" : "dark");
        });
    }

    /* ---------------------------------------------------------
       HEADER Y NAVEGACIÓN MÓVIL
    --------------------------------------------------------- */

    function inicializarHeader() {
        const header = $("#siteHeader");
        const boton = $("#menuToggle");
        const menu = $("#mainNav");

        function actualizarHeader() {
            if (!header) return;
            header.classList.toggle("scrolled", window.scrollY > 20);
        }

        actualizarHeader();
        window.addEventListener("scroll", actualizarHeader, { passive: true });

        if (!boton || !menu) return;

        boton.addEventListener("click", () => {
            const abierto = menu.classList.toggle("open");

            boton.setAttribute("aria-expanded", String(abierto));

            const icono = $("i", boton);
            if (icono) {
                icono.className = abierto ? "bi bi-x-lg" : "bi bi-list";
            }
        });

        $$("a", menu).forEach(enlace => {
            enlace.addEventListener("click", () => {
                menu.classList.remove("open");
                boton.setAttribute("aria-expanded", "false");

                const icono = $("i", boton);
                if (icono) icono.className = "bi bi-list";
            });
        });
    }

    /* ---------------------------------------------------------
       ANIMACIONES DE ENTRADA AL DESPLAZARSE
    --------------------------------------------------------- */

    function inicializarRevelaciones() {
        const elementos = $$(".reveal");

        if (!("IntersectionObserver" in window)) {
            elementos.forEach(elemento => elemento.classList.add("is-visible"));
            return;
        }

        const observer = new IntersectionObserver((entradas, observador) => {
            entradas.forEach(entrada => {
                if (entrada.isIntersecting) {
                    entrada.target.classList.add("is-visible");
                    observador.unobserve(entrada.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: "0px 0px -35px 0px"
        });

        elementos.forEach(elemento => observer.observe(elemento));
    }

    /* ---------------------------------------------------------
       CONTADORES ANIMADOS
    --------------------------------------------------------- */

    function inicializarContadores() {
        const contadores = $$("[data-count]");

        if (!contadores.length) return;

        function animarContador(elemento) {
            const destino = Number(elemento.dataset.count);
            const sufijo = elemento.dataset.suffix || "";
            const duracion = 1400;
            const inicio = performance.now();

            function paso(ahora) {
                const progreso = Math.min((ahora - inicio) / duracion, 1);
                const suavizado = 1 - Math.pow(1 - progreso, 4);
                const valor = Math.round(destino * suavizado);

                elemento.textContent = `${valor}${sufijo}`;

                if (progreso < 1) requestAnimationFrame(paso);
            }

            requestAnimationFrame(paso);
        }

        if (!("IntersectionObserver" in window)) {
            contadores.forEach(animarContador);
            return;
        }

        const observer = new IntersectionObserver((entradas, observador) => {
            entradas.forEach(entrada => {
                if (entrada.isIntersecting) {
                    animarContador(entrada.target);
                    observador.unobserve(entrada.target);
                }
            });
        }, { threshold: 0.6 });

        contadores.forEach(elemento => observer.observe(elemento));
    }

    function actualizarAnio() {
        const elemento = $("#currentYear");
        if (elemento) elemento.textContent = new Date().getFullYear();
    }

    // Las tarjetas nuevas del catálogo (las dibuja public/js/script.js)
    // también reciben la animación de entrada del diseño.
    window.inicializarRevelaciones = inicializarRevelaciones;

    document.addEventListener("DOMContentLoaded", () => {
        actualizarAnio();
        inicializarTema();
        inicializarHeader();
        inicializarRevelaciones();
        inicializarContadores();
    });
})();
