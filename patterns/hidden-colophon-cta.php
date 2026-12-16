<?php
/**
 * Title: Colophon · CTA final
 * Slug: prz-electrics/hidden-colophon-cta
 * Inserter: no
 * Description: Bloque de cierre con CTA y formulario (Figma: Footer Colophon › CTA final).
 *
 * @package prz-electrics
 */

$prz_tel  = '941 18 36 62';
$prz_mail = 'conecta@przelectric.es';
?>
<!-- wp:columns {"metadata":{"name":"CTA final"},"verticalAlignment":"center","className":"prz-colophon__cta"} -->
<div class="wp-block-columns are-vertically-aligned-center prz-colophon__cta"><!-- wp:column {"verticalAlignment":"center","className":"prz-colophon__texto"} -->
<div class="wp-block-column is-vertically-aligned-center prz-colophon__texto"><!-- wp:group {"metadata":{"name":"Eyebrow"},"className":"prz-eyebrow","style":{"spacing":{"blockGap":{"left":"0.5rem"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group prz-eyebrow"><!-- wp:paragraph {"textColor":"neutral-white","fontSize":"caption"} -->
<p class="has-neutral-white-color has-text-color has-caption-font-size"><?php echo esc_html__( 'Contacto', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"className":"is-style-display prz-colophon__titulo","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"neutral-white"} -->
<h2 class="wp-block-heading is-style-display prz-colophon__titulo has-neutral-white-color has-text-color" style="margin-top:0;margin-bottom:0"><?php echo esc_html__( 'Cuéntanos tu proyecto', 'prz-electrics' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-big prz-colophon__descripcion","textColor":"neutral-30"} -->
<p class="is-style-big prz-colophon__descripcion has-neutral-30-color has-text-color"><?php echo esc_html__( 'Explícanos qué necesitas y te llamamos para preparar tu propuesta o una visita técnica.', 'prz-electrics' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"metadata":{"name":"CTAs"},"className":"prz-colophon__ctas","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-buttons prz-colophon__ctas" style="margin-top:0;margin-bottom:0"><!-- wp:button {"backgroundColor":"neutral-white","textColor":"primary"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-neutral-white-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>"><?php echo esc_html__( 'Solicitar presupuesto', 'prz-electrics' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"foreground-invert","className":"is-style-outline prz-btn--white","style":{"border":{"color":"var:preset|color|neutral-white"}}} -->
<div class="wp-block-button is-style-outline prz-btn--white"><a class="wp-block-button__link has-foreground-invert-color has-text-color has-border-color wp-element-button" href="<?php echo esc_url( home_url( '/domotica/#showroom' ) ); ?>" style="border-color:var(--wp--preset--color--neutral-white)"><?php echo esc_html__( 'Pedir visita al showroom', 'prz-electrics' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"prz-colophon__contacto","textColor":"primary-30","fontSize":"heading-4"} -->
<p class="prz-colophon__contacto has-primary-30-color has-text-color has-heading-4-font-size"><a href="tel:+34941183662"><?php echo esc_html( $prz_tel ); ?></a>  ·  <a href="mailto:<?php echo esc_attr( $prz_mail ); ?>"><?php echo esc_html( $prz_mail ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"prz-colophon__form"} -->
<div class="wp-block-column is-vertically-aligned-center prz-colophon__form"><!-- wp:heading {"level":3,"textColor":"foreground-invert","fontSize":"heading-4","className":"prz-colophon__form-title"} -->
<h3 class="wp-block-heading prz-colophon__form-title has-foreground-invert-color has-text-color has-heading-4-font-size"><?php echo esc_html__( '¿Qué necesitas?', 'prz-electrics' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[contact-form-7 title="Solicitud de presupuesto" html_class="prz-form"]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
