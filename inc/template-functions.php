<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function mednex_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present, or
	// sidebar-left/sidebar-right to match the Customizer layout setting.
	if ( mednex_check_sidebar() ) {
		$classes[] = 'sidebar-' . mednex_get_sidebar_layout();
	} else {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'mednex_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function mednex_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'mednex_pingback_header' );

/**
 * The widget area ID that applies to the current request.
 *
 * Portfolio, Service, and Team Member archive/single pages each have their
 * own dedicated sidebar, as do blog posts, pages, search results, and the
 * Team Group taxonomy archive. Anything else falls back to the default
 * "Sidebar" widget area.
 *
 * @return string
 */
function mednex_get_sidebar_id() {
	if ( is_singular( 'pt-portfolio' ) || is_post_type_archive( 'pt-portfolio' ) ) {
		return 'mednex-portfolio-sidebar';
	}

	if ( is_singular( 'pt-service' ) || is_post_type_archive( 'pt-service' ) ) {
		return 'mednex-service-sidebar';
	}

	if ( is_singular( 'pt-team-member' ) || is_post_type_archive( 'pt-team-member' ) ) {
		return 'mednex-team-sidebar';
	}

	if ( is_tax( 'pt-team-group' ) ) {
		return 'pt-sidebar-team-group';
	}

	if ( is_search() ) {
		return 'pt-sidebar-search';
	}

	if ( is_page() ) {
		return 'pt-sidebar-page';
	}

	if ( is_singular( 'post' ) || is_home() || is_archive() ) {
		return 'pt-sidebar-post';
	}

	return 'sidebar-1';
}

/**
 * The sidebar layout ('none', 'left', or 'right') for the current request,
 * as set in Customize > Theme Options > Sidebar Layout. Request types
 * without a dedicated control (pages, search results, etc.) always use
 * 'right', matching the theme's pre-existing default layout.
 *
 * @return string
 */
function mednex_get_sidebar_layout() {
	if ( is_singular( 'pt-portfolio' ) || is_post_type_archive( 'pt-portfolio' ) ) {
		return get_theme_mod( 'mednex_sidebar_layout_portfolio', 'right' );
	}

	if ( is_singular( 'pt-service' ) || is_post_type_archive( 'pt-service' ) ) {
		return get_theme_mod( 'mednex_sidebar_layout_service', 'right' );
	}

	if ( is_singular( 'pt-team-member' ) || is_post_type_archive( 'pt-team-member' ) || is_tax( 'pt-team-group' ) ) {
		return get_theme_mod( 'mednex_sidebar_layout_team', 'right' );
	}

	if ( is_singular( 'post' ) || is_home() ) {
		return get_theme_mod( 'mednex_sidebar_layout_blog', 'right' );
	}

	return 'right';
}

/**
 * Whether the sidebar widget area should be displayed for the current request.
 *
 * Centralized here (rather than checked ad hoc in every template) so header.php,
 * footer.php, and page.php agree on whether to wrap the content column in the
 * two-column grid row. Pages built with Elementor never show the theme sidebar,
 * since Elementor manages the full layout itself; the default sidebar only
 * applies to pages using the theme's own page template. The Customizer's
 * Sidebar Layout setting can also force it off via "No Sidebar".
 *
 * @return bool
 */
function mednex_check_sidebar() {
	if ( is_page() && class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() ) ) {
		return false;
	}

	if ( 'none' === mednex_get_sidebar_layout() ) {
		return false;
	}

	return (bool) is_active_sidebar( mednex_get_sidebar_id() );
}
