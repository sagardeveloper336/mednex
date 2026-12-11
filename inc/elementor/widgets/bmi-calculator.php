<?php
/**
 * Elementor Widget: BMI Calculator
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_Bmi_Calculator extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_bmi_calculator'; }
	public function get_title()      { return esc_html__( 'BMI Calculator', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'bmi', 'calculator', 'body mass index', 'health', 'fitness' ); }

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
				"mednex-bmi-calculator-{$style_key}",
				get_template_directory_uri() . "/css/bmi-calculator/bmi-calculator-{$style_key}.css",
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

		return array( "mednex-bmi-calculator-{$style}" );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/bmi-calculator/bmi-calculator-{key}.php`
	 * and `css/bmi-calculator/bmi-calculator-{key}.css` exist.
	 *
	 * @return array<string,string>
	 */
	private function get_available_styles() {
		return array(
			'style-1' => esc_html__( 'Style 1 (Default)', 'mednex' ),
		);
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_header',
			array(
				'label' => esc_html__( 'Section Header', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_header',
			array(
				'label'        => esc_html__( 'Show Section Header', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'     => esc_html__( 'Eyebrow Text', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'condition' => array( 'show_header' => 'yes' ),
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
				'condition'   => array( 'show_header' => 'yes' ),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'     => esc_html__( 'Heading', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Calculate Your BMI', 'mednex' ),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_control(
			'desc',
			array(
				'label'       => esc_html__( 'Description', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'Type your description here', 'mednex' ),
				'condition'   => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'header_alignment',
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
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-header' => 'text-align: {{VALUE}};',
				),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_calculator',
			array(
				'label' => esc_html__( 'Calculator', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'default_unit',
			array(
				'label'   => esc_html__( 'Default Unit System', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'metric',
				'options' => array(
					'metric'   => esc_html__( 'Metric Units (kg / cm)', 'mednex' ),
					'imperial' => esc_html__( 'Imperial Units (lb / in)', 'mednex' ),
				),
			)
		);

		$this->add_control(
			'metric_units_label',
			array(
				'label'     => esc_html__( 'Metric Option Label', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Metric Units', 'mednex' ),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'imperial_units_label',
			array(
				'label'   => esc_html__( 'Imperial Option Label', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Imperial Units', 'mednex' ),
			)
		);

		$this->add_control(
			'default_metric_weight',
			array(
				'label'     => esc_html__( 'Default Weight (kg)', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 70,
				'min'       => 0,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'default_metric_height',
			array(
				'label'   => esc_html__( 'Default Height (cm)', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 170,
				'min'     => 0,
			)
		);

		$this->add_control(
			'default_imperial_weight',
			array(
				'label'     => esc_html__( 'Default Weight (lb)', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 154,
				'min'       => 0,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'default_imperial_height',
			array(
				'label'       => esc_html__( 'Default Height (ft)', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 5.6,
				'min'         => 0,
				'step'        => 0.1,
				'description' => esc_html__( 'Decimal feet, e.g. 5.6 = 5\'7".', 'mednex' ),
			)
		);

		$this->add_control(
			'button_text',
			array(
				'label'     => esc_html__( 'Button Text', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Calculate', 'mednex' ),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'result_template',
			array(
				'label'       => esc_html__( 'Result Text', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Your BMI is: {bmi} and weight status is: {status}', 'mednex' ),
				'description' => esc_html__( 'Use {bmi} and {status} as placeholders.', 'mednex' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'error_message',
			array(
				'label'   => esc_html__( 'Validation Error Text', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Please enter a valid weight and height.', 'mednex' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_status_labels',
			array(
				'label' => esc_html__( 'Weight Status Labels', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'label_underweight',
			array(
				'label'   => esc_html__( 'Underweight (BMI < 18.5)', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Underweight', 'mednex' ),
			)
		);

		$this->add_control(
			'label_normal',
			array(
				'label'   => esc_html__( 'Normal (18.5 – 24.9)', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Normal', 'mednex' ),
			)
		);

		$this->add_control(
			'label_overweight',
			array(
				'label'   => esc_html__( 'Overweight (25 – 29.9)', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Overweight', 'mednex' ),
			)
		);

		$this->add_control(
			'label_obese',
			array(
				'label'   => esc_html__( 'Obese (BMI ≥ 30)', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Obese', 'mednex' ),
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
				'label'   => esc_html__( 'Title Tag', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array(
					'h1'  => 'H1',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'h5'  => 'H5',
					'h6'  => 'H6',
					'div' => 'DIV',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_header',
			array(
				'label' => esc_html__( 'Section Header', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'eyebrow_color',
			array(
				'label'     => esc_html__( 'Eyebrow Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-eyebrow' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'eyebrow_typography',
				'label'    => esc_html__( 'Eyebrow Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-bmi-calculator-eyebrow',
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Heading Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Heading Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-bmi-calculator-heading',
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label'     => esc_html__( 'Description Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-desc' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Description Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-bmi-calculator-desc',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_units',
			array(
				'label' => esc_html__( 'Unit Selector', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'units_label_color',
			array(
				'label'     => esc_html__( 'Label Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-units label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'units_accent_color',
			array(
				'label'     => esc_html__( 'Accent Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-units input[type="radio"]' => 'accent-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_inputs',
			array(
				'label' => esc_html__( 'Inputs', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'input_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-input' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'input_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-input' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'input_border_color',
			array(
				'label'     => esc_html__( 'Border Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-input' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_button',
			array(
				'label' => esc_html__( 'Button', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'button_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-btn' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-btn' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_hover_bg_color',
			array(
				'label'     => esc_html__( 'Hover Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-btn:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_hover_text_color',
			array(
				'label'     => esc_html__( 'Hover Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-btn:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_result',
			array(
				'label' => esc_html__( 'Result', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'result_color',
			array(
				'label'     => esc_html__( 'Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-result' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'result_error_color',
			array(
				'label'     => esc_html__( 'Error Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-bmi-calculator-result.is-error' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'result_typography',
				'selector' => '{{WRAPPER}} .mednex-bmi-calculator-result',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * {@inheritDoc}
	 *
	 * Deliberately thin: sanitizes settings into a plain $data array and
	 * hands off to the template matching the selected style. No markup
	 * and no inline JavaScript are ever produced here — the calculation
	 * runs entirely in js/core.js from the data attributes the template
	 * prints.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$style = array_key_exists( $settings['style'] ?? '', $this->get_available_styles() ) ? $settings['style'] : 'style-1';

		$data = array(
			'widget_id'                => esc_attr( $this->get_id() ),
			'show_header'              => 'yes' === $settings['show_header'],
			'eyebrow'                  => sanitize_text_field( $settings['eyebrow'] ),
			'heading_animation'        => sanitize_key( $settings['heading_animation'] ),
			'heading'                  => sanitize_text_field( $settings['heading'] ),
			'desc'                     => sanitize_textarea_field( $settings['desc'] ),
			'heading_tag'              => in_array( $settings['heading_tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ), true ) ? $settings['heading_tag'] : 'h2',
			'default_unit'             => 'imperial' === $settings['default_unit'] ? 'imperial' : 'metric',
			'metric_units_label'       => sanitize_text_field( $settings['metric_units_label'] ),
			'imperial_units_label'     => sanitize_text_field( $settings['imperial_units_label'] ),
			'default_metric_weight'    => max( 0, (float) $settings['default_metric_weight'] ),
			'default_metric_height'    => max( 0, (float) $settings['default_metric_height'] ),
			'default_imperial_weight'  => max( 0, (float) $settings['default_imperial_weight'] ),
			'default_imperial_height'  => max( 0, (float) $settings['default_imperial_height'] ),
			'button_text'              => sanitize_text_field( $settings['button_text'] ),
			'result_template'          => sanitize_text_field( $settings['result_template'] ),
			'error_message'            => sanitize_text_field( $settings['error_message'] ),
			'label_underweight'        => sanitize_text_field( $settings['label_underweight'] ),
			'label_normal'             => sanitize_text_field( $settings['label_normal'] ),
			'label_overweight'         => sanitize_text_field( $settings['label_overweight'] ),
			'label_obese'              => sanitize_text_field( $settings['label_obese'] ),
		);

		mednex_render_elementor_template( "bmi-calculator/bmi-calculator-{$style}", $data );
	}
}
