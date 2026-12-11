<?php
/**
 * Heading Section — Style 1.
 *
 * @var array $data {
 *     @type string $widget_id         Elementor widget instance ID.
 *     @type string $subheading        Subheading text.
 *     @type string $subheading_tag    Subheading HTML tag.
 *     @type string $heading_animation Raw `heading_animation` setting value.
 *     @type string $heading           Heading HTML.
 *     @type string $heading_tag       Heading HTML tag.
 *     @type string $description       Description HTML.
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mednex-heading-section mednex-heading-section-style-1">
	<?php if ( $data['subheading'] ) : ?>
		<<?php echo tag_escape( $data['subheading_tag'] ); ?> class="mednex-heading-section-subheading"><?php echo esc_html( $data['subheading'] ); ?></<?php echo tag_escape( $data['subheading_tag'] ); ?>>
	<?php endif; ?>

	<?php if ( $data['heading'] ) : ?>
		<<?php echo tag_escape( $data['heading_tag'] ); ?> class="mednex-heading-section-heading <?php echo esc_attr( mednex_heading_animation_class( $data['heading_animation'] ) ); ?>"><?php echo pt_esc_kses( $data['heading'] ); ?></<?php echo tag_escape( $data['heading_tag'] ); ?>>
	<?php endif; ?>

	<?php if ( $data['description'] ) : ?>
		<div class="mednex-heading-section-description"><?php echo pt_esc_kses( $data['description'] ); ?></div>
	<?php endif; ?>
</div>
