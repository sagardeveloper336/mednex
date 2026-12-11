<?php
/**
 * Pricing Table — Style 1 (Cards).
 *
 * @var array $data {
 *     @type string $widget_id      Elementor widget instance ID.
 *     @type bool   $show_header    Whether to render the eyebrow/heading.
 *     @type string $eyebrow        Eyebrow text.
 *     @type string $heading        Heading text.
 *     @type string $desc           Description text.
 *     @type array  $plans          Sanitized plans (see mednex_sanitize_pricing_plan_item()).
 *     @type string $heading_tag    Plan name HTML tag.
 *     @type int    $columns        Columns (desktop).
 *     @type int    $columns_tablet Columns (tablet).
 *     @type int    $columns_mobile Columns (mobile).
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$heading_tag = $data['heading_tag'];
?>
<div class="mednex-pricing-table mednex-pricing-table-style-1">
	<?php if ( $data['show_header'] && ( $data['eyebrow'] || $data['heading'] || $data['desc'] ) ) : ?>
		<div class="mednex-pricing-table-header">
			<?php if ( $data['eyebrow'] ) : ?>
				<span class="mednex-pricing-table-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></span>
			<?php endif; ?>
			<?php if ( $data['heading'] ) : ?>
				<h2 class="mednex-pricing-table-heading <?php echo esc_attr( mednex_heading_animation_class( $data['heading_animation'] ) ); ?>"><?php echo esc_html( $data['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( $data['desc'] ) : ?>
				<div class="mednex-pricing-table-desc"><?php echo pt_esc_kses( $data['desc'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="pricing-grid" style="--mednex-columns: <?php echo esc_attr( $data['columns'] ); ?>; --mednex-columns-tablet: <?php echo esc_attr( $data['columns_tablet'] ); ?>; --mednex-columns-mobile: <?php echo esc_attr( $data['columns_mobile'] ); ?>;">
		<?php foreach ( $data['plans'] as $plan ) : ?>
			<div class="pricing-grid-item">
				<div class="mednex-pricing-plan<?php echo esc_attr( $plan['is_featured'] ? ' is-featured' : '' ); ?>">
					<?php if ( $plan['is_featured'] && $plan['featured_text'] ) : ?>
						<span class="mednex-pricing-plan-badge"><?php echo esc_html( $plan['featured_text'] ); ?></span>
					<?php endif; ?>

					<?php if ( $plan['heading'] ) : ?>
						<<?php echo tag_escape( $heading_tag ); ?> class="mednex-pricing-plan-heading"><?php echo esc_html( $plan['heading'] ); ?></<?php echo tag_escape( $heading_tag ); ?>>
					<?php endif; ?>

					<?php if ( $plan['desc'] ) : ?>
						<div class="mednex-pricing-plan-desc"><?php echo esc_html( $plan['desc'] ); ?></div>
					<?php endif; ?>

					<div class="mednex-pricing-plan-price-wrap">
						<?php if ( $plan['currency_symbol'] && 'before' === $plan['currency_position'] ) : ?>
							<span class="mednex-pricing-plan-currency"><?php echo esc_html( $plan['currency_symbol'] ); ?></span>
						<?php endif; ?>
						<span class="mednex-pricing-plan-price"><?php echo esc_html( $plan['price'] ); ?></span>
						<?php if ( $plan['currency_symbol'] && 'after' === $plan['currency_position'] ) : ?>
							<span class="mednex-pricing-plan-currency"><?php echo esc_html( $plan['currency_symbol'] ); ?></span>
						<?php endif; ?>
						<?php if ( $plan['price_frequency'] ) : ?>
							<span class="mednex-pricing-plan-frequency"><?php echo esc_html( $plan['price_frequency'] ); ?></span>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $plan['features'] ) ) : ?>
						<ul class="mednex-pricing-plan-features">
							<?php foreach ( $plan['features'] as $feature ) : ?>
								<li class="mednex-pricing-plan-feature">
									<?php if ( ! empty( $feature['icon']['value'] ) ) : ?>
										<?php \Elementor\Icons_Manager::render_icon( $feature['icon'], array( 'aria-hidden' => 'true' ) ); ?>
									<?php endif; ?>
									<span><?php echo esc_html( $feature['text'] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( $plan['btn_text'] && $plan['btn_link'] ) : ?>
						<a
							class="mednex-pricing-plan-btn"
							href="<?php echo esc_url( $plan['btn_link'] ); ?>"
							<?php if ( $plan['btn_target'] ) : ?>target="<?php echo esc_attr( $plan['btn_target'] ); ?>"<?php endif; ?>
							<?php if ( $plan['btn_rel'] || '_blank' === $plan['btn_target'] ) : ?>rel="<?php echo esc_attr( trim( $plan['btn_rel'] . ' noopener' ) ); ?>"<?php endif; ?>
						>
							<?php echo esc_html( $plan['btn_text'] ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
