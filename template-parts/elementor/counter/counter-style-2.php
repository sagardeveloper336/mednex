<?php
/**
 * Counter — Style 2 (Simple).
 *
 * @var array $data {
 *     @type string $widget_id    Elementor widget instance ID.
 *     @type string $title        Title text.
 *     @type string $title_tag    Title HTML tag.
 *     @type string $description  Description text.
 *     @type int    $number_from  Count-up start value.
 *     @type int    $number_to    Count-up end value.
 *     @type int    $duration     Count-up animation duration in ms.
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
<div class="mednex-counter mednex-counter-style-2">
	<div class="mednex-counter-number-wrap">
		<?php if ( $data['prefix'] ) : ?>
			<<?php echo tag_escape( $data['prefix_style'] ); ?> class="mednex-counter-prefix"><?php echo esc_html( $data['prefix'] ); ?></<?php echo tag_escape( $data['prefix_style'] ); ?>>
		<?php endif; ?>
		<span
			class="mednex-counter-number"
			data-mednex-counter
			data-from="<?php echo esc_attr( $data['number_from'] ); ?>"
			data-to="<?php echo esc_attr( $data['number_to'] ); ?>"
			data-duration="<?php echo esc_attr( $data['duration'] ); ?>"
		><?php echo esc_html( $data['number_from'] ); ?></span>
		<?php if ( $data['suffix'] ) : ?>
			<<?php echo tag_escape( $data['suffix_style'] ); ?> class="mednex-counter-suffix"><?php echo esc_html( $data['suffix'] ); ?></<?php echo tag_escape( $data['suffix_style'] ); ?>>
		<?php endif; ?>
	</div>
	<div class="mednex-title-description-wrapper">
		<?php if ( $data['title'] ) : ?>
			<<?php echo tag_escape( $title_tag ); ?> class="mednex-counter-title"><?php echo esc_html( $data['title'] ); ?></<?php echo tag_escape( $title_tag ); ?>>
		<?php endif; ?>

		<?php if ( $data['description'] ) : ?>
			<p class="mednex-counter-description"><?php echo esc_html( $data['description'] ); ?></p>
		<?php endif; ?>
	</div>
</div>
