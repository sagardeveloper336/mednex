<?php
/**
 * Template part for displaying an author bio box after a single post.
 *
 * @package mednex
 */

if ( 'post' !== get_post_type() ) {
	return;
}

$mednex_author_id  = (int) get_the_author_meta( 'ID' );
$mednex_author_bio = get_the_author_meta( 'description' );
?>
<div class="entry-author-bio">
	<div class="entry-author-avatar">
		<?php echo get_avatar( $mednex_author_id, 80 ); ?>
	</div>

	<div class="entry-author-details">
		<span class="entry-author-label"><?php esc_html_e( 'Written by', 'mednex' ); ?></span>
		<a class="entry-author-name" href="<?php echo esc_url( get_author_posts_url( $mednex_author_id ) ); ?>">
			<?php echo esc_html( get_the_author() ); ?>
		</a>

		<?php if ( $mednex_author_bio ) : ?>
			<p class="entry-author-description"><?php echo esc_html( $mednex_author_bio ); ?></p>
		<?php endif; ?>
	</div>
</div><!-- .entry-author-bio -->
