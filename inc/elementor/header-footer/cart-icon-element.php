<?php
/**
 * Elementor Widget: Header/Footer Cart Icon
 *
 * Only registered when WooCommerce is active — see
 * inc/elementor/header-footer-widget-loader.php.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_HF_Cart_Icon extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_hf_cart_icon'; }
	public function get_title()      { return esc_html__( 'Cart Icon', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-header-footer-elements' ); }
	public function get_keywords()   { return array( 'cart', 'woocommerce', 'shop', 'header' ); }
	public function get_style_depends() { return array( 'mednex-header-footer' ); }

	protected function register_controls() {

		$this->start_controls_section(
			'section_cart',
			array(
				'label' => esc_html__( 'Cart Icon', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_total',
			array(
				'label'        => esc_html__( 'Show Cart Total', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_cart',
			array(
				'label' => esc_html__( 'Icon', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-cart-link' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		if ( ! class_exists( 'WooCommerce' ) || null === WC()->cart ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				esc_html_e( 'WooCommerce is not active.', 'mednex' );
			}
			return;
		}

		$settings = $this->get_settings_for_display();
		?>
		<div class="mednex-hf-cart">
			<a class="mednex-hf-cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
				<span class="mednex-hf-cart-icon" aria-hidden="true"></span>
				<span class="mednex-hf-cart-count"><?php echo absint( WC()->cart->get_cart_contents_count() ); ?></span>
				<?php if ( 'yes' === $settings['show_total'] ) : ?>
					<span class="mednex-hf-cart-total"><?php echo pt_esc_kses( WC()->cart->get_cart_total() ); ?></span>
				<?php endif; ?>
			</a>
		</div>
		<?php
	}
}
