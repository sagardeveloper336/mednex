<?php
/**
 * Elementor Widget: Testimonial Widget
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_Testimonial extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_testimonial'; }
	public function get_title()      { return esc_html__( 'Testimonial', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'testimonial', 'review', 'carousel', 'slider', 'client' ); }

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
				"mednex-testimonial-{$style_key}",
				get_template_directory_uri() . "/css/testimonial/testimonial-{$style_key}.css",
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

		return array( 'swiper', "mednex-testimonial-{$style}" );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/testimonial/testimonial-{key}.php`
	 * and `css/testimonial/testimonial-{key}.css` exist.
	 *
	 * @return array<string,string>
	 */
	private function get_available_styles() {
		return array(
			'style-1' => esc_html__( 'Style 1', 'mednex' ),
			'style-2' => esc_html__( 'Style 2', 'mednex' ),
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
				'label'   => esc_html__( 'Card Style', 'mednex' ),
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
				'default'   => esc_html__( 'Client Stories', 'mednex' ),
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
				'default'   => esc_html__( 'What Our Clients Say', 'mednex' ),
				'condition' => array( 'show_header' => 'yes' ),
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
					'{{WRAPPER}} .mednex-testimonial-header' => 'text-align: {{VALUE}};',
				),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_testimonials',
			array(
				'label' => esc_html__( 'Testimonials', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'client_name',
			array(
				'label'   => esc_html__( 'Client Name', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Jane Doe', 'mednex' ),
			)
		);

		$repeater->add_control(
			'client_title',
			array(
				'label'   => esc_html__( 'Client Title / Description', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Residential Client', 'mednex' ),
			)
		);

		$repeater->add_control(
			'rating',
			array(
				'label'   => esc_html__( 'Rating', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => array(
					'5' => '5 ' . esc_html__( 'Stars', 'mednex' ),
					'4' => '4 ' . esc_html__( 'Stars', 'mednex' ),
					'3' => '3 ' . esc_html__( 'Stars', 'mednex' ),
					'2' => '2 ' . esc_html__( 'Stars', 'mednex' ),
					'1' => '1 ' . esc_html__( 'Star', 'mednex' ),
				),
				'default' => '5',
			)
		);

		$repeater->add_control(
			'quote',
			array(
				'label'   => esc_html__( 'Quote', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'The craftsmanship is outstanding. Our marble flooring transformed the entire feel of our home — we couldn\'t be happier.', 'mednex' ),
			)
		);

		$repeater->add_control(
			'avatar',
			array(
				'label'     => esc_html__( 'Avatar Photo', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'separator' => 'before',
			)
		);

		$repeater->add_control(
			'source_url',
			array(
				'label'       => esc_html__( 'Source URL', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'Link to original review', 'mednex' ),
			)
		);

		$this->add_control(
			'testimonials',
			array(
				'label'       => esc_html__( 'Testimonials', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ client_name }}}',
				'default'     => array(
					array(
						'client_name'  => esc_html__( 'Robert Martinez', 'mednex' ),
						'client_title' => esc_html__( 'Residential Renovation', 'mednex' ),
						'rating'       => '5',
						'quote'        => esc_html__( 'Our Carrara marble kitchen transformed the entire home. The installation team was meticulous and professional from start to finish.', 'mednex' ),
					),
					array(
						'client_name'  => esc_html__( 'Linda Chen', 'mednex' ),
						'client_title' => esc_html__( 'Commercial Project', 'mednex' ),
						'rating'       => '5',
						'quote'        => esc_html__( 'Professional, detail-oriented, and beautifully executed. I will always recommend mednex for high-end stone work.', 'mednex' ),
					),
					array(
						'client_name'  => esc_html__( 'David Thompson', 'mednex' ),
						'client_title' => esc_html__( 'Hotel Interior Design', 'mednex' ),
						'rating'       => '5',
						'quote'        => esc_html__( 'They sourced rare granite and delivered flawless custom countertops. Outstanding quality and project management throughout.', 'mednex' ),
					),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_slider',
			array(
				'label' => esc_html__( 'Slider Settings', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);
		$this->add_control(
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'carousel',
				'options' => array(
					'carousel' => esc_html__( 'Carousel', 'mednex' ),
					'grid'     => esc_html__( 'Grid', 'mednex' ),
				),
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
				'condition'    => array(
					'layout' => 'carousel',
				),
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Autoplay', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'layout' => 'carousel',
				),
			)
		);

		$this->add_control(
			'autoplay_delay',
			array(
				'label'     => esc_html__( 'Autoplay Delay (ms)', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 5000,
				'min'       => 1000,
				'max'       => 15000,
				'step'      => 500,
				'condition' => array(
					'autoplay' => 'yes',
					'layout'   => 'carousel',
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
				'label'    => esc_html__( 'Subheading Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-testimonial-eyebrow',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Heading Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-testimonial-heading',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_testimonials',
			array(
				'label' => esc_html__( 'Testimonials', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'quote_color',
			array(
				'label'     => esc_html__( 'Quote Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-testimonial-content' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'quote_typography',
				'label'    => esc_html__( 'Quote Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-testimonial-content',
			)
		);

		$this->add_control(
			'rating_color',
			array(
				'label'     => esc_html__( 'Rating Color (Empty)', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-star' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'rating_active_color',
			array(
				'label'     => esc_html__( 'Rating Color (Filled)', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-star.is-filled' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'avatar_size',
			array(
				'label'      => esc_html__( 'Avatar Size', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'separator'  => 'before',
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 24,
						'max' => 160,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-testimonial-avatar img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'name_color',
			array(
				'label'     => esc_html__( 'Name Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-testimonial-name' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'name_typography',
				'label'    => esc_html__( 'Name Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-testimonial-name',
			)
		);

		$this->add_control(
			'client_title_color',
			array(
				'label'     => esc_html__( 'Title / Description Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-testimonial-role' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'client_title_typography',
				'label'    => esc_html__( 'Title / Description Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-testimonial-role',
			)
		);

		$this->add_control(
			'source_color',
			array(
				'label'     => esc_html__( 'Source Link Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-testimonial-source' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'source_hover_color',
			array(
				'label'     => esc_html__( 'Source Link Hover Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-testimonial-source:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'source_typography',
				'label'    => esc_html__( 'Source Link Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-testimonial-source',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Build the Swiper configuration consumed by js/core.js via data
	 * attributes on the `.mednex-swiper` element (used only in carousel layout).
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
				'delay'                => absint( $settings['autoplay_delay'] ) ?: 5000,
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

		$items = array();
		foreach ( (array) $settings['testimonials'] as $item ) {
			$items[] = mednex_sanitize_testimonial_item( $item );
		}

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
			'items'             => $items,
			'layout'            => 'grid' === $settings['layout'] ? 'grid' : 'carousel',
			'columns'           => absint( $settings['columns'] ) ?: 3,
			'columns_tablet'    => absint( $settings['columns_tablet'] ?? null ) ?: 2,
			'columns_mobile'    => absint( $settings['columns_mobile'] ?? null ) ?: 1,
			'swiper_options'    => $this->get_swiper_options( $settings ),
		);

		mednex_render_elementor_template( "testimonial/testimonial-{$style}", $data );
	}
}
