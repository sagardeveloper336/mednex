<?php
/**
 * Spinner — Style 1.
 *
 * @var array $data {
 *     @type string $widget_id     Elementor widget instance ID.
 *     @type array  $icon          Elementor icon control value (value/library), empty if none.
 *     @type string $circular_text Rotating text, already repeated/joined with its separator.
 *     @type string $link_type     'none', 'link' or 'video'.
 *     @type string $url           Link URL (already esc_url()'d), empty renders a <div> instead of <a>.
 *     @type string $target        Link target attribute ("_blank" or "").
 *     @type string $rel           Link rel attribute.
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$has_icon  = ! empty( $data['icon']['value'] );
$has_link  = 'none' !== $data['link_type'] && $data['url'];
$tag       = $has_link ? 'a' : 'div';
$path_id   = 'mednex-spinner-path-' . $data['widget_id'];
?>
<div class="mednex-spinner mednex-spinner-style-1">
	<<?php echo tag_escape( $tag ); ?>
		class="mednex-spinner-box<?php echo 'video' === $data['link_type'] ? ' mednex-spinner-video' : ''; ?>"
		<?php if ( $has_link ) : ?>
			href="<?php echo esc_url( $data['url'] ); ?>"
			<?php if ( $data['target'] ) : ?>target="<?php echo esc_attr( $data['target'] ); ?>"<?php endif; ?>
			<?php if ( $data['rel'] || '_blank' === $data['target'] ) : ?>rel="<?php echo esc_attr( trim( $data['rel'] . ' noopener' ) ); ?>"<?php endif; ?>
		<?php endif; ?>
	>
		<?php if ( $has_icon ) : ?>
			<span class="mednex-spinner-icon">
				<?php \Elementor\Icons_Manager::render_icon( $data['icon'], array( 'aria-hidden' => 'true' ) ); ?>
			</span>
		<?php endif; ?>

		<?php if ( $data['circular_text'] ) : ?>
			<svg class="mednex-spinner-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">
				<defs>
					<path id="<?php echo esc_attr( $path_id ); ?>" d="M0,100a100,100 0 1,0 200,0a100,100 0 1,0 -200,0"></path>
				</defs>
				<text class="mednex-spinner-text">
					<textPath startOffset="0" xlink:href="#<?php echo esc_attr( $path_id ); ?>"><?php echo esc_html( $data['circular_text'] ); ?></textPath>
				</text>
			</svg>
		<?php endif; ?>
	</<?php echo tag_escape( $tag ); ?>>
</div>
