<?php 
// Shortcodes 

/**
 * [prz_filtros_proyectos] — Barra de filtros del archivo de Proyectos (Figma: «Barra de filtros»).
 * Un enlace por término de «Tipos de proyecto»; el activo es el término del archivo actual o «Todos».
 */
if ( ! function_exists( 'prz_filtros_proyectos_shortcode' ) ) :
	function prz_filtros_proyectos_shortcode() {
		$terms = get_terms(
			array(
				'taxonomy'   => 'tipo-proyecto',
				'hide_empty' => false,
				'orderby'    => 'term_order',
			)
		);
		if ( is_wp_error( $terms ) ) {
			return '';
		}
		$current = is_tax( 'tipo-proyecto' ) ? get_queried_object_id() : 0;
		$links   = array();
		$links[] = sprintf(
			'<a class="prz-filtro%s" href="%s"%s>%s</a>',
			$current ? '' : ' is-active',
			esc_url( get_post_type_archive_link( 'proyecto' ) ),
			$current ? '' : ' aria-current="page"',
			esc_html__( 'Todos', 'prz-electrics' )
		);
		$orden = array( 'industria', 'obra-industrial', 'domotica', 'vivienda', 'autoconsumo' );
		usort(
			$terms,
			static function ( $a, $b ) use ( $orden ) {
				$ia = array_search( $a->slug, $orden, true );
				$ib = array_search( $b->slug, $orden, true );
				return ( false === $ia ? 99 : $ia ) - ( false === $ib ? 99 : $ib );
			}
		);
		foreach ( $terms as $term ) {
			$active  = ( $current === $term->term_id );
			$links[] = sprintf(
				'<a class="prz-filtro%s" href="%s"%s>%s</a>',
				$active ? ' is-active' : '',
				esc_url( get_term_link( $term ) ),
				$active ? ' aria-current="page"' : '',
				esc_html( $term->name )
			);
		}
		return '<div class="prz-filtros"><div class="prz-filtros__titulo"><span class="prz-filtros__icono" aria-hidden="true"></span><p>' . esc_html__( 'Filtra por tipo de trabajo', 'prz-electrics' ) . '</p></div><nav class="prz-filtros__lista" aria-label="' . esc_attr__( 'Filtrar proyectos', 'prz-electrics' ) . '">' . implode( '', $links ) . '</nav></div>';
	}
endif;
add_shortcode( 'prz_filtros_proyectos', 'prz_filtros_proyectos_shortcode' );

/**
 * [prz_galeria_proyecto] — Sección «Así quedó la instalación» con el campo ACF «galeria» (Figma: 04 · Galería).
 * Si el proyecto no tiene imágenes, no se pinta nada.
 */
if ( ! function_exists( 'prz_galeria_proyecto_shortcode' ) ) :
	function prz_galeria_proyecto_shortcode() {
		if ( ! function_exists( 'get_field' ) ) {
			return '';
		}
		$ids = (array) get_field( 'galeria' );
		$ids = array_values( array_filter( array_map( 'intval', $ids ) ) );
		if ( ! $ids ) {
			return '';
		}
		$img = static function ( $id, $size ) {
			return wp_get_attachment_image( $id, $size, false, array( 'class' => 'prz-galeria__img', 'loading' => 'lazy' ) );
		};
		$html  = '<section class="prz-seccion prz-seccion--galeria alignfull"><div class="prz-galeria__inner">';
		$html .= '<div class="prz-galeria__encabezado"><p class="prz-eyebrow prz-eyebrow--claro has-caption-font-size">' . esc_html__( 'Galería', 'prz-electrics' ) . '</p>';
		$html .= '<h2 class="wp-block-heading has-heading-3-font-size">' . esc_html__( 'Así quedó la instalación', 'prz-electrics' ) . '</h2></div>';
		$html .= '<div class="prz-galeria__imagenes"><div class="prz-galeria__principal">' . $img( $ids[0], 'large' ) . '</div>';
		if ( count( $ids ) > 1 ) {
			$html .= '<div class="prz-galeria__columna">';
			foreach ( array_slice( $ids, 1, 2 ) as $id ) {
				$html .= '<div class="prz-galeria__item">' . $img( $id, 'large' ) . '</div>';
			}
			$html .= '</div>';
		}
		$html .= '</div></div></section>';
		return $html;
	}
endif;
add_shortcode( 'prz_galeria_proyecto', 'prz_galeria_proyecto_shortcode' );

/**
 * [prz_categorias_tienda] — Widget «Categorías de producto» de la tienda (Figma 14 · Tienda):
 * una fila por categoría con su recuento; la categoría actual va en Primary.
 */
if ( ! function_exists( 'prz_categorias_tienda_shortcode' ) ) :
	function prz_categorias_tienda_shortcode() {
		if ( ! taxonomy_exists( 'product_cat' ) ) {
			return '';
		}
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'parent'     => 0,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				'orderby'    => 'menu_order',
			)
		);
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return '';
		}
		$current = is_tax( 'product_cat' ) ? get_queried_object_id() : 0;
		$out     = '<ul class="prz-categorias">';
		foreach ( $terms as $term ) {
			$out .= sprintf(
				'<li class="prz-categorias__item%s"><a href="%s"%s>%s</a><span class="prz-categorias__total">(%d)</span></li>',
				$current === $term->term_id ? ' is-active' : '',
				esc_url( get_term_link( $term ) ),
				$current === $term->term_id ? ' aria-current="page"' : '',
				esc_html( $term->name ),
				(int) $term->count
			);
		}
		return $out . '</ul>';
	}
endif;
add_shortcode( 'prz_categorias_tienda', 'prz_categorias_tienda_shortcode' );
