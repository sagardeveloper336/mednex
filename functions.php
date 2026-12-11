<?php
/**
 * mednex functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package mednex
 */

if ( ! defined( 'MEDNEX_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'MEDNEX_VERSION', '1.0.0' );
}

// Enable the PT Theme Core plugin's Template Builder (header/footer/titlebar CPT).
if ( ! defined( 'PT_ADDON_ENABLE_HEADER_FOOTER' ) ) {
	define( 'PT_ADDON_ENABLE_HEADER_FOOTER', 'yes' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function mednex_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on mednex, use a find and replace
		* to change 'mednex' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'mednex', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'mednex' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'mednex_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	// Responsive embeds and wide/full-width block alignments.
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	// Default block styles, so core blocks follow the theme typography.
	add_theme_support( 'wp-block-styles' );

	// Editor styles that match the front-end text styling.
	add_editor_style( 'css/editor.css' );
}
add_action( 'after_setup_theme', 'mednex_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function mednex_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'mednex_content_width', 640 );
}
add_action( 'after_setup_theme', 'mednex_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function mednex_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'mednex' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'mednex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	// Widget areas for PT Theme Core custom post types (Portfolio, Service, Team Member).
	register_sidebar(
		array(
			'name'          => esc_html__( 'Portfolio Sidebar', 'mednex' ),
			'id'            => 'mednex-portfolio-sidebar',
			'description'   => esc_html__( 'Add widgets here to appear on Portfolio archive and single pages.', 'mednex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Service Sidebar', 'mednex' ),
			'id'            => 'mednex-service-sidebar',
			'description'   => esc_html__( 'Add widgets here to appear on Service archive and single pages.', 'mednex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Team Member Sidebar', 'mednex' ),
			'id'            => 'mednex-team-sidebar',
			'description'   => esc_html__( 'Add widgets here to appear on Team Member archive and single pages.', 'mednex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Team Group Sidebar', 'mednex' ),
			'id'            => 'pt-sidebar-team-group',
			'description'   => esc_html__( 'Add widgets here to appear on the Team Group taxonomy archive.', 'mednex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Blog Sidebar', 'mednex' ),
			'id'            => 'pt-sidebar-post',
			'description'   => esc_html__( 'Add widgets here to appear on the blog listing and single posts.', 'mednex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Page Sidebar', 'mednex' ),
			'id'            => 'pt-sidebar-page',
			'description'   => esc_html__( 'Add widgets here to appear on pages using the default page template.', 'mednex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Search Results Sidebar', 'mednex' ),
			'id'            => 'pt-sidebar-search',
			'description'   => esc_html__( 'Add widgets here to appear on search results pages.', 'mednex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'mednex_widgets_init' );

/**
 * Fill the blog sidebars with the default widgets (Search, Recent Posts,
 * Recent Comments) once, on a fresh install.
 *
 * A new install has no widgets, so the theme's right column would stay
 * hidden. This keeps the design preview's layout visible right after the
 * theme is activated. It runs only when the sidebars are empty, and only
 * once: the option is set after the widgets are added. Any widget the user
 * removes later stays removed.
 *
 * @return void
 */
function mednex_maybe_add_default_widgets() {
	if ( wp_installing() || get_option( 'mednex_default_widgets_added' ) ) {
		return;
	}

	$sidebars = wp_get_sidebars_widgets();

	if ( ! is_array( $sidebars ) ) {
		return;
	}

	// Never touch a site that already has widgets in the theme sidebars.
	foreach ( array( 'sidebar-1', 'pt-sidebar-post', 'pt-sidebar-search' ) as $mednex_sidebar_id ) {
		if ( ! empty( $sidebars[ $mednex_sidebar_id ] ) ) {
			update_option( 'mednex_default_widgets_added', 1 );

			return;
		}
	}

	$mednex_widgets = array(
		'search'          => array(
			'title' => __( 'Search', 'mednex' ),
		),
		'recent-posts'    => array(
			'title'     => __( 'Recent Posts', 'mednex' ),
			'number'    => 5,
			'show_date' => false,
		),
		'recent-comments' => array(
			'title'  => __( 'Recent Comments', 'mednex' ),
			'number' => 5,
		),
	);

	$mednex_widget_ids = array();

	foreach ( $mednex_widgets as $mednex_widget => $mednex_instance ) {
		$mednex_option = get_option( 'widget_' . $mednex_widget );

		if ( ! is_array( $mednex_option ) ) {
			$mednex_option = array();
		}

		$mednex_option['_multiwidget'] = 1;

		$mednex_number = 1;

		foreach ( array_keys( $mednex_option ) as $mednex_key ) {
			if ( is_numeric( $mednex_key ) && (int) $mednex_key >= $mednex_number ) {
				$mednex_number = (int) $mednex_key + 1;
			}
		}

		$mednex_option[ $mednex_number ] = $mednex_instance;

		update_option( 'widget_' . $mednex_widget, $mednex_option );

		$mednex_widget_ids[] = $mednex_widget . '-' . $mednex_number;
	}

	foreach ( array( 'sidebar-1', 'pt-sidebar-post', 'pt-sidebar-search' ) as $mednex_sidebar_id ) {
		$sidebars[ $mednex_sidebar_id ] = $mednex_widget_ids;
	}

	wp_set_sidebars_widgets( $sidebars );

	update_option( 'mednex_default_widgets_added', 1 );
}
add_action( 'init', 'mednex_maybe_add_default_widgets' );

/**
 * Whether the current request is Elementor's editor canvas or its "Preview
 * Changes" iframe. Both render the theme's header/footer inside an iframe
 * where Elementor manages its own scroll/drag-and-drop measurements, so
 * Lenis smooth scrolling is skipped entirely in either mode.
 */
function mednex_is_elementor_edit_preview() {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}

	$mednex_elementor = \Elementor\Plugin::$instance;

	return ( isset( $mednex_elementor->editor ) && $mednex_elementor->editor->is_edit_mode() )
		|| ( isset( $mednex_elementor->preview ) && $mednex_elementor->preview->is_preview_mode() );
}

/**
 * Enqueue scripts and styles.
 */
function mednex_scripts() {
	wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/library/bootstrap/css/bootstrap.min.css', array(), '5.3.3' );
	wp_enqueue_script( 'bootstrap', get_template_directory_uri() . '/library/bootstrap/js/bootstrap.bundle.min.js', array(), '5.3.3', true );

	wp_enqueue_style( 'pt-base-icon', get_template_directory_uri() . '/library/pt-base-icon/css/pt-base-icon.css' );

	// Google Fonts. Loaded with wp_enqueue_style() in one request, with only the
	// weights the theme uses: the @import rule must not be used for fonts
	// (Envato requirement) because it blocks parallel downloads.
	wp_enqueue_style(
		'mednex-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Saira+Condensed:wght@500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'mednex-style', get_stylesheet_uri(), array( 'bootstrap', 'mednex-fonts' ), MEDNEX_VERSION );
	wp_style_add_data( 'mednex-style', 'rtl', 'replace' );

	// The theme's default look (typography, header, footer, buttons, and
	// default Elementor widget styling) lives in css/core.css. Enqueue it
	// site-wide here rather than relying on Elementor's frontend hooks,
	// which only fire on pages actually built with Elementor.
	wp_enqueue_style( 'mednex-core', get_template_directory_uri() . '/css/core.css', array( 'mednex-style' ), MEDNEX_VERSION );

	wp_enqueue_script( 'mednex-navigation', get_template_directory_uri() . '/js/navigation.js', array(), MEDNEX_VERSION, true );
	wp_enqueue_script( 'mednex-sticky-header', get_template_directory_uri() . '/js/sticky-header.js', array(), MEDNEX_VERSION, true );

	// Lenis smooth scrolling (MIT licensed — https://github.com/darkroomengineering/lenis).
	// Runs directly on the native document scroll, so no wrapper markup is
	// needed in header.php/footer.php. Skipped in the Elementor editor/preview
	// iframe; see mednex_is_elementor_edit_preview().
	if ( ! mednex_is_elementor_edit_preview() ) {
		wp_enqueue_script( 'lenis', get_template_directory_uri() . '/js/lenis.min.js', array(), '1.1.18', true );
		wp_enqueue_script( 'mednex-smooth-scroll', get_template_directory_uri() . '/js/smooth-scroll.js', array( 'lenis' ), MEDNEX_VERSION, true );
	}

	if ( is_singular( 'pt-team-member' ) ) {
		wp_enqueue_style( 'mednex-team-single', get_template_directory_uri() . '/css/team/team-single.css', array( 'mednex-core' ), MEDNEX_VERSION );
	} elseif ( is_post_type_archive( 'pt-team-member' ) ) {
		wp_enqueue_style( 'mednex-team-archive', get_template_directory_uri() . '/css/team/team-archive.css', array( 'mednex-core' ), MEDNEX_VERSION );
	}

	if ( is_singular( 'pt-portfolio' ) ) {
		wp_enqueue_style( 'mednex-portfolio-single', get_template_directory_uri() . '/css/portfolio/portfolio-single.css', array( 'mednex-core' ), MEDNEX_VERSION );
	} elseif ( is_post_type_archive( 'pt-portfolio' ) ) {
		wp_enqueue_style( 'mednex-portfolio-archive', get_template_directory_uri() . '/css/portfolio/portfolio-archive.css', array( 'mednex-core' ), MEDNEX_VERSION );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'mednex_scripts' );

/**
 * Register required/recommended plugins (Elementor, PT Theme Core) via TGMPA.
 */
require get_template_directory() . '/inc/required-plugins.php';

/**
 * Connect the Mednex Theme Setup Wizard plugin (if active) to this theme.
 */
require get_template_directory() . '/inc/theme-setup-wizard.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

require get_template_directory() . '/inc/callbacks.php';

/**
 * Custom meta fields for theme CPTs (e.g. the Service "Icon Library" field).
 */
require get_template_directory() . '/inc/meta-fields.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Mednex Elementor widgets addon.
 */
require get_template_directory() . '/inc/elementor/class-elementor-loader.php';
require get_template_directory() . '/inc/elementor-core.php';

/**
 * PT Theme Core's own login-page styling (pt_addons_login_page_css()) is
 * keyed off the active theme's Author header, which now correctly reads
 * "Prath Infotech" for mednex. That would make it fire alongside this theme's
 * own mednex_login_page_styles() (inc/customizer.php), producing two competing
 * <style> blocks on wp-login.php from two different option sources. This
 * theme's own login options panel is the intended one for mednex, so remove
 * the plugin's generic version here.
 */
if ( ! function_exists( 'mednex_disable_pt_addons_login_styles' ) ) {
	function mednex_disable_pt_addons_login_styles() {
		remove_action( 'login_footer', 'pt_addons_login_page_css' );
	}
}
add_action( 'login_footer', 'mednex_disable_pt_addons_login_styles', 5 );

