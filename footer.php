<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package mednex
 */

?>

			<?php if ( mednex_check_sidebar() ) : ?>
			</div><!-- .row -->
			<?php endif; ?>
		</div><!-- #content -->
		</div><!-- .site-content-wrap -->
	</div><!-- .site-content-contain -->

	<?php
	$mednex_pt_footer_template_id = ( function_exists( 'pt_addons_get_template_id' ) && 'ptit-header-footer' !== get_post_type() )
		? pt_addons_get_template_id( 'footer' )
		: null;
	?>
	<?php if ( ! empty( $mednex_pt_footer_template_id ) && did_action( 'elementor/loaded' ) ) : ?>
		<footer id="colophon" class="site-footer ptit-custom-template ptit-custom-footer-template">
			<?php echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $mednex_pt_footer_template_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</footer><!-- #colophon -->
	<?php else : ?>
	<footer id="colophon" class="site-footer">
		<div class="site-info">
			<a href="<?php echo esc_url( 'https://wordpress.org/' ); ?>">
				<?php
				/* translators: %s: CMS name, i.e. WordPress. */
				printf( esc_html__( 'Proudly powered by %s', 'mednex' ), 'WordPress' );
				?>
			</a>
			<span class="sep"> | </span>
				<?php
				$mednex_theme = wp_get_theme();
				printf(
					/* translators: 1: Theme name, 2: Theme author. */
					esc_html__( 'Theme: %1$s by %2$s.', 'mednex' ),
					esc_html( $mednex_theme->get( 'Name' ) ),
					'<a href="' . esc_url( $mednex_theme->get( 'AuthorURI' ) ) . '" rel="nofollow">' . esc_html( $mednex_theme->get( 'Author' ) ) . '</a>'
				);
				?>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
	<?php endif; ?>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
