<?php
/**
 * Bootstraps the Mednex Elementor widget addon.
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads Mednex's custom Elementor widgets, guards against Elementor being
 * inactive, registers the shared widget category, and enqueues the
 * shared (core) frontend assets.
 */
final class Mednex_Elementor_Loader {

	/**
	 * Minimum Elementor version this addon supports.
	 *
	 * @var string
	 */
	const MINIMUM_ELEMENTOR_VERSION = '3.0.0';

	/**
	 * Singleton instance.
	 *
	 * @var Mednex_Elementor_Loader|null
	 */
	private static $instance = null;

	/**
	 * Get (or create) the singleton instance.
	 *
	 * @return Mednex_Elementor_Loader
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor. Kept private, use instance().
	 */
	private function __construct() {
		add_action( 'after_setup_theme', array( $this, 'init' ) );
	}

	/**
	 * Verify Elementor is active (and new enough) before wiring up anything.
	 */
	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_missing_elementor' ) );
			return;
		}

		if ( defined( 'ELEMENTOR_VERSION' ) && version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_minimum_elementor_version' ) );
			return;
		}

		require_once get_template_directory() . '/inc/elementor/helpers.php';
		require_once get_template_directory() . '/inc/elementor/header-footer-misuse-notice.php';

		add_action( 'elementor/elements/categories_registered', array( $this, 'register_categories' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/frontend/before_enqueue_scripts', array( $this, 'enqueue_core_assets' ) );
		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'enqueue_core_assets' ) );
	}

	/**
	 * Register the shared "Mednex Elements" widget categories and pin both
	 * tabs to the top of the panel.
	 *
	 * Elements_Manager::add_category() always appends to the end of the
	 * list (its own source notes this is "not using add_category because
	 * it doesn't allow 3rd party to inject a category on top of the
	 * others") so getting our tabs first requires reordering the manager's
	 * private $categories array directly via reflection.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function register_categories( $elements_manager ) {
		$ours = array(
			'mednex-elements'               => array(
				'title' => esc_html__( 'Mednex Special Elements', 'mednex' ),
				'icon'  => 'eicon-font',
			),
			'mednex-header-footer-elements' => array(
				'title' => esc_html__( 'Mednex Header/Footer', 'mednex' ),
				'icon'  => 'eicon-header',
			),
		);

		try {
			$property = new \ReflectionProperty( $elements_manager, 'categories' );
			$property->setAccessible( true );

			$existing = (array) $property->getValue( $elements_manager );

			$property->setValue( $elements_manager, $ours + $existing );
		} catch ( \ReflectionException $e ) {
			// Elementor changed/removed the private $categories property this
			// relies on. Fall back to the public API so the categories still
			// register (just appended at the end) instead of fataling.
			foreach ( $ours as $slug => $args ) {
				$elements_manager->add_category( $slug, $args );
			}
		}
	}

	/**
	 * Load the widget registry and register each widget with Elementor.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		require_once get_template_directory() . '/inc/elementor/widget-loader.php';
		mednex_register_elementor_widgets( $widgets_manager );

		require_once get_template_directory() . '/inc/elementor/header-footer-widget-loader.php';
		mednex_register_elementor_header_footer_widgets( $widgets_manager );
	}

	/**
	 * Enqueue assets shared by every Mednex Elementor widget: the Swiper
	 * library and the single global script that initializes all Swiper
	 * instances from data attributes.
	 *
	 * The shared core stylesheet (css/core.css) is the theme's site-wide
	 * default stylesheet, so it's enqueued unconditionally in mednex_scripts()
	 * (functions.php) instead of here — this hook only fires on pages
	 * Elementor actually renders, which would miss plain WordPress pages.
	 *
	 * Per-widget/per-style stylesheets are declared via each widget's
	 * get_style_depends() so Elementor only loads them on pages/instances
	 * where that widget is actually used.
	 */
	public function enqueue_core_assets() {
		$version = wp_get_theme()->get( 'Version' );

		// The Elementor editor's outer admin screen (the panel, not the
		// iframed preview) never gets css/core.css — that's enqueued only
		// on 'wp_enqueue_scripts' (functions.php), which doesn't fire there.
		// Loading the *whole* core.css there was tried and reverted: its
		// bare-tag selectors (button, input, h1-h6, a, ...) clobbered
		// Elementor's own panel/property styling. Load only the one rule
		// the panel actually needs (the custom widget icon) instead.
		wp_enqueue_style( 'mednex-elementor-panel-icon', get_template_directory_uri() . '/css/main.css', array(), $version );

		wp_register_style(
			'swiper',
			get_template_directory_uri() . '/library/swiper/swiper-bundle.min.css',
			array(),
			'11.0.0'
		);

		wp_register_script(
			'swiper',
			get_template_directory_uri() . '/library/swiper/swiper-bundle.min.js',
			array(),
			'11.0.0',
			true
		);

		wp_register_script(
			'theia-sticky-sidebar',
			get_template_directory_uri() . '/library/theia-sticky-sidebar/theia-sticky-sidebar.min.js',
			array( 'jquery' ),
			'1.7.0',
			true
		);

		// 'elementor-frontend' is only registered inside the Elementor
		// preview iframe (elementor/frontend/before_enqueue_scripts) and on
		// the live frontend. The outer editor admin screen also fires
		// elementor/editor/before_enqueue_scripts but never registers it,
		// so depending on it unconditionally triggers a "dependency not
		// registered" notice there. core.js only *optionally* uses
		// window.elementorFrontend at runtime, so the dependency is just
		// for load ordering when it's actually available.
		$core_deps = array( 'swiper', 'theia-sticky-sidebar' );
		if ( wp_script_is( 'elementor-frontend', 'registered' ) ) {
			$core_deps[] = 'elementor-frontend';
		}

		wp_register_script(
			'mednex-core',
			get_template_directory_uri() . '/js/core.js',
			$core_deps,
			$version,
			true
		);

		wp_enqueue_script( 'mednex-core' );
	}

	/**
	 * Admin notice shown when Elementor is not installed/active.
	 */
	public function admin_notice_missing_elementor() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		$message = sprintf(
			/* translators: 1: Theme name, 2: Elementor. */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated for its custom widgets to be available.', 'mednex' ),
			'<strong>' . esc_html( wp_get_theme()->get( 'Name' ) ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'mednex' ) . '</strong>'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
	}

	/**
	 * Admin notice shown when the active Elementor version is too old.
	 */
	public function admin_notice_minimum_elementor_version() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		$message = sprintf(
			/* translators: 1: Theme name, 2: Elementor, 3: Required Elementor version. */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'mednex' ),
			'<strong>' . esc_html( wp_get_theme()->get( 'Name' ) ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'mednex' ) . '</strong>',
			esc_html( self::MINIMUM_ELEMENTOR_VERSION )
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
	}
}

Mednex_Elementor_Loader::instance();
