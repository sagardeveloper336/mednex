<?php
/**
 * Elementor Widget: Heading Section
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class PT_Widget_Heading_Section extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_heading_section'; }
	public function get_title()      { return esc_html__( 'Heading Section', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'heading', 'subheading', 'description', 'title', 'section title', 'section header' ); }

	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );

		add_action( 'elementor/frontend/before_enqueue_scripts', array( $this, 'register_styles' ) );
		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'register_styles' ) );
	}

	/**
	 * Register every style variant's stylesheet.
	 */
	public function register_styles() {
		$version = wp_get_theme()->get( 'Version' );

		foreach ( array_keys( $this->get_available_styles() ) as $style_key ) {
			wp_register_style(
				"mednex-heading-section-{$style_key}",
				get_template_directory_uri() . "/css/heading-section/heading-section-{$style_key}.css",
				array( 'mednex-core' ),
				$version
			);
		}
	}

	/**
	 * Only the CSS for the currently selected style is declared here, so
	 * Elementor enqueues just that one file wherever this widget is used.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		$style = 'style-1';

		// Elementor also calls this on each widget's bare prototype instance
		// (e.g. Widgets_Manager::enqueue_widgets_styles()), which has no ID and
		// no real element settings to read; only look up the style for a real,
		// placed element.
		if ( $this->get_id() ) {
			$settings = $this->get_settings_for_display();
			$style    = array_key_exists( $settings['style'] ?? '', $this->get_available_styles() ) ? $settings['style'] : 'style-1';
		}

		return array( "mednex-heading-section-{$style}" );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/heading-section/heading-section-{key}.php`
	 * and `css/heading-section/heading-section-{key}.css` exist.
	 *
	 * @return array<string,string>
	 */
	private function get_available_styles() {
		return array(
			'style-1' => esc_html__( 'Style 1', 'mednex' ),
		);
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_style_selector',
			array(
				'label' => esc_html__( 'Style', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'style',
			array(
				'label'   => esc_html__( 'Section Style', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => $this->get_available_styles(),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'subheading',
			array(
				'label'       => esc_html__( 'Subheading', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Why Choose Us', 'mednex' ),
				'placeholder' => esc_html__( 'Enter your subheading', 'mednex' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'heading_animation',
			array(
				'label'       => esc_html__( 'Heading Animation', 'mednex' ),
				'description' => esc_html__( 'Select Heading Text Animation show style.', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '1',
				'options'     => array(
					'1' => esc_html__( 'No animation', 'mednex' ),
					'2' => esc_html__( 'Animation Style 1', 'mednex' ),
					'3' => esc_html__( 'Animation Style 2', 'mednex' ),
					'4' => esc_html__( 'Animation Style 3', 'mednex' ),
					'5' => esc_html__( 'Animation Style 4', 'mednex' ),
					'6' => esc_html__( 'On Scroll Color Change', 'mednex' ),
				),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Section Heading Goes Here', 'mednex' ),
				'placeholder' => esc_html__( 'Enter your heading', 'mednex' ),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'       => esc_html__( 'Description', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Add a short description for this section here.', 'mednex' ),
				'placeholder' => esc_html__( 'Type your description here', 'mednex' ),
				'separator'   => 'before',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_alignment',
			array(
				'label' => esc_html__( 'Alignment', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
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
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .mednex-heading-section' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_tags',
			array(
				'label' => esc_html__( 'Tags for SEO', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => esc_html__( 'Heading Tag', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array(
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'span' => 'SPAN',
					'div'  => 'DIV',
				),
			)
		);

		$this->add_control(
			'subheading_tag',
			array(
				'label'   => esc_html__( 'Subheading Tag', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'span',
				'options' => array(
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'span' => 'SPAN',
					'div'  => 'DIV',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_subheading',
			array(
				'label' => esc_html__( 'Subheading', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'subheading_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-heading-section-subheading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'subheading_typography',
				'selector' => '{{WRAPPER}} .mednex-heading-section-subheading',
			)
		);

		$this->add_responsive_control(
			'subheading_spacing',
			array(
				'label'      => esc_html__( 'Spacing', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-heading-section-subheading' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_heading',
			array(
				'label' => esc_html__( 'Heading', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-heading-section-heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'selector' => '{{WRAPPER}} .mednex-heading-section-heading',
			)
		);

		$this->add_responsive_control(
			'heading_spacing',
			array(
				'label'      => esc_html__( 'Spacing', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-heading-section-heading' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_description',
			array(
				'label' => esc_html__( 'Description', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-heading-section-description' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'description_typography',
				'selector' => '{{WRAPPER}} .mednex-heading-section-description',
			)
		);

		$this->add_responsive_control(
			'description_max_width',
			array(
				'label'      => esc_html__( 'Max Width', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 100,
						'max' => 1200,
					),
					'%'  => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-heading-section-description' => 'max-width: {{SIZE}}{{UNIT}}; margin-left: auto; margin-right: auto;',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * {@inheritDoc}
	 *
	 * Deliberately thin: sanitizes settings into a plain $data array and
	 * hands off to the template matching the selected style. No markup
	 * and no inline JavaScript are ever produced here.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$style = array_key_exists( $settings['style'] ?? '', $this->get_available_styles() ) ? $settings['style'] : 'style-1';

		$data = array(
			'widget_id'         => esc_attr( $this->get_id() ),
			'subheading'        => sanitize_text_field( $settings['subheading'] ),
			'subheading_tag'    => in_array( $settings['subheading_tag'], array( 'h3', 'h4', 'h5', 'h6', 'span', 'div' ), true ) ? $settings['subheading_tag'] : 'span',
			'heading_animation' => sanitize_key( $settings['heading_animation'] ),
			'heading'           => pt_esc_kses( $settings['heading'] ),
			'heading_tag'       => in_array( $settings['heading_tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'span', 'div' ), true ) ? $settings['heading_tag'] : 'h2',
			'description'       => pt_esc_kses( $settings['description'] ),
		);

		mednex_render_elementor_template( "heading-section/heading-section-{$style}", $data );
	}
}
