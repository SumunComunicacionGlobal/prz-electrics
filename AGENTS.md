# AGENTS.md

Cómo deben trabajar los agentes de IA (y cualquier persona nueva) en el theme de PRZ Electric. [DESIGN.md](DESIGN.md) dice cómo se diseña y la equivalencia entre variables de Figma y tokens de WordPress.

## Proyecto

- Cliente: PRZ Electric (przelectric.es). Agencia: Sumun.
- Theme de bloques (FSE) `prz-electrics` (carpeta, text domain y paquete npm), creado a partir del starter theme `_sumun`.
- Diseño en Figma, archivo «PZR»: Style Guide, UX (sitemap y wireframes), UI (pantallas), ❖ Components, ❖ Parts y 📂 Assets.
- Desarrollo en Local (`prz.local`). Plugins: ACF Pro, Contact Form 7, Rank Math, Safe SVG, Novamira.

## Carpetas

- `theme.json`: ajustes y estilos globales. Es la traducción de las variables de Figma (ver DESIGN.md).
- `templates/*.html`: plantillas de bloque.
- `parts/*.html`: partes de plantilla (header, footer, related-posts…).
- `patterns/*.php`: patrones. Cuando existan, son la fuente de verdad del marcado de cada sección.
- `custom-blocks/`: bloques a medida (carousel/slide, tabs/tab, animated-number, parent-title), registrados en `inc/smn_register-blocks.php`.
- `inc/`: PHP del theme, con prefijo `smn_` en archivos y funciones.
- `sass/`: SCSS fuente, organizado en `abstracts`, `base`, `components`, `patterns` y `vendor`. Compila a `style.css` y `style-editor.css`.
- `assets/`: fuentes, iconos SVG, JS (GSAP, slick).

## Header y footer

- `parts/header.html`, `parts/footer.html` y `parts/footer-pie.html` solo llaman a patrones ocultos de `patterns/` (`hidden-header`, `hidden-footer-colophon`, `hidden-footer-solo-pie`, que a su vez usan `hidden-colophon-cta` y `hidden-footer-pie`): el marcado real está en los patrones.
- El footer es un bloque Cover con el vídeo de retícula `assets/videos/footer-bg-prz.mp4` (sin audio) sobre Primary/100. El vídeo va en el theme, no en Medios, para que la ruta no dependa de la base de datos.
- WordPress cachea la lista de patrones del theme: al añadir un archivo nuevo en `patterns/`, vaciar la caché (`wp_get_theme()->delete_pattern_cache()`) o definir `WP_DEVELOPMENT_MODE` como `theme` en `wp-config.php` mientras se desarrolla.
- El header va en posición absoluta sobre el hero de cada página (`sass/patterns/_header.scss`). Toda página debe empezar con un hero oscuro.
- `footer` es el Colophon completo (CTA + formulario + pie). `footer-pie` es solo el pie, para Contacto, Tienda y Producto.
- El logo del header y del footer es el bloque Logo del sitio (*Ajustes › Identidad del sitio*), no una imagen del theme.
- **No guardar el header ni el footer desde el Editor del sitio** salvo para probar: la copia guardada en la base de datos pisa los patrones del theme. Los cambios se pasan a `patterns/` y la copia se restablece.
- El menú principal es el `wp_navigation` «Menú principal» (slug `menu-principal`), editable desde el Editor del sitio.
- El formulario es el de Contact Form 7 «Solicitud de presupuesto»; se inserta por título. `inc/smn_hooks.php` hace que el bloque Shortcode funcione también en template parts.

## Proyectos y tienda

