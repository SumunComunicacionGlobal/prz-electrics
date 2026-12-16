<?php
/**
 * Title: Barra lateral de la tienda
 * Slug: prz-electrics/hidden-tienda-sidebar
 * Inserter: no
 * Description: Sidebar · widgets de Figma (14 · Tienda): buscador de productos, categorías con recuento y widget de ayuda.
 *
 * @package prz-electrics
 */

?>
<!-- wp:group {"metadata":{"name":"Sidebar · widgets"},"tagName":"aside","className":"prz-tienda__sidebar","layout":{"type":"default"}} -->
<aside class="wp-block-group prz-tienda__sidebar"><!-- wp:search {"label":"<?php echo esc_attr__( 'Buscar en la tienda', 'prz-electrics' ); ?>","placeholder":"<?php echo esc_attr__( 'Referencia o nombre de producto', 'prz-electrics' ); ?>","buttonText":"<?php echo esc_attr__( 'Buscar', 'prz-electrics' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"query":{"post_type":"product"},"className":"prz-buscador"} /-->

<!-- wp:group {"metadata":{"name":"Widget · Categorías de producto"},"className":"prz-widget-categorias","layout":{"type":"default"}} -->
<div class="wp-block-group prz-widget-categorias"><!-- wp:heading {"level":2,"fontSize":"heading-6"} -->
<h2 class="wp-block-heading has-heading-6-font-size"><?php echo esc_html__( 'Categorías de producto', 'prz-electrics' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[prz_categorias_tienda]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Widget · Ayuda"},"className":"prz-widget-ayuda","backgroundColor":"primary-10","layout":{"type":"default"}} -->
<div class="wp-block-group prz-widget-ayuda has-primary-10-background-color has-background"><!-- wp:heading {"level":2,"textColor":"primary","fontSize":"heading-6"} -->
<h2 class="wp-block-heading has-primary-color has-text-color has-heading-6-font-size"><?php echo esc_html__( 'Soporte de un Partner Gold', 'prz-electrics' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Te ayudamos a elegir la pieza y a instalarla.', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"prz-link-flecha prz-link-flecha--primario"} -->
<p class="prz-link-flecha prz-link-flecha--primario"><a href="/contacto/"><?php echo esc_html__( 'Hablar con un técnico', 'prz-electrics' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></aside>
<!-- /wp:group -->
