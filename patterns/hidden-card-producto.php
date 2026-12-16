<?php
/**
 * Title: Card/Product
 * Slug: prz-electrics/hidden-card-producto
 * Inserter: no
 * Description: Ítem del listado de productos (Figma Card/Product): imagen con ¡Oferta!, categoría, título, precio y botón Añadir al carrito.
 *
 * @package prz-electrics
 */

?>
<!-- wp:group {"metadata":{"name":"Card/Product"},"className":"prz-card-producto","layout":{"type":"default"}} -->
<div class="wp-block-group prz-card-producto"><!-- wp:woocommerce/product-image {"showSaleBadge":true,"saleBadgeAlign":"left","imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"height":"320px","className":"prz-card-producto__imagen"} /-->

<!-- wp:group {"metadata":{"name":"Texto"},"className":"prz-card-producto__texto","layout":{"type":"default"}} -->
<div class="wp-block-group prz-card-producto__texto"><!-- wp:post-terms {"term":"product_cat","separator":", ","className":"prz-card-producto__categoria","textColor":"foreground-medium","fontSize":"small"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"prz-card-producto__titulo","fontSize":"heading-6"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"className":"prz-precio"} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"className":"prz-card-producto__boton"} /--></div>
<!-- /wp:group -->
