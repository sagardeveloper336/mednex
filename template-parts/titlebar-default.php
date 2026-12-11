<?php
/**
 * Default titlebar markup — used in header.php whenever there's no
 * Elementor titlebar template to display (PT Theme Core plugin inactive,
 * or active with no titlebar template assigned).
 *
 * @package mednex
 */

$mednex_titlebar_data = mednex_get_titlebar_data();
?>
<div class="mednex-hf-page-title-wrapper">
	<?php if ( ! empty( $mednex_titlebar_data['title'] ) ) : ?>
		<h1 class="mednex-hf-page-title-text"><?php echo esc_html( $mednex_titlebar_data['title'] ); ?></h1>
	<?php endif; ?>
	<?php if ( ! empty( $mednex_titlebar_data['subtitle'] ) ) : ?>
		<span class="mednex-hf-page-subtitle-text"><?php echo esc_html( $mednex_titlebar_data['subtitle'] ); ?></span>
	<?php endif; ?>
</div><!-- .mednex-hf-page-title-wrapper -->

<?php if ( is_front_page() ) : ?>
	<?php $mednex_titlebar_tagline = get_bloginfo( 'description', 'display' ); ?>
	<?php if ( $mednex_titlebar_tagline ) : ?>
		<div class="mednex-hf-breadcrumb">
			<span class="mednex-hf-breadcrumb-current"><?php echo esc_html( $mednex_titlebar_tagline ); ?></span>
		</div><!-- .mednex-hf-breadcrumb -->
	<?php endif; ?>
<?php else : ?>
	<div class="mednex-hf-breadcrumb">
		<?php mednex_render_breadcrumb_trail(); ?>
	</div><!-- .mednex-hf-breadcrumb -->
<?php endif; ?>
