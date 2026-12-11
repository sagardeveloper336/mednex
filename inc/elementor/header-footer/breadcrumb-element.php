<?php
/**
 * Elementor Widget: Header/Footer Breadcrumb
 *
 * Defers to Yoast SEO / All in One SEO / Breadcrumb NavXT when active
 * (matching whichever SEO plugin the site already uses for its breadcrumb
 * trail); otherwise falls back to a simple built-in trail.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_HF_Breadcrumb extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_hf_breadcrumb'; }
	public function get_title()      { return esc_html__( 'Breadcrumb', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-header-footer-elements' ); }
	public function get_keywords()   { return array( 'breadcrumb', 'trail', 'navigation', 'header' ); }
	public function get_style_depends() { return array( 'mednex-header-footer' ); }

	/**
	 * @return array<string,string>
	 */
	private function get_source_options() {
		$options = array( 'built_in' => esc_html__( 'Built-in Trail', 'mednex' ) );

		if ( function_exists( 'yoast_breadcrumb' ) ) {
			$options['yoast'] = esc_html__( 'Yoast SEO Breadcrumb', 'mednex' );
		}

		if ( function_exists( 'aioseo_breadcrumbs' ) ) {
			$options['aioseo'] = esc_html__( 'All in One SEO Breadcrumb', 'mednex' );
		}

		if ( function_exists( 'bcn_display' ) ) {
			$options['breadcrumb_navxt'] = esc_html__( 'Breadcrumb NavXT', 'mednex' );
		}

		return $options;
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_breadcrumb',
			array(
				'label' => esc_html__( 'Breadcrumb', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'source',
			array(
				'label'   => esc_html__( 'Source', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'built_in',
				'options' => $this->get_source_options(),
			)
		);

		$this->add_control(
			'home_label',
			array(
				'label'     => esc_html__( 'Home Label', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Home', 'mednex' ),
				'condition' => array( 'source' => 'built_in' ),
			)
		);

		$this->add_control(
			'separator',
			array(
				'label'     => esc_html__( 'Separator', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => '/',
				'condition' => array( 'source' => 'built_in' ),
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
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'mednex' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'mednex' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-breadcrumb' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_breadcrumb',
			array(
				'label' => esc_html__( 'Breadcrumb', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'breadcrumb_typography',
				'selector' => '{{WRAPPER}} .mednex-hf-breadcrumb',
			)
		);

		$this->add_control(
			'link_color',
			array(
				'label'     => esc_html__( 'Link Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-breadcrumb a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'current_color',
			array(
				'label'     => esc_html__( 'Current Page Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-breadcrumb-current' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * The theme's own fallback trail: Home > Archive/Category > Current.
	 */
	private function render_built_in_trail( $settings ) {
		$separator  = ! empty( $settings['separator'] ) ? sanitize_text_field( $settings['separator'] ) : '/';
		$home_label = ! empty( $settings['home_label'] ) ? sanitize_text_field( $settings['home_label'] ) : esc_html__( 'Home', 'mednex' );

		mednex_render_breadcrumb_trail( $home_label, $separator );
	}

	protected function render() {
		if ( is_front_page() ) {
			return;
		}

		$settings = $this->get_settings_for_display();
		$source   = $settings['source'];

		echo '<div class="mednex-hf-breadcrumb">';

		if ( 'yoast' === $source && function_exists( 'yoast_breadcrumb' ) ) {
			yoast_breadcrumb( '<p class="mednex-hf-breadcrumb-inner">', '</p>' );
		} elseif ( 'aioseo' === $source && function_exists( 'aioseo_breadcrumbs' ) ) {
			aioseo_breadcrumbs();
		} elseif ( 'breadcrumb_navxt' === $source && function_exists( 'bcn_display' ) ) {
			bcn_display();
		} else {
			$this->render_built_in_trail( $settings );
		}

		echo '</div>';
	}
}
