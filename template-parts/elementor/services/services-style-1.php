<?php
/**
 * Services Carousel — Style 1 (Cards).
 *
 * @var array $data {
 *     @type string $widget_id      Elementor widget instance ID.
 *     @type bool   $show_header    Whether to render the eyebrow/heading.
 *     @type string $eyebrow        Eyebrow text.
 *     @type string $heading        Heading text.
 *     @type string $desc           Description text.
 *     @type array  $items          Sanitized service items (see mednex_sanitize_service_post_item()).
 *     @type string $layout         'carousel' or 'grid'.
 *     @type array  $swiper_options Swiper configuration (used when $layout is 'carousel').
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_carousel = 'grid' !== $data['layout'];
$options     = $data['swiper_options'];
?>
<div class="mednex-services-carousel mednex-services-style-1">
	<?php if ( $data['show_header'] && ( $data['eyebrow'] || $data['heading'] || $data['desc'] ) ) : ?>
		<div class="mednex-services-header">
			<?php if ( $data['eyebrow'] ) : ?>
				<span class="mednex-services-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></span>
			<?php endif; ?>
			<?php if ( $data['heading'] ) : ?>
				<h2 class="mednex-services-heading <?php echo esc_attr( mednex_heading_animation_class( $data['heading_animation'] ) ); ?>"><?php echo esc_html( $data['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( $data['desc'] ) : ?>
				<div class="mednex-services-desc"><?php echo pt_esc_kses( $data['desc'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $is_carousel ) : ?>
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
	<?php else : ?>
		<div class="services-grid" style="--mednex-columns: <?php echo esc_attr( $data['columns'] ); ?>; --mednex-columns-tablet: <?php echo esc_attr( $data['columns_tablet'] ); ?>; --mednex-columns-mobile: <?php echo esc_attr( $data['columns_mobile'] ); ?>;">
	<?php endif; ?>

				<?php foreach ( $data['items'] as $item ) : ?>
					<div class="<?php echo esc_attr( $is_carousel ? 'swiper-slide' : 'services-grid-item' ); ?>">
						<div class="mednex-service-card">
							<?php if ( $item['image_url'] ) : ?>
								<a class="mednex-service-image" href="<?php echo esc_url( $item['link_url'] ); ?>">
									<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['image_alt'] ); ?>" loading="lazy" />
								</a>
							<?php endif; ?>

							<?php if ( $item['icon_class'] ) : ?>
								<i class="mednex-service-icon <?php echo esc_attr( $item['icon_class'] ); ?>"></i>
							<?php endif; ?>

							<?php if ( ! empty( $item['categories'] ) ) : ?>
								<span class="mednex-service-category">
									<?php foreach ( $item['categories'] as $index => $category ) : ?>
										<?php if ( 0 < $index ) : ?><?php echo esc_html( ', ' ); ?><?php endif; ?>
										<a href="<?php echo esc_url( $category['link'] ); ?>"><?php echo esc_html( $category['name'] ); ?></a>
									<?php endforeach; ?>
								</span>
							<?php endif; ?>

							<?php if ( $item['title'] ) : ?>
								<h3 class="mednex-service-title">
									<a href="<?php echo esc_url( $item['link_url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
								</h3>
							<?php endif; ?>

							<?php if ( $item['description'] ) : ?>
								<div class="mednex-service-description"><?php echo pt_esc_kses( $item['description'] ); ?></div>
							<?php endif; ?>

							<?php if ( $item['link_url'] ) : ?>
								<a
									class="mednex-service-link"
									href="<?php echo esc_url( $item['link_url'] ); ?>"
									<?php if ( $item['link_target'] ) : ?>target="<?php echo esc_attr( $item['link_target'] ); ?>"<?php endif; ?>
									<?php if ( $item['link_rel'] || '_blank' === $item['link_target'] ) : ?>rel="<?php echo esc_attr( trim( $item['link_rel'] . ' noopener' ) ); ?>"<?php endif; ?>
								>
									<?php echo esc_html( $item['link_text'] ? $item['link_text'] : __( 'Read More', 'mednex' ) ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>

	<?php if ( $is_carousel ) : ?>
			</div>

			<?php if ( 'none' !== $options['pagination'] ) : ?>
				<div class="swiper-pagination"></div>
			<?php endif; ?>

			<?php if ( $options['navigation'] ) : ?>
				<div class="swiper-button-prev"></div>
				<div class="swiper-button-next"></div>
			<?php endif; ?>
		</div>
	<?php else : ?>
		</div>
	<?php endif; ?>
</div>
