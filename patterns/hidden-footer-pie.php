<?php
/**
 * Title: Pie
 * Slug: prz-electrics/hidden-footer-pie
 * Inserter: no
 * Description: Marca, columnas de enlaces y barra inferior (Figma: Footer Colophon › Pie y Barra inferior).
 *
 * @package prz-electrics
 */

$prz_link = static function ( $path, $label ) {
	return '<a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $label ) . '</a>';
};
?>
<!-- wp:columns {"metadata":{"name":"Pie"},"verticalAlignment":"bottom","className":"prz-footer__pie"} -->
<div class="wp-block-columns are-vertically-aligned-bottom prz-footer__pie"><!-- wp:column {"verticalAlignment":"bottom","width":"420px","className":"prz-footer__marca"} -->
<div class="wp-block-column is-vertically-aligned-bottom prz-footer__marca" style="flex-basis:420px"><!-- wp:site-logo {"width":112,"className":"prz-logo prz-logo--footer"} /-->

<!-- wp:paragraph {"className":"is-style-big","textColor":"neutral-40"} -->
<p class="is-style-big has-neutral-40-color has-text-color"><?php echo esc_html__( 'Instalaciones eléctricas, domótica y energía desde Alfaro para La Rioja, Navarra y alrededores.', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"neutral-30","fontSize":"small"} -->
<p class="has-neutral-30-color has-text-color has-small-font-size"><?php echo esc_html__( 'Av. Zaragoza, KM72, 26540 Alfaro, La Rioja', 'prz-electrics' ); ?><br><a href="tel:+34941183662">941 18 36 62</a> · <a href="mailto:conecta@przelectric.es">conecta@przelectric.es</a><br><?php echo esc_html__( 'L–V 8:00–19:00 · Averías 24 h', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","className":"prz-footer__col"} -->
<div class="wp-block-column is-vertically-aligned-bottom prz-footer__col"><!-- wp:paragraph {"className":"prz-footer__col-title","textColor":"neutral-white","fontSize":"heading-6"} -->
<p class="prz-footer__col-title has-neutral-white-color has-text-color has-heading-6-font-size"><?php echo esc_html__( 'Industria', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/industria/', __( 'Instalaciones industriales', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/industria/para-ingenierias-y-constructoras/', __( 'Para ingenierías y constructoras', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/proteccion-contra-incendios/', __( 'Protección contra incendios', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/redes-y-telecomunicaciones/', __( 'Redes y telecomunicaciones', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","className":"prz-footer__col"} -->
<div class="wp-block-column is-vertically-aligned-bottom prz-footer__col"><!-- wp:paragraph {"className":"prz-footer__col-title","textColor":"neutral-white","fontSize":"heading-6"} -->
<p class="prz-footer__col-title has-neutral-white-color has-text-color has-heading-6-font-size"><?php echo esc_html__( 'Vivienda', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/domotica/', __( 'Domótica', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/domotica/#showroom', __( 'Showroom', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/vivienda/', __( 'Vivienda unifamiliar', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/tienda/', __( 'Tienda', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","className":"prz-footer__col"} -->
<div class="wp-block-column is-vertically-aligned-bottom prz-footer__col"><!-- wp:paragraph {"className":"prz-footer__col-title","textColor":"neutral-white","fontSize":"heading-6"} -->
<p class="prz-footer__col-title has-neutral-white-color has-text-color has-heading-6-font-size"><?php echo esc_html__( 'Empresa', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/empresa/', __( 'Quiénes somos', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/proyectos/', __( 'Proyectos', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo $prz_link( '/contacto/', __( 'Contacto', 'prz-electrics' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Trabaja con nosotros', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"className":"prz-footer__separador","backgroundColor":"primary-80"} -->
<hr class="wp-block-separator has-text-color has-primary-80-color has-alpha-channel-opacity has-primary-80-background-color has-background prz-footer__separador"/>
<!-- /wp:separator -->

<!-- wp:group {"metadata":{"name":"Barra inferior"},"className":"prz-footer__barra","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group prz-footer__barra"><!-- wp:paragraph {"className":"prz-footer__legal","textColor":"neutral-50","fontSize":"caption"} -->
<p class="prz-footer__legal has-neutral-50-color has-text-color has-caption-font-size">© <?php echo esc_html( wp_date( 'Y' ) ); ?> PRZ Electric  ·  <?php echo $prz_link( '/aviso-legal/', __( 'Aviso legal', 'prz-electrics' ) ); // phpcs:ignore ?>  ·  <?php echo $prz_link( '/politica-de-privacidad/', __( 'Privacidad', 'prz-electrics' ) ); // phpcs:ignore ?>  ·  <?php echo $prz_link( '/politica-de-cookies/', __( 'Cookies', 'prz-electrics' ) ); // phpcs:ignore ?>  ·  <?php echo esc_html__( 'Política de calidad', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Redes"},"className":"prz-footer__redes","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group prz-footer__redes"><!-- wp:paragraph {"textColor":"neutral-40","fontSize":"caption"} -->
<p class="has-neutral-40-color has-text-color has-caption-font-size"><a href="#" rel="noopener">LinkedIn</a>  ·  <a href="https://www.instagram.com/przelectric/" rel="noopener">Instagram</a>  ·  <a href="https://www.facebook.com/przelectric/" rel="noopener">Facebook</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"prz-tag"} -->
<p class="prz-tag"><?php echo esc_html__( 'Loxone Partner Gold', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
