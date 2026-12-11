<?php
/**
 * Elementor Widget: Header/Footer Page Title
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_HF_Page_Title extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_hf_page_title'; }
	public function get_title()      { return esc_html__( 'Page Title', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-header-footer-elements' ); }
	public function get_keywords()   { return array( 'title', 'heading', 'titlebar', 'header' ); }
	public function get_style_depends() { return array( 'mednex-header-footer' ); }

	/**
	 * @return array<string,string>
	 */
	private function get_tag_options() {
		return array(
			'h1'   => 'H1',
			'h2'   => 'H2',
			'h3'   => 'H3',
			'div'  => 'DIV',
			'span' => 'SPAN',
		);
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_page_title',
			array(
				'label' => esc_html__( 'Page Title', 'mednex' ),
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
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-page-title-wrapper' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'show_subtitle',
			array(
				'label'        => esc_html__( 'Show Subtitle', 'mednex' ),
				'description'  => esc_html__( 'e.g. the post type label on single posts/CPTs.', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'reverse_order',
			array(
				'label'        => esc_html__( 'Show Subtitle Before Title', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array( 'show_subtitle' => 'yes' ),
			)
		);

		$this->add_control(
			'seo_heading',
			array(
				'label'     => esc_html__( 'SEO', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML Tag', 'mednex' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => $this->get_tag_options(),
			)
		);

		$this->add_control(
			'subtitle_tag',
			array(
				'label'     => esc_html__( 'Subtitle HTML Tag', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'span',
				'options'   => $this->get_tag_options(),
				'condition' => array( 'show_subtitle' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_title',
			array(
				'label' => esc_html__( 'Title', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .mednex-hf-page-title-text',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-page-title-text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_subtitle',
			array(
				'label'     => esc_html__( 'Subtitle', 'mednex' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_subtitle' => 'yes' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'subtitle_typography',
				'selector' => '{{WRAPPER}} .mednex-hf-page-subtitle-text',
			)
		);

		$this->add_control(
			'subtitle_color',
			array(
				'label'     => esc_html__( 'Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-page-subtitle-text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Work out the title/subtitle text for the current request.
	 *
	 * @return array{title:string,subtitle:string}
	 */
	private function get_title_data() {
		if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			return array(
				'title'    => esc_html__( 'Sample Page Title', 'mednex' ),
				'subtitle' => esc_html__( 'Sample Subtitle', 'mednex' ),
			);
		}

		return mednex_get_titlebar_data();
	}

	protected function render() {
		$settings     = $this->get_settings_for_display();
		$tag_keys     = array_keys( $this->get_tag_options() );
		$title_tag    = in_array( $settings['title_tag'], $tag_keys, true ) ? $settings['title_tag'] : 'h1';
		$subtitle_tag = in_array( $settings['subtitle_tag'], $tag_keys, true ) ? $settings['subtitle_tag'] : 'span';
		$show_subtitle = 'yes' === $settings['show_subtitle'];
		$reverse       = 'yes' === $settings['reverse_order'];

		$data = $this->get_title_data();

		if ( empty( $data['title'] ) ) {
			return;
		}

		$subtitle_markup = '';
		if ( $show_subtitle && ! empty( $data['subtitle'] ) ) {
			$subtitle_markup = sprintf(
				'<%1$s class="mednex-hf-page-subtitle-text">%2$s</%1$s>',
				esc_attr( $subtitle_tag ),
				esc_html( $data['subtitle'] )
			);
		}

		$title_markup = sprintf(
			'<%1$s class="mednex-hf-page-title-text">%2$s</%1$s>',
			esc_attr( $title_tag ),
			esc_html( $data['title'] )
		);

		echo '<div class="mednex-hf-page-title-wrapper">';

		if ( $reverse ) {
			echo pt_esc_kses( $subtitle_markup ) . pt_esc_kses( $title_markup );
		} else {
			echo pt_esc_kses( $title_markup ) . pt_esc_kses( $subtitle_markup );
		}

		echo '</div>';
	}
}
