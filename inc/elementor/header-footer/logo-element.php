<?php
/**
 * Elementor Widget: Header/Footer Logo
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_HF_Logo extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_hf_logo'; }
	public function get_title()      { return esc_html__( 'Site Logo', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-header-footer-elements' ); }
	public function get_keywords()   { return array( 'logo', 'header', 'footer', 'branding' ); }
	public function get_style_depends() { return array( 'mednex-header-footer' ); }

	/**
	 * @return array<string,string>
	 */
	private function get_tag_options() {
		return array(
			'h1'   => 'H1',
			'h2'   => 'H2',
			'h3'   => 'H3',
			'div'  => 'DIV',
			'span' => 'SPAN',
		);
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_logo',
			array(
				'label' => esc_html__( 'Logo', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'source',
			array(
				'label'   => esc_html__( 'Logo Source', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'site_identity',
				'options' => array(
					'site_identity' => esc_html__( 'Site Identity Logo (Customizer)', 'mednex' ),
					'custom'        => esc_html__( 'Custom Image', 'mednex' ),
				),
			)
		);

		$this->add_control(
			'custom_logo',
			array(
				'label'     => esc_html__( 'Logo Image', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'default'   => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
				'condition' => array( 'source' => 'custom' ),
			)
		);

		$this->add_responsive_control(
			'logo_width',
			array(
				'label'      => esc_html__( 'Width', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 500,
					),
					'%'  => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 160,
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-hf-logo-img' => 'width: {{SIZE}}{{UNIT}}; height: auto;',
				),
			)
		);

		$this->add_control(
			'link',
			array(
				'label'        => esc_html__( 'Link to Homepage', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'seo_heading',
			array(
				'label'     => esc_html__( 'SEO', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'html_tag_home',
			array(
				'label'       => esc_html__( 'Wrapper Tag on Homepage', 'mednex' ),
				'description' => esc_html__( 'A page should only have one H1 — use a heading tag here and DIV/SPAN on inner pages.', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'h1',
				'options'     => $this->get_tag_options(),
			)
		);

		$this->add_control(
			'html_tag_inner',
			array(
				'label'   => esc_html__( 'Wrapper Tag on Other Pages', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'div',
				'options' => $this->get_tag_options(),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$logo_url = '';

		if ( 'custom' === $settings['source'] ) {
			$logo_url = ! empty( $settings['custom_logo']['url'] ) ? $settings['custom_logo']['url'] : '';
		} else {
			$custom_logo_id = get_theme_mod( 'custom_logo' );
			if ( $custom_logo_id ) {
				$image    = wp_get_attachment_image_src( $custom_logo_id, 'full' );
				$logo_url = $image ? $image[0] : '';
			}
		}

		if ( empty( $logo_url ) ) {
			return;
		}

		$tag_keys  = array_keys( $this->get_tag_options() );
		$tag_home  = in_array( $settings['html_tag_home'], $tag_keys, true ) ? $settings['html_tag_home'] : 'h1';
		$tag_inner = in_array( $settings['html_tag_inner'], $tag_keys, true ) ? $settings['html_tag_inner'] : 'div';
		$tag       = ( is_front_page() || is_home() ) ? $tag_home : $tag_inner;
		$has_link  = 'yes' === $settings['link'];

		printf( '<%1$s class="mednex-hf-logo">', esc_attr( $tag ) );

		if ( $has_link ) {
			printf( '<a class="mednex-hf-logo-link" href="%s">', esc_url( home_url( '/' ) ) );
		}

		printf(
			'<img class="mednex-hf-logo-img" src="%1$s" alt="%2$s" />',
			esc_url( $logo_url ),
			esc_attr( get_bloginfo( 'name' ) )
		);

		if ( $has_link ) {
			echo '</a>';
		}

		printf( '</%s>', esc_attr( $tag ) );
	}
}
