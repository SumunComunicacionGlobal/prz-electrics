<?php
/**
 * Title: Header
 * Slug: prz-electrics/hidden-header
 * Inserter: no
 * Description: Cabecera del sitio (Figma: Parts/Header). Va sobre el hero de cada página.
 *
 * @package prz-electrics
 */

$prz_nav      = get_page_by_path( 'menu-principal', OBJECT, 'wp_navigation' );
$prz_nav_ref  = $prz_nav ? (int) $prz_nav->ID : 0;
$prz_contacto = home_url( '/contacto/' );
$prz_tienda   = home_url( '/tienda/' );
?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","className":"prz-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull prz-header"><!-- wp:group {"metadata":{"name":"Header · contenido"},"className":"prz-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group prz-header__inner"><!-- wp:group {"metadata":{"name":"Navegación"},"className":"prz-header__nav","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group prz-header__nav"><!-- wp:site-logo {"width":90,"shouldSyncIcon":true,"className":"prz-logo prz-logo--header"} /-->

<!-- wp:navigation {"ref":<?php echo (int) $prz_nav_ref; ?>,"overlayMenu":"mobile","submenuVisibility":"click","className":"prz-nav","layout":{"type":"flex","flexWrap":"nowrap"},"metadata":{"ignoredHookedBlocks":["woocommerce/customer-account","woocommerce/mini-cart"]}} /--></div>
<!-- /wp:group -->

<!-- wp:buttons {"metadata":{"name":"Acciones"},"className":"prz-header__actions"} -->
<div class="wp-block-buttons prz-header__actions"><!-- wp:button {"textColor":"foreground-invert","className":"is-style-outline prz-btn--md prz-btn--white","style":{"border":{"color":"var:preset|color|neutral-white"}}} -->
<div class="wp-block-button is-style-outline prz-btn--md prz-btn--white"><a class="wp-block-button__link has-foreground-invert-color has-text-color has-border-color wp-element-button" href="<?php echo esc_url( $prz_tienda ); ?>" style="border-color:var(--wp--preset--color--neutral-white)"><?php echo esc_html__( 'Tienda', 'prz-electrics' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"backgroundColor":"neutral-white","textColor":"primary","className":"prz-btn--md"} -->
<div class="wp-block-button prz-btn--md"><a class="wp-block-button__link has-primary-color has-neutral-white-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( $prz_contacto ); ?>"><?php echo esc_html__( 'Solicitar presupuesto', 'prz-electrics' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
