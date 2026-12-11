<?php
/**
 * Miscellaneous Elementor integration for the theme.
 *
 * Widget registration itself lives in inc/elementor/class-elementor-loader.php.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

/*
 *  HTML Filter
 */
if ( ! function_exists( 'pt_esc_kses' ) ) {
	function pt_esc_kses( $html = '' ) {
		$return       = '';
		$allowed_html = array(
			'p'         => array(
				'class' => array(),
				'id'    => array(),
			),
			'noscript'  => array(),
			'a'         => array(
				'class'            => array(),
				'href'             => array(),
				'title'            => array(),
				'target'           => array(),
				'rel'              => array(),
				'data-sortby'      => array(),
				'data-category'    => array(),
				'data-pagenum'     => array(),
				'data-balloon-pos' => array(),
				'data-balloon'     => array(),
			),
			'button'    => array(
				'class' => array(),
				'href'  => array(),
				'title' => array(),
			),
			'ul'        => array(
				'class' => array(),
			),
			'ol'        => array(
				'class' => array(),
			),
			'li'        => array(
				'class'        => array(),
				'data-content' => array(),
			),
			'br'        => array(),
			'em'        => array(),
			'strong'    => array(),
			'i'         => array(
				'class' => array(),
				'style' => array(),
			),
			'small'     => array(
				'name'  => array(),
				'class' => array(),
				'id'    => array(),
				'style' => array(),
			),
			'div'       => array(
				'class'                    => array(),
				'id'                       => array(),
				'style'                    => array(),
				'role'                     => array(),
				'data-bg'                  => array(),
				'data-iconset'             => array(),
				'data-icon'                => array(),
				'data-appear-animation'    => array(),
				'data-from'                => array(),
				'data-to'                  => array(),
				'data-interval'            => array(),
				'data-before'              => array(),
				'data-before-style'        => array(),
				'data-after'               => array(),
				'data-after-style'         => array(),
				'data-digit'               => array(),
				'data-fill'                => array(),
				'data-size'                => array(),
				'data-emptyfill'           => array(),
				'data-thickness'           => array(),
				'data-filltype'            => array(),
				'data-max'                 => array(),
				'data-tag'                 => array(),
				'data-id'                  => array(),
				'data-model-id'            => array(),
				'data-shortcode-controls'  => array(),
				'data-x-start'             => array(),
				'data-x-end'               => array(),
				'data-y-start'             => array(),
				'data-y-end'               => array(),
				'data-scale-x-start'       => array(),
				'data-scale-x-end'         => array(),
				'data-scale-y-start'       => array(),
				'data-scale-y-end'         => array(),
				'data-skew-x-start'        => array(),
				'data-skew-x-end'          => array(),
				'data-skew-y-start'        => array(),
				'data-skew-y-end'          => array(),
				'data-rotate-x-start'      => array(),
				'data-rotate-x-end'        => array(),
				'data-rotate-y-start'      => array(),
				'data-rotate-y-end'        => array(),
				'data-frame-count'         => array(),
				'data-height'              => array(),
				'data-width'               => array(),
				'data-cursor-text'         => array(),
				'data-magnetic'            => array(),
				'data-cursor'              => array(),
				'data-cursor-stick'        => array(),
				'data-cursor-tooltip'      => array(),
				'data-speed'               => array(),
				'data-bgcolor'             => array(),
			),
			'span'      => array(
				'class'                 => array(),
				'id'                    => array(),
				'style'                 => array(),
				'data-appear-animation' => array(),
				'data-from'             => array(),
				'data-to'               => array(),
				'data-interval'         => array(),
				'data-before'           => array(),
				'data-before-style'     => array(),
				'data-after'            => array(),
				'data-after-style'      => array(),
				'data-digit'            => array(),
				'data-fill'             => array(),
				'data-size'             => array(),
				'data-emptyfill'        => array(),
				'data-thickness'        => array(),
				'data-filltype'         => array(),
				'data-percentage-value' => array(),
				'data-value'            => array(),
			),
			'h1'        => array(
				'class' => array(),
				'id'    => array(),
				'style' => array(),
			),
			'h2'        => array(
				'class'     => array(),
				'id'        => array(),
				'style'     => array(),
				'data-text' => array(),
			),
			'h3'        => array(
				'class'     => array(),
				'id'        => array(),
				'style'     => array(),
				'data-text' => array(),
			),
			'h4'        => array(
				'class'     => array(),
				'id'        => array(),
				'style'     => array(),
				'data-text' => array(),
			),
			'h5'        => array(
				'class'     => array(),
				'id'        => array(),
				'style'     => array(),
				'data-text' => array(),
			),
			'h6'        => array(
				'class' => array(),
				'id'    => array(),
				'style' => array(),
			),
			'header'    => array(
				'class' => array(),
				'id'    => array(),
				'style' => array(),
			),
			'img'       => array(
				'class'       => array(),
				'src'         => array(),
				'alt'         => array(),
				'title'       => array(),
				'width'       => array(),
				'height'      => array(),
				'srcset'      => array(),
				'sizes'       => array(),
				'data-id'     => array(),
				'data-srcset' => array(),
				'data-src'    => array(),
			),
			'time'      => array(
				'class'    => array(),
				'id'       => array(),
				'style'    => array(),
				'datetime' => array(),
			),
			'iframe'    => array(
				'class'           => array(),
				'id'              => array(),
				'style'           => array(),
				'width'           => array(),
				'height'          => array(),
				'src'             => array(),
				'frameborder'     => array(),
				'allow'           => array(),
				'allowfullscreen' => array(),
			),
			'blockquote' => array(
				'class' => array(),
				'id'    => array(),
				'style' => array(),
			),
			'article'   => array(
				'class' => array(),
				'id'    => array(),
				'style' => array(),
			),
			'input'     => array(
				'type'        => array(),
				'name'        => array(),
				'value'       => array(),
				'placeholder' => array(),
				'class'       => array(),
				'id'          => array(),
				'style'       => array(),
				'checked'     => array(),
			),
			'textarea'  => array(
				'name'        => array(),
				'value'       => array(),
				'placeholder' => array(),
				'class'       => array(),
				'id'          => array(),
				'style'       => array(),
			),
			'form'      => array(
				'name'      => array(),
				'method'    => array(),
				'class'     => array(),
				'id'        => array(),
				'style'     => array(),
				'data-id'   => array(),
				'data-name' => array(),
			),
			'label'     => array(
				'for'   => array(),
				'name'  => array(),
				'class' => array(),
				'id'    => array(),
				'style' => array(),
			),
			'aside'     => array(
				'name'  => array(),
				'class' => array(),
				'id'    => array(),
				'style' => array(),
			),
			'sup'       => array(
				'class' => array(),
			),
			'sub'       => array(
				'class' => array(),
			),
			'pre'       => array(),
			'table'     => array(
				'class'                      => array(),
				'style'                      => array(),
				'data-ninja_table_instance'  => array(),
				'data-footable_id'           => array(),
				'data-filter-delay'          => array(),
				'aria-label'                 => array(),
				'id'                         => array(),
				'data-unique_identifier'     => array(),
			),
			'thead'     => array(
				'class' => array(),
			),
			'tr'        => array(
				'class' => array(),
			),
			'th'        => array(
				'class'   => array(),
				'colspan' => array(),
				'scope'   => array(),
			),
			'colgroup'  => array(
				'class' => array(),
			),
			'tfoot'     => array(
				'class' => array(),
			),
			'tspan'     => array(
				'class' => array(),
			),
			'tbody'     => array(
				'class' => array(),
			),
			'lottie-player' => array(
				'class'      => array(),
				'id'         => array(),
				'style'      => array(),
				'width'      => array(),
				'height'     => array(),
				'src'        => array(),
				'mode'       => array(),
				'loop'       => array(),
				'controls'   => array(),
				'autoplay'   => array(),
				'speed'      => array(),
				'background' => array(),
			),
			'script'    => array(
				'class' => array(),
			),
			'line'      => array(
				'x1' => array(),
				'y1' => array(),
				'x2' => array(),
				'y2' => array(),
			),
			'svg'       => array(
				'class'         => array(),
				'id'            => array(),
				'xmlns'         => array(),
				'xmlns:xlink'   => array(),
				'x'             => array(),
				'y'             => array(),
				'viewbox'       => array(),
				'style'         => array(),
				'xml:space'     => array(),
				'width'         => array(),
				'height'        => array(),
				'fill-rule'     => array(),
				'clip-rule'     => array(),
			),
			'g'         => array(
				'stroke-miterlimit' => array(),
				'stroke-linejoin'   => array(),
				'stroke'            => array(),
				'stroke-width'      => array(),
				'fill'              => array(),
			),
			'circle'    => array(
				'cy'    => array(),
				'cx'    => array(),
				'r'     => array(),
				'class' => array(),
			),
			'defs'      => array(
				'class' => array(),
				'id'    => array(),
			),
			'path'      => array(
				'd'      => array(),
				'stroke' => array(),
				'id'     => array(),
			),
			'text'      => array(
				'class' => array(),
				'id'    => array(),
			),
			'textPath'  => array(
				'startOffset' => array(),
				'xmlns:xlink' => array(),
			),
		);

		if ( ! empty( $html ) ) {
			$return = wp_kses( $html, $allowed_html );
		}

		return $return;
	}
}

