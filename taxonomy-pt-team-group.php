<?php
/**
 * The template for displaying Team Group (pt-team-group) taxonomy archives
 *
 * @package mednex
 */

get_header();

$mednex_has_sidebar = mednex_check_sidebar();
?>

	<div id="primary" class="content-area <?php echo $mednex_has_sidebar ? 'col-md-9 col-lg-9' : 'col-md-12'; ?>">
		<main id="main" class="site-main">

			<?php if ( have_posts() ) : ?>

				<header class="page-header">
					<?php
					the_archive_title( '<h1 class="page-title">', '</h1>' );
					the_archive_description( '<div class="archive-description">', '</div>' );
					?>
				</header><!-- .page-header -->

				<div class="mednex-team-archive-grid">
					<?php
					while ( have_posts() ) :
						the_post();

						get_template_part( 'template-parts/content', get_post_type() );

					endwhile;
					?>
				</div>

				<?php the_posts_navigation(); ?>

				<?php

			else :

				get_template_part( 'template-parts/content', 'none' );

			endif;
			?>

		</main><!-- #main -->

	</div><!-- #primary -->

	<?php get_sidebar( 'pt-team-group' ); ?>

<?php
get_footer();
