<?php
/**
 * Counter — Style 1 (Circle).
 *
 * @var array $data {
 *     @type string $widget_id    Elementor widget instance ID.
 *     @type string $title        Title text.
 *     @type string $title_tag    Title HTML tag.
 *     @type int    $number_from  Count-up start value.
 *     @type int    $number_to    Count-up end value.
 *     @type int    $duration     Count-up animation duration in ms.
 *     @type int    $circle_max   Value that represents a full (100%) circle.
 *     @type float  $circle_pct   Pre-computed fill percentage (0-100).
 *     @type string $prefix       Prefix text.
 *     @type string $prefix_style 'span', 'sup' or 'sub'.
 *     @type string $suffix       Suffix text.
 *     @type string $suffix_style 'span', 'sup' or 'sub'.
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title_tag = $data['title_tag'];
?>
<div class="mednex-counter mednex-counter-style-1">
	<div
		class="mednex-counter-circle"
		data-mednex-counter
		data-max="<?php echo esc_attr( $data['circle_max'] ); ?>"
		data-percent="<?php echo esc_attr( $data['circle_pct'] ); ?>"
		data-duration="<?php echo esc_attr( $data['duration'] ); ?>"
	>
		<svg class="mednex-counter-circle-svg" viewBox="0 0 120 120">
			<circle class="mednex-counter-circle-track" cx="60" cy="60" r="54" fill="none" />
			<circle class="mednex-counter-circle-bar" cx="60" cy="60" r="54" fill="none" />
		</svg>
		<div class="mednex-counter-circle-inner">
			<?php if ( $data['prefix'] ) : ?>
				<<?php echo tag_escape( $data['prefix_style'] ); ?> class="mednex-counter-prefix"><?php echo esc_html( $data['prefix'] ); ?></<?php echo tag_escape( $data['prefix_style'] ); ?>>
			<?php endif; ?>
			<span
				class="mednex-counter-number"
				data-from="<?php echo esc_attr( $data['number_from'] ); ?>"
				data-to="<?php echo esc_attr( $data['number_to'] ); ?>"
				data-duration="<?php echo esc_attr( $data['duration'] ); ?>"
			><?php echo esc_html( $data['number_from'] ); ?></span>
			<?php if ( $data['suffix'] ) : ?>
				<<?php echo tag_escape( $data['suffix_style'] ); ?> class="mednex-counter-suffix"><?php echo esc_html( $data['suffix'] ); ?></<?php echo tag_escape( $data['suffix_style'] ); ?>>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $data['title'] ) : ?>
		<<?php echo tag_escape( $title_tag ); ?> class="mednex-counter-title"><?php echo esc_html( $data['title'] ); ?></<?php echo tag_escape( $title_tag ); ?>>
	<?php endif; ?>
</div>
