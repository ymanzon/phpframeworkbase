# Changelog — rama de integración `integracion-prs`

Esta rama junta en un solo lugar todo lo que va al PR #4
(`integracion-prs` → `development`). Nada de aquí está fusionado a
`development` todavía: el PR #4 es el único que se fusiona, y lo hace
Nacho cuando las pruebas en el servidor pasen. Los cambios se listan
en el orden en que se agregaron a la rama.

## 2026-12-01 — Integración inicial (commit `b6820a44`)

- **PR #1 (mapa):** ubicación con Leaflet en inmuebles
  (latitud/longitud/dirección, selector con clic, marcador arrastrable,
  buscador de dirección, mi ubicación) y mapa del catálogo centrado en
  la ciudad del filtro.
- **PR #2 (roles y permisos):** esquema propio sin paquetes, middleware
  `rol:`/`permiso:`, CRUD de usuarios y roles, rutas protegidas por
  acción, botones y menú según permiso.
- **PR #3 (Tier 1):** leads con aviso por correo y Telegram
  configurables, calculadora hipotecaria, aviso de privacidad y
  términos reales, buscador por operación/precio/recámaras/orden,
  fotos Unsplash, botón flotante de WhatsApp.
- **Extra ya incluido aquí:** permiso `leads.ver` (Administrador y
  Agente) y rutas de `/leads` con `permiso:leads.ver`.
- Conflictos entre los tres PR resueltos según
  `fusion-merge-conflictos.md` (config, rutas, `script.js`).

## 2026-12-02 — Fix Blade `@json` (commit `f151a837`)

- `landing.blade.php`: el arreglo de `window.INMOBILIARIA` se arma en
  un bloque `@php` y se pasa como variable a `@json($inmobiliariaJs)`.
  Antes, `@json` con el arreglo literal de varias líneas no compilaba
  (bug conocido de Laravel) y daba `Unclosed '[' ... does not match
  ')'` en el servidor.

## 2026-12-04 — Quitar comentario Blade (commit `25bfa50e`)

- `landing.blade.php`: se quitó el comentario Blade que mencionaba
  `@php`/`@json`; ese comentario se tragaba toda la sección de
  scripts al compilar (no se veían `INMOBILIARIA`, `script.js`,
  Leaflet, mapa ni calculadora).

## 2026-12-04 — Botón "Calcular mi crédito" por propiedad (commit `1ea561ed`)

- Ficha de la propiedad (`inmuebles/detail.blade.php`): botón junto al
  de WhatsApp que baja con desplazamiento suave a la calculadora, ya
  prellenada con el precio de esa propiedad. Solo aparece si la
  sección calculadora está activa en config.
- Tarjeta del catálogo (`public/js/script.js`): botón que abre la ficha
  de esa propiedad ya en la calculadora
  (`inmueble/detail/{id}#calculadora`).
- Estilo `.calc-btn` en verde primario en `public/css/styles.css`
  (catálogo) y `public/css/details.css` (ficha).

## 2026-12-09 — Tema minimalista del diseñador (PR #6, commit `4bff1d7c`; PR #5, commit `7146a510`)

- **Sistema de temas:** `config('inmobiliaria.tema')`
  (`INMOBILIARIA_TEMA` en `.env`, default `base`); las vistas del
  tema viven en `resources/views/themes/minimalista/` y sus assets
  en `public/themes/minimalista/`; si una vista no existe en el
  tema, se usa la base (fallback).
- **Vistas públicas (PR #5):** inicio, ficha, calculadora y
  contacto con el diseño minimalista cálido del diseñador; marca
  por `config()` (sin datos "Habita" fijos); mapas Leaflet,
  `#calculadora` + botón `.calc-btn`, filtros completos, ciudades
  sin acento, `inmueble_id` en el formulario de la ficha.
- **Panel, login y legales (PR #6):** dashboard, inmuebles,
  leads, usuarios, roles, login, contraseñas, aviso y términos en
  el estilo del tema (`panel.css`); rutas, campos, `@csrf`,
  `@can` y permisos sin cambios; el selector de mapa de
  crear/editar conserva sus ids.
- El diseñador solo entregó el tema minimalista (inicio y ficha);
  los temas 2 y 3 y el resto de pantallas quedan pendientes.

## 2026-12-11 — Botón "Agregar Nuevo Inmueble" oculto sin permiso

- En "Acciones Rápidas" del dashboard, el botón "Agregar Nuevo
  Inmueble" ahora va envuelto en `@can('inmuebles.crear')`, igual
  que en la lista de inmuebles. El rol cliente ya no lo ve (antes
  lo veía y el servidor respondía 403 al hacer clic).
- Aplica en el dashboard base
  (`resources/views/dashboard/index.blade.php`) y en el del tema
  minimalista
  (`resources/views/themes/minimalista/dashboard/index.blade.php`).
- Hallazgo de la validación en vivo del 2026-12-10/11 (check C9).

## 2026-12-11 — Catálogo con "Ver más", enlaces legales y "Mérida"

- Botón "Ver más propiedades" en el catálogo: antes solo se veían
  las primeras 9 tarjetas aunque hubiera más inmuebles (el resto
  solo aparecía con filtros). Cada clic suma otra página y al
  cambiar filtros regresa a la primera.
- Enlaces a Aviso de privacidad y Términos en el pie del tema
  minimalista (inicio y ficha); las rutas ya existían.
- Las tarjetas muestran "Mérida" con acento (solo visualización;
  el valor guardado sigue siendo `Merida`).
- Hallazgos de la validación en vivo del 2026-12-10/11.

## 2026-12-16 — Inmuebles no disponibles ocultos en vistas públicas

- La API pública (`/api/inmuebles`) ahora solo devuelve inmuebles
  con `disponibilidad` activa (`Inmueble::disponible()`), tanto en
  el listado como en el detalle por id.
- Un inmueble no disponible desaparece del catálogo, filtros,
  contador, mapa y ficha directa; en el panel sigue visible con
  su etiqueta para reactivarlo o eliminarlo.
- Detalle reportado por Nacho el 2026-12-16.

## 2026-12-16 — Credenciales demo fuera de las vistas de acceso

- Se quitaron los bloques "Credenciales de prueba" y el
  autocompletado de la contraseña demo en login y recuperar
  contraseña, en el tema base y en el minimalista (8 vistas).
- Las contraseñas demo deben cambiarse en el servidor antes de
  mostrar la demo a un cliente.

## 2026-12-16 — Leads: ver mensaje completo y eliminar

- Botón "Ver" en la bandeja de leads: abre el detalle completo
  (contacto con enlaces de correo, teléfono y WhatsApp, propiedad,
  origen y mensaje sin recortar), en el tema base y el minimalista.
- Botón de eliminar lead con confirmación (ruta
  `DELETE /leads/{lead}`, mismo permiso `leads.ver` de la bandeja).

## 2026-12-21 — Compartir propiedad con vista previa (Open Graph)

- Al compartir el enlace de una ficha (Facebook, WhatsApp, X) ahora se
  muestra la foto de la propiedad, su nombre, precio y características
  (recámaras, baños, m²), generados en el servidor porque esos robots
  no ejecutan el JavaScript de la ficha.
- Botones de compartir en la ficha: Facebook, WhatsApp y copiar
  enlace, en el tema base y el minimalista.
- La página principal comparte con la foto del hero en vez del logo
  SVG, que Facebook no muestra.
- En el panel, cada propiedad disponible tiene botón para copiar su
  enlace público y compartirlo por WhatsApp, para que el agente lo
  mande en un toque sin abrir la ficha.
