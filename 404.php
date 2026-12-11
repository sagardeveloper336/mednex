<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package mednex
 */

get_header();

$mednex_404_heading     = get_theme_mod( 'mednex_404_heading', esc_html__( 'Oops! That page can&rsquo;t be found.', 'mednex' ) );
$mednex_404_text        = get_theme_mod( 'mednex_404_text', esc_html__( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'mednex' ) );
$mednex_404_show_search = get_theme_mod( 'mednex_404_show_search', true );
?>

	<div class="wrap">
		<div id="primary" class="content-area">
			<main id="main" class="site-main">

				<section class="error-404 not-found clearfix">
					<div class="page-content">
						<?php if ( ! empty( $mednex_404_heading ) ) : ?>
							<h2 class="page-title"><?php echo esc_html( $mednex_404_heading ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $mednex_404_text ) ) : ?>
							<h5 class="footer-message"><?php echo wp_kses_post( $mednex_404_text ); ?></h5>
						<?php endif; ?>

						<?php if ( ! in_array( $mednex_404_show_search, array( false, '0', 0, 'off', '' ), true ) ) : ?>
							<?php get_search_form(); ?>
						<?php endif; ?>

						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mednex-home-back"><?php esc_html_e( 'Back To Home Page', 'mednex' ); ?></a>
					</div><!-- .page-content -->
				</section><!-- .error-404 -->

			</main><!-- #main -->
		</div><!-- #primary -->
	</div><!-- .wrap -->

<?php
get_footer();
