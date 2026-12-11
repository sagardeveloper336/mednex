<?php
/**
 * Portfolio Carousel — Style 1 (Image Cards).
 *
 * @var array $data {
 *     @type string $widget_id      Elementor widget instance ID.
 *     @type bool   $show_header    Whether to render the eyebrow/heading.
 *     @type string $eyebrow        Eyebrow text.
 *     @type string $heading        Heading text.
 *     @type array  $items          Sanitized portfolio items (see mednex_sanitize_portfolio_item()).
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
<div class="mednex-portfolio-carousel mednex-portfolio-style-1">
	<?php if ( $data['show_header'] && ( $data['eyebrow'] || $data['heading'] ) ) : ?>
		<div class="mednex-portfolio-header">
			<?php if ( $data['eyebrow'] ) : ?>
				<span class="mednex-portfolio-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></span>
			<?php endif; ?>
			<?php if ( $data['heading'] ) : ?>
				<h2 class="mednex-portfolio-heading <?php echo esc_attr( mednex_heading_animation_class( $data['heading_animation'] ) ); ?>"><?php echo esc_html( $data['heading'] ); ?></h2>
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
		<div class="portfolio-grid" style="--mednex-columns: <?php echo esc_attr( $data['columns'] ); ?>; --mednex-columns-tablet: <?php echo esc_attr( $data['columns_tablet'] ); ?>; --mednex-columns-mobile: <?php echo esc_attr( $data['columns_mobile'] ); ?>;">
	<?php endif; ?>

				<?php foreach ( $data['items'] as $item ) : ?>
					<div class="<?php echo esc_attr( $is_carousel ? 'swiper-slide' : 'portfolio-grid-item' ); ?>">
						<div class="mednex-portfolio-card">
							<a class="mednex-portfolio-thumb" href="<?php echo esc_url( $item['permalink'] ); ?>">
								<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['image_alt'] ); ?>" loading="lazy" />
								<span class="mednex-portfolio-overlay">
									<span class="mednex-portfolio-icon" aria-hidden="true">&#8599;</span>
								</span>
							</a>
							<div class="mednex-portfolio-info">
								<?php if ( ! empty( $item['categories'] ) ) : ?>
									<span class="mednex-portfolio-category">
										<?php foreach ( $item['categories'] as $index => $category ) : ?>
											<?php if ( 0 < $index ) : ?><?php echo esc_html( ', ' ); ?><?php endif; ?>
											<a href="<?php echo esc_url( $category['link'] ); ?>"><?php echo esc_html( $category['name'] ); ?></a>
										<?php endforeach; ?>
									</span>
								<?php endif; ?>
								<h3 class="mednex-portfolio-title">
									<a href="<?php echo esc_url( $item['permalink'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
								</h3>
							</div>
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