if ( ! function_exists( 'pt_elementor_add_custom_icons_tab' ) ) :
	/**
	 * Adds the mednex Special Icons tab to Elementor's icon control.
	 *
	 * @param array $icons_tabs Existing Elementor icon manager tabs.
	 * @return array
	 */
	function pt_elementor_add_custom_icons_tab( $icons_tabs = array() ) {
		// Business Special icons (shared with the "Icon Library" service meta box in inc/meta-fields.php).
		$pt_mednex_icons_array        = mednex_get_service_icon_choices();
		$icons_tabs['pt-mednex-icon'] = array(
			'name'          => 'pt-mednex-icon',
			'label'         => esc_html__( 'mednex Special Icons', 'mednex' ),
			'labelIcon'     => 'fas fa-user',
			'prefix'        => 'mednexicon-',
			'displayPrefix' => 'mednexicon',
			'url'           => get_template_directory_uri() . '/library/pt-mednex-icon/font/mednexicon.css',
			'icons'         => $pt_mednex_icons_array,
			'ver'           => '1.0.1',
		);

		return $icons_tabs;
	}
endif;
add_filter( 'elementor/icons_manager/additional_tabs', 'pt_elementor_add_custom_icons_tab' );

if ( ! function_exists( 'pt_elementor_image_options' ) ) :
	/**
	 * Adds the "Mednex Image Animation Options" section to Elementor's Image widget.
	 *
	 * @param \Elementor\Widget_Base $element Elementor element being registered.
	 */
	function pt_elementor_image_options( $element ) {
		$element->start_controls_section(
			'pt_element_section_title',
			array(
				'label' => esc_html__( 'Mednex Image Animation Options', 'mednex' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$element->add_control(
			'imagestyle',
			array(
				'label'        => esc_html__( 'Animation Style', 'mednex' ),
				'description'  => esc_html__( 'Select Image Animation Style', 'mednex' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'none',
				'prefix_class' => 'pt-animation-',
				'options'      => array(
					'style1' => esc_attr__( 'Animation Style1', 'mednex' ),
					'style2' => esc_attr__( 'Animation Style2', 'mednex' ),
					'style3' => esc_attr__( 'Animation Style3', 'mednex' ),
					'style4' => esc_attr__( 'Animation Style4', 'mednex' ),
					'style5' => esc_attr__( 'Animation Style5', 'mednex' ),
					'style6' => esc_attr__( 'Animation Style6', 'mednex' ),
					'style7' => esc_attr__( 'Animation ZoomIn', 'mednex' ),
					'none'   => esc_attr__( 'None', 'mednex' ),
				),
			)
		);

		$element->end_controls_section();
	}
endif;
add_action( 'elementor/element/image/section_image/before_section_start', 'pt_elementor_image_options', 10 );




/**
 *  Hook into Elementor to add the custom control for new container
 */
add_action( 'elementor/element/container/section_layout/after_section_start', function( $element, $args ) {
	$element->start_injection(
		[
			'of' => 'section_layout_container',
			'at' => 'after',
		]
	);
    $element->add_control(
		'pt_sticky_option',
		[
			'label'			=> esc_html__( 'Sticky', 'mednex' ),
			'description'	=> esc_html__( 'Make this container sticky using Theia Sticky Sidebar.', 'mednex' ),
			'type'			=> Elementor\Controls_Manager::SELECT,
			'label_block'	=> false,
			'default'		=> '',
			'prefix_class'	=> 'pt-sticky-',
			'options'		=> [
				''			=> esc_html__( 'None', 'mednex' ),
				'column'	=> esc_html__( 'Sticky Column', 'mednex' ),
				'sidebar'	=> esc_html__( 'Sticky Sidebar', 'mednex' ),
			],
		]
	);
    $element->end_injection();
}, 10, 2 );


