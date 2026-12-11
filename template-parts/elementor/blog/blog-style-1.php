<?php
/**
 * Blog Carousel — Style 1 (Image Cards).
 *
 * @var array $data {
 *     @type string $widget_id      Elementor widget instance ID.
 *     @type bool   $show_header    Whether to render the eyebrow/heading.
 *     @type string $eyebrow        Eyebrow text.
 *     @type string $heading_animation Heading animation style ('1'-'6', see mednex_heading_animation_class()).
 *     @type string $heading        Heading text.
 *     @type string $desc           Description text.
 *     @type array  $items          Sanitized post items (see mednex_sanitize_post_item()).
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
<div class="mednex-blog-carousel mednex-blog-style-1">
	<?php if ( $data['show_header'] && ( $data['eyebrow'] || $data['heading'] || $data['desc'] ) ) : ?>
		<div class="mednex-blog-header">
			<?php if ( $data['eyebrow'] ) : ?>
				<span class="mednex-blog-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></span>
			<?php endif; ?>
			<?php if ( $data['heading'] ) : ?>
				<h2 class="mednex-blog-heading <?php echo esc_attr( mednex_heading_animation_class( $data['heading_animation'] ) ); ?>"><?php echo esc_html( $data['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( $data['desc'] ) : ?>
				<div class="mednex-blog-desc"><?php echo pt_esc_kses( $data['desc'] ); ?></div>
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
		<div class="blog-grid" style="--mednex-columns: <?php echo esc_attr( $data['columns'] ); ?>; --mednex-columns-tablet: <?php echo esc_attr( $data['columns_tablet'] ); ?>; --mednex-columns-mobile: <?php echo esc_attr( $data['columns_mobile'] ); ?>;">
	<?php endif; ?>

				<?php foreach ( $data['items'] as $item ) : ?>
					<div class="<?php echo esc_attr( $is_carousel ? 'swiper-slide' : 'blog-grid-item' ); ?>">
						<div class="mednex-blog-card">
							<a class="mednex-blog-thumb" href="<?php echo esc_url( $item['permalink'] ); ?>">
								<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['image_alt'] ); ?>" loading="lazy" />
							</a>
							<div class="mednex-blog-info">
								<div class="mednex-blog-meta">
									<?php if ( ! empty( $item['categories'] ) ) : ?>
										<span class="mednex-blog-category">
											<?php foreach ( $item['categories'] as $index => $category ) : ?>
												<?php if ( 0 < $index ) : ?><?php echo esc_html( ', ' ); ?><?php endif; ?>
												<a href="<?php echo esc_url( $category['link'] ); ?>"><?php echo esc_html( $category['name'] ); ?></a>
											<?php endforeach; ?>
										</span>
									<?php endif; ?>
									<?php if ( $item['date'] ) : ?>
										<span class="mednex-blog-date"><?php echo esc_html( $item['date'] ); ?></span>
									<?php endif; ?>
								</div>
								<h3 class="mednex-blog-title">
									<a href="<?php echo esc_url( $item['permalink'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
								</h3>
								<?php if ( $item['excerpt'] ) : ?>
									<div class="mednex-blog-excerpt"><?php echo pt_esc_kses( $item['excerpt'] ); ?></div>
								<?php endif; ?>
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
