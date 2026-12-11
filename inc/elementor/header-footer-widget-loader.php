<?php
/**
 * Registers every Mednex header/footer Elementor widget — the building
 * blocks used inside "PT Template Builder" header/footer templates
 * (Logo, Navigation, Mobile Menu, Search, Cart Icon, Page Title, Breadcrumb).
 *
 * To add a new widget: drop its class file in inc/elementor/header-footer/,
 * then add one entry below. Nothing else in the addon needs to change.
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the shared stylesheet/script used by every header/footer widget.
 */
function mednex_register_header_footer_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_register_style(
		'mednex-header-footer',
		get_template_directory_uri() . '/css/header-footer/header-footer.css',
		array( 'mednex-core' ),
		$version
	);

	wp_register_style(
		'mednex-header-footer-responsive',
		get_template_directory_uri() . '/css/header-footer/responsive.css',
		array( 'mednex-header-footer' ),
		$version
	);

	wp_register_script(
		'mednex-header-footer',
		get_template_directory_uri() . '/js/header-footer.js',
		array(),
		$version,
		true
	);
}
add_action( 'elementor/frontend/before_enqueue_scripts', 'mednex_register_header_footer_assets' );
add_action( 'elementor/editor/before_enqueue_scripts', 'mednex_register_header_footer_assets' );

/**
 * Require each widget class file and register it with Elementor.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 */
function mednex_register_elementor_header_footer_widgets( $widgets_manager ) {
	$widgets = array(
		'logo'        => array(
			'file'  => 'header-footer/logo-element.php',
			'class' => 'Mednex_Widget_HF_Logo',
		),
		'navigation'  => array(
			'file'  => 'header-footer/navigation-element.php',
			'class' => 'Mednex_Widget_HF_Navigation',
		),
		'mobile-menu' => array(
			'file'  => 'header-footer/mobile-menu-element.php',
			'class' => 'Mednex_Widget_HF_Mobile_Menu',
		),
		'search'      => array(
			'file'  => 'header-footer/search-element.php',
			'class' => 'Mednex_Widget_HF_Search',
		),
		'page-title'  => array(
			'file'  => 'header-footer/page-title-element.php',
			'class' => 'Mednex_Widget_HF_Page_Title',
		),
		'breadcrumb'  => array(
			'file'  => 'header-footer/breadcrumb-element.php',
			'class' => 'Mednex_Widget_HF_Breadcrumb',
		),
	);

	// WooCommerce-only widget — only offered when there's a cart to link to.
	if ( class_exists( 'WooCommerce' ) ) {
		$widgets['cart-icon'] = array(
			'file'  => 'header-footer/cart-icon-element.php',
			'class' => 'Mednex_Widget_HF_Cart_Icon',
		);
	}

	foreach ( $widgets as $widget ) {
		$file = get_template_directory() . '/inc/elementor/' . $widget['file'];

		if ( ! file_exists( $file ) ) {
			continue;
		}

		require_once $file;

		if ( class_exists( $widget['class'] ) ) {
			$widgets_manager->register( new $widget['class']() );
		}
	}
}
