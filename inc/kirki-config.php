<?php
/**
 * Kirki Customizer configuration.
 *
 * Loaded only when the Kirki class is available (see pt_configure_customizer()
 * in inc/customizer.php). Sections and fields themselves live in
 * inc/customizer-options.php so new options can be added there without
 * touching this file.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

Kirki::add_config(
	'mednex_theme_options',
	array(
		'capability'  => 'edit_theme_options',
		'option_type' => 'theme_mod',
	)
);

Kirki::add_panel(
	'mednex_theme_options_panel',
	array(
		'priority'    => 10,
		'title'       => esc_html__( 'Theme Options', 'mednex' ),
		'description' => esc_html__( 'Mednex theme options.', 'mednex' ),
	)
);

// Customizer sections/fields array.
if ( file_exists( get_template_directory() . '/inc/customizer-options.php' ) ) {
	include get_template_directory() . '/inc/customizer-options.php';
}

// Register every section and its fields.
if ( ! empty( $mednex_kirki_options ) ) {
	foreach ( $mednex_kirki_options as $section_id => $data ) {
		if ( ! empty( $data['section_settings'] ) ) {
			Kirki::add_section( $section_id, $data['section_settings'] );
		}

		if ( ! empty( $data['section_fields'] ) ) {
			foreach ( $data['section_fields'] as $field ) {
				$field['section'] = $section_id;
				Kirki::add_field( 'mednex_theme_options', $field );
			}
		}
	}
}

/**
 * Tell Kirki which logo/description to show for this theme's config.
 *
 * @param array $config Existing Kirki config args.
 * @return array
 */
if ( ! function_exists( 'mednex_kirki_config_demo' ) ) {
	function mednex_kirki_config_demo( $config ) {
		$custom_logo_id = get_theme_mod( 'custom_logo' );
		$logo_img       = $custom_logo_id
			? wp_get_attachment_image_url( $custom_logo_id, 'full' )
			: get_template_directory_uri() . '/screenshot.png';

		return wp_parse_args(
			array(
				'logo_image'  => esc_url( $logo_img ),
				'description' => esc_html__( 'By Mednex Theme.', 'mednex' ),
			),
			$config
		);
	}
}
add_filter( 'kirki_config', 'mednex_kirki_config_demo' );
