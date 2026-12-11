<?php
/**
 * Elementor Widget: Header/Footer Navigation Menu (desktop)
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_HF_Navigation extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_hf_navigation'; }
	public function get_title()      { return esc_html__( 'Navigation Menu', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-header-footer-elements' ); }
	public function get_keywords()   { return array( 'menu', 'nav', 'navigation', 'header' ); }
	public function get_style_depends()  { return array( 'mednex-header-footer', 'mednex-header-footer-responsive' ); }
	public function get_script_depends() { return array( 'mednex-header-footer' ); }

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
			'section_navigation',
			array(
				'label' => esc_html__( 'Navigation Menu', 'mednex' ),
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

		$this->add_responsive_control(
			'alignment',
			array(
				'label'     => esc_html__( 'Alignment', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'mednex' ),
						'icon'  => 'eicon-h-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'mednex' ),
						'icon'  => 'eicon-h-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'mednex' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default'   => 'right',
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-nav-wrapper' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_menu',
			array(
				'label' => esc_html__( 'Menu', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'menu_typography',
				'label'    => esc_html__( 'Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-hf-nav > ul > li > a',
			)
		);

		$this->add_control(
			'menu_color',
			array(
				'label'     => esc_html__( 'Link Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-nav > ul > li > a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'menu_hover_color',
			array(
				'label'     => esc_html__( 'Hover / Active Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-nav > ul > li > a:hover,
					{{WRAPPER}} .mednex-hf-nav > ul > li.current-menu-item > a,
					{{WRAPPER}} .mednex-hf-nav > ul > li.current-menu-ancestor > a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dropdown_bg_color',
			array(
				'label'     => esc_html__( 'Dropdown Background', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-nav .sub-menu' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dropdown_color',
			array(
				'label'     => esc_html__( 'Dropdown Link Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-nav .sub-menu a' => 'color: {{VALUE}};',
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

		$panel_id = 'pt_nav-panel-' . esc_attr( $this->get_id() );

		echo '<div class="mednex-hf-nav-wrapper">';

		?>
		<button type="button" class="pt_nav-toggle" aria-controls="<?php echo esc_attr( $panel_id ); ?>" aria-expanded="false">
			<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'mednex' ); ?></span>
			<span class="pt_nav-toggle-bar"></span>
			<span class="pt_nav-toggle-bar"></span>
			<span class="pt_nav-toggle-bar"></span>
		</button>
		<?php

		wp_nav_menu(
			array(
				'theme_location'  => $location,
				'menu_id'         => 'mednex-hf-menu-' . esc_attr( $this->get_id() ),
				'menu_class'      => 'mednex-hf-nav-menu',
				'container'       => 'nav',
				'container_class' => 'mednex-hf-nav',
				'container_id'    => $panel_id,
				'fallback_cb'     => false,
			)
		);

		?>
		<button type="button" class="pt_nav-close">
			<span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'mednex' ); ?></span>
			&times;
		</button>
		<div class="pt_nav-overlay"></div>
		<?php

		echo '</div>';
	}
}
