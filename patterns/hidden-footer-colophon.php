<?php
/**
 * Title: Footer Colophon
 * Slug: prz-electrics/hidden-footer-colophon
 * Inserter: no
 * Description: Footer completo (Figma: Parts/Footer Colophon): Cover con el vídeo de retícula, CTA final, formulario y pie.
 *
 * @package prz-electrics
 */

$prz_video = get_theme_file_uri( 'assets/videos/footer-bg-prz.mp4' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $prz_video ); ?>","dimRatio":0,"overlayColor":"primary-100","isUserOverlayColor":true,"backgroundType":"video","isDark":true,"metadata":{"name":"Footer Colophon"},"align":"full","className":"prz-footer","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-dark prz-footer"><video class="wp-block-cover__video-background intrinsic-ignore" autoplay muted loop playsinline src="<?php echo esc_url( $prz_video ); ?>" data-object-fit="cover"></video><span aria-hidden="true" class="wp-block-cover__background has-primary-100-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:pattern {"slug":"prz-electrics/hidden-colophon-cta"} /-->

<!-- wp:separator {"className":"prz-footer__separador","backgroundColor":"primary-80"} -->
<hr class="wp-block-separator has-text-color has-primary-80-color has-alpha-channel-opacity has-primary-80-background-color has-background prz-footer__separador"/>
<!-- /wp:separator -->

<!-- wp:pattern {"slug":"prz-electrics/hidden-footer-pie"} /--></div></div>
<!-- /wp:cover -->
