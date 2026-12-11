<?php
/**
 * Marquee Effect — Style 1.
 *
 * The scroll is a pure CSS animation over a duplicated track (see
 * css/marquee/marquee-style-1.css): two identical `.mednex-marquee-group`
 * copies sit side by side and the track animates from `translateX(0)` to
 * `translateX(-50%)`, so as the first copy scrolls fully offscreen the
 * second is in the exact position the first started in — the loop point
 * is invisible. The second copy is `aria-hidden` since it's a decorative
 * duplicate of the first.
 *
 * @var array $data {
 *     @type string $widget_id           Elementor widget instance ID.
 *     @type array  $items                Tag text strings.
 *     @type string $item_tag             HTML tag wrapping each tag's text.
 *     @type string $direction             'left' or 'right'.
 *     @type int    $speed                 Seconds per loop.
 *     @type bool   $pause_on_hover        Whether to pause the scroll on hover.
 *     @type bool   $show_separator_icon   Whether to render an icon between tags.
 *     @type array  $separator_icon        Elementor icon control value.
 *     @type bool   $separator_rotate      Whether the separator icon spins continuously.
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$item_tag = $data['item_tag'];
?>
<div class="mednex-marquee mednex-marquee-style-1<?php echo esc_attr( $data['pause_on_hover'] ? ' mednex-marquee-pause-on-hover' : '' ); ?>" data-direction="<?php echo esc_attr( $data['direction'] ); ?>">
	<div class="mednex-marquee-track" style="--mednex-marquee-duration: <?php echo esc_attr( $data['speed'] ); ?>s;">
		<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
			<div class="mednex-marquee-group"<?php echo $copy > 0 ? ' aria-hidden="true"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- ternary only ever resolves to this hardcoded literal attribute. ?>>
				<?php foreach ( $data['items'] as $text ) : ?>
					<span class="mednex-marquee-item-wrap">
						<<?php echo tag_escape( $item_tag ); ?> class="mednex-marquee-item"><?php echo esc_html( $text ); ?></<?php echo tag_escape( $item_tag ); ?>>
						<?php if ( $data['show_separator_icon'] && ! empty( $data['separator_icon']['value'] ) ) : ?>
							<span class="mednex-marquee-separator<?php echo esc_attr( $data['separator_rotate'] ? ' is-rotating' : '' ); ?>">
								<?php \Elementor\Icons_Manager::render_icon( $data['separator_icon'], array( 'aria-hidden' => 'true' ) ); ?>
							</span>
						<?php endif; ?>
					</span>
				<?php endforeach; ?>
			</div>
		<?php endfor; ?>
	</div>
</div>
