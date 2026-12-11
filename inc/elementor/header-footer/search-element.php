<?php
/**
 * Elementor Widget: Header/Footer Search Toggle
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

class Mednex_Widget_HF_Search extends \Elementor\Widget_Base {

	public function get_name()       { return 'mednex_hf_search'; }
	public function get_title()      { return esc_html__( 'Search Toggle', 'mednex' ); }
	public function get_icon()       { return 'pt-widget-icon'; }
	public function get_categories() { return array( 'mednex-header-footer-elements' ); }
	public function get_keywords()   { return array( 'search', 'header', 'form' ); }

	public function get_script_depends() { return array( 'mednex-header-footer' ); }
	public function get_style_depends()  { return array( 'mednex-header-footer' ); }

	protected function register_controls() {

		$this->start_controls_section(
			'section_search',
			array(
				'label' => esc_html__( 'Search', 'mednex' ),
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
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-search' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_search',
			array(
				'label' => esc_html__( 'Icon', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-search-toggle' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'icon_hover_color',
			array(
				'label'     => esc_html__( 'Icon Hover Color', 'mednex' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mednex-hf-search-toggle:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$panel_id = 'mednex-hf-search-panel-' . esc_attr( $this->get_id() );
		?>
		<div class="mednex-hf-search">
			<button type="button" class="mednex-hf-search-toggle" aria-controls="<?php echo esc_attr( $panel_id ); ?>" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Open search', 'mednex' ); ?></span>
				<span class="mednex-hf-search-icon" aria-hidden="true"></span>
			</button>

			<div id="<?php echo esc_attr( $panel_id ); ?>" class="mednex-hf-search-panel">
				<div class="mednex-hf-search-panel-inner">
					<?php get_search_form(); ?>
					<button type="button" class="mednex-hf-search-close">
						<span class="screen-reader-text"><?php esc_html_e( 'Close search', 'mednex' ); ?></span>
						&times;
					</button>
				</div>
			</div>
		</div>
		<?php
	}
}
