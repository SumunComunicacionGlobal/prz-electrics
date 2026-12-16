<?php
/**
 * Title: Tarjeta de proyecto
 * Slug: prz-electrics/hidden-card-proyecto
 * Inserter: no
 * Description: Card/Project de Figma para usar dentro de un bucle de consulta de Proyectos.
 *
 * @package prz-electrics
 */

?>
<!-- wp:group {"metadata":{"name":"Card/Project"},"className":"prz-card-proyecto","layout":{"type":"default"}} -->
<div class="wp-block-group prz-card-proyecto"><!-- wp:post-featured-image {"isLink":true,"height":"420px","className":"prz-card-proyecto__imagen"} /-->

<!-- wp:group {"metadata":{"name":"Meta"},"className":"prz-card-proyecto__meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group prz-card-proyecto__meta"><!-- wp:post-terms {"term":"tipo-proyecto","separator":"","className":"prz-terminos-tag"} /-->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"acf/field","args":{"key":"municipio"}}}},"textColor":"foreground-medium","fontSize":"small"} -->
<p class="has-foreground-medium-color has-text-color has-small-font-size">Municipio</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"className":"prz-card-proyecto__titulo","fontSize":"heading-4"} /-->

<!-- wp:read-more {"content":"Ver proyecto","className":"prz-link-flecha prz-link-flecha--primario"} /--></div>
<!-- /wp:group -->
