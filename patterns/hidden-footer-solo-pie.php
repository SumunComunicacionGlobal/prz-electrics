<?php
/**
 * Title: Footer · solo pie
 * Slug: prz-electrics/hidden-footer-solo-pie
 * Inserter: no
 * Description: Footer sin el CTA final, para Contacto, Tienda y Producto. Mismo fondo de vídeo que el Colophon.
 *
 * @package prz-electrics
 */

$prz_video = get_theme_file_uri( 'assets/videos/footer-bg-prz.mp4' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $prz_video ); ?>","dimRatio":0,"overlayColor":"primary-100","isUserOverlayColor":true,"backgroundType":"video","isDark":true,"metadata":{"name":"Footer · solo pie"},"align":"full","className":"prz-footer prz-footer--pie","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-dark prz-footer prz-footer--pie"><video class="wp-block-cover__video-background intrinsic-ignore" autoplay muted loop playsinline src="<?php echo esc_url( $prz_video ); ?>" data-object-fit="cover"></video><span aria-hidden="true" class="wp-block-cover__background has-primary-100-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:pattern {"slug":"prz-electrics/hidden-footer-pie"} /--></div></div>
<!-- /wp:cover -->
