<?php
/**
 * Elementor Widget: Marquee Effect
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class PT_Widget_Marquee extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_marquee'; }
	public function get_title()      { return esc_html__( 'Marquee Effect', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'marquee', 'ticker', 'scrolling text', 'tags', 'rotating text' ); }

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
				"mednex-marquee-{$style_key}",
				get_template_directory_uri() . "/css/marquee/marquee-{$style_key}.css",
				array( 'mednex-core' ),
				$version
			);
		}
	}

	/**
	 * Only the CSS (and icon library CSS) for the currently selected
	 * options are declared here, so Elementor enqueues just what's used.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		$style   = 'style-1';
		$depends = array();

		// Elementor also calls this on each widget's bare prototype instance
		// (e.g. Widgets_Manager::enqueue_widgets_styles()), which has no ID and
		// no real element settings to read; only look up settings for a real,
		// placed element.
		if ( $this->get_id() ) {
			$settings = $this->get_settings_for_display();
			$style    = array_key_exists( $settings['style'], $this->get_available_styles() ) ? $settings['style'] : 'style-1';

			if ( 'yes' === $settings['show_separator_icon'] && ! empty( $settings['separator_icon']['library'] ) ) {
				$depends[] = 'elementor-icons-' . $settings['separator_icon']['library'];
			}
		}

		return array_merge( array( "mednex-marquee-{$style}" ), $depends );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/marquee/marquee-{key}.php`
	 * and `css/marquee/marquee-{key}.css` exist.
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
				'label'   => esc_html__( 'Marquee Style', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => $this->get_available_styles(),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Tags', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Tag Text', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Tag Text', 'mednex' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Tags', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ text }}}',
				'default'     => array(
					array( 'text' => esc_html__( 'Strength Training', 'mednex' ) ),
					array( 'text' => esc_html__( 'Personal Coaching', 'mednex' ) ),
					array( 'text' => esc_html__( 'Nutrition Plans', 'mednex' ) ),
					array( 'text' => esc_html__( 'Group Classes', 'mednex' ) ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_settings',
			array(
				'label' => esc_html__( 'Marquee Settings', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'direction',
			array(
				'label'   => esc_html__( 'Direction', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'left',
				'options' => array(
					'left'  => esc_html__( 'Right to Left', 'mednex' ),
					'right' => esc_html__( 'Left to Right', 'mednex' ),
				),
			)
		);

		$this->add_control(
			'speed',
			array(
				'label'       => esc_html__( 'Speed (seconds per loop)', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 20,
				'min'         => 3,
				'max'         => 120,
				'description' => esc_html__( 'Lower is faster.', 'mednex' ),
			)
		);

		$this->add_control(
			'pause_on_hover',
			array(
				'label'        => esc_html__( 'Pause on Hover', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_separator_icon',
			array(
				'label'        => esc_html__( 'Show Separator Icon', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'separator_icon',
			array(
				'label'     => esc_html__( 'Separator Icon', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::ICONS,
				'default'   => array(
					'value'   => 'fas fa-asterisk',
					'library' => 'fa-solid',
				),
				'condition' => array( 'show_separator_icon' => 'yes' ),
			)
		);

		$this->add_control(
			'separator_rotate',
			array(
				'label'        => esc_html__( 'Rotate Separator Icon', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'show_separator_icon' => 'yes' ),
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
			'item_tag',
			array(
				'label'   => esc_html__( 'Tag Text HTML Tag', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'span',
				'options' => array(
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'span' => 'SPAN',
					'div'  => 'DIV',
				),
				'description' => esc_html__( 'Use SPAN (default) to avoid repeating heading tags for decorative, duplicated marquee text.', 'mednex' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_track',
			array(
				'label' => esc_html__( 'Marquee', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'item_color',
			array(
				'label'     => esc_html__( 'Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-marquee-item' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'item_typography',
				'selector' => '{{WRAPPER}} .mednex-marquee-item',
			)
		);

		$this->add_responsive_control(
			'item_gap',
			array(
				'label'     => esc_html__( 'Gap Between Tags', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => 0,
						'max' => 200,
					),
				),
				'default'   => array(
					'unit' => 'px',
					'size' => 60,
				),
				'selectors' => array(
					'{{WRAPPER}} .mednex-marquee-separator' => 'margin: 0 calc({{SIZE}}{{UNIT}} / 2);',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_separator',
			array(
				'label'     => esc_html__( 'Separator Icon', 'mednex' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_separator_icon' => 'yes' ),
			)
		);

		$this->add_control(
			'separator_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-marquee-separator' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'separator_size',
			array(
				'label'      => esc_html__( 'Size', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-marquee-separator' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .mednex-marquee-separator svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * {@inheritDoc}
	 *
	 * Deliberately thin: sanitizes settings into a plain $data array and
	 * hands off to the template matching the selected style. The scroll
	 * itself is a pure CSS animation (see css/marquee/marquee-style-1.css) —
	 * no JavaScript is needed.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$items = array();
		foreach ( (array) $settings['items'] as $item ) {
			$text = isset( $item['text'] ) ? sanitize_text_field( $item['text'] ) : '';

			if ( $text ) {
				$items[] = $text;
			}
		}

		if ( empty( $items ) ) {
			return;
		}

		$style = array_key_exists( $settings['style'], $this->get_available_styles() ) ? $settings['style'] : 'style-1';

		$data = array(
			'widget_id'            => esc_attr( $this->get_id() ),
			'items'                => $items,
			'item_tag'             => in_array( $settings['item_tag'], array( 'h2', 'h3', 'h4', 'span', 'div' ), true ) ? $settings['item_tag'] : 'span',
			'direction'            => 'right' === $settings['direction'] ? 'right' : 'left',
			'speed'                => absint( $settings['speed'] ) ?: 20,
			'pause_on_hover'       => 'yes' === $settings['pause_on_hover'],
			'show_separator_icon'  => 'yes' === $settings['show_separator_icon'],
			'separator_icon'       => isset( $settings['separator_icon'] ) ? $settings['separator_icon'] : array(),
			'separator_rotate'     => 'yes' === $settings['separator_rotate'],
		);

		mednex_render_elementor_template( "marquee/marquee-{$style}", $data );
	}
}
