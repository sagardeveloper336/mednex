<?php
/**
 * Elementor Widget: Spinner
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class PT_Widget_Spinner extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_spinner'; }
	public function get_title()      { return esc_html__( 'Spinner', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'spinner', 'rotating text', 'circular text', 'badge', 'video' ); }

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
				"mednex-spinner-{$style_key}",
				get_template_directory_uri() . "/css/spinner/spinner-{$style_key}.css",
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
		// no real element settings to read; only look up the style for a real,
		// placed element.
		if ( $this->get_id() ) {
			$settings = $this->get_settings_for_display();
			$style    = array_key_exists( $settings['style'] ?? '', $this->get_available_styles() ) ? $settings['style'] : 'style-1';

			if ( ! empty( $settings['icon']['library'] ) ) {
				$depends[] = 'elementor-icons-' . $settings['icon']['library'];
			}
		}

		return array_merge( array( "mednex-spinner-{$style}" ), $depends );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/spinner/spinner-{key}.php`
	 * and `css/spinner/spinner-{key}.css` exist.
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
				'label'   => esc_html__( 'Spinner Style', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => $this->get_available_styles(),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_icon',
			array(
				'label' => esc_html__( 'Icon', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Icon', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-arrow-right',
					'library' => 'fa-solid',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_text',
			array(
				'label' => esc_html__( 'Circular Text', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'circular_text',
			array(
				'label'       => esc_html__( 'Text', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Meet Our Expert Team', 'mednex' ),
				'placeholder' => esc_html__( 'Enter your rotating text', 'mednex' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'text_repeat',
			array(
				'label'   => esc_html__( 'Repeat', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 2,
				'min'     => 1,
				'max'     => 6,
			)
		);

		$this->add_control(
			'text_separator',
			array(
				'label'   => esc_html__( 'Separator', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '*',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_link',
			array(
				'label' => esc_html__( 'Link', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'link_type',
			array(
				'label'   => esc_html__( 'Link Type', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'link',
				'options' => array(
					'none'  => esc_html__( 'None', 'mednex' ),
					'link'  => esc_html__( 'Link', 'mednex' ),
					'video' => esc_html__( 'Video', 'mednex' ),
				),
			)
		);

		$this->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
				'placeholder' => esc_html__( 'https://your-link.com', 'mednex' ),
				'default'     => array( 'url' => '#' ),
				'condition'   => array( 'link_type' => 'link' ),
			)
		);

		$this->add_control(
			'video_link',
			array(
				'label'       => esc_html__( 'Video Link', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
				'placeholder' => esc_html__( 'https://www.youtube.com/watch?v=...', 'mednex' ),
				'condition'   => array( 'link_type' => 'video' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_box',
			array(
				'label' => esc_html__( 'Box', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'box_size',
			array(
				'label'      => esc_html__( 'Size', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 80,
						'max' => 400,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 200,
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-spinner' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'box_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-spinner' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'rotate_duration',
			array(
				'label'     => esc_html__( 'Rotation Duration (s)', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => 4,
						'max' => 60,
					),
				),
				'default'   => array(
					'size' => 20,
				),
				'selectors' => array(
					'{{WRAPPER}} .mednex-spinner-text' => 'animation-duration: {{SIZE}}s;',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_icon',
			array(
				'label'     => esc_html__( 'Icon', 'mednex' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'icon[value]!' => '' ),
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-spinner-icon' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'icon_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-spinner-icon' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Size', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 12,
						'max' => 60,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-spinner-icon' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .mednex-spinner-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Circular Text', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-spinner-text' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'selector' => '{{WRAPPER}} .mednex-spinner-text',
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

		$link_type = in_array( $settings['link_type'] ?? '', array( 'none', 'link', 'video' ), true ) ? $settings['link_type'] : 'none';

		$link_field = 'video' === $link_type ? 'video_link' : 'link';
		$url        = isset( $settings[ $link_field ]['url'] ) ? $settings[ $link_field ]['url'] : '';

		$text      = sanitize_text_field( $settings['circular_text'] ?? '' );
		$repeat    = max( 1, min( 6, absint( $settings['text_repeat'] ?? 2 ) ) );
		$separator = sanitize_text_field( $settings['text_separator'] ?? '*' );

		$circular_text = '';

		if ( $text ) {
			$segment       = trim( $text ) . ( $separator ? '  ' . $separator . '  ' : '  ' );
			$circular_text = trim( str_repeat( $segment, $repeat ) );
		}

		$data = array(
			'widget_id'     => esc_attr( $this->get_id() ),
			'icon'          => isset( $settings['icon'] ) && is_array( $settings['icon'] ) ? $settings['icon'] : array(),
			'circular_text' => $circular_text,
			'link_type'     => $link_type,
			'url'           => $url && 'none' !== $link_type ? esc_url( $url ) : '',
			'target'        => 'video' === $link_type ? '_blank' : ( ( $url && ! empty( $settings[ $link_field ]['is_external'] ) ) ? '_blank' : '' ),
			'rel'           => ! empty( $settings[ $link_field ]['nofollow'] ) ? 'nofollow' : '',
		);

		mednex_render_elementor_template( "spinner/spinner-{$style}", $data );
	}
}
