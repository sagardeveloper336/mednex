<?php
/**
 * Register the theme's required/recommended plugins via TGMPA.
 *
 * The theme is non-functional without both: Elementor provides every custom
 * widget in inc/elementor/, and PT Theme Core provides the Portfolio/Service/
 * Team Member post types, the Kirki-powered Theme Options panel, and the
 * header/footer template builder.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

if ( file_exists( get_template_directory() . '/inc/tgmpa/class-tgm-plugin-activation.php' ) ) {
	require_once get_template_directory() . '/inc/tgmpa/class-tgm-plugin-activation.php';
}

if ( class_exists( 'TGM_Plugin_Activation' ) ) {

	/**
	 * TGM_Plugin_Activation::init() skips `do_action( 'tgmpa_register' )`
	 * entirely whenever DOING_AJAX is set, unless this filter says
	 * otherwise - see TGM_Plugin_Activation::init(). That leaves
	 * `$plugins` empty for the whole request. The Mednex Theme Setup
	 * Wizard drives its entire Plugins step through admin-ajax.php (see
	 * the wizard plugin's PluginsAjax::handle()), so without this filter
	 * every install/activate check made from that step silently sees no
	 * registered plugins and reports "nothing to do" even when plugins
	 * still need installing or activating.
	 */
	add_filter( 'tgmpa_load', '__return_true' );
}

if ( ! function_exists( 'mednex_register_required_plugins' ) && class_exists( 'TGM_Plugin_Activation' ) ) {

	/**
	 * Register the plugins for TGMPA to handle.
	 */
	function mednex_register_required_plugins() {

		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$plugins = array();

		/*
		 * Once the wizard plugin is active, stop registering it with TGMPA:
		 * the wizard's own Plugins step lists every TGMPA-registered plugin
		 * (see PluginInstaller::get_plugins() in the wizard plugin), and it
		 * would otherwise list itself as a plugin still needing action.
		 */
		if ( ! is_plugin_active( 'mednex-theme-setup-wizard/mednex-theme-setup-wizard.php' ) ) {
			$plugins[] = array(
				'name'     => 'Mednex Theme Setup Wizard',
				'slug'     => 'mednex-theme-setup-wizard',
				'source'   => get_template_directory() . '/inc/tgmpa/plugins/mednex-theme-setup-wizard.zip',
				'version'  => '1.0',
				'required' => true,
			);
		}

		$plugins = array_merge(
			$plugins,
			array(
				array(
					'name'     => 'Elementor Page Builder',
					'slug'     => 'elementor',
					'required' => true,
				),
				array(
					'name'     => 'PT Theme Core',
					'slug'     => 'pt-theme-core',
					'source'   => get_template_directory() . '/inc/tgmpa/plugins/pt-theme-core.zip',
					'version'  => '1.0',
					'required' => true,
				),
				array(
					'name'     => 'Breadcrumb NavXT',
					'slug'     => 'breadcrumb-navxt',
					'required' => false,
				),
				array(
					'name'     => 'MailChimp for WordPress',
					'slug'     => 'mailchimp-for-wp',
					'required' => false,
				),
				array(
					'name'     => 'Contact Form 7',
					'slug'     => 'contact-form-7',
					'required' => false,
				),

				array(
					'name'     => 'Smart Slider 3',
					'slug'     => 'smart-slider-3',
					'required' => false,
				),
			)
		);

		$config = array(
			'id'           => 'mednex',
			'default_path' => '',
			'menu'         => 'tgmpa-install-plugins',
			'parent_slug'  => 'themes.php',
			'capability'   => 'edit_theme_options',
			'has_notices'  => true,
			'dismissable'  => false,
			// Auto-activate immediately after install/update so neither the
			// plain TGMPA admin notice nor the Theme Setup Wizard's plugin
			// step leave a plugin installed-but-inactive.
			'is_automatic' => true,
			'message'      => '',
			'strings'      => array(
				'notice_can_install_required' => _n_noop(
					/* translators: 1: theme name, 2: plugin name. */
					'%1$s requires the following plugin: %2$s.',
					/* translators: 1: theme name, 2: comma-separated list of plugin names. */
					'%1$s requires the following plugins: %2$s.',
					'mednex'
				),
			),
		);

		tgmpa( $plugins, $config );
	}

	add_action( 'tgmpa_register', 'mednex_register_required_plugins' );
}

if ( class_exists( 'TGM_Plugin_Activation' ) ) {

	/**
	 * Turns TGMPA's plain "Begin installing/activating/updating plugins"
	 * text links into real buttons. Targets the `pt-notice-massage` class
	 * added to TGM_Plugin_Activation::get_admin_notice_class() so this
	 * notice can be designed like the rest of wp-admin instead of a bare
	 * text nag. ('dismiss' is left alone: dismissable is off in our
	 * config above, so that link never renders, and it carries its own
	 * class already when it does.)
	 *
	 * @param array $action_links Rendered action link HTML, keyed by
	 *                            'install', 'update', 'activate', 'dismiss'.
	 * @return array
	 */
	function mednex_style_tgmpa_notice_action_links( $action_links ) {
		foreach ( array( 'install', 'update', 'activate' ) as $key ) {
			if ( empty( $action_links[ $key ] ) ) {
				continue;
			}

			// These links are plain '<a href="...">Text</a>' (no existing
			// class attribute), so it's safe to add one here.
			$action_links[ $key ] = str_replace( '<a href=', '<a class="button button-primary" href=', $action_links[ $key ] );
		}

		return $action_links;
	}
	add_filter( 'tgmpa_notice_action_links', 'mednex_style_tgmpa_notice_action_links' );
}

/**
 * Styles the theme's admin notices (TGMPA plugin notice and the setup wizard
 * notice) as cards. See css/admin-notice.css.
 *
 * CSS must not be printed in a <style> tag (Envato requirement), so it is
 * enqueued only for users who can act on the notices.
 */
function mednex_enqueue_admin_notice_styles() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	wp_enqueue_style( 'mednex-admin-notice', get_template_directory_uri() . '/css/admin-notice.css', array( 'dashicons' ), MEDNEX_VERSION );
}
add_action( 'admin_enqueue_scripts', 'mednex_enqueue_admin_notice_styles' );
