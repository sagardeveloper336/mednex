<?php
/**
 * Template part for displaying social share links on a single post.
 *
 * @package mednex
 */

if ( 'post' !== get_post_type() ) {
	return;
}

$mednex_share_url   = rawurlencode( get_permalink() );
$mednex_share_title = rawurlencode( get_the_title() );
?>
<div class="entry-share">
	<span class="entry-share-label"><?php esc_html_e( 'Share:', 'mednex' ); ?></span>

	<a class="entry-share-link entry-share-facebook" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $mednex_share_url ); ?>" aria-label="<?php esc_attr_e( 'Share on Facebook', 'mednex' ); ?>">
		<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.4v7A10 10 0 0 0 22 12Z"/></svg>
	</a>

	<a class="entry-share-link entry-share-linkedin" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $mednex_share_url ); ?>" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'mednex' ); ?>">
		<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 5a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM3.2 8.75h3.5V21H3.2V8.75Zm6.4 0h3.35v1.68h.05c.47-.88 1.6-1.8 3.3-1.8 3.53 0 4.18 2.32 4.18 5.35V21h-3.5v-6.35c0-1.52-.03-3.47-2.11-3.47-2.12 0-2.45 1.65-2.45 3.36V21H9.6V8.75Z"/></svg>
	</a>

	<a class="entry-share-link entry-share-x" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $mednex_share_url . '&text=' . $mednex_share_title ); ?>" aria-label="<?php esc_attr_e( 'Share on X', 'mednex' ); ?>">
		<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2h3.3l-7.2 8.2L23.4 22h-6.6l-5.2-6.8L5.7 22H2.4l7.7-8.8L1.6 2h6.8l4.7 6.2L18.9 2Zm-1.2 18h1.8L7.4 4h-1.9l12.2 16Z"/></svg>
	</a>
</div><!-- .entry-share -->
