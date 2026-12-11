<?php
/**
 * Integration glue between the theme and the Mednex Theme Setup Wizard plugin.
 *
 * The wizard plugin is fully generic and self-contained (it never requires
 * the theme to be present), so everything here is registered through its
 * public `mednex_tsw_*` hooks. It's safe to load unconditionally: if the
 * wizard plugin isn't installed/active, these hooks simply never fire.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

/**
 * Aligns the wizard's admin menu capability with the capability TGMPA is
 * registered with in inc/required-plugins.php ('edit_theme_options'), so
 * both gates are consistent for any site that customizes role capabilities.
 *
 * @param array $config Wizard configuration.
 * @return array
 */
function mednex_tsw_configure( $config ) {
	$config['menu']['capability'] = 'edit_theme_options';
	$config['branding']['logo']   = get_template_directory_uri() . '/images/logo.png';

	return $config;
}
add_filter( 'mednex_tsw_config', 'mednex_tsw_configure' );

/**
 * Flushes rewrite rules once demo content finishes importing and again
 * once the wizard completes, so permalinks for the CPTs PT Theme Core
 * registers (portfolio, service, team member, etc.) resolve immediately
 * instead of requiring a manual visit to Settings > Permalinks.
 */
function mednex_tsw_flush_rewrite_rules() {
	flush_rewrite_rules();
}
add_action( 'mednex_tsw_content_import_finished', 'mednex_tsw_flush_rewrite_rules' );
add_action( 'mednex_tsw_wizard_complete', 'mednex_tsw_flush_rewrite_rules' );

/**
 * Short "activate the Setup Wizard plugin" nudge.
 *
 * The wizard plugin itself can't render a notice about its own inactive
 * state (an inactive plugin runs no code), so this lives in the theme,
 * runs regardless of the plugin's state, and disappears the moment it's
 * active. Deliberately kept separate from inc/required-plugins.php's
 * TGMPA notice, which lists the theme's own required/recommended plugins
 * (Elementor, PT Theme Core, etc.) - the wizard is the onboarding tool
 * that in turn installs those, so it gets its own one-line prompt instead
 * of being buried in that list.
 */

define( 'MEDNEX_SETUP_WIZARD_PLUGIN_BASENAME', 'mednex-theme-setup-wizard/mednex-theme-setup-wizard.php' );
define( 'MEDNEX_SETUP_WIZARD_ACTIVATE_ACTION', 'mednex_activate_setup_wizard' );
define( 'MEDNEX_SETUP_WIZARD_DISMISS_ACTION', 'mednex_dismiss_setup_wizard_notice' );
define( 'MEDNEX_SETUP_WIZARD_DISMISSED_OPTION', 'mednex_setup_wizard_notice_dismissed' );

/**
 * Sends the admin straight to the wizard's welcome screen after switching
 * to this theme, when the wizard plugin turns out to already be installed
 * and active (e.g. left over from a previous install). This covers the
 * reverse of the plugin's own first-activation redirect
 * (`Plugin::activate()`, which fires when the plugin is activated while
 * the theme is already current): here the theme is what just became
 * active, so the plugin's own activation hook never ran.
 */
function mednex_tsw_redirect_after_theme_switch() {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	if ( ! is_plugin_active( MEDNEX_SETUP_WIZARD_PLUGIN_BASENAME ) || get_option( 'mednex_tsw_complete' ) ) {
		return;
	}

	update_option( 'mednex_tsw_do_activation_redirect', true );
}
add_action( 'after_switch_theme', 'mednex_tsw_redirect_after_theme_switch' );

/**
 * Catches direct hits on the wizard's own URL while the plugin is
 * inactive. Normally the plugin's own request interceptor
 * (`WizardController::maybe_render()`) renders the wizard on `admin_init`;
 * with the plugin inactive that never runs, so WordPress core would
 * otherwise either silently ignore the `page` query arg (on `themes.php`)
 * or show its generic "Sorry, you are not allowed to access this page."
 * (on `admin.php`, which is the URL form the wizard's own internal links
 * use). Redirecting to the plain Themes screen instead lands the visitor
 * on the "activate this plugin" notice above.
 */