- **Proyectos** (CPT `proyecto`, taxonomía `tipo-proyecto`): `templates/archive-proyecto.html` (copiada en `taxonomy-tipo-proyecto.html`) y `templates/single-proyecto.html`. Tarjeta en `patterns/hidden-card-proyecto.php`; filtros `[prz_filtros_proyectos]` y galería `[prz_galeria_proyecto]` (campo ACF `galeria`). «Otros proyectos» excluye el actual con `"przExcluirActual":true` en la query.
- **Tienda** (WooCommerce): `templates/archive-product.html` (copiada en `taxonomy-product_cat.html` y `product-search-results.html`) y `templates/single-product.html`. Tarjeta Card/Product en `patterns/hidden-card-producto.php` (bloques de WooCommerce dentro de `woocommerce/product-collection`), barra lateral en `hidden-tienda-sidebar.php` (categorías: `[prz_categorias_tienda]`) y «Envíos, plazos y devoluciones» + banda de ayuda en `hidden-tienda-garantias.php`. Estilos en `sass/patterns/_tienda.scss`.
- La descripción del producto lleva su propio maquetado (columnas `prz-descripcion` + grupo `prz-datos-tecnicos` con filas `prz-datos-tecnicos__fila`); el título de la pestaña lo pone ese contenido.
- Texto de stock «En stock · envío en 24/48 h» por filtro (`smn_wc_texto_stock`) y sufijo de precio «IVA incluido» en los ajustes de WooCommerce.
- **Páginas de servicio** (p. ej. «Autoconsumo fotovoltaico», ID 14): plantilla «No hero» y todo el diseño en el contenido. Hero = Cover `prz-hero prz-hero--inicio prz-hero--servicio`; por SEO el H1 es el tag («… en La Rioja y Navarra», campo ACF `hero_eyebrow`) y el titular grande es un párrafo Display enlazado a `hero_title` (admite *resaltado*). Las migas se insertan con el patrón `hidden-breadcrumbs`. Clases y estilos en `sass/patterns/_servicios.scss` (panel con lista, sección «método» oscura con retícula, bloques imagen + texto `prz-media`, tarjeta `prz-card-recarga`, tarjeta numerada `prz-condicion`; en «Protección contra incendios», ID 19: tarjetas `prz-sistema`, imagen con chip `prz-media__cover` + `prz-chip-cristal` y banda blanca `prz-banda-blanca` con `prz-valor`). Contenido de referencia en `wp-content/novamira-sandbox/contenido/autoconsumo-fotovoltaico.html`.
- **Empresa (ID 20) y Contacto (ID 21)**: mismo sistema que los servicios (contenido en la página, estilos en `sass/patterns/_empresa.scss`). Contacto usa la plantilla **«No hero · solo pie»** (`templates/page-no-hero-pie.html`, sin el CTA con formulario del pie porque el formulario va en el hero) y el formulario CF7 **«Contacto»** (ID 114). En Contacto el H1 es el titular grande. Iconos de Figma en `assets/icons/` (`doc-prevencion`, `doc-seguro`, `doc-cae`, `dom-energia`, `dom-luz`) y máscara de las personas recortadas (`persona-mascara.svg`). Contenido de referencia en `novamira-sandbox/contenido/empresa.html` y `contacto.html`.
- **Resto de páginas de servicio** (Cargadores ID 15, Alarmas 16, Aire acondicionado 17, Redes 18): mismo sistema que Autoconsumo y Protección contra incendios (hero de servicio, `prz-media`, `prz-sistemas`, sección «método» oscura, `prz-banda-blanca`). Contenido de referencia en `novamira-sandbox/contenido/<slug>.html`.
- **Hero de /proyectos/**: el H1 es el tag; el titular grande es «Trabajos que hablan por nosotros» (frame 11 · Proyectos). Ojo: la plantilla `archive-proyecto` tiene una copia guardada en la base de datos (wp_template ID 90) que manda sobre el archivo del tema.
- **Industria (ID 10)**: plantilla «No hero», todo en el contenido. Estilos en `sass/patterns/_industria.scss` (rejilla `prz-rejilla-cards` + `prz-card-area--alta`, dato `prz-metodo__dato`, oficina `prz-oficina-ind` con `prz-mensaje--cristal`, proceso `prz-proceso`, sectores `prz-sectores`/`prz-sector` con iconos `assets/icons/sector-*.svg`, banda `prz-banda-prescriptores`). Contenido de referencia en `novamira-sandbox/contenido/industria.html` (generador `industria.py`).
- **Taxonomía «Ámbitos»**: ver la sección «Ámbitos y Card Services (actualizado)» más abajo.
- **Patrón sincronizado «Card Services»** (wp_block ID 134): Cover con imagen destacada + Términos `ambito` (clase `prz-ambito-chip` → «Para empresa e industria», con «y/e») + número `prz-card-servicio__num` (01, 02… por orden del bucle) + título + extracto + «Leer más» `prz-card-servicio__enlace` («Ver» + título). El texto de la tarjeta es el **extracto** de cada página; el orden, el **Orden** de la página (menu_order).
- **Carrusel de bucle**: ver la sección «Carrusel de bucles `.prz-carrusel` (sin Slick)» más abajo.
- **Ingenierías y constructoras (ID 11, hija de Industria), Vivienda (13), Domótica (12) e Inicio (9)**: plantilla «No hero» y todo en el contenido. Estilos nuevos en `sass/patterns/_hubs.scss`. En Ingenierías el H1 es el titular grande (como pide el doc SEO: «Partidas eléctricas para…»). Contenido de referencia en `novamira-sandbox/contenido/{ingenierias,vivienda,domotica,inicio-completa}.html` (generador `hubs.py`).
  - Garantías oscuras `prz-garantia` con icono en máscara (`prz-icono-circulo--oscuro prz-icono--doc-*`), pasos numerados `prz-pasos`/`prz-paso`, composición abajo a la izquierda `prz-oficina-ind__imagen--abajo`, banda `prz-banda-domotica`, banda `prz-banda-tienda` (degradado `card-color`), showroom con acordeón (`core/details` `prz-acordeon__item`) y `prz-visita`.
  - Domótica · «Qué puedes controlar»: fila `prz-controles` de tarjetas `prz-control`; la activa (ratón o foco) se ensancha y reproduce su vídeo (`assets/js/prz-controles.js`, se carga solo si está la fila). Vídeos: los sube el cliente a Medios con título «Domótica · Iluminación y escenas», «… Climatización y confort», «… Consumo y energía»; mientras tanto usan la retícula.
  - Inicio · Servicios: lista fija `prz-anclas` + bucle `prz-servicios-home__lista` (Card Services); cada `li` lleva `id="servicio-<slug>"` y `assets/js/prz-servicios.js` marca la activa. Testimonios en scroll infinito (`infinite-scroll` de `components/_marquee.scss`). El hero de Inicio se conserva tal cual (vídeo pendiente: «Home · hero»).
- **Bucle con páginas fijas**: clave propia `"przIds":[19,18,14]` en la consulta (orden = el de la lista). La usan Vivienda, Ingenierías e Inicio.
- **Cierre del pie por página**: campos ACF `colophon_titulo` y `colophon_texto` (grupo del hero). El patrón `hidden-colophon-cta` marca el H2 con `prz-colophon__titulo` y el texto con `prz-colophon__descripcion`; `inc/smn_servicios.php` los sustituye si la página tiene valor.
- **Patrón sincronizado «EyeBrow»** (wp_block ID 100, Figma Eyebrow 4300:10018): grupo `.prz-eyebrow-sync` con el icono dot-square y un párrafo «Texto» con override (`core/pattern-overrides`). Se inserta con `<!-- wp:block {"ref":100,"content":{"Texto":{"content":"…"}}} /-->`; color Primary en fondo claro y blanco en secciones oscuras (`.is-dark` / `.prz-seccion--oscura`). Icono: `assets/icons/dot-square.svg` (24 × 24, se pinta con `currentColor` por máscara) y clase `.prz-icono-dot-square` (tamaño con `--prz-icono`). En uso en todos los antetítulos de «Autoconsumo fotovoltaico» y «Protección contra incendios»; el contenido actual de esas páginas está en `novamira-sandbox/contenido/actual-14.html` y `actual-19.html`.
- **Migas**: shortcode `[rank_math_breadcrumb]` de Rank Math en el patrón `hidden-breadcrumbs.php`. Rank Math no carga su frontend (ni el shortcode) mientras su asistente/registro esté sin completar.
- Mientras WooCommerce esté en modo «Próximamente», los visitantes sin sesión ven el aviso en lugar de la tienda.

## Reglas

- **`theme.json` primero.** Lo que se puede expresar en `theme.json` no se escribe en CSS. CSS en `sass/` solo para lo que el editor no permite, con un comentario que diga por qué.
- **Solo tokens.** Colores, tamaños de letra, espaciados, radios y sombras salen siempre de los presets o de `custom` (`var(--wp--preset--…)`, `var(--wp--custom--…)`, `var:preset|…`). Nada de hex, px ni tamaños inventados. Si un valor no está en DESIGN.md, se pregunta antes de añadirlo.
- **Figma manda.** No se crean colores, tamaños ni variables que no existan en el Figma. Para cualquier duda visual se consulta el nodo de Figma, no se supone.
- **No editar CSS compilado.** `style.css` y `style-editor.css` se generan con `npm run compile:css` o `npm run watch`.
- **Marcado de bloques sin reformatear.** Plantillas, partes y patrones siguen la serialización de Gutenberg; reindentar produce diferencias que el editor deshace.
- **Cambios del Editor del sitio.** Lo que se guarda desde el Editor del sitio vive en la base de datos y pisa los archivos del theme. Antes de dar un cambio por hecho en archivos, comprobar que no hay una versión personalizada en la base de datos; al terminar, exportar al theme y limpiar las personalizaciones.
- **Textos traducibles.** Toda cadena visible pasa por funciones i18n con el text domain del theme.
- **PHP** según los estándares de WordPress, con tabulaciones.
- **Contenido nuevo como borrador**, salvo que se pida publicarlo.

## Pendiente de ajustar

- `npm run sync` apunta a `prz-electrics.local`; el sitio es `prz.local`.
- Los breakpoints de `sass/abstracts/_mixins.scss` (481/782/992/1121/1440) no coinciden con los del diseño (360/1024/1280/1512).
- **Ojo con el sandbox de Novamira**: todo archivo `.php` en la raíz de `wp-content/novamira-sandbox/` se carga en cada petición. Los scripts de construcción se guardan como `.php.txt` en `novamira-sandbox/contenido/scripts/` y se ejecutan pegando su código en execute-php. La parte `footer` también está guardada en BD (wp_template_part ID 91): los cambios del pie hay que aplicarlos ahí además de en el archivo.

## Plantillas de jerarquía vs. personalizadas
- Solo `page-no-hero` y `page-no-hero-pie` son plantillas personalizadas (theme.json → customTemplates) y las únicas que se pueden elegir en páginas.
- `single-proyecto`, `archive-proyecto`, `taxonomy-tipo-proyecto`, `single-product`, `archive-product`, `taxonomy-product_cat` y `product-search-results` se registran como plantillas estándar con el filtro `default_template_types` (`smn_plantillas_jerarquia` en inc/smn_hooks.php). Al añadir otra plantilla de jerarquía de un CPT o taxonomía, súmala a ese filtro.

## Patrón sincronizado «Card Image» (wp_block 257)
- Cards de «Qué resolvemos» en Industria. Es un grupo `.prz-card-area` (no un Cover, porque el Cover no admite overrides) con un bloque Imagen `.prz-card-area__imagen` como fondo y el oscurecido en `::before`. Estilos en `sass/components/_cards.scss` (`.wp-block-group.prz-card-area`, con `--alta` a 560px).
- Overrides: Imagen, Etiqueta, Número, Título y Texto.

## Patrón sincronizado «Card Mini» (wp_block 272)
- Cards de sectores de Industria (rejilla `.prz-sectores`). Grupo `.prz-card-mini` con icono (bloque Imagen de `assets/icons/sector-*.svg`), número, H3 y descripción.
- Overrides: Icono, Número, Título y Descripción. Estilos en `sass/components/_cards.scss`.

## Ámbitos y Card Services (actualizado)
- Taxonomía «Ámbitos» (ACF 128) con dos términos: industria (33) y vivienda (34). Ya no existe «empresa». Es `publicly_queryable` (sin query var ni archivo), así que el bloque Bucle la ofrece en Filtros → Ámbitos y core aplica el filtro; se eliminó el filtro PHP `smn_query_por_ambito`.
- Asignación: industria = Autoconsumo, Cargadores, Alarmas, Redes, PCI; vivienda = Autoconsumo, Cargadores, Alarmas, Aire acondicionado.
- Estilos de `.prz-card-servicio` en `sass/components/_cards.scss` (antes en _industria). Card entera clicable con `.stretched-link` en el «Ver …»; por eso la flecha va en `::before` con `order: 1`. Hover: escala 1.03 de la imagen.

## Carrusel de bucles `.prz-carrusel` (sin Slick)
- `assets/js/prz-carrusel.js` (se carga solo si hay un bucle con la clase). Scroll horizontal nativo con scroll-snap al centro, sin clones; arranca con la tarjeta central centrada; autoplay cada 4 s (vuelve a la primera al final; se pausa con hover, foco, toque y fuera de pantalla; desactivado con «reducir movimiento»); arrastre con ratón; flechas `.prz-carrusel__prev/__next` de la misma `.prz-seccion`.
- CSS en `sass/patterns/_industria.scss`: el bucle va a sangre (100vw) y la lista tiene padding lateral de media pantalla menos media tarjeta para poder centrar la primera y la última.
- Slick queda solo para el bloque `cb/carousel` (`assets/slick/init.js`).

## Puntos de corte (alineados)
- Fuente única: `sass/abstracts/_mixins.scss`. theme.json `settings.viewport` = mobile 781px ($below-mobile) y tablet 991px ($below-tablet): rangos @mobile/@tablet de estilos responsive, visibilidad y previsualizaciones.
- Todas las Columnas se apilan por debajo de 992px ($below-tablet) con una regla global en `sass/components/_columns.scss` (salvo las que tengan desactivado «Apilar en móvil»).
