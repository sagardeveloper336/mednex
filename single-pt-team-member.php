<?php
/**
 * The template for displaying single Team Member (pt-team-member) posts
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

			endwhile; // End of the loop.
			?>

		</main><!-- #main -->

	</div><!-- #primary -->

	<?php get_sidebar( 'pt-team-member' ); ?>

<?php
get_footer();
