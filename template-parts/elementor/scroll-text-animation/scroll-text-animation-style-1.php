<?php
/**
 * Scroll Text Animation — Style 1.
 *
 * The text is already split into words here, so each word is its own span
 * and js/scroll-text-animation.js only has to toggle `.is-active` on the
 * inner span as the block's scroll progress grows. The spaces between the
 * words are real text nodes, so the line still wraps and reads normally.
 *
 * @var array $data {
 *     @type string $widget_id    Elementor widget instance ID.
 *     @type string $eyebrow      Small label above the text.
 *     @type array  $words        Text split into words.
 *     @type string $text_tag     HTML tag wrapping the words.
 *     @type int    $scroll_range Extra scroll distance, in vh.
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mednex_word_count = count( $data['words'] );
$mednex_text_tag   = $data['text_tag'];
?>
<div class="mednex-scroll-text mednex-scroll-text-style-1<?php echo $data['eyebrow'] ? '' : ' mednex-scroll-text-no-eyebrow'; ?>"
	data-mednex-scroll-text
	data-mednex-scroll-range="<?php echo esc_attr( $data['scroll_range'] ); ?>">
	<?php if ( $data['eyebrow'] ) : ?>
		<span class="mednex-scroll-text-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></span>
	<?php endif; ?>

	<<?php echo tag_escape( $mednex_text_tag ); ?> class="mednex-scroll-text-body">
		<?php foreach ( $data['words'] as $mednex_index => $mednex_word ) : ?>
			<span class="mednex-scroll-text-word"><span class="mednex-scroll-text-word-inner"><?php echo esc_html( $mednex_word ); ?></span></span><?php echo ( $mednex_index < $mednex_word_count - 1 ) ? ' ' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hardcoded single space. ?>
		<?php endforeach; ?>
	</<?php echo tag_escape( $mednex_text_tag ); ?>>
</div>
