<?php

// Agrega un filtro para el bloque de consulta de WordPress
// que muestra los posts relacionados en la página de un post y los filtra por categorías
add_filter('render_block_data', function ($parsed_block) {
    if (
        is_single() &&
        isset($parsed_block['blockName']) &&
        $parsed_block['blockName'] === 'core/query' &&
        isset($parsed_block['attrs']['className']) &&
        strpos($parsed_block['attrs']['className'], 'is-style-is-related-posts') !== false
    ) {
        $category_ids = wp_get_post_categories(get_the_ID());

        if (!empty($category_ids)) {
            $parsed_block['attrs']['query']['categoryIds'] = $category_ids;
            $parsed_block['attrs']['query']['exclude'] = [get_the_ID()];
            $parsed_block['attrs']['query']['sticky'] = '';
            $parsed_block['attrs']['query']['perPage'] = 6;
        }
    }

    return $parsed_block;
});
/**
 * Procesa los shortcodes del bloque Shortcode también en plantillas y template parts.
 * WordPress solo los ejecuta en el contenido de entradas (the_content); el footer usa el de Contact Form 7.
 */
if ( ! function_exists( 'smn_render_shortcode_block' ) ) :
	function smn_render_shortcode_block( $block_content ) {
		// wpautop deja párrafos vacíos alrededor del shortcode: se quitan para no sumar huecos al layout.
		return preg_replace( '#<p>\s*</p>#', '', do_shortcode( shortcode_unautop( $block_content ) ) );
	}
endif;
add_filter( 'render_block_core/shortcode', 'smn_render_shortcode_block' );

/**
 * Resaltado en los títulos que vienen de ACF por block bindings.
 * En el campo hero_title, el texto entre *asteriscos* se pinta en Primary/30 (como la parte geográfica en Figma).
 * ACF entrega el valor ya escapado, así que el marcado se añade después y solo con <mark>.
 */
if ( ! function_exists( 'smn_acf_binding_resaltado' ) ) :
	function smn_acf_binding_resaltado( $value, $source_attrs ) {
		if ( ! is_string( $value ) || empty( $source_attrs['key'] ) || 'hero_title' !== $source_attrs['key'] ) {
			return $value;
		}
		return preg_replace( '/\*([^*]+)\*/u', '<mark class="prz-resaltado">$1</mark>', $value );
	}
endif;
add_filter( 'acf/blocks/binding_value', 'smn_acf_binding_resaltado', 10, 2 );

/**
 * Bucle «Otros proyectos» de la ficha: excluye el proyecto actual.
 * Se activa con la clave propia "przExcluirActual" en el atributo query del bloque Consulta.
 */
if ( ! function_exists( 'smn_excluir_proyecto_actual' ) ) :
	function smn_excluir_proyecto_actual( $query, $block ) {
		if ( ! empty( $block->context['query']['przExcluirActual'] ) && is_singular() ) {
			$query['post__not_in'] = array_merge( isset( $query['post__not_in'] ) ? (array) $query['post__not_in'] : array(), array( get_queried_object_id() ) );
		}
		return $query;
	}
endif;
add_filter( 'query_loop_block_query_vars', 'smn_excluir_proyecto_actual', 10, 2 );

/**
 * Si hero_title está vacío, el H1 enlazado muestra el título de la entrada.
 */
if ( ! function_exists( 'smn_hero_title_por_defecto' ) ) :
	function smn_hero_title_por_defecto( $value, $source_attrs, $block_instance ) {
		if ( ( '' === $value || null === $value ) && isset( $source_attrs['key'] ) && 'hero_title' === $source_attrs['key'] ) {
			$post_id = isset( $block_instance->context['postId'] ) ? (int) $block_instance->context['postId'] : get_the_ID();
			return esc_html( get_the_title( $post_id ) );
		}
		return $value;
	}
endif;
add_filter( 'acf/blocks/binding_value', 'smn_hero_title_por_defecto', 5, 3 );

/**
 * WooCommerce · texto de disponibilidad de Figma (14b · Producto): «En stock · envío en 24/48 h».
 */
if ( ! function_exists( 'smn_wc_texto_stock' ) ) :
	function smn_wc_texto_stock( $text, $product ) {
		if ( $product instanceof WC_Product && $product->is_in_stock() && ! $product->is_on_backorder() ) {
			return __( 'En stock · envío en 24/48 h', 'prz-electrics' );
		}
		return $text;
	}
endif;
add_filter( 'woocommerce_get_availability_text', 'smn_wc_texto_stock', 10, 2 );

/**
 * WooCommerce · el título de la pestaña Descripción lo pone el propio contenido del producto.
 */
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
add_filter( 'woocommerce_product_additional_information_heading', '__return_empty_string' );


/**
 * Plantillas de jerarquía del CPT Proyectos y de WooCommerce como plantillas
 * estándar (no «personalizadas»), para que no aparezcan en el selector de
 * plantilla de páginas y entradas. Solo «No hero» y «No hero · solo pie»
 * (theme.json → customTemplates) son seleccionables.
 */
function smn_plantillas_jerarquia( $types ) {
	$plantillas = array(
		'single-proyecto'        => array( 'Proyecto individual', 'Muestra un proyecto.' ),
		'archive-proyecto'       => array( 'Archivo de proyectos', 'Muestra el listado de proyectos.' ),
		'taxonomy-tipo-proyecto' => array( 'Tipo de proyecto', 'Muestra los proyectos de un tipo.' ),
		'single-product'         => array( 'Producto individual', 'Muestra un producto de la tienda.' ),
		'archive-product'        => array( 'Tienda', 'Muestra el catálogo de productos.' ),
		'taxonomy-product_cat'   => array( 'Categoría de producto', 'Muestra los productos de una categoría.' ),
		'product-search-results' => array( 'Resultados de búsqueda de productos', 'Muestra los productos que coinciden con la búsqueda.' ),
	);
	foreach ( $plantillas as $slug => $datos ) {
		if ( ! isset( $types[ $slug ] ) ) {
			$types[ $slug ] = array(
				'title'       => $datos[0],
				'description' => $datos[1],
			);
		}
	}
	return $types;
}
add_filter( 'default_template_types', 'smn_plantillas_jerarquia' );


/**
 * Show the banner when a html element with class 'cmplz-show-banner' is clicked
 */
function cmplz_show_banner_on_click() {
	?>
	<style>
		.cmplz-show-banner {
			cursor: pointer;
		}
	</style>
	<script>
		function addEvent(event, selector, callback, context) {
			document.addEventListener(event, e => {
				if (e.target.closest(selector)) {
					callback(e);
				}
			});
		}
		addEvent('click', '.cmplz-show-banner', function (e) {
			e.preventDefault();
			document.querySelectorAll('.cmplz-manage-consent').forEach(obj => {
				obj.click();
			});
		});
	</script>
	<?php
}
add_action( 'wp_footer', 'cmplz_show_banner_on_click' );

add_filter( 'render_block_core/post-excerpt', function( $block_content, $block ) {
    // 1. Comprobar si el bloque tiene la clase 'extracto-puro'
    $classes = $block['attrs']['className'] ?? '';
    
    if ( strpos( $classes, 'extracto-puro' ) !== false ) {
        // 2. Comprobar si la entrada NO tiene un extracto manual definido
        $post_id = $block['context']['postId'] ?? get_the_ID();
        
        if ( ! has_excerpt( $post_id ) ) {
            // Devolver vacío para que no se renderice el bloque
            return '';
        }
    }

    return $block_content;
}, 10, 2 );
