<?php
/**
 * Elementor Widget: Pricing Table
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class PT_Widget_Pricing_Table extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_pricing_table'; }
	public function get_title()      { return esc_html__( 'Pricing Table', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-elements' ); }
	public function get_keywords()   { return array( 'pricing', 'price table', 'plan', 'package', 'subscription' ); }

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
				"mednex-pricing-table-{$style_key}",
				get_template_directory_uri() . "/css/pricing-table/pricing-table-{$style_key}.css",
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

			$icon_libraries = array();

			foreach ( (array) $settings['plans'] as $plan ) {
				foreach ( (array) ( $plan['features'] ?? array() ) as $feature ) {
					if ( ! empty( $feature['icon']['library'] ) ) {
						$icon_libraries[ $feature['icon']['library'] ] = true;
					}
				}
			}

			foreach ( array_keys( $icon_libraries ) as $library ) {
				$depends[] = 'elementor-icons-' . $library;
			}
		}

		return array_merge( array( "mednex-pricing-table-{$style}" ), $depends );
	}

	/**
	 * Layout styles with a real template + CSS file. Add an entry here only
	 * once both `template-parts/elementor/pricing-table/pricing-table-{key}.php`
	 * and `css/pricing-table/pricing-table-{key}.css` exist.
	 *
	 * @return array<string,string>
	 */
	private function get_available_styles() {
		return array(
			'style-1' => esc_html__( 'Style 1 (Cards)', 'mednex' ),
			'style-2' => esc_html__( 'Style 2 (List)', 'mednex' ),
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
				'label'   => esc_html__( 'Table Style', 'mednex' ),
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
				'default'   => esc_html__( 'Pricing', 'mednex' ),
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
				'default'   => esc_html__( 'Our Plans', 'mednex' ),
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
					'{{WRAPPER}} .mednex-pricing-table-header' => 'text-align: {{VALUE}};',
				),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_plans',
			array(
				'label' => esc_html__( 'Plans', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Plan Name', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Basic Plan', 'mednex' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'desc',
			array(
				'label'       => esc_html__( 'Short Description', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'default'     => esc_html__( 'Great for individuals', 'mednex' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'price',
			array(
				'label'     => esc_html__( 'Price', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'separator' => 'before',
				'default'   => '27',
			)
		);

		$repeater->add_control(
			'currency_symbol',
			array(
				'label'   => esc_html__( 'Currency Symbol', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '$', 'mednex' ),
			)
		);

		$repeater->add_control(
			'currency_position',
			array(
				'label'   => esc_html__( 'Currency Position', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'before',
				'options' => array(
					'before' => esc_html__( 'Before Price', 'mednex' ),
					'after'  => esc_html__( 'After Price', 'mednex' ),
				),
			)
		);

		$repeater->add_control(
			'price_frequency',
			array(
				'label'     => esc_html__( 'Price Frequency', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( '/ mo', 'mednex' ),
				'separator' => 'after',
			)
		);

		$feature_repeater = new \Elementor\Repeater();

		$feature_repeater->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Feature Text', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);

		$feature_repeater->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Icon', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-check',
					'library' => 'fa-solid',
				),
			)
		);

		$repeater->add_control(
			'features',
			array(
				'label'       => esc_html__( 'Features', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $feature_repeater->get_controls(),
				'title_field' => '{{{ text }}}',
				'default'     => array(
					array( 'text' => esc_html__( 'Individuals & small projects', 'mednex' ) ),
					array( 'text' => esc_html__( 'Access to core features', 'mednex' ) ),
					array( 'text' => esc_html__( 'Limited resources', 'mednex' ) ),
					array( 'text' => esc_html__( 'Email support', 'mednex' ) ),
				),
			)
		);

		$repeater->add_control(
			'btn_text',
			array(
				'label'     => esc_html__( 'Button Text', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Purchase Now', 'mednex' ),
				'separator' => 'before',
			)
		);

		$repeater->add_control(
			'btn_link',
			array(
				'label'   => esc_html__( 'Button Link', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '#' ),
			)
		);

		$repeater->add_control(
			'is_featured',
			array(
				'label'        => esc_html__( 'Highlight This Plan', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'separator'    => 'before',
			)
		);

		$repeater->add_control(
			'featured_text',
			array(
				'label'     => esc_html__( 'Highlight Text', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Popular', 'mednex' ),
				'condition' => array( 'is_featured' => 'yes' ),
			)
		);

		$this->add_control(
			'plans',
			array(
				'label'       => esc_html__( 'Plans', 'mednex' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ heading }}}',
				'default'     => array(
					array(
						'heading' => esc_html__( 'Basic Plan', 'mednex' ),
						'desc'    => esc_html__( 'Great for individuals', 'mednex' ),
						'price'   => '27',
					),
					array(
						'heading'      => esc_html__( 'Pro Plan', 'mednex' ),
						'desc'         => esc_html__( 'Great for growing teams', 'mednex' ),
						'price'        => '47',
						'is_featured'  => 'yes',
						'featured_text' => esc_html__( 'Popular', 'mednex' ),
					),
					array(
						'heading' => esc_html__( 'Enterprise', 'mednex' ),
						'desc'    => esc_html__( 'Great for large organizations', 'mednex' ),
						'price'   => '99',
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
					'5' => '5 Columns',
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
				'label'   => esc_html__( 'Plan Name Tag', 'mednex' ),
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
				'selector' => '{{WRAPPER}} .mednex-pricing-table-eyebrow',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Heading Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-pricing-table-heading',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Description Typography', 'mednex' ),
				'selector' => '{{WRAPPER}} .mednex-pricing-table-desc',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Plan Card', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'card_border_color',
			array(
				'label'     => esc_html__( 'Border Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Padding', 'mednex' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .mednex-pricing-plan' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_border_radius',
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
					'{{WRAPPER}} .mednex-pricing-plan' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_featured',
			array(
				'label' => esc_html__( 'Highlighted Plan', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'featured_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan.is-featured' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'featured_border_color',
			array(
				'label'     => esc_html__( 'Border Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan.is-featured' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'featured_badge_color',
			array(
				'label'     => esc_html__( 'Badge Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-badge' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'featured_badge_bg_color',
			array(
				'label'     => esc_html__( 'Badge Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-badge' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_price',
			array(
				'label' => esc_html__( 'Price', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Plan Name Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography_plan',
				'selector' => '{{WRAPPER}} .mednex-pricing-plan-heading',
			)
		);

		$this->add_control(
			'plan_desc_color',
			array(
				'label'     => esc_html__( 'Description Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-desc' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label'     => esc_html__( 'Price Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'price_typography',
				'selector' => '{{WRAPPER}} .mednex-pricing-plan-price',
			)
		);

		$this->add_control(
			'frequency_color',
			array(
				'label'     => esc_html__( 'Frequency Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-frequency' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_features',
			array(
				'label' => esc_html__( 'Features', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'feature_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-feature' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'feature_icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-feature i' => 'color: {{VALUE}};',
					'{{WRAPPER}} .mednex-pricing-plan-feature svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'feature_typography',
				'selector' => '{{WRAPPER}} .mednex-pricing-plan-feature',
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
			'btn_color',
			array(
				'label'     => esc_html__( 'Text Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-btn' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-btn' => 'background-color: {{VALUE}};',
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
					'{{WRAPPER}} .mednex-pricing-plan-btn:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_hover_bg_color',
			array(
				'label'     => esc_html__( 'Hover Background Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-pricing-plan-btn:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'      => 'btn_typography',
				'separator' => 'before',
				'selector'  => '{{WRAPPER}} .mednex-pricing-plan-btn',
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
					'{{WRAPPER}} .mednex-pricing-plan-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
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

		$plans = array();
		foreach ( (array) $settings['plans'] as $plan ) {
			$plans[] = mednex_sanitize_pricing_plan_item( $plan );
		}

		if ( empty( $plans ) ) {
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
			'plans'             => $plans,
			'heading_tag'       => in_array( $settings['heading_tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ), true ) ? $settings['heading_tag'] : 'h3',
			'columns'           => absint( $settings['columns'] ) ?: 3,
			'columns_tablet'    => absint( $settings['columns_tablet'] ?? null ) ?: 2,
			'columns_mobile'    => absint( $settings['columns_mobile'] ?? null ) ?: 1,
		);

		mednex_render_elementor_template( "pricing-table/pricing-table-{$style}", $data );
	}
}
