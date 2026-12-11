<?php
/**
 * Template part for displaying pt-team-member posts, on both the single
 * and archive views.
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mednex_designation    = get_post_meta( get_the_ID(), 'mednex_team_designation', true );
$mednex_phone          = get_post_meta( get_the_ID(), 'mednex_team_phone', true );
$mednex_email          = get_post_meta( get_the_ID(), 'mednex_team_email', true );
$mednex_specialization = get_post_meta( get_the_ID(), 'mednex_team_specialization', true );
$mednex_experience     = get_post_meta( get_the_ID(), 'mednex_team_experience', true );
$mednex_description    = get_post_meta( get_the_ID(), 'mednex_team_description', true );

$mednex_socials = array();

foreach ( mednex_get_team_social_platforms() as $mednex_platform => $mednex_label ) {
	$mednex_url = get_post_meta( get_the_ID(), 'mednex_team_social_' . $mednex_platform, true );

	if ( $mednex_url ) {
		$mednex_socials[ $mednex_platform ] = array(
			'label' => $mednex_label,
			'url'   => $mednex_url,
		);
	}
}
?>

<?php if ( is_singular( 'pt-team-member' ) ) : ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'mednex-team-single' ); ?>>
		<div class="mednex-team-single-header row">
			<div class="col-md-12 col-lg-6 col-xl-4 pt-sticky-sidebar">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mednex-team-single-photo">
						<?php the_post_thumbnail( 'full' ); ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="col-md-12 col-lg-6 col-xl-8 pt-right-area">
				<div class="mednex-team-single-header-content">
					<div class="mednex-team-single-intro">
						<?php if ( $mednex_designation ) : ?>
							<div class="mednex-team-single-designation"><?php echo esc_html( $mednex_designation ); ?></div>
						<?php endif; ?>						
						<?php the_title( '<h1 class="mednex-team-single-name">', '</h1>' ); ?>

						<?php if ( $mednex_description ) : ?>
							<p class="mednex-team-single-description"><?php echo esc_html( $mednex_description ); ?></p>
						<?php endif; ?>
						
						<?php if ( $mednex_phone || $mednex_email || $mednex_specialization || $mednex_experience ) : ?>
							<ul class="mednex-team-single-meta">
								<?php if ( $mednex_phone ) : ?>
									<li>
										<span class="mednex-team-single-meta-label"><?php esc_html_e( 'Phone', 'mednex' ); ?></span>
										<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $mednex_phone ) ); ?>"><?php echo esc_html( $mednex_phone ); ?></a>
									</li>
								<?php endif; ?>
								<?php if ( $mednex_email ) : ?>
									<li>
										<span class="mednex-team-single-meta-label"><?php esc_html_e( 'Email', 'mednex' ); ?></span>
										<a href="mailto:<?php echo esc_attr( $mednex_email ); ?>"><?php echo esc_html( $mednex_email ); ?></a>
									</li>
								<?php endif; ?>
								<?php if ( $mednex_specialization ) : ?>
									<li>
										<span class="mednex-team-single-meta-label"><?php esc_html_e( 'Specialization', 'mednex' ); ?></span>
										<?php echo esc_html( $mednex_specialization ); ?>
									</li>
								<?php endif; ?>
								<?php if ( $mednex_experience ) : ?>
									<li>
										<span class="mednex-team-single-meta-label"><?php esc_html_e( 'Experience', 'mednex' ); ?></span>
										<?php echo esc_html( $mednex_experience ); ?>
									</li>
								<?php endif; ?>
							</ul>
						<?php endif; ?>

						<?php if ( ! empty( $mednex_socials ) ) : ?>
							<div class="mednex-team-single-social">
								<?php foreach ( $mednex_socials as $mednex_platform => $mednex_social ) : ?>
									<a class="mednex-team-single-social-link mednex-team-single-social-<?php echo esc_attr( $mednex_platform ); ?>" href="<?php echo esc_url( $mednex_social['url'] ); ?>" target="_blank" rel="noopener nofollow">
										<?php echo esc_html( $mednex_social['label'] ); ?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( get_the_content() ) : ?>
					<div class="mednex-team-single-content entry-content">
						<?php the_content(); ?>
					</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</article>

<?php else : ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'mednex-team-archive-card' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<a class="mednex-team-archive-photo" href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail( 'medium' ); ?>
			</a>
		<?php endif; ?>

		<h2 class="mednex-team-archive-name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

		<?php if ( $mednex_designation ) : ?>
			<div class="mednex-team-archive-designation"><?php echo esc_html( $mednex_designation ); ?></div>
		<?php endif; ?>

		<?php if ( has_excerpt() ) : ?>
			<div class="mednex-team-archive-bio"><?php the_excerpt(); ?></div>
		<?php endif; ?>

		<?php if ( ! empty( $mednex_socials ) ) : ?>
			<div class="mednex-team-archive-social">
				<?php foreach ( $mednex_socials as $mednex_platform => $mednex_social ) : ?>
					<a class="mednex-team-archive-social-link mednex-team-archive-social-<?php echo esc_attr( $mednex_platform ); ?>" href="<?php echo esc_url( $mednex_social['url'] ); ?>" target="_blank" rel="noopener nofollow">
						<?php echo esc_html( $mednex_social['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</article>

<?php endif; ?>
