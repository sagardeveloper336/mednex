<?php
/**
 * Register a custom menu page.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'pt_register_customizer_menu_page' ) ) :
	/**
	 * Adds the "Mednex Options" menu page, which redirects into the Customizer.
	 */
	function pt_register_customizer_menu_page() {
		if ( class_exists( 'Kirki' ) && defined( 'PT_ADDON_VERSION' ) ) {
			add_menu_page(
				esc_attr__( 'Mednex Options', 'mednex' ),
				esc_attr__( 'Mednex Options', 'mednex' ),
				'manage_options',
				'mednex-options', // This is a slug, not a URL.
				'pt_mednex_options_redirect_callback',
				'dashicons-arrow-right',
				6
			);
		}
	}
endif;
add_action( 'admin_menu', 'pt_register_customizer_menu_page' );

if ( ! function_exists( 'pt_mednex_options_redirect_callback' ) ) :
	/**
	 * Menu page callback. The real redirect happens in
	 * pt_mednex_options_redirect() on admin_init, since add_menu_page()'s own
	 * callback runs too late to send a redirect header.
	 */
	function pt_mednex_options_redirect_callback() {
		return;
	}
endif;

if ( ! function_exists( 'pt_mednex_options_redirect' ) ) :
	/**
	 * Redirects the "Mednex Options" menu page to the Customizer.
	 */
	function pt_mednex_options_redirect() {
		global $pagenow;

		if ( 'admin.php' === $pagenow && isset( $_GET['page'] ) && 'mednex-options' === $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$referrer       = wp_get_referer();
			$customizer_url = add_query_arg(
				'return',
				rawurlencode( $referrer ),
				admin_url( 'customize.php' )
			);

			wp_safe_redirect( esc_url_raw( $customizer_url ) );
			exit;
		}
	}
endif;
add_action( 'admin_init', 'pt_mednex_options_redirect' );
