<?php
/**
 * Elementor Widget: Counter (Facts in Digits)
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class PT_Widget_Counter extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_counter'; }
	public function get_title()      { return esc_html__( 'Counter', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'counter', 'number', 'fact', 'digit', 'circle progress' ); }

	public function get_script_depends() { return array( 'mednex-core' ); }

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
				"mednex-counter-{$style_key}",
				get_template_directory_uri() . "/css/counter/counter-{$style_key}.css",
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
			$style    = array_key_exists( $settings['style'], $this->get_available_styles() ) ? $settings['style'] : 'style-1';
		}

		return array( "mednex-counter-{$style}" );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/counter/counter-{key}.php`
	 * and `css/counter/counter-{key}.css` exist.
	 *
	 * @return array<string,string>
	 */
	private function get_available_styles() {
		return array(
			'style-1' => esc_html__( 'Style 1 (Circle)', 'mednex' ),
			'style-2' => esc_html__( 'Style 2 (Simple)', 'mednex' ),
		);
	}

	/**
	 * Options shared by the prefix/suffix "text style" controls.
	 *
	 * @return array<string,string>
	 */
	private function get_text_style_options() {
		return array(
			'span' => esc_html__( 'Normal', 'mednex' ),
			'sup'  => esc_html__( 'Superscript', 'mednex' ),
			'sub'  => esc_html__( 'Subscript', 'mednex' ),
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
				'label'   => esc_html__( 'Counter Style', 'mednex' ),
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
			'title',
			array(
				'label'       => esc_html__( 'Title', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Satisfaction Rate', 'mednex' ),
				'placeholder' => esc_html__( 'Enter your title', 'mednex' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'description',
			array(
				'label'       => esc_html__( 'Description', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Experience seamless financial management with secure systems, intelligent.', 'mednex' ),
				'placeholder' => esc_html__( 'Enter your description', 'mednex' ),
				'condition'   => array( 'style' => 'style-2' ),
			)
		);

		$this->add_control(
			'number_from',
			array(
				'label'     => esc_html__( 'Count From', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'separator' => 'before',
				'default'   => 0,
			)
		);

		$this->add_control(
			'number_to',
			array(
				'label'   => esc_html__( 'Count To', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 80,
			)
		);

		$this->add_control(
			'duration',
			array(
				'label'       => esc_html__( 'Animation Duration (ms)', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 2000,
				'min'         => 200,
				'max'         => 10000,
				'step'        => 100,
				'description' => esc_html__( 'How long the count-up animation takes to run.', 'mednex' ),
			)
		);

		$this->add_control(
			'circle_max',
			array(
				'label'       => esc_html__( 'Circle Max Value', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 100,
				'min'         => 1,
				'description' => esc_html__( '"Count To" as a percentage of this value fills the circle. E.g. 80 out of 100 fills it 80%.', 'mednex' ),
				'condition'   => array( 'style' => 'style-1' ),
			)
		);

		$this->add_control(
			'prefix',
			array(
				'label'       => esc_html__( 'Prefix', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
				'placeholder' => esc_html__( 'e.g. $', 'mednex' ),
			)
		);

		$this->add_control(
			'prefix_style',
			array(
				'label'     => esc_html__( 'Prefix Style', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'span',
				'options'   => $this->get_text_style_options(),
				'condition' => array( 'prefix!' => '' ),
			)
		);

		$this->add_control(
			'suffix',
			array(
				'label'       => esc_html__( 'Suffix', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
				'default'     => esc_html__( '%', 'mednex' ),
				'placeholder' => esc_html__( 'e.g. %', 'mednex' ),
			)
		);

		$this->add_control(
			'suffix_style',
			array(
				'label'     => esc_html__( 'Suffix Style', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'span',
				'options'   => $this->get_text_style_options(),
				'condition' => array( 'suffix!' => '' ),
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
			'title_tag',
			array(
				'label'   => esc_html__( 'Title Tag', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h3',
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

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_circle',
			array(
				'label'     => esc_html__( 'Circle', 'mednex' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'style' => 'style-1' ),
			)
		);

		$this->add_control(
			'circle_track_color',
			array(
				'label'     => esc_html__( 'Track Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-counter-circle-track' => 'stroke: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'circle_bar_color',
			array(
				'label'     => esc_html__( 'Progress Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-counter-circle-bar' => 'stroke: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'circle_size',
			array(
				'label'      => esc_html__( 'Size', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 60,
						'max' => 260,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-counter-circle' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'circle_thickness',
			array(
				'label'     => esc_html__( 'Thickness', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => 1,
						'max' => 20,
					),
				),
				'default'   => array(
					'unit' => 'px',
					'size' => 6,
				),
				'selectors' => array(
					'{{WRAPPER}} .mednex-counter-circle-track, {{WRAPPER}} .mednex-counter-circle-bar' => 'stroke-width: {{SIZE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_content',
			array(
				'label' => esc_html__( 'Content', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'heading_number',
			array(
				'label' => esc_html__( 'Number', 'mednex' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'number_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-counter-number' => 'color: {{VALUE}};',
					'{{WRAPPER}} .mednex-counter-prefix'  => 'color: {{VALUE}};',
					'{{WRAPPER}} .mednex-counter-suffix'  => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'number_typography',
				'selector' => '{{WRAPPER}} .mednex-counter-number, {{WRAPPER}} .mednex-counter-prefix, {{WRAPPER}} .mednex-counter-suffix',
			)
		);

		$this->add_control(
			'heading_title',
			array(
				'label'     => esc_html__( 'Title', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-counter-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .mednex-counter-title',
			)
		);

		$this->add_control(
			'heading_description',
			array(
				'label'     => esc_html__( 'Description', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'style' => 'style-2' ),
			)
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'condition' => array( 'style' => 'style-2' ),
				'selectors' => array(
					'{{WRAPPER}} .mednex-counter-description' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'      => 'description_typography',
				'selector'  => '{{WRAPPER}} .mednex-counter-description',
				'condition' => array( 'style' => 'style-2' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * {@inheritDoc}
	 *
	 * Deliberately thin: sanitizes settings into a plain $data array and
	 * hands off to the template matching the selected style. All animation
	 * (the count-up and, for style-1, the circle progress) runs client-side
	 * from these data attributes — see js/core.js's initCounter().
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$style = array_key_exists( $settings['style'], $this->get_available_styles() ) ? $settings['style'] : 'style-1';

		$number_from = intval( $settings['number_from'] );
		$number_to   = intval( $settings['number_to'] );
		$circle_max  = absint( $settings['circle_max'] ) ?: 100;

		$prefix_style = in_array( $settings['prefix_style'], array( 'span', 'sup', 'sub' ), true ) ? $settings['prefix_style'] : 'span';
		$suffix_style = in_array( $settings['suffix_style'], array( 'span', 'sup', 'sub' ), true ) ? $settings['suffix_style'] : 'span';

		$data = array(
			'widget_id'    => esc_attr( $this->get_id() ),
			'title'        => sanitize_text_field( $settings['title'] ),
			'title_tag'    => in_array( $settings['title_tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'span', 'div' ), true ) ? $settings['title_tag'] : 'h3',
			'description'  => sanitize_textarea_field( $settings['description'] ),
			'number_from'  => $number_from,
			'number_to'    => $number_to,
			'duration'     => absint( $settings['duration'] ) ?: 2000,
			'circle_max'   => $circle_max,
			'circle_pct'   => max( 0, min( 100, ( $number_to / $circle_max ) * 100 ) ),
			'prefix'       => sanitize_text_field( $settings['prefix'] ),
			'prefix_style' => $prefix_style,
			'suffix'       => sanitize_text_field( $settings['suffix'] ),
			'suffix_style' => $suffix_style,
		);

		mednex_render_elementor_template( "counter/counter-{$style}", $data );
	}
}
