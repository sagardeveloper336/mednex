<?php
/**
 * Button — Style 1 (Pill).
 *
 * @var array $data {
 *     @type string $widget_id     Elementor widget instance ID.
 *     @type string $text          Button text.
 *     @type string $url           Button link (already esc_url()'d), empty renders a <span> instead of <a>.
 *     @type string $target        Link target ("_blank" or "").
 *     @type string $rel           Link rel attribute.
 *     @type array  $icon          Elementor icon control value (value/library), empty if none.
 *     @type string $icon_position "before" or "after" the text.
 *     @type string $alignment     "left", "center", "right", or "justify".
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tag        = $data['url'] ? 'a' : 'span';
$has_icon   = ! empty( $data['icon']['value'] );
$icon_class = $has_icon ? ' mednex-btn-icon-' . $data['icon_position'] : '';
?>
<div class="mednex-btn-wrap mednex-btn-wrap-style-1">
	<<?php echo tag_escape( $tag ); ?>
		class="mednex-btn mednex-btn-style-1<?php echo 'justify' === $data['alignment'] ? ' mednex-btn-justify' : ''; ?>"
		<?php if ( 'a' === $tag ) : ?>
			href="<?php echo esc_url( $data['url'] ); ?>"
			<?php if ( $data['target'] ) : ?>target="<?php echo esc_attr( $data['target'] ); ?>"<?php endif; ?>
			<?php if ( $data['rel'] || '_blank' === $data['target'] ) : ?>rel="<?php echo esc_attr( trim( $data['rel'] . ' noopener' ) ); ?>"<?php endif; ?>
		<?php endif; ?>
	>
		<?php if ( $has_icon && 'before' === $data['icon_position'] ) : ?>
			<span class="mednex-btn-icon<?php echo esc_attr( $icon_class ); ?>">
				<?php \Elementor\Icons_Manager::render_icon( $data['icon'], array( 'aria-hidden' => 'true' ) ); ?>
			</span>
		<?php endif; ?>
		<span class="mednex-btn-text-wrapper">
		<span class="mednex-btn-text" data-text="<?php echo esc_attr( $data['text'] ); ?>"><span><?php echo esc_html( $data['text'] ); ?></span></span>
		</span>

		<?php if ( $has_icon && 'after' === $data['icon_position'] ) : ?>
			<span class="mednex-btn-icon<?php echo esc_attr( $icon_class ); ?>">
				<?php \Elementor\Icons_Manager::render_icon( $data['icon'], array( 'aria-hidden' => 'true' ) ); ?>
			</span>
		<?php endif; ?>
	</<?php echo tag_escape( $tag ); ?>>
</div>
