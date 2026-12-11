<?php
/**
 * Timeline — Style 1 (Carousel Steps).
 *
 * @var array $data {
 *     @type string $widget_id      Elementor widget instance ID.
 *     @type bool   $show_header    Whether to render the eyebrow/heading.
 *     @type string $eyebrow        Eyebrow text.
 *     @type string $heading        Heading text.
 *     @type string $desc           Description text.
 *     @type array  $items          Sanitized milestones (see mednex_sanitize_timeline_item()).
 *     @type string $year_tag       Year HTML tag.
 *     @type array  $swiper_options Swiper configuration.
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$options  = $data['swiper_options'];
$year_tag = $data['year_tag'];
?>
<div class="mednex-timeline mednex-timeline-style-1">
	<?php if ( $data['show_header'] && ( $data['eyebrow'] || $data['heading'] || $data['desc'] ) ) : ?>
		<div class="mednex-timeline-header">
			<?php if ( $data['eyebrow'] ) : ?>
				<span class="mednex-timeline-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></span>
			<?php endif; ?>
			<?php if ( $data['heading'] ) : ?>
				<h2 class="mednex-timeline-heading <?php echo esc_attr( mednex_heading_animation_class( $data['heading_animation'] ) ); ?>"><?php echo esc_html( $data['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( $data['desc'] ) : ?>
				<div class="mednex-timeline-desc"><?php echo pt_esc_kses( $data['desc'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div
		class="mednex-swiper swiper"
		data-slides-per-view="<?php echo esc_attr( $options['slidesPerView'] ); ?>"
		data-space-between="<?php echo esc_attr( $options['spaceBetween'] ); ?>"
		data-speed="<?php echo esc_attr( $options['speed'] ); ?>"
		data-loop="<?php echo esc_attr( $options['loop'] ? 'true' : 'false' ); ?>"
		data-navigation="<?php echo esc_attr( $options['navigation'] ? 'true' : 'false' ); ?>"
		data-pagination="<?php echo esc_attr( $options['pagination'] ); ?>"
		data-autoplay='<?php echo esc_attr( $options['autoplay'] ? wp_json_encode( $options['autoplay'] ) : 'false' ); ?>'
		data-breakpoints='<?php echo esc_attr( wp_json_encode( $options['breakpoints'] ) ); ?>'
	>
		<div class="swiper-wrapper">
			<?php foreach ( $data['items'] as $item ) : ?>
				<div class="swiper-slide">
					<div class="mednex-timeline-item">
						<?php if ( $item['image_url'] ) : ?>
							<div class="mednex-timeline-image">
								<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['image_alt'] ); ?>" loading="lazy" />
							</div>
						<?php endif; ?>

						<div class="mednex-timeline-connector">
							<span class="mednex-timeline-line"></span>
							<span class="mednex-timeline-dot"></span>
						</div>

						<div class="mednex-timeline-content">
							<?php if ( $item['year'] ) : ?>
								<<?php echo tag_escape( $year_tag ); ?> class="mednex-timeline-year"><?php echo esc_html( $item['year'] ); ?></<?php echo tag_escape( $year_tag ); ?>>
							<?php endif; ?>
							<?php if ( $item['label'] ) : ?>
								<h4 class="mednex-timeline-title"><?php echo esc_html( $item['label'] ); ?></h4>
							<?php endif; ?>
							<?php if ( $item['desc'] ) : ?>
								<div class="mednex-timeline-item-desc"><?php echo pt_esc_kses( $item['desc'] ); ?></div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( 'none' !== $options['pagination'] ) : ?>
			<div class="swiper-pagination"></div>
		<?php endif; ?>

		<?php if ( $options['navigation'] ) : ?>
			<div class="swiper-button-prev"></div>
			<div class="swiper-button-next"></div>
		<?php endif; ?>
	</div>
</div>
