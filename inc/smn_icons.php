<?php
/**
 * prz-electrics icon collection
 *
 * @package smn
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action('init', 'smn_icons_register');

function smn_icons_register(): void
{
	$theme_name = wp_get_theme()->get( 'Name' );

	wp_register_icon_collection('prz-electrics', [
		'label'       => $theme_name,
		/* translators: %s: Theme name. */
		'description' => sprintf( __( 'Iconos para %s.', 'prz-electrics' ), $theme_name ),
	]);

	$files = glob( get_template_directory() . '/assets/icons/*.svg' ) ?: [];

	foreach ( $files as $file ) {
		$name = basename( $file, '.svg' );

		wp_register_icon( 'prz-electrics/' . $name, [
			'label'     => ucfirst( str_replace( [ '-', '_' ], ' ', $name ) ),
			'file_path' => $file,
		] );
	}

}