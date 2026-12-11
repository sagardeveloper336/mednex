<?php
/**
 * Team Carousel — Style 1 (Cards).
 *
 * @var array $data {
 *     @type string $widget_id      Elementor widget instance ID.
 *     @type bool   $show_header    Whether to render the eyebrow/heading.
 *     @type string $eyebrow        Eyebrow text.
 *     @type string $heading        Heading text.
 *     @type string $desc           Description text.
 *     @type array  $items          Sanitized team member items (see mednex_sanitize_team_post_item()).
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
<div class="mednex-team-carousel mednex-team-style-1">
	<?php if ( $data['show_header'] && ( $data['eyebrow'] || $data['heading'] || $data['desc'] ) ) : ?>
		<div class="mednex-team-header">
			<?php if ( $data['eyebrow'] ) : ?>
				<span class="mednex-team-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></span>
			<?php endif; ?>
			<?php if ( $data['heading'] ) : ?>
				<h2 class="mednex-team-heading <?php echo esc_attr( mednex_heading_animation_class( $data['heading_animation'] ) ); ?>"><?php echo esc_html( $data['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( $data['desc'] ) : ?>
				<div class="mednex-team-desc"><?php echo pt_esc_kses( $data['desc'] ); ?></div>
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
		<div class="team-grid" style="--mednex-columns: <?php echo esc_attr( $data['columns'] ); ?>; --mednex-columns-tablet: <?php echo esc_attr( $data['columns_tablet'] ); ?>; --mednex-columns-mobile: <?php echo esc_attr( $data['columns_mobile'] ); ?>;">
	<?php endif; ?>

				<?php foreach ( $data['items'] as $item ) : ?>
					<div class="<?php echo esc_attr( $is_carousel ? 'swiper-slide' : 'team-grid-item' ); ?>">
						<div class="mednex-team-card">
							<?php if ( $item['image_url'] ) : ?>
								<a class="mednex-team-photo" href="<?php echo esc_url( $item['permalink'] ); ?>">
									<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['image_alt'] ); ?>" loading="lazy" />
								</a>
							<?php endif; ?>

							<?php if ( $item['name'] ) : ?>
								<h3 class="mednex-team-name">
									<a href="<?php echo esc_url( $item['permalink'] ); ?>"><?php echo esc_html( $item['name'] ); ?></a>
								</h3>
							<?php endif; ?>

							<?php if ( $item['role'] ) : ?>
								<div class="mednex-team-role"><?php echo esc_html( $item['role'] ); ?></div>
							<?php endif; ?>

							<?php if ( $item['bio'] ) : ?>
								<div class="mednex-team-bio"><?php echo pt_esc_kses( $item['bio'] ); ?></div>
							<?php endif; ?>

							<?php if ( ! empty( $item['socials'] ) ) : ?>
								<div class="mednex-team-social">
									<?php foreach ( $item['socials'] as $platform => $url ) : ?>
										<a class="mednex-team-social-link mednex-team-social-<?php echo esc_attr( $platform ); ?>" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener nofollow">
											<?php echo esc_html( ucfirst( $platform ) ); ?>
										</a>
									<?php endforeach; ?>
								</div>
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
