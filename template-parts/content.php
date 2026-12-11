<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package mednex
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="pt-feature-meta-wrapper">

		<?php mednex_post_thumbnail(); ?>

		<div class="pt-post-meta">	
			<?php if ( 'post' === get_post_type() ) : ?>
				<div class="pt-entry-meta">
					<?php
					mednex_posted_on();
					mednex_posted_by();
					mednex_entry_category();
					mednex_comment_count();
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="pt-entry-content">
		<?php
		if ( is_singular() ) :
			the_content();
		else :
			the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
			the_excerpt();
		endif;

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'mednex' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<footer class="entry-footer">
		<?php mednex_entry_footer(); ?>
	</footer><!-- .entry-footer -->
</article><!-- #post-<?php the_ID(); ?> -->