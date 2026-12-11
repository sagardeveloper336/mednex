<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package mednex
 */

get_header();

$mednex_has_sidebar = mednex_check_sidebar();
?>

	<div id="primary" class="content-area <?php echo $mednex_has_sidebar ? 'col-md-9 col-lg-9' : 'col-md-12'; ?>">
		<main id="main" class="site-main">

			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content', get_post_type() );

				get_template_part( 'template-parts/entry-share' );

				?>
				<div class="pt-navigation-wrapper">
					<?php
					the_post_navigation(
						array(
							'prev_text' => mednex_nav_arrow_icon( 'prev' ) . '<span class="nav-content"><span class="nav-subtitle">' . esc_html__( 'Prev', 'mednex' ) . '</span><span class="nav-title">%title</span></span>',
							'next_text' => '<span class="nav-content"><span class="nav-subtitle">' . esc_html__( 'Next', 'mednex' ) . '</span><span class="nav-title">%title</span></span>' . mednex_nav_arrow_icon( 'next' ),
						)
					);
					?>
				</div>
				<?php

				mednex_related_posts();

				get_template_part( 'template-parts/entry-author-bio' );

				// If comments are open or we have at least one comment, load up the comment template.
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;

			endwhile; // End of the loop.
			?>

		</main><!-- #main -->

	</div><!-- #primary -->

	<?php get_sidebar(); ?>

<?php
get_footer();
