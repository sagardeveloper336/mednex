<?php
/**
 * Elementor Widget: Header/Footer Mobile Menu
 *
 * Renders a burger toggle plus an off-canvas panel. Toggle behavior lives in
 * js/header-footer.js — this widget only outputs markup and data.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_HF_Mobile_Menu extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_hf_mobile_menu'; }
	public function get_title()      { return esc_html__( 'Mobile Menu', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-header-footer-elements' ); }
	public function get_keywords()   { return array( 'menu', 'mobile', 'burger', 'offcanvas', 'header' ); }

	public function get_script_depends() { return array( 'mednex-header-footer' ); }
	public function get_style_depends()  { return array( 'mednex-header-footer', 'mednex-header-footer-responsive' ); }

	/**
	 * @return array<string,string>
	 */
	private function get_menu_options() {
		$options = array( '' => esc_html__( '— Select a Menu —', 'mednex' ) );

		foreach ( get_registered_nav_menus() as $location_slug => $location_name ) {
			$options[ $location_slug ] = $location_name;
		}

		return $options;
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_mobile_menu',
			array(
				'label' => esc_html__( 'Mobile Menu', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'menu_location',
			array(
				'label'       => esc_html__( 'Menu', 'mednex' ),
				'description' => sprintf(
					/* translators: 1: opening <a> tag, 2: closing </a> tag. */
					esc_html__( 'Manage menus under %1$sAppearance > Menus%2$s.', 'mednex' ),
					'<a target="_blank" href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">',
					'</a>'
				),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'options'     => $this->get_menu_options(),
				'default'     => 'menu-1',
			)
		);

		$this->add_control(
			'panel_position',
			array(
				'label'        => esc_html__( 'Panel Slides In From', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'right',
				'options'      => array(
					'right' => esc_html__( 'Right', 'mednex' ),
					'left'  => esc_html__( 'Left', 'mednex' ),
				),
				'prefix_class' => 'mednex-hf-mobile-menu-panel-',
			)
		);

		$this->add_control(
			'show_search',
			array(
				'label'        => esc_html__( 'Show Search in Panel', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'show_cart',
			array(
				'label'        => esc_html__( 'Show Cart Icon in Panel', 'mednex' ),
				'description'  => esc_html__( 'Only appears when WooCommerce is active.', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_toggle',
			array(
				'label' => esc_html__( 'Toggle Button', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'toggle_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-mobile-menu-toggle' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$location = trim( $settings['menu_location'] );

		if ( empty( $location ) || ! has_nav_menu( $location ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				esc_html_e( 'No menu assigned to this location yet.', 'mednex' );
			}
			return;
		}

		$panel_id    = 'mednex-hf-mobile-panel-' . esc_attr( $this->get_id() );
		$show_search = 'yes' === $settings['show_search'];
		$show_cart   = 'yes' === $settings['show_cart'] && class_exists( 'WooCommerce' ) && null !== WC()->cart;
		?>
		<div class="mednex-hf-mobile-menu">
			<button type="button" class="mednex-hf-mobile-menu-toggle" aria-controls="<?php echo esc_attr( $panel_id ); ?>" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'mednex' ); ?></span>
				<span class="mednex-hf-burger-line"></span>
				<span class="mednex-hf-burger-line"></span>
				<span class="mednex-hf-burger-line"></span>
			</button>

			<div id="<?php echo esc_attr( $panel_id ); ?>" class="mednex-hf-mobile-menu-panel">
				<div class="mednex-hf-mobile-menu-panel-header">
					<?php if ( $show_search ) : ?>
						<div class="mednex-hf-mobile-menu-search"><?php get_search_form(); ?></div>
					<?php endif; ?>
					<button type="button" class="mednex-hf-mobile-menu-close">
						<span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'mednex' ); ?></span>
						&times;
					</button>
				</div>

				<?php
				wp_nav_menu(
					array(
						'theme_location'  => $location,
						'menu_id'         => 'mednex-hf-mobile-menu-' . esc_attr( $this->get_id() ),
						'menu_class'      => 'mednex-hf-mobile-menu-list',
						'container'       => 'nav',
						'container_class' => 'mednex-hf-mobile-menu-nav',
						'fallback_cb'     => false,
					)
				);
				?>

				<?php if ( $show_cart ) : ?>
					<div class="mednex-hf-mobile-menu-cart">
						<a href="<?php echo esc_url( wc_get_cart_url() ); ?>">
							<?php
							printf(
								/* translators: %d: number of items in the cart. */
								esc_html__( 'Cart (%d)', 'mednex' ),
								absint( WC()->cart->get_cart_contents_count() )
							);
							?>
						</a>
					</div>
				<?php endif; ?>
			</div><!-- .mednex-hf-mobile-menu-panel -->

			<div class="mednex-hf-mobile-menu-overlay"></div>
		</div><!-- .mednex-hf-mobile-menu -->
		<?php
	}
}
