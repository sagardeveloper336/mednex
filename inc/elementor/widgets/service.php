<?php
/**
 * Elementor Widget: Services Carousel
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_Services extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_service_carousel'; }
	public function get_title()      { return esc_html__( 'Services Carousel', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'services', 'carousel', 'slider', 'features', 'icon box' ); }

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
				"mednex-services-{$style_key}",
				get_template_directory_uri() . "/css/services/services-{$style_key}.css",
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
		$icon_libraries = array();

		// Elementor also calls this on each widget's bare prototype instance
		// (e.g. Widgets_Manager::enqueue_widgets_styles()), which has no ID and
		// no real element settings to read; only look up the style for a real,
		// placed element.
		if ( $this->get_id() ) {
			$settings = $this->get_settings_for_display();
			$style    = array_key_exists( $settings['style'], $this->get_available_styles() ) ? $settings['style'] : 'style-1';

			foreach ( $this->get_service_items( $settings ) as $item ) {
				if ( ! empty( $item['icon_library'] ) ) {
					$icon_libraries[ $item['icon_library'] ] = true;
				}
			}
		}

		// Every icon library (Font Awesome variants, our bundled mednexicon set,
		// or any 3rd-party tab added via `elementor/icons_manager/additional_tabs`)
		// is already registered by Elementor's Icons_Manager under this handle
		// naming convention, so we only need to declare the ones actually used.
		$icon_style_handles = array_map(
			function ( $library ) {
				return 'elementor-icons-' . $library;
			},
			array_keys( $icon_libraries )
		);

		return array_merge( array( 'swiper', "mednex-services-{$style}" ), $icon_style_handles );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/services/services-{key}.php`
	 * and `css/services/services-{key}.css` exist.
	 *
	 * @return array<string,string>
	 */
	private function get_available_styles() {
		return array(
			'style-1' => esc_html__( 'Style 1', 'mednex' ),
		);
	}

	/**
	 * Options for the "Category" filter control: every term registered on
	 * the `pt-service-category` taxonomy, keyed by term ID.
	 *
	 * @return array<int,string>
	 */
	private function get_category_options() {
		$options = array();

		$terms = get_terms(
			array(
				'taxonomy'   => 'pt-service-category',
				'hide_empty' => false,
			)
		);

		if ( is_wp_error( $terms ) ) {
			return $options;
		}

		foreach ( $terms as $term ) {
			$options[ $term->term_id ] = $term->name;
		}

		return $options;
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
				'default'   => esc_html__( 'What We Do', 'mednex' ),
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
				'default'   => esc_html__( 'Our Services', 'mednex' ),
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
					'{{WRAPPER}} .mednex-services-header' => 'text-align: {{VALUE}};',
				),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_service_query',
			array(
				'label' => esc_html__( 'Services', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'posts_per_page',
			array(
				'label'       => esc_html__( 'Number of Items', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => -1,
				'min'         => -1,
				'description' => esc_html__( 'Use -1 to show every Service item.', 'mednex' ),
			)
		);

		$this->add_control(
			'categories',
			array(
				'label'       => esc_html__( 'Filter by Category', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => $this->get_category_options(),
				'label_block' => true,
				'description' => esc_html__( 'Leave empty to show items from every category.', 'mednex' ),
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => esc_html__( 'Order By', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array(
					'date'       => esc_html__( 'Date', 'mednex' ),
					'title'      => esc_html__( 'Title', 'mednex' ),
					'menu_order' => esc_html__( 'Menu Order', 'mednex' ),
					'rand'       => esc_html__( 'Random', 'mednex' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'     => esc_html__( 'Order', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'DESC',
				'options'   => array(
					'DESC' => esc_html__( 'Descending', 'mednex' ),
					'ASC'  => esc_html__( 'Ascending', 'mednex' ),
				),
				'condition' => array(
					'orderby!' => 'rand',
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
				'selector' => '{{WRAPPER}} .mednex-services-eyebrow',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Heading Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-services-heading',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Description Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-services-desc',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_service',
			array(
				'label' => esc_html__( 'Service Card', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'category_color',
			array(
				'label'     => esc_html__( 'Category Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-service-category' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'category_typography',
				'label'    => esc_html__( 'Category Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-service-category',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-service-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Title Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-service-title',
			)
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => esc_html__( 'Description Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-service-description' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'description_typography',
				'label'    => esc_html__( 'Description Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-service-description',
			)
		);

		$this->add_control(
			'link_color',
			array(
				'label'     => esc_html__( 'Link Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-service-link' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'link_hover_color',
			array(
				'label'     => esc_html__( 'Link Hover Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-service-link:hover' => 'color: {{VALUE}};',
				),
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
	 * Query published `pt-service` posts per the widget's settings.
	 *
	 * @param array $settings Widget settings.
	 * @return array
	 */
	private function get_service_items( array $settings ) {
		$posts_per_page = isset( $settings['posts_per_page'] ) ? intval( $settings['posts_per_page'] ) : -1;

		$args = array(
			'post_type'      => 'pt-service',
			'post_status'    => 'publish',
			'posts_per_page' => 0 !== $posts_per_page ? $posts_per_page : -1,
			'orderby'        => ! empty( $settings['orderby'] ) ? sanitize_key( $settings['orderby'] ) : 'date',
			'order'          => 'ASC' === $settings['order'] ? 'ASC' : 'DESC',
			'no_found_rows'  => true,
		);

		if ( ! empty( $settings['categories'] ) ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'pt-service-category',
					'field'    => 'term_id',
					'terms'    => array_map( 'absint', (array) $settings['categories'] ),
				),
			);
		}

		$query = new \WP_Query( $args );

		$items = array();

		foreach ( $query->posts as $post ) {
			$items[] = mednex_sanitize_service_post_item( $post );
		}

		wp_reset_postdata();

		return $items;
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

		$items = $this->get_service_items( $settings );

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
			'layout'            => 'grid' === $settings['layout'] ? 'grid' : 'carousel',
			'columns'           => absint( $settings['columns'] ) ?: 3,
			'columns_tablet'    => absint( $settings['columns_tablet'] ?? null ) ?: 2,
			'columns_mobile'    => absint( $settings['columns_mobile'] ?? null ) ?: 1,
			'swiper_options'    => $this->get_swiper_options( $settings ),
		);

		mednex_render_elementor_template( "services/services-{$style}", $data );
	}
}
