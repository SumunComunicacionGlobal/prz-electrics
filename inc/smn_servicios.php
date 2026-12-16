<?php
/**
 * Páginas de servicio: taxonomía «Ámbito», tarjeta «Card Services» y carrusel.
 *
 * - La taxonomía `ambito` (páginas) se registra con ACF (ACF › Taxonomías).
 * - El chip de la tarjeta es un bloque Términos (`ambito`) con la clase
 *   `prz-ambito-chip`: aquí se convierte en «Para empresa e industria».
 * - El número de la tarjeta (`prz-card-servicio__num`) se rellena por orden del bucle.
 * - El enlace «Leer más» con la clase `prz-card-servicio__enlace` muestra «Ver …» + título.
 * - Un bloque Consulta con la clase `prz-carrusel` se convierte en carrusel con Slick.
 *
 * @package prz-electrics
 */

/**
 * Chip «Para …» a partir de los términos de Ámbito.
 */
if ( ! function_exists( 'smn_chip_ambito' ) ) :
	function smn_chip_ambito( $content, $parsed_block, $block ) {
		$class = isset( $parsed_block['attrs']['className'] ) ? $parsed_block['attrs']['className'] : '';
		if ( false === strpos( $class, 'prz-ambito-chip' ) ) {
			return $content;
		}
		$post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();
		$terms   = get_the_terms( $post_id, 'ambito' );
		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return '';
		}
		$names = wp_list_pluck( $terms, 'name' );
		sort( $names, SORT_LOCALE_STRING );
		$names = array_map( 'mb_strtolower', $names );
		$last  = array_pop( $names );
		$text  = ( 'vivienda' === $last && ! $names ) ? 'tu vivienda' : $last;
		if ( $names ) {
			// «y» pasa a «e» delante de palabra que empieza por «i» o «hi» (no «hie»).
			$conj = preg_match( '/^(i|í|hi(?!e))/u', $last ) ? ' e ' : ' y ';
			$text = implode( ', ', $names ) . $conj . $last;
		}
		return '<p class="prz-tag prz-tag--md prz-card-servicio__chip">' . esc_html( 'Para ' . $text ) . '</p>';
	}
endif;
add_filter( 'render_block_core/post-terms', 'smn_chip_ambito', 10, 3 );

/**
 * Enlace de la tarjeta: «Ver» + título en minúscula inicial.
 */
if ( ! function_exists( 'smn_enlace_card_servicio' ) ) :
	function smn_enlace_card_servicio( $content, $parsed_block, $block ) {
		$class = isset( $parsed_block['attrs']['className'] ) ? $parsed_block['attrs']['className'] : '';
		if ( false === strpos( $class, 'prz-card-servicio__enlace' ) || empty( $block->context['postId'] ) ) {
			return $content;
		}
		$title = wp_strip_all_tags( get_the_title( (int) $block->context['postId'] ) );
		$label = 'Ver ' . mb_strtolower( mb_substr( $title, 0, 1 ) ) . mb_substr( $title, 1 );
		return preg_replace( '#(<a\b[^>]*>).*?(</a>)#s', '$1' . esc_html( $label ) . '$2', $content, 1 );
	}
endif;
add_filter( 'render_block_core/read-more', 'smn_enlace_card_servicio', 10, 3 );

/**
 * Numera las tarjetas (01, 02…) por orden del bucle.
 */
if ( ! function_exists( 'smn_numerar_cards_servicio' ) ) :
	function smn_numerar_cards_servicio( $content ) {
		if ( false === strpos( $content, 'prz-card-servicio__num' ) ) {
			return $content;
		}
		$i = 0;
		return preg_replace_callback(
			'#(<p\b[^>]*prz-card-servicio__num[^>]*>)[^<]*(</p>)#',
			function ( $m ) use ( &$i ) {
				$i++;
				return $m[1] . sprintf( '%02d', $i ) . $m[2];
			},
			$content
		);
	}
endif;
add_filter( 'render_block_core/post-template', 'smn_numerar_cards_servicio' );

/**
 * Carrusel: carga assets/js/prz-carrusel.js cuando hay un bloque Consulta con la clase `prz-carrusel`.
 */
if ( ! function_exists( 'smn_carrusel_assets' ) ) :
	function smn_carrusel_assets( $content, $parsed_block ) {
		$class = isset( $parsed_block['attrs']['className'] ) ? $parsed_block['attrs']['className'] : '';
		if ( false !== strpos( $class, 'prz-carrusel' ) ) {
			wp_enqueue_script( 'prz-carrusel-js' );
		}
		return $content;
	}
