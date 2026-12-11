<?php
/**
 * Elementor Widget: Timeline
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class PT_Widget_Timeline extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_timeline'; }
	public function get_title()      { return esc_html__( 'Timeline', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'timeline', 'history', 'milestones', 'company history', 'steps' ); }

	public function get_script_depends() { return array( 'swiper', 'mednex-core' ); }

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
				"mednex-timeline-{$style_key}",
				get_template_directory_uri() . "/css/timeline/timeline-{$style_key}.css",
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

		return array( 'swiper', "mednex-timeline-{$style}" );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/timeline/timeline-{key}.php`
	 * and `css/timeline/timeline-{key}.css` exist.
	 *
	 * @return array<string,string>
	 */
	private function get_available_styles() {
		return array(
			'style-1' => esc_html__( 'Style 1 (Carousel Steps)', 'mednex' ),
			'style-2' => esc_html__( 'Style 2 (Vertical Alternating)', 'mednex' ),
		);
	}

	/**
	 * Sanitize the widget's "Milestones" repeater into plain, fully-escaped
	 * arrays.
	 *
	 * @param array $settings Widget settings.
	 * @return array
	 */
	private function get_timeline_items( array $settings ) {
		$items = array();

		foreach ( (array) $settings['milestones'] as $milestone ) {
			$items[] = mednex_sanitize_timeline_item( $milestone );
		}

		return $items;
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
				'label'   => esc_html__( 'Timeline Style', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => $this->get_available_styles(),
			)
		);

		$this->end_controls_section();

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
				'default'   => esc_html__( 'History', 'mednex' ),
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
				'default'   => esc_html__( 'Our Journey', 'mednex' ),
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
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .mednex-timeline-header' => 'text-align: {{VALUE}};',
				),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_milestones',
			array(
				'label' => esc_html__( 'Milestones', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'year',
			array(
				'label'     => esc_html__( 'Year', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'separator' => 'before',
				'default'   => esc_html__( '2020', 'mednex' ),
			)
		);

		$repeater->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Title', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Milestone Title', 'mednex' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'desc',
			array(
				'label'       => esc_html__( 'Description', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'A short description of this milestone goes here.', 'mednex' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'milestones',
			array(
				'label'       => esc_html__( 'Milestones', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => array(
					array(
						'year'  => esc_html__( '2018', 'mednex' ),
						'label' => esc_html__( 'Our Beginning', 'mednex' ),
						'desc'  => esc_html__( 'Opened our first location with a small group of dedicated trainers.', 'mednex' ),
					),
					array(
						'year'  => esc_html__( '2020', 'mednex' ),
						'label' => esc_html__( 'New Equipment', 'mednex' ),
						'desc'  => esc_html__( 'Upgraded the studio with modern strength and cardio equipment.', 'mednex' ),
					),
					array(
						'year'  => esc_html__( '2022', 'mednex' ),
						'label' => esc_html__( 'Group Classes', 'mednex' ),
						'desc'  => esc_html__( 'Launched group training and specialized coaching programs.', 'mednex' ),
					),
					array(
						'year'  => esc_html__( '2024', 'mednex' ),
						'label' => esc_html__( 'Second Location', 'mednex' ),
						'desc'  => esc_html__( 'Expanded to a second location to serve more members.', 'mednex' ),
					),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_layout',
			array(
				'label'     => esc_html__( 'Layout', 'mednex' ),
				'tab'       => \Elementor\Controls_Manager::TAB_CONTENT,
				'condition' => array( 'style' => 'style-1' ),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'mednex' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1 Column',
					'2' => '2 Columns',
					'3' => '3 Columns',
					'4' => '4 Columns',
				),
			)
		);

		$this->add_control(
			'loop',
			array(
				'label'        => esc_html__( 'Loop', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Autoplay', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'autoplay_delay',
			array(
				'label'     => esc_html__( 'Autoplay Delay (ms)', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 4000,
				'min'       => 1000,
				'max'       => 15000,
				'step'      => 500,
				'condition' => array( 'autoplay' => 'yes' ),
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
			'year_tag',
			array(
				'label'   => esc_html__( 'Year Tag', 'mednex' ),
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
			'section_style_header',
			array(
				'label' => esc_html__( 'Section Header', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'eyebrow_typography',
				'label'    => esc_html__( 'Eyebrow Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-timeline-eyebrow',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Heading Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-timeline-heading',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Description Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-timeline-desc',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_connector',
			array(
				'label' => esc_html__( 'Connector', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'dot_color',
			array(
				'label'     => esc_html__( 'Dot Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-timeline-dot' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'line_color',
			array(
				'label'     => esc_html__( 'Line Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-timeline-line' => 'background-color: {{VALUE}};',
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
			'year_color',
			array(
				'label'     => esc_html__( 'Year Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-timeline-year' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'year_typography',
				'selector' => '{{WRAPPER}} .mednex-timeline-year',
			)
		);

		$this->add_control(
			'label_color',
			array(
				'label'     => esc_html__( 'Title Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-timeline-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'label_typography',
				'selector' => '{{WRAPPER}} .mednex-timeline-title',
			)
		);

		$this->add_control(
			'item_desc_color',
			array(
				'label'     => esc_html__( 'Description Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-timeline-item-desc' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'item_desc_typography',
				'selector' => '{{WRAPPER}} .mednex-timeline-item-desc',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Build the Swiper configuration consumed by js/core.js via data
	 * attributes on the `.mednex-swiper` element (used only for Style 1).
	 *
	 * @param array $settings Widget settings.
	 * @return array
	 */
	private function get_swiper_options( array $settings ) {
		return array(
			'slidesPerView' => absint( $settings['columns'] ) ?: 3,
			'spaceBetween'  => 30,
			'speed'         => 600,
			'loop'          => 'yes' === $settings['loop'],
			'navigation'    => true,
			'pagination'    => 'bullets',
			'autoplay'      => 'yes' === $settings['autoplay'] ? array(
				'delay'                => absint( $settings['autoplay_delay'] ) ?: 4000,
				'disableOnInteraction' => false,
			) : false,
			'breakpoints'   => array(
				'0'    => array( 'slidesPerView' => absint( $settings['columns_mobile'] ?? null ) ?: 1 ),
				'768'  => array( 'slidesPerView' => absint( $settings['columns_tablet'] ?? null ) ?: 2 ),
				'1024' => array( 'slidesPerView' => absint( $settings['columns'] ) ?: 3 ),
			),
		);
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

		$items = $this->get_timeline_items( $settings );

		if ( empty( $items ) ) {
			return;
		}

		$style = array_key_exists( $settings['style'], $this->get_available_styles() ) ? $settings['style'] : 'style-1';

		$data = array(
			'widget_id'         => esc_attr( $this->get_id() ),
			'show_header'       => 'yes' === $settings['show_header'],
			'eyebrow'           => sanitize_text_field( $settings['eyebrow'] ),
			'heading_animation' => sanitize_key( $settings['heading_animation'] ),
			'heading'           => sanitize_text_field( $settings['heading'] ),
			'desc'              => sanitize_textarea_field( $settings['desc'] ),
			'items'             => $items,
			'year_tag'          => in_array( $settings['year_tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'span', 'div' ), true ) ? $settings['year_tag'] : 'h3',
			'columns'           => absint( $settings['columns'] ) ?: 3,
			'columns_tablet'    => absint( $settings['columns_tablet'] ?? null ) ?: 2,
			'columns_mobile'    => absint( $settings['columns_mobile'] ?? null ) ?: 1,
			'swiper_options'    => $this->get_swiper_options( $settings ),
		);

		mednex_render_elementor_template( "timeline/timeline-{$style}", $data );
	}
}
