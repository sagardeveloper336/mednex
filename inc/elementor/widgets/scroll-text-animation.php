<?php
/**
 * Elementor Widget: Scroll Text Animation
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_Scroll_Text_Animation extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_scroll_text_animation'; }
	public function get_title()      { return esc_html__( 'Scroll Text Animation', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'scroll', 'text', 'animation', 'reveal', 'color', 'opacity' ); }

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
				"mednex-scroll-text-animation-{$style_key}",
				get_template_directory_uri() . "/css/scroll-text-animation/scroll-text-animation-{$style_key}.css",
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

		return array( "mednex-scroll-text-animation-{$style}" );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/scroll-text-animation/scroll-text-animation-{key}.php`
	 * and `css/scroll-text-animation/scroll-text-animation-{key}.css` exist.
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
				'label'   => esc_html__( 'Animation Style', 'mednex' ),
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
			'eyebrow',
			array(
				'label'       => esc_html__( 'Top Label', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Trusted by 6k+ patients', 'mednex' ),
				'placeholder' => esc_html__( 'Enter a small label above the text', 'mednex' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Text', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'We are dedicated to providing exceptional healthcare through expert medical professionals, advanced treatments, and compassionate care. Your health and well-being are always our priority.', 'mednex' ),
				'placeholder' => esc_html__( 'Enter the text that changes on scroll', 'mednex' ),
				'rows'        => 6,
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
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .mednex-scroll-text' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_settings',
			array(
				'label' => esc_html__( 'Animation Settings', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'scroll_range',
			array(
				'label'       => esc_html__( 'Scroll Range (vh)', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'vh' ),
				'range'       => array(
					'vh' => array(
						'min' => 0,
						'max' => 200,
					),
				),
				'default'     => array(
					'unit' => 'vh',
					'size' => 30,
				),
				'description' => esc_html__( 'Extra scroll distance after the text enters the screen. Higher is slower.', 'mednex' ),
			)
		);

		$this->add_control(
			'transition_speed',
			array(
				'label'      => esc_html__( 'Color Change Speed (seconds)', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 's' ),
				'range'      => array(
					's' => array(
						'min'  => 0.1,
						'max'  => 3,
						'step' => 0.1,
					),
				),
				'default'    => array(
					'unit' => 's',
					'size' => 0.5,
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-scroll-text' => '--mednex-scroll-text-duration: {{SIZE}}s;',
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
			'text_tag',
			array(
				'label'   => esc_html__( 'Text HTML Tag', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'p',
				'options' => array(
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'p'    => 'P',
					'span' => 'SPAN',
					'div'  => 'DIV',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_eyebrow',
			array(
				'label' => esc_html__( 'Top Label', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'eyebrow_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-scroll-text-eyebrow' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'eyebrow_typography',
				'selector' => '{{WRAPPER}} .mednex-scroll-text-eyebrow',
			)
		);

		$this->add_responsive_control(
			'eyebrow_spacing',
			array(
				'label'      => esc_html__( 'Spacing', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-scroll-text-eyebrow' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Text', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'active_color',
			array(
				'label'     => esc_html__( 'Active Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#081b38',
				'selectors' => array(
					'{{WRAPPER}} .mednex-scroll-text' => '--mednex-scroll-text-active-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dim_color',
			array(
				'label'       => esc_html__( 'Dim Color', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'default'     => '#8a8a8a',
				'description' => esc_html__( 'Color of the words before the scroll reaches them.', 'mednex' ),
				'selectors'   => array(
					'{{WRAPPER}} .mednex-scroll-text' => '--mednex-scroll-text-dim-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dim_opacity',
			array(
				'label'      => esc_html__( 'Dim Opacity', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array(
					'%' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 100,
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-scroll-text' => '--mednex-scroll-text-dim-opacity: calc({{SIZE}} / 100);',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'selector' => '{{WRAPPER}} .mednex-scroll-text-body',
			)
		);

		$this->add_responsive_control(
			'text_max_width',
			array(
				'label'      => esc_html__( 'Max Width', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 200,
						'max' => 1600,
					),
					'%'  => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-scroll-text' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * {@inheritDoc}
	 *
	 * Deliberately thin: sanitizes settings into a plain $data array, splits
	 * the text into words once here (server side), and hands off to the
	 * template matching the selected style. The color/opacity change on
	 * scroll runs client-side from these values — see js/core.js's
	 * initScrollTextAnimations().
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$text  = trim( preg_replace( '/\s+/u', ' ', sanitize_textarea_field( $settings['text'] ) ) );
		$words = '' === $text ? array() : preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY );

		if ( empty( $words ) ) {
			return;
		}

		$style = array_key_exists( $settings['style'], $this->get_available_styles() ) ? $settings['style'] : 'style-1';

		$data = array(
			'widget_id'    => esc_attr( $this->get_id() ),
			'eyebrow'      => sanitize_text_field( $settings['eyebrow'] ),
			'words'        => $words,
			'text_tag'     => in_array( $settings['text_tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span', 'div' ), true ) ? $settings['text_tag'] : 'p',
			'scroll_range' => isset( $settings['scroll_range']['size'] ) ? absint( $settings['scroll_range']['size'] ) : 30,
		);

		mednex_render_elementor_template( "scroll-text-animation/scroll-text-animation-{$style}", $data );
	}
}
