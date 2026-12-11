<?php
/**
 * Template part for displaying pt-portfolio posts, on both the single
 * and archive views.
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mednex_portfolio_date    = get_post_meta( get_the_ID(), 'mednex_portfolio_date', true );
$mednex_portfolio_client  = get_post_meta( get_the_ID(), 'mednex_portfolio_client', true );
$mednex_portfolio_address = get_post_meta( get_the_ID(), 'mednex_portfolio_address', true );

$mednex_portfolio_date_display = $mednex_portfolio_date ? date_i18n( get_option( 'date_format' ), strtotime( $mednex_portfolio_date ) ) : '';

$mednex_portfolio_categories = array();
$mednex_portfolio_terms      = wp_get_post_terms( get_the_ID(), 'pt-portfolio-category' );

foreach ( is_wp_error( $mednex_portfolio_terms ) ? array() : $mednex_portfolio_terms as $mednex_term ) {
	$mednex_portfolio_categories[] = array(
		'name' => $mednex_term->name,
		'link' => get_term_link( $mednex_term ),
	);
}
?>

<?php if ( is_singular( 'pt-portfolio' ) ) : ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'mednex-portfolio-single' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="mednex-portfolio-single-thumb">
				<?php the_post_thumbnail( 'large' ); ?>
			</div>
		<?php endif; ?>

		<div class="mednex-portfolio-single-header">
			<?php if ( ! empty( $mednex_portfolio_categories ) || $mednex_portfolio_date_display || $mednex_portfolio_client || $mednex_portfolio_address ) : ?>
				<ul class="mednex-portfolio-single-meta">
					<?php if ( ! empty( $mednex_portfolio_categories ) ) : ?>
						<li>
							<span class="mednex-portfolio-single-meta-label"><?php esc_html_e( 'Category', 'mednex' ); ?></span>
							<?php foreach ( $mednex_portfolio_categories as $mednex_index => $mednex_category ) : ?>
								<?php if ( 0 < $mednex_index ) : ?><?php echo esc_html( ', ' ); ?><?php endif; ?>
								<a href="<?php echo esc_url( $mednex_category['link'] ); ?>"><?php echo esc_html( $mednex_category['name'] ); ?></a>
							<?php endforeach; ?>
						</li>
					<?php endif; ?>
					<?php if ( $mednex_portfolio_date_display ) : ?>
						<li>
							<span class="mednex-portfolio-single-meta-label"><?php esc_html_e( 'Date', 'mednex' ); ?></span>
							<?php echo esc_html( $mednex_portfolio_date_display ); ?>
						</li>
					<?php endif; ?>
					<?php if ( $mednex_portfolio_client ) : ?>
						<li>
							<span class="mednex-portfolio-single-meta-label"><?php esc_html_e( 'Client', 'mednex' ); ?></span>
							<?php echo esc_html( $mednex_portfolio_client ); ?>
						</li>
					<?php endif; ?>
					<?php if ( $mednex_portfolio_address ) : ?>
						<li>
							<span class="mednex-portfolio-single-meta-label"><?php esc_html_e( 'Address', 'mednex' ); ?></span>
							<?php echo esc_html( $mednex_portfolio_address ); ?>
						</li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ( get_the_content() ) : ?>
			<div class="mednex-portfolio-single-content entry-content">
				<?php the_content(); ?>
			</div>
		<?php endif; ?>
	</article>

<?php else : ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'mednex-portfolio-archive-card' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<a class="mednex-portfolio-archive-thumb" href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail( 'medium_large' ); ?>
			</a>
		<?php endif; ?>

		<div class="mednex-portfolio-archive-info">
			<?php if ( ! empty( $mednex_portfolio_categories ) ) : ?>
				<span class="mednex-portfolio-archive-category">
					<?php foreach ( $mednex_portfolio_categories as $mednex_index => $mednex_category ) : ?>
						<?php if ( 0 < $mednex_index ) : ?><?php echo esc_html( ', ' ); ?><?php endif; ?>
						<a href="<?php echo esc_url( $mednex_category['link'] ); ?>"><?php echo esc_html( $mednex_category['name'] ); ?></a>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>

			<h2 class="mednex-portfolio-archive-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

			<?php if ( $mednex_portfolio_date_display || $mednex_portfolio_client ) : ?>
				<div class="mednex-portfolio-archive-meta">
					<?php if ( $mednex_portfolio_date_display ) : ?>
						<span class="mednex-portfolio-archive-date"><?php echo esc_html( $mednex_portfolio_date_display ); ?></span>
					<?php endif; ?>
					<?php if ( $mednex_portfolio_client ) : ?>
						<span class="mednex-portfolio-archive-client"><?php echo esc_html( $mednex_portfolio_client ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</article>

<?php endif; ?>
