<?php
/**
 * Testimonial — Style 2 (Minimal).
 *
 * @var array $data {
 *     @type string $widget_id      Elementor widget instance ID.
 *     @type bool   $show_header    Whether to render the eyebrow/heading.
 *     @type string $eyebrow        Eyebrow text.
 *     @type string $heading        Heading text.
 *     @type array  $items          Sanitized testimonial items.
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
<div class="mednex-testimonial-carousel mednex-testimonial-style-2">
	<?php if ( $data['show_header'] && ( $data['eyebrow'] || $data['heading'] ) ) : ?>
		<div class="mednex-testimonial-header">
			<?php if ( $data['eyebrow'] ) : ?>
				<span class="mednex-testimonial-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></span>
			<?php endif; ?>
			<?php if ( $data['heading'] ) : ?>
				<h2 class="mednex-testimonial-heading <?php echo esc_attr( mednex_heading_animation_class( $data['heading_animation'] ) ); ?>"><?php echo esc_html( $data['heading'] ); ?></h2>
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
		<div class="testimonials-grid" style="--mednex-columns: <?php echo esc_attr( $data['columns'] ); ?>; --mednex-columns-tablet: <?php echo esc_attr( $data['columns_tablet'] ); ?>; --mednex-columns-mobile: <?php echo esc_attr( $data['columns_mobile'] ); ?>;">
	<?php endif; ?>

				<?php foreach ( $data['items'] as $item ) : ?>
					<div class="<?php echo esc_attr( $is_carousel ? 'swiper-slide' : 'testimonial-grid-item' ); ?>">
						<div class="mednex-testimonial-card">
							<div class="mednex-testimonial-person">
								<?php if ( $item['avatar_url'] ) : ?>
									<span class="mednex-testimonial-avatar">
										<img src="<?php echo esc_url( $item['avatar_url'] ); ?>" alt="<?php echo esc_attr( $item['avatar_alt'] ); ?>" loading="lazy" />
									</span>
								<?php endif; ?>
								<span class="mednex-testimonial-meta">
									<span class="mednex-testimonial-name"><?php echo esc_html( $item['client_name'] ); ?></span>
									<?php if ( $item['client_title'] ) : ?>
										<span class="mednex-testimonial-role"><?php echo esc_html( $item['client_title'] ); ?></span>
									<?php endif; ?>
								</span>
								<?php mednex_render_rating_stars( $item['rating'] ); ?>
							</div>
							<div class="mednex-testimonial-content"><?php echo pt_esc_kses( $item['quote'] ); ?></div>
							<?php if ( $item['source_url'] ) : ?>
								<a class="mednex-testimonial-source" href="<?php echo esc_url( $item['source_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php esc_html_e( 'Read original review', 'mednex' ); ?>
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
