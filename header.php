<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package mednex
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'mednex' ); ?></a>

	<?php
	$mednex_pt_has_template_id = function_exists( 'pt_addons_get_template_id' ) && 'ptit-header-footer' !== get_post_type();

	$mednex_pt_header_template_id        = $mednex_pt_has_template_id ? pt_addons_get_template_id( 'header' ) : null;
	$mednex_pt_sticky_header_template_id = $mednex_pt_has_template_id ? pt_addons_get_template_id( 'sticky-header' ) : null;
	$mednex_pt_mobile_header_template_id = $mednex_pt_has_template_id ? pt_addons_get_template_id( 'mobile-header' ) : null;
	$mednex_pt_titlebar_template_id      = $mednex_pt_has_template_id ? pt_addons_get_template_id( 'titlebar' ) : null;

	$mednex_has_elementor_header        = ! empty( $mednex_pt_header_template_id ) && did_action( 'elementor/loaded' );
	$mednex_has_elementor_sticky_header = ! empty( $mednex_pt_sticky_header_template_id ) && did_action( 'elementor/loaded' );
	$mednex_has_elementor_mobile_header = ! empty( $mednex_pt_mobile_header_template_id ) && did_action( 'elementor/loaded' );
	$mednex_has_elementor_titlebar      = ! empty( $mednex_pt_titlebar_template_id ) && did_action( 'elementor/loaded' );

	// The blog home (front page set to show posts) keeps its "Blog" titlebar too.
	$mednex_show_titlebar = ! is_front_page() || is_home();
	?>
	<header id="masthead" class="site-header<?php echo esc_attr( $mednex_has_elementor_mobile_header ? ' pt-has-mobile-header-template' : '' ); ?>">
		<div class="pt-template-header-wrapper">
			<div class="pt-ele-template pt-ele-header-template<?php echo esc_attr( $mednex_has_elementor_header ? ' ptit-custom-template ptit-custom-header-template' : '' ); ?>">
				<?php if ( $mednex_has_elementor_header ) : ?>
					<?php echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $mednex_pt_header_template_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<?php get_template_part( 'template-parts/header-default' ); ?>
				<?php endif; ?>
			</div><!-- .pt-ele-header-template -->

			<?php if ( $mednex_has_elementor_sticky_header ) : ?>
			<div class="pt-ele-template pt-ele-sticky-header-template pt-hide-header-animation ptit-custom-template ptit-custom-sticky-header-template">
				<?php echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $mednex_pt_sticky_header_template_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div><!-- .pt-ele-sticky-header-template -->
			<?php endif; ?>
		</div><!-- .pt-template-header-wrapper -->

		<?php if ( $mednex_has_elementor_mobile_header ) : ?>
		<div class="pt-ele-template pt-ele-mobile-header-template ptit-custom-template ptit-custom-mobile-header-teymplate">
			<?php echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $mednex_pt_mobile_header_template_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div><!-- .pt-ele-mobile-header-template -->
		<?php endif; ?>
	</header><!-- #masthead -->

	<?php if ( $mednex_show_titlebar ) : ?>
	<div id="titlebar" class="site-titlebar<?php echo $mednex_has_elementor_titlebar ? ' pt-has-titlebar-template' : ''; ?>">
		<div class="pt-ele-template pt-ele-titlebar-template<?php echo $mednex_has_elementor_titlebar ? ' ptit-custom-template ptit-custom-titlebar-template' : ''; ?>">
			<?php if ( $mednex_has_elementor_titlebar ) : ?>
				<?php echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $mednex_pt_titlebar_template_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/titlebar-default' ); ?>
			<?php endif; ?>
		</div><!-- .pt-ele-titlebar-template -->
	</div><!-- #titlebar -->
	<?php endif; ?>

	<div class="site-content-contain">
		<div class="site-content-wrap">
			<?php
			if ( ! mednex_check_sidebar()
				&& is_page()
				&& class_exists( '\Elementor\Plugin' )
				&& \Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() )
			) :
				?>
				<div id="content" class="site-content">
				<?php
			else :
				?>
				<div id="content" class="site-content container">
				<?php
			endif;

			if ( mednex_check_sidebar() ) :
				?>
				<div class="row multi-columns-row">
				<?php
			endif;
			?>