endif;
add_filter( 'render_block_core/query', 'smn_carrusel_assets', 10, 2 );

/**
 * Bucle con páginas concretas y en un orden fijo: clave propia "przIds" en la consulta.
 */
if ( ! function_exists( 'smn_query_por_ids' ) ) :
	function smn_query_por_ids( $query, $block ) {
		$ids = isset( $block->context['query']['przIds'] ) ? array_filter( array_map( 'intval', (array) $block->context['query']['przIds'] ) ) : array();
		if ( $ids ) {
			$query['post__in']       = $ids;
			$query['orderby']        = 'post__in';
			$query['posts_per_page'] = count( $ids );
			unset( $query['tax_query'] );
		}
		return $query;
	}
endif;
add_filter( 'query_loop_block_query_vars', 'smn_query_por_ids', 20, 2 );

/**
 * Inicio · lista de servicios: ancla por servicio (id="servicio-<slug>") y script de la lista fija.
 */
if ( ! function_exists( 'smn_servicios_home_lista' ) ) :
	function smn_servicios_home_lista( $content, $parsed_block ) {
		$class = isset( $parsed_block['attrs']['className'] ) ? $parsed_block['attrs']['className'] : '';
		if ( false === strpos( $class, 'prz-servicios-home__lista' ) ) {
			return $content;
		}
		wp_enqueue_script( 'prz-servicios-js' );
		return preg_replace_callback(
			'#<li class="([^"]*\bpost-(\d+)\b[^"]*)"#',
			function ( $m ) {
				return '<li id="servicio-' . esc_attr( get_post_field( 'post_name', (int) $m[2] ) ) . '" class="' . $m[1] . '"';
			},
			$content
		);
	}
endif;
add_filter( 'render_block_core/post-template', 'smn_servicios_home_lista', 20, 2 );

/**
 * Domótica · carrusel de controles: carga su script cuando aparece.
 */
if ( ! function_exists( 'smn_controles_assets' ) ) :
	function smn_controles_assets( $content, $parsed_block ) {
		$class = isset( $parsed_block['attrs']['className'] ) ? $parsed_block['attrs']['className'] : '';
		if ( false !== strpos( $class, 'prz-controles' ) && false === strpos( $class, 'prz-controles__' ) ) {
			wp_enqueue_script( 'prz-controles-js' );
		}
		return $content;
	}
endif;
add_filter( 'render_block_core/group', 'smn_controles_assets', 10, 2 );

if ( ! function_exists( 'smn_registrar_scripts_hubs' ) ) :
	function smn_registrar_scripts_hubs() {
		$dir = get_template_directory();
		$uri = get_template_directory_uri();
		wp_register_script( 'prz-controles-js', $uri . '/assets/js/prz-controles.js', array(), filemtime( $dir . '/assets/js/prz-controles.js' ), true );
		wp_register_script( 'prz-servicios-js', $uri . '/assets/js/prz-servicios.js', array(), filemtime( $dir . '/assets/js/prz-servicios.js' ), true );
		wp_register_script( 'prz-carrusel-js', $uri . '/assets/js/prz-carrusel.js', array(), filemtime( $dir . '/assets/js/prz-carrusel.js' ), true );
	}
endif;
add_action( 'wp_enqueue_scripts', 'smn_registrar_scripts_hubs', 5 );

/**
 * Colophon (CTA final del pie): título y texto por página con los campos ACF
 * «colophon_titulo» y «colophon_texto». Si están vacíos se mantiene el texto del patrón.
 */
if ( ! function_exists( 'smn_colophon_por_pagina' ) ) :
	function smn_colophon_por_pagina( $content, $parsed_block ) {
		$class = isset( $parsed_block['attrs']['className'] ) ? $parsed_block['attrs']['className'] : '';
		$campo = false !== strpos( $class, 'prz-colophon__titulo' ) ? 'colophon_titulo' : ( false !== strpos( $class, 'prz-colophon__descripcion' ) ? 'colophon_texto' : '' );
		if ( ! $campo || ! is_singular() ) {
			return $content;
		}
		$valor = trim( (string) get_post_meta( get_queried_object_id(), $campo, true ) );
		if ( '' === $valor ) {
			return $content;
		}
		return preg_replace( '#(<(h2|p)\b[^>]*>).*?(</\2>)#s', '$1' . esc_html( $valor ) . '$3', $content, 1 );
	}
endif;
add_filter( 'render_block_core/heading', 'smn_colophon_por_pagina', 10, 2 );
add_filter( 'render_block_core/paragraph', 'smn_colophon_por_pagina', 10, 2 );