function mednex_tsw_redirect_wizard_url_when_plugin_inactive() {
	if ( ! is_admin() || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	if ( ! isset( $_GET['page'] ) || 'mednex-theme-setup-wizard' !== $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	if ( is_plugin_active( MEDNEX_SETUP_WIZARD_PLUGIN_BASENAME ) ) {
		return;
	}

	wp_safe_redirect( admin_url( 'themes.php' ) );
	exit;
}
add_action( 'admin_init', 'mednex_tsw_redirect_wizard_url_when_plugin_inactive' );

/**
 * Handles the notice's "Begin activating plugin" / "Dismiss" links.
 */
function mednex_maybe_handle_setup_wizard_notice_actions() {
	if ( ! is_admin() || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	if ( isset( $_GET[ MEDNEX_SETUP_WIZARD_ACTIVATE_ACTION ] ) ) {
		check_admin_referer( MEDNEX_SETUP_WIZARD_ACTIVATE_ACTION );

		$result = activate_plugin( MEDNEX_SETUP_WIZARD_PLUGIN_BASENAME );

		if ( is_wp_error( $result ) ) {
			wp_die( esc_html( $result->get_error_message() ) );
		}

		wp_safe_redirect( admin_url( 'themes.php?page=mednex-theme-setup-wizard' ) );
		exit;
	}

	if ( isset( $_GET[ MEDNEX_SETUP_WIZARD_DISMISS_ACTION ] ) ) {
		check_admin_referer( MEDNEX_SETUP_WIZARD_DISMISS_ACTION );

		update_option( MEDNEX_SETUP_WIZARD_DISMISSED_OPTION, true );

		wp_safe_redirect( remove_query_arg( array( MEDNEX_SETUP_WIZARD_DISMISS_ACTION, '_wpnonce' ) ) );
		exit;
	}
}
add_action( 'admin_init', 'mednex_maybe_handle_setup_wizard_notice_actions' );

/**
 * Renders the short notice while the plugin is installed but inactive.
 */
function mednex_render_setup_wizard_notice() {
	if ( ! current_user_can( 'activate_plugins' ) || get_option( MEDNEX_SETUP_WIZARD_DISMISSED_OPTION ) ) {
		return;
	}

	if ( ! file_exists( WP_PLUGIN_DIR . '/' . MEDNEX_SETUP_WIZARD_PLUGIN_BASENAME ) || is_plugin_active( MEDNEX_SETUP_WIZARD_PLUGIN_BASENAME ) ) {
		return;
	}

	$activate_url = wp_nonce_url( add_query_arg( MEDNEX_SETUP_WIZARD_ACTIVATE_ACTION, '1' ), MEDNEX_SETUP_WIZARD_ACTIVATE_ACTION );
	$dismiss_url  = wp_nonce_url( add_query_arg( MEDNEX_SETUP_WIZARD_DISMISS_ACTION, '1' ), MEDNEX_SETUP_WIZARD_DISMISS_ACTION );
	?>
	<div class="notice mednex-admin-notice">
		<p class="mednex-notice-title">
			<?php esc_html_e( 'Finish the theme setup', 'mednex' ); ?>
		</p>
		<p>
			<?php
			printf(
				/* translators: %s: plugin name */
				esc_html__( 'The following recommended plugin is currently inactive: %s.', 'mednex' ),
				'<strong>' . esc_html__( 'Mednex Theme Setup Wizard', 'mednex' ) . '</strong>'
			);
			?>
		</p>
		<p class="mednex-notice-actions">
			<a href="<?php echo esc_url( $activate_url ); ?>" class="button button-primary">
				<?php esc_html_e( 'Begin activating plugin', 'mednex' ); ?>
			</a>
			<a href="<?php echo esc_url( $dismiss_url ); ?>" class="button">
				<?php esc_html_e( 'Dismiss this notice', 'mednex' ); ?>
			</a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'mednex_render_setup_wizard_notice' );
