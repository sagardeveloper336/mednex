<?php
/**
 * Info Box — Style 1.
 *
 * @var array $data {
 *     @type string $widget_id      Elementor widget instance ID.
 *     @type string $icon_type      'icon', 'image', 'text' or 'none'.
 *     @type array  $icon           Elementor icon control value (icon_type 'icon').
 *     @type string $icon_image_url Image URL (icon_type 'image').
 *     @type string $icon_text      Text (icon_type 'text').
 *     @type string $title          Title text.
 *     @type string $title_tag      Title HTML tag.
 *     @type string $title_link     Title link URL.
 *     @type string $title_target   Title link target attribute.
 *     @type string $title_nofollow Title link rel attribute value.
 *     @type string $subtitle       Subtitle text.
 *     @type string $subtitle_tag   Subtitle HTML tag.
 *     @type string $desc           Description (allows basic HTML).
 *     @type bool   $show_button    Whether to render the button.
 *     @type string $btn_text       Button text.
 *     @type string $btn_link       Button link URL.
 *     @type string $btn_target     Button link target attribute.
 *     @type string $btn_nofollow   Button link rel attribute value.
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title_tag    = $data['title_tag'];
$subtitle_tag = $data['subtitle_tag'];
?>
<div class="mednex-info-box mednex-info-box-style-1">
	<?php if ( 'none' !== $data['icon_type'] ) : ?>
		<div class="mednex-info-box-icon">
			<?php if ( 'icon' === $data['icon_type'] && ! empty( $data['icon']['value'] ) ) : ?>
				<?php \Elementor\Icons_Manager::render_icon( $data['icon'], array( 'aria-hidden' => 'true' ) ); ?>
			<?php elseif ( 'image' === $data['icon_type'] && $data['icon_image_url'] ) : ?>
				<img src="<?php echo esc_url( $data['icon_image_url'] ); ?>" alt="<?php echo esc_attr( $data['title'] ); ?>" loading="lazy" />
			<?php elseif ( 'text' === $data['icon_type'] && $data['icon_text'] ) : ?>
				<span class="mednex-info-box-icon-text"><?php echo esc_html( $data['icon_text'] ); ?></span>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="mednex-info-box-content">
		<?php if ( $data['subtitle'] ) : ?>
			<<?php echo tag_escape( $subtitle_tag ); ?> class="mednex-info-box-subtitle"><?php echo esc_html( $data['subtitle'] ); ?></<?php echo tag_escape( $subtitle_tag ); ?>>
		<?php endif; ?>

		<?php if ( $data['title'] ) : ?>
			<<?php echo tag_escape( $title_tag ); ?> class="mednex-info-box-title">
				<?php if ( $data['title_link'] ) : ?>
					<a
						href="<?php echo esc_url( $data['title_link'] ); ?>"
						<?php if ( $data['title_target'] ) : ?>target="<?php echo esc_attr( $data['title_target'] ); ?>"<?php endif; ?>
						<?php if ( $data['title_nofollow'] || '_blank' === $data['title_target'] ) : ?>rel="<?php echo esc_attr( trim( $data['title_nofollow'] . ' noopener' ) ); ?>"<?php endif; ?>
					><?php echo esc_html( $data['title'] ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $data['title'] ); ?>
				<?php endif; ?>
			</<?php echo tag_escape( $title_tag ); ?>>
		<?php endif; ?>

		<?php if ( $data['desc'] ) : ?>
			<div class="mednex-info-box-desc"><?php echo pt_esc_kses( $data['desc'] ); ?></div>
		<?php endif; ?>

		<?php if ( $data['show_button'] && $data['btn_text'] && $data['btn_link'] ) : ?>
			<a
				class="mednex-info-box-btn"
				href="<?php echo esc_url( $data['btn_link'] ); ?>"
				<?php if ( $data['btn_target'] ) : ?>target="<?php echo esc_attr( $data['btn_target'] ); ?>"<?php endif; ?>
				<?php if ( $data['btn_nofollow'] || '_blank' === $data['btn_target'] ) : ?>rel="<?php echo esc_attr( trim( $data['btn_nofollow'] . ' noopener' ) ); ?>"<?php endif; ?>
			>
				<?php echo esc_html( $data['btn_text'] ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
