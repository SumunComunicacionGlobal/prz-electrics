<?php
/**
 * Title: Hero estándar
 * Slug: prz-electrics/hidden-hero
 * Inserter: no
 * Description: Hero de páginas y entradas: título de la página y extracto sobre la imagen destacada (o fondo Primary/100 si no tiene). Basado en «11b · Ficha de proyecto» de Figma.
 *
 * @package prz-electrics
 */

?>
<!-- wp:cover {"useFeaturedImage":true,"dimRatio":60,"overlayColor":"primary-100","isUserOverlayColor":true,"isDark":true,"metadata":{"name":"Hero"},"align":"full","className":"prz-hero prz-hero--estandar","layout":{"type":"constrained"},"anchor":"hero"} -->
<div id="hero" class="wp-block-cover alignfull is-dark prz-hero prz-hero--estandar"><span aria-hidden="true" class="wp-block-cover__background has-primary-100-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns {"verticalAlignment":"bottom","className":"prz-hero__contenido"} -->
<div class="wp-block-columns are-vertically-aligned-bottom prz-hero__contenido"><!-- wp:column {"verticalAlignment":"bottom","className":"prz-hero__titulo"} -->
<div class="wp-block-column is-vertically-aligned-bottom prz-hero__titulo"><!-- wp:post-title {"level":1,"textColor":"neutral-white"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"420px","className":"prz-hero__resumen"} -->
<div class="wp-block-column is-vertically-aligned-bottom prz-hero__resumen" style="flex-basis:420px"><!-- wp:post-excerpt {"className":"is-style-big","textColor":"neutral-30"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div>
<!-- /wp:cover -->
