<?php
/**
 * Elementor Widget: Info Box
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class PT_Widget_Info_Box extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_info_box'; }
	public function get_title()      { return esc_html__( 'Info Box', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'info box', 'icon box', 'feature', 'service' ); }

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
				"mednex-info-box-{$style_key}",
				get_template_directory_uri() . "/css/info-box/info-box-{$style_key}.css",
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

			if ( 'icon' === $settings['icon_type'] && ! empty( $settings['selected_icon']['library'] ) ) {
				$depends[] = 'elementor-icons-' . $settings['selected_icon']['library'];
			}
		}

		return array_merge( array( "mednex-info-box-{$style}" ), $depends );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/info-box/info-box-{key}.php`
	 * and `css/info-box/info-box-{key}.css` exist.
	 *
	 * @return array<string,string>
	 */
	private function get_available_styles() {
		return array(
			'style-1' => esc_html__( 'Style 1', 'mednex' ),
			'style-2' => esc_html__( 'Style 2will', 'mednex' ),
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
				'label'   => esc_html__( 'Box Style', 'mednex' ),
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
			'icon_type',
			array(
				'label'   => esc_html__( 'Icon Type', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'icon',
				'options' => array(
					'icon'  => esc_html__( 'Icon', 'mednex' ),
					'image' => esc_html__( 'Image', 'mednex' ),
					'text'  => esc_html__( 'Text', 'mednex' ),
					'none'  => esc_html__( 'None', 'mednex' ),
				),
			)
		);

		$this->add_control(
			'selected_icon',
			array(
				'label'     => esc_html__( 'Icon', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::ICONS,
				'default'   => array(
					'value'   => 'fas fa-dumbbell',
					'library' => 'fa-solid',
				),
				'condition' => array( 'icon_type' => 'icon' ),
			)
		);

		$this->add_control(
			'icon_image',
			array(
				'label'     => esc_html__( 'Image', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'default'   => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
				'condition' => array( 'icon_type' => 'image' ),
			)
		);

		$this->add_control(
			'icon_text',
			array(
				'label'       => esc_html__( 'Text', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( '01', 'mednex' ),
				'placeholder' => esc_html__( 'e.g. 01', 'mednex' ),
				'condition'   => array( 'icon_type' => 'text' ),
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
				'default'     => esc_html__( 'Info Box Title', 'mednex' ),
				'placeholder' => esc_html__( 'Enter your title', 'mednex' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'title_link',
			array(
				'label'       => esc_html__( 'Title Link', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'mednex' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'       => esc_html__( 'Subtitle', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'placeholder' => esc_html__( 'Enter your subtitle', 'mednex' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'desc',
			array(
				'label'       => esc_html__( 'Description', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Add a short description for this info box here.', 'mednex' ),
				'placeholder' => esc_html__( 'Type your description here', 'mednex' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_button',
			array(
				'label' => esc_html__( 'Button', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_button',
			array(
				'label'        => esc_html__( 'Show Button', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'btn_text',
			array(
				'label'       => esc_html__( 'Button Text', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Read More', 'mednex' ),
				'label_block' => true,
				'condition'   => array( 'show_button' => 'yes' ),
			)
		);

		$this->add_control(
			'btn_link',
			array(
				'label'       => esc_html__( 'Button Link', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'mednex' ),
				'label_block' => true,
				'default'     => array( 'url' => '#' ),
				'condition'   => array( 'show_button' => 'yes' ),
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

		$this->add_control(
			'subtitle_tag',
			array(
				'label'   => esc_html__( 'Subtitle Tag', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'span',
				'options' => array(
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
			'section_style_box',
			array(
				'label' => esc_html__( 'Box', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'box_alignment',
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
					'{{WRAPPER}} .mednex-info-box' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'box_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'box_padding',
			array(
				'label'      => esc_html__( 'Padding', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-info-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'box_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-info-box' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_icon',
			array(
				'label'     => esc_html__( 'Icon', 'mednex' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'icon_type!' => 'none' ),
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box-icon' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'icon_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box-icon' => 'background-color: {{VALUE}};',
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
						'min' => 16,
						'max' => 120,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-info-box-icon'       => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .mednex-info-box-icon img'   => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'icon_spacing',
			array(
				'label'     => esc_html__( 'Spacing', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box-icon' => 'margin-bottom: {{SIZE}}{{UNIT}};',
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
			'heading_title',
			array(
				'label' => esc_html__( 'Title', 'mednex' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box-title'    => 'color: {{VALUE}};',
					'{{WRAPPER}} .mednex-info-box-title > a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .mednex-info-box-title',
			)
		);

		$this->add_control(
			'heading_subtitle',
			array(
				'label'     => esc_html__( 'Subtitle', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'subtitle_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box-subtitle' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'subtitle_typography',
				'selector' => '{{WRAPPER}} .mednex-info-box-subtitle',
			)
		);

		$this->add_control(
			'heading_desc',
			array(
				'label'     => esc_html__( 'Description', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box-desc' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'desc_typography',
				'selector' => '{{WRAPPER}} .mednex-info-box-desc',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_button',
			array(
				'label'     => esc_html__( 'Button', 'mednex' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_button' => 'yes' ),
			)
		);

		$this->add_control(
			'btn_color',
			array(
				'label'     => esc_html__( 'Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box-btn' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box-btn' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_hover_color',
			array(
				'label'     => esc_html__( 'Hover Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box-btn:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_hover_bg_color',
			array(
				'label'     => esc_html__( 'Hover Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-info-box-btn:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'      => 'btn_typography',
				'separator' => 'before',
				'selector'  => '{{WRAPPER}} .mednex-info-box-btn',
			)
		);

		$this->add_responsive_control(
			'btn_padding',
			array(
				'label'      => esc_html__( 'Padding', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-info-box-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-info-box-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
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

		$style     = array_key_exists( $settings['style'], $this->get_available_styles() ) ? $settings['style'] : 'style-1';
		$icon_type = in_array( $settings['icon_type'], array( 'icon', 'image', 'text', 'none' ), true ) ? $settings['icon_type'] : 'icon';

		$title_link = isset( $settings['title_link']['url'] ) ? esc_url( $settings['title_link']['url'] ) : '';
		$btn_link   = isset( $settings['btn_link']['url'] ) ? esc_url( $settings['btn_link']['url'] ) : '';

		$data = array(
			'widget_id'      => esc_attr( $this->get_id() ),
			'icon_type'      => $icon_type,
			'icon'           => isset( $settings['selected_icon'] ) ? $settings['selected_icon'] : array(),
			'icon_image_url' => isset( $settings['icon_image']['url'] ) ? esc_url( $settings['icon_image']['url'] ) : '',
			'icon_text'      => sanitize_text_field( $settings['icon_text'] ),
			'title'          => sanitize_text_field( $settings['title'] ),
			'title_tag'      => in_array( $settings['title_tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ), true ) ? $settings['title_tag'] : 'h3',
			'title_link'     => $title_link,
			'title_target'   => ( $title_link && ! empty( $settings['title_link']['is_external'] ) ) ? '_blank' : '',
			'title_nofollow' => ( $title_link && ! empty( $settings['title_link']['nofollow'] ) ) ? 'nofollow' : '',
			'subtitle'       => sanitize_text_field( $settings['subtitle'] ),
			'subtitle_tag'   => in_array( $settings['subtitle_tag'], array( 'h4', 'h5', 'h6', 'span', 'div' ), true ) ? $settings['subtitle_tag'] : 'span',
			'desc'           => pt_esc_kses( $settings['desc'] ),
			'show_button'    => 'yes' === $settings['show_button'],
			'btn_text'       => sanitize_text_field( $settings['btn_text'] ),
			'btn_link'       => $btn_link,
			'btn_target'     => ( $btn_link && ! empty( $settings['btn_link']['is_external'] ) ) ? '_blank' : '',
			'btn_nofollow'   => ( $btn_link && ! empty( $settings['btn_link']['nofollow'] ) ) ? 'nofollow' : '',
		);

		mednex_render_elementor_template( "info-box/info-box-{$style}", $data );
	}
}
