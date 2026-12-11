<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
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

				get_template_part( 'template-parts/content', 'page' );

				// If comments are open or we have at least one comment, load up the comment template.
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;

			endwhile; // End of the loop.
			?>

		</main><!-- #main -->

	</div><!-- #primary -->

	<?php if ( $mednex_has_sidebar ) : ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>

<?php
get_footer();
