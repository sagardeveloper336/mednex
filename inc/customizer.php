<?php
/**
 * mednex Theme Customizer
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function mednex_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'mednex_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'mednex_customize_partial_blogdescription',
			)
		);
	}
}
add_action( 'customize_register', 'mednex_customize_register' );

/**
 * Add controls to enable/disable the PT Theme Core custom post types
 * (Portfolio, Service, Team Member) from the Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function mednex_pt_cpt_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'mednex_pt_post_types',
		array(
			'title'       => esc_html__( 'Post Types (Portfolio, Service, Team)', 'mednex' ),
			'description' => esc_html__( 'Enable or disable the custom post types added by PT Theme Core. After changing these, go to Settings > Permalinks and click Save to refresh the URLs.', 'mednex' ),
			'priority'    => 200,
		)
	);

	$mednex_pt_cpt_toggles = array(
		'cpt-portfolio-disable' => esc_html__( 'Disable Portfolio', 'mednex' ),
		'cpt-service-disable'   => esc_html__( 'Disable Service', 'mednex' ),
		'cpt-team-disable'      => esc_html__( 'Disable Team Member', 'mednex' ),
	);

	foreach ( $mednex_pt_cpt_toggles as $mednex_pt_cpt_key => $mednex_pt_cpt_label ) {
		$wp_customize->add_setting(
			$mednex_pt_cpt_key,
			array(
				'type'              => 'theme_mod',
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$mednex_pt_cpt_key,
			array(
				'type'    => 'checkbox',
				'section' => 'mednex_pt_post_types',
				'label'   => $mednex_pt_cpt_label,
			)
		);
	}
}
add_action( 'customize_register', 'mednex_pt_cpt_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function mednex_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function mednex_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function mednex_customize_preview_js() {
	wp_enqueue_script( 'mednex-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), MEDNEX_VERSION, true );
}
add_action( 'customize_preview_init', 'mednex_customize_preview_js' );

/**
 * Load the Kirki library bundled inside the PT Theme Core plugin.
 *
 * The plugin ships a full copy of Kirki at kirki/kirki.php but never
 * requires it itself (it only ever deactivates a separately-installed Kirki
 * plugin to avoid conflicts). Without this, class_exists('Kirki') is always
 * false and the Theme Options panel below never registers.
 */
if ( ! function_exists( 'mednex_load_bundled_kirki' ) ) {
	function mednex_load_bundled_kirki() {
		if ( class_exists( 'Kirki' ) ) {
			return;
		}

		$kirki_bootstrap = WP_PLUGIN_DIR . '/pt-theme-core/kirki/kirki.php';

		if ( file_exists( $kirki_bootstrap ) ) {
			require_once $kirki_bootstrap;
		}
	}
}
mednex_load_bundled_kirki();

/**
 * Register the Kirki-powered Theme Options panel.
 *
 * Kirki itself ships with the PT Theme Core plugin, not this theme, so the
 * config only loads when that plugin (or any other Kirki source) is active.
 */
if ( ! function_exists( 'pt_configure_customizer' ) ) {
	function pt_configure_customizer() {
		if ( class_exists( 'Kirki' ) ) {
			include get_template_directory() . '/inc/kirki-config.php';
		}
	}
}
add_action( 'init', 'pt_configure_customizer', 99 );

/**
 * Keep --mednex-color-dark-rgb in sync with the Dark Color theme option.
 *
 * css/core.css and the Services/Team/Blog widget CSS use
 * rgba(var(--mednex-color-dark-rgb), ALPHA) for shadows and borders, but Kirki's
 * color field can only write the solid --mednex-color-dark hex. Without this,
 * changing Dark Color would leave those shadows/borders on the old color.
 */
if ( ! function_exists( 'mednex_sync_dark_color_rgb' ) ) {
	function mednex_sync_dark_color_rgb() {
		$hex = get_theme_mod( 'mednex_color_dark', '#09243c' );
		$rgb = sscanf( (string) $hex, '#%02x%02x%02x' );

		if ( ! is_array( $rgb ) || 3 !== count( $rgb ) || in_array( null, $rgb, true ) ) {
			return;
		}

		$css = sprintf( ':root{--mednex-color-dark-rgb: %d, %d, %d;}', $rgb[0], $rgb[1], $rgb[2] );

		// Dynamic styling must be attached to a stylesheet, not printed in a
		// <style> tag (Envato requirement). core.css defines the variable.
		if ( wp_style_is( 'mednex-core', 'enqueued' ) ) {
			wp_add_inline_style( 'mednex-core', $css );
		}
	}
}
add_action( 'wp_head', 'mednex_sync_dark_color_rgb', 20 );

/**
 * Style wp-login.php from the Login Page theme options.
 *
 * The PT Theme Core plugin ships its own login page styling
 * (pt_addons_login_page_css()), but it only runs for themes whose Author
 * header is "Prath Infotech" - mednex's is "Underscores.me", so that code
 * never fires here. This is a small, independent replacement.
 */
	if ( ! function_exists( 'mednex_login_page_styles' ) ) {
	function mednex_login_page_styles() {
		$logo     = get_theme_mod( 'mednex_login_logo', '' );
		$bg_color = get_theme_mod( 'mednex_login_bg_color', '#f1f5f9' );
		$bg_image = get_theme_mod( 'mednex_login_bg_image', '' );

		if ( empty( $logo ) ) {
			$custom_logo_id = get_theme_mod( 'custom_logo' );
			$logo           = $custom_logo_id ? wp_get_attachment_image_url( $custom_logo_id, 'full' ) : '';
		}

		// Static layout rules live in css/login.css; only the option values are
		// added here with wp_add_inline_style() (Envato requirement).
		wp_enqueue_style( 'mednex-login', get_template_directory_uri() . '/css/login.css', array(), MEDNEX_VERSION );

		$css = 'body.login{background-color:' . esc_html( $bg_color ) . ';';

		if ( $bg_image ) {
			$css .= 'background-image:url(' . esc_url( $bg_image ) . ');background-size:cover;background-position:center;background-repeat:no-repeat;background-attachment:fixed;';
		}

		$css .= '}';

		if ( $logo ) {
			$css .= 'body.login #login h1 a{background-image:url(' . esc_url( $logo ) . ');}';
		}

		wp_add_inline_style( 'mednex-login', $css );
	}
}
add_action( 'login_enqueue_scripts', 'mednex_login_page_styles' );

if ( ! function_exists( 'mednex_login_logo_url' ) ) {
	function mednex_login_logo_url() {
		return home_url( '/' );
	}
}
add_filter( 'login_headerurl', 'mednex_login_logo_url' );

if ( ! function_exists( 'mednex_login_logo_title' ) ) {
	function mednex_login_logo_title() {
		return get_bloginfo( 'name' );
	}
}
add_filter( 'login_headertext', 'mednex_login_logo_title' );
