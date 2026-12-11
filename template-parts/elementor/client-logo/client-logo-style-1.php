<?php
/**
 * Client Logo Carousel — Style 1 (Framed Cards).
 *
 * @var array $data {
 *     @type string $widget_id      Elementor widget instance ID.
 *     @type bool   $show_header    Whether to render the eyebrow/heading.
 *     @type string $eyebrow        Eyebrow text.
 *     @type string $heading        Heading text.
 *     @type array  $items          Sanitized client logo items.
 *     @type bool   $grayscale      Whether logos render grayscale until hovered.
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
<div class="mednex-client-logo-carousel mednex-client-logo-style-1<?php echo esc_attr( $data['grayscale'] ? ' is-grayscale' : '' ); ?>">
	<?php if ( $data['show_header'] && ( $data['eyebrow'] || $data['heading'] ) ) : ?>
		<div class="mednex-client-logo-header">
			<?php if ( $data['eyebrow'] ) : ?>
				<span class="mednex-client-logo-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></span>
			<?php endif; ?>
			<?php if ( $data['heading'] ) : ?>
				<h2 class="mednex-client-logo-heading <?php echo esc_attr( mednex_heading_animation_class( $data['heading_animation'] ) ); ?>"><?php echo esc_html( $data['heading'] ); ?></h2>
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
		<div class="client-logos-grid" style="--mednex-columns: <?php echo esc_attr( $data['columns'] ); ?>; --mednex-columns-tablet: <?php echo esc_attr( $data['columns_tablet'] ); ?>; --mednex-columns-mobile: <?php echo esc_attr( $data['columns_mobile'] ); ?>;">
	<?php endif; ?>

				<?php foreach ( $data['items'] as $item ) : ?>
					<div class="<?php echo esc_attr( $is_carousel ? 'swiper-slide' : 'client-logo-grid-item' ); ?>">
						<div class="mednex-logo-card">
							<?php if ( $item['link_url'] ) : ?>
								<a class="mednex-logo-link" href="<?php echo esc_url( $item['link_url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<?php endif; ?>
									<span class="mednex-logo-figure">
										<?php if ( $item['image_url'] ) : ?>
											<img class="mednex-logo-image mednex-logo-image--base" src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['image_alt'] ); ?>" loading="lazy" />
										<?php endif; ?>
										<?php if ( $item['hover_image_url'] ) : ?>
											<img class="mednex-logo-image mednex-logo-image--hover" src="<?php echo esc_url( $item['hover_image_url'] ); ?>" alt="<?php echo esc_attr( $item['image_alt'] ); ?>" loading="lazy" />
										<?php endif; ?>
									</span>
							<?php if ( $item['link_url'] ) : ?>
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
