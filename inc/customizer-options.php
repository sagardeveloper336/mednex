<?php
/**
 * Kirki Customizer sections and fields.
 *
 * Each entry becomes one Kirki section (`section_settings`) plus its fields
 * (`section_fields`), registered by inc/kirki-config.php on the
 * `mednex_theme_options` config. Add new sections/fields here; nothing else
 * needs to change.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

$mednex_kirki_options = array(
	'mednex_section_general' => array(
		'section_settings' => array(
			'title'    => esc_html__( 'General', 'mednex' ),
			'panel'    => 'mednex_theme_options_panel',
			'priority' => 10,
		),
		'section_fields'   => array(
			array(
				'type'        => 'color',
				'settings'    => 'mednex_color_global',
				'label'       => esc_html__( 'Primary Color', 'mednex' ),
				'description' => esc_html__( 'Accent color used for buttons, links, and highlights across the theme.', 'mednex' ),
				'default'     => '#ffd152',
				'transport'   => 'postMessage',
				'output'      => array(
					array(
						'element'  => ':root',
						'property' => '--mednex-color-global',
					),
				),
			),
			array(
				'type'        => 'color',
				'settings'    => 'mednex_color_dark',
				'label'       => esc_html__( 'Dark Color', 'mednex' ),
				'description' => esc_html__( 'Used for shadows and subtle borders across cards and sections.', 'mednex' ),
				'default'     => '#09243c',
				'transport'   => 'postMessage',
				'output'      => array(
					array(
						'element'  => ':root',
						'property' => '--mednex-color-dark',
					),
				),
			),
			array(
				'type'        => 'color',
				'settings'    => 'mednex_color_light',
				'label'       => esc_html__( 'Light Color', 'mednex' ),
				'description' => esc_html__( 'Light background tint used on cards, borders, and widget dividers.', 'mednex' ),
				'default'     => '#f1f5f9',
				'transport'   => 'postMessage',
				'output'      => array(
					array(
						'element'  => ':root',
						'property' => '--mednex-color-light',
					),
				),
			),
			array(
				'type'        => 'color',
				'settings'    => 'mednex_color_white',
				'label'       => esc_html__( 'White Color', 'mednex' ),
				'description' => esc_html__( 'Base white used for cards and the page background.', 'mednex' ),
				'default'     => '#ffffff',
				'transport'   => 'postMessage',
				'output'      => array(
					array(
						'element'  => ':root',
						'property' => '--mednex-color-white',
					),
				),
			),
			array(
				'type'        => 'color',
				'settings'    => 'mednex_color_body',
				'label'       => esc_html__( 'Body Text Color', 'mednex' ),
				'description' => esc_html__( 'Default color for paragraph and body text.', 'mednex' ),
				'default'     => '#696f6f',
				'transport'   => 'postMessage',
				'output'      => array(
					array(
						'element'  => ':root',
						'property' => '--mednex-color-body',
					),
				),
			),
			array(
				'type'        => 'color',
				'settings'    => 'mednex_color_heading',
				'label'       => esc_html__( 'Heading Color', 'mednex' ),
				'description' => esc_html__( 'Default color for headings and link text.', 'mednex' ),
				'default'     => '#081b38',
				'transport'   => 'postMessage',
				'output'      => array(
					array(
						'element'  => ':root',
						'property' => '--mednex-color-heading',
					),
				),
			),
			array(
				'type'        => 'color',
				'settings'    => 'mednex_color_link_hover',
				'label'       => esc_html__( 'Link Hover Color', 'mednex' ),
				'description' => esc_html__( 'Color links fade to on hover/focus.', 'mednex' ),
				'default'     => 'rgba(8, 27, 56, 0.7)',
				'choices'     => array( 'alpha' => true ),
				'transport'   => 'postMessage',
				'output'      => array(
					array(
						'element'  => ':root',
						'property' => '--mednex-color-link-hover',
					),
				),
			),
			array(
				'type'        => 'color',
				'settings'    => 'mednex_body_bg_color',
				'label'       => esc_html__( 'Body Background Color', 'mednex' ),
				'description' => esc_html__( 'The default page background color, independent of White Color (used separately on cards/buttons).', 'mednex' ),
				'default'     => '#ffffff',
				'transport'   => 'postMessage',
				'output'      => array(
					array(
						'element'  => 'body',
						'property' => 'background-color',
					),
				),
			),
		),
	),
	// Global + heading typography, output via Kirki straight onto the real
	// selectors css/core.css already styles (no plugin involvement needed).
	'mednex_section_typography' => array(
		'section_settings' => array(
			'title'    => esc_html__( 'Typography', 'mednex' ),
			'panel'    => 'mednex_theme_options_panel',
			'priority' => 20,
		),
		'section_fields'   => array(
			array(
				'type'      => 'typography',
				'settings'  => 'mednex-typography-body',
				'label'     => esc_html__( 'Global (Body) Typography', 'mednex' ),
				'choices'   => array( 'fonts' => array( 'google' => array( 'popularity', 2000 ) ) ),
				'default'   => array(
					'font-family'     => 'Inter',
					'variant'         => 'regular',
					'font-size'       => '17px',
					'line-height'     => '1.7',
					'letter-spacing'  => '0px',
					'color'           => '#696f6f',
					'text-transform'  => 'none',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport' => 'postMessage',
				'output'    => array(
					array( 'element' => 'body' ),
				),
			),
			array(
				'type'      => 'typography',
				'settings'  => 'mednex-typography-h1',
				'label'     => esc_html__( 'H1 Typography', 'mednex' ),
				'choices'   => array( 'fonts' => array( 'google' => array( 'popularity', 1000 ) ) ),
				'default'   => array(
					'font-family'     => 'Saira Condensed',
					'variant'         => '600',
					'font-size'       => '46px',
					'line-height'     => '1.25',
					'letter-spacing'  => '0px',
					'color'           => '#081b38',
					'text-transform'  => 'none',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport' => 'postMessage',
				'output'    => array(
					array( 'element' => 'h1' ),
				),
			),
			array(
				'type'      => 'typography',
				'settings'  => 'mednex-typography-h2',
				'label'     => esc_html__( 'H2 Typography', 'mednex' ),
				'choices'   => array( 'fonts' => array( 'google' => array( 'popularity', 1000 ) ) ),
				'default'   => array(
					'font-family'     => 'Saira Condensed',
					'variant'         => '600',
					'font-size'       => '40px',
					'line-height'     => '1.25',
					'letter-spacing'  => '0px',
					'color'           => '#081b38',
					'text-transform'  => 'none',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport' => 'postMessage',
				'output'    => array(
					array( 'element' => 'h2' ),
				),
			),
			array(
				'type'      => 'typography',
				'settings'  => 'mednex-typography-h3',
				'label'     => esc_html__( 'H3 Typography', 'mednex' ),
				'choices'   => array( 'fonts' => array( 'google' => array( 'popularity', 1000 ) ) ),
				'default'   => array(
					'font-family'     => 'Saira Condensed',
					'variant'         => '600',
					'font-size'       => '34px',
					'line-height'     => '1.25',
					'letter-spacing'  => '0px',
					'color'           => '#081b38',
					'text-transform'  => 'none',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport' => 'postMessage',
				'output'    => array(
					array( 'element' => 'h3' ),
				),
			),
			array(
				'type'      => 'typography',
				'settings'  => 'mednex-typography-h4',
				'label'     => esc_html__( 'H4 Typography', 'mednex' ),
				'choices'   => array( 'fonts' => array( 'google' => array( 'popularity', 1000 ) ) ),
				'default'   => array(
					'font-family'     => 'Saira Condensed',
					'variant'         => '600',
					'font-size'       => '28px',
					'line-height'     => '1.25',
					'letter-spacing'  => '0px',
					'color'           => '#081b38',
					'text-transform'  => 'none',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport' => 'postMessage',
				'output'    => array(
					array( 'element' => 'h4' ),
				),
			),
			array(
				'type'      => 'typography',
				'settings'  => 'mednex-typography-h5',
				'label'     => esc_html__( 'H5 Typography', 'mednex' ),
				'choices'   => array( 'fonts' => array( 'google' => array( 'popularity', 1000 ) ) ),
				'default'   => array(
					'font-family'     => 'Saira Condensed',
					'variant'         => '600',
					'font-size'       => '22px',
					'line-height'     => '1.25',
					'letter-spacing'  => '0px',
					'color'           => '#081b38',
					'text-transform'  => 'none',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport' => 'postMessage',
				'output'    => array(
					array( 'element' => 'h5' ),
				),
			),
			array(
				'type'      => 'typography',
				'settings'  => 'mednex-typography-h6',
				'label'     => esc_html__( 'H6 Typography', 'mednex' ),
				'choices'   => array( 'fonts' => array( 'google' => array( 'popularity', 1000 ) ) ),
				'default'   => array(
					'font-family'     => 'Saira Condensed',
					'variant'         => '600',
					'font-size'       => '18px',
					'line-height'     => '1.25',
					'letter-spacing'  => '0px',
					'color'           => '#081b38',
					'text-transform'  => 'none',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport' => 'postMessage',
				'output'    => array(
					array( 'element' => 'h6' ),
				),
			),
			array(
				'type'      => 'typography',
				'settings'  => 'mednex-typography-widget-title',
				'label'     => esc_html__( 'Widget Title Typography', 'mednex' ),
				'choices'   => array( 'fonts' => array( 'google' => array( 'popularity', 1000 ) ) ),
				'default'   => array(
					'font-family'     => 'Saira Condensed',
					'variant'         => 'regular',
					'font-size'       => '20px',
					'line-height'     => '1.25',
					'letter-spacing'  => '0px',
					'color'           => '#081b38',
					'text-transform'  => 'none',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport' => 'postMessage',
				'output'    => array(
					array( 'element' => '.widget-title, .widget .wp-block-heading' ),
				),
			),

			// Shared by the Services, Team, and Blog widgets' "Section Header"
			// eyebrow/heading fields (see inc/elementor/widgets/service.php,
			// team.php, blog.php) instead of setting typography per widget.
			array(
				'type'        => 'typography',
				'settings'    => 'mednex-typography-eyebrow',
				'label'       => esc_html__( 'Section Eyebrow Typography', 'mednex' ),
				'description' => esc_html__( 'The small label above section headings on the Services, Team, and Blog widgets.', 'mednex' ),
				'choices'     => array( 'fonts' => array( 'google' => array( 'popularity', 1000 ) ) ),
				'default'     => array(
					'font-family'     => 'Inter',
					'variant'         => '600',
					'font-size'       => '14px',
					'line-height'     => '1.5',
					'letter-spacing'  => '1px',
					'color'           => '#ffd152',
					'text-transform'  => 'uppercase',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport'   => 'postMessage',
				'output'      => array(
					array( 'element' => '.mednex-services-eyebrow, .mednex-team-eyebrow, .mednex-blog-eyebrow,.mednex-testimonial-eyebrow' ),
				),
			),
			array(
				'type'        => 'typography',
				'settings'    => 'mednex-typography-section-heading',
				'label'       => esc_html__( 'Section Heading Typography', 'mednex' ),
				'description' => esc_html__( 'The main heading on the Services, Team, and Blog widgets.', 'mednex' ),
				'choices'     => array( 'fonts' => array( 'google' => array( 'popularity', 1000 ) ) ),
				'default'     => array(
					'font-family'     => 'Saira Condensed',
					'variant'         => '600',
					'font-size'       => '40px',
					'line-height'     => '1.25',
					'letter-spacing'  => '0px',
					'color'           => '#081b38',
					'text-transform'  => 'none',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport'   => 'postMessage',
				'output'      => array(
					array( 'element' => '.mednex-services-heading, .mednex-team-heading, .mednex-blog-heading, .mednex-testimonial-heading,.mednex-anim-heading ' ),
				),
			),
			array(
				'type'        => 'typography',
				'settings'    => 'mednex-typography-section-desc',
				'label'       => esc_html__( 'Section Description Typography', 'mednex' ),
				'description' => esc_html__( 'The description text under the heading on the Services, Team, and Blog widgets.', 'mednex' ),
				'choices'     => array( 'fonts' => array( 'google' => array( 'popularity', 1000 ) ) ),
				'default'     => array(
					'font-family'     => 'Inter',
					'variant'         => 'regular',
					'font-size'       => '17px',
					'line-height'     => '1.7',
					'letter-spacing'  => '0px',
					'color'           => '#696f6f',
					'text-transform'  => 'none',
					'font-backup'     => '',
					'font-style'      => 'normal',
				),
				'transport'   => 'postMessage',
				'output'      => array(
					array( 'element' => '.mednex-services-desc, .mednex-team-desc, .mednex-blog-desc' ),
				),
			),
		),
	),

	// Read directly by pt_addons_custom_code() in the PT Theme Core plugin
	// (echoed into wp_head on every front-end request).
	'mednex_section_custom_code' => array(
		'section_settings' => array(
			'title'    => esc_html__( 'CSS/JS Code', 'mednex' ),
			'panel'    => 'mednex_theme_options_panel',
			'priority' => 30,
		),
		'section_fields'   => array(
			array(
				'type'        => 'textarea',
				'settings'    => 'tracking-code',
				'label'       => esc_html__( 'Tracking Code', 'mednex' ),
				'description' => esc_html__( 'Added to the HEAD element on every page (e.g. Google Analytics/Tag Manager).', 'mednex' ),
				'default'     => '',
			),
			array(
				'type'        => 'textarea',
				'settings'    => 'css-code',
				'label'       => esc_html__( 'Custom CSS Code', 'mednex' ),
				'description' => esc_html__( 'Add your own CSS here; it is output inside a <style> tag on every page.', 'mednex' ),
				'default'     => '',
			),
			array(
				'type'        => 'textarea',
				'settings'    => 'js-code',
				'label'       => esc_html__( 'Custom JS Code', 'mednex' ),
				'description' => esc_html__( 'Add your own JavaScript here; it is output inside a <script> tag on every page.', 'mednex' ),
				'default'     => '',
			),
		),
	),

	// Read directly by pt_addons_register_post_types() in the PT Theme Core
	// plugin to relabel/re-slug the pt-portfolio CPT and its category taxonomy.
	'mednex_section_portfolio' => array(
		'section_settings' => array(
			'title'    => esc_html__( 'Portfolio Options', 'mednex' ),
			'panel'    => 'mednex_theme_options_panel',
			'priority' => 40,
		),
		'section_fields'   => array(
			array(
				'type'     => 'text',
				'settings' => 'portfolio-cpt-title',
				'label'    => esc_html__( 'Portfolio Section Title', 'mednex' ),
				'default'  => esc_html__( 'Portfolio', 'mednex' ),
			),
			array(
				'type'     => 'text',
				'settings' => 'portfolio-cpt-singular-title',
				'label'    => esc_html__( 'Portfolio Section Title (Singular)', 'mednex' ),
				'default'  => esc_html__( 'Portfolio', 'mednex' ),
			),
			array(
				'type'        => 'text',
				'settings'    => 'portfolio-cpt-slug',
				'label'       => esc_html__( 'Portfolio Section URL Slug', 'mednex' ),
				'description' => esc_html__( 'After changing this, go to Settings > Permalinks and save once to refresh the URLs.', 'mednex' ),
				'default'     => 'portfolio',
			),
			array(
				'type'     => 'text',
				'settings' => 'portfolio-cat-title',
				'label'    => esc_html__( 'Portfolio Category Title', 'mednex' ),
				'default'  => esc_html__( 'Portfolio Categories', 'mednex' ),
			),
			array(
				'type'     => 'text',
				'settings' => 'portfolio-cat-singular-title',
				'label'    => esc_html__( 'Portfolio Category Title (Singular)', 'mednex' ),
				'default'  => esc_html__( 'Portfolio Category', 'mednex' ),
			),
			array(
				'type'        => 'text',
				'settings'    => 'portfolio-cat-slug',
				'label'       => esc_html__( 'Portfolio Category URL Slug', 'mednex' ),
				'description' => esc_html__( 'After changing this, go to Settings > Permalinks and save once to refresh the URLs.', 'mednex' ),
				'default'     => 'portfolio-category',
			),
		),
	),

	// Read directly by pt_addons_register_post_types() in the PT Theme Core
	// plugin to relabel/re-slug the pt-service CPT and its category taxonomy.
	'mednex_section_service' => array(
		'section_settings' => array(
			'title'    => esc_html__( 'Service Options', 'mednex' ),
			'panel'    => 'mednex_theme_options_panel',
			'priority' => 50,
		),
		'section_fields'   => array(
			array(
				'type'     => 'text',
				'settings' => 'service-cpt-title',
				'label'    => esc_html__( 'Service Section Title', 'mednex' ),
				'default'  => esc_html__( 'Service', 'mednex' ),
			),
			array(
				'type'     => 'text',
				'settings' => 'service-cpt-singular-title',
				'label'    => esc_html__( 'Service Section Title (Singular)', 'mednex' ),
				'default'  => esc_html__( 'Service', 'mednex' ),
			),
			array(
				'type'        => 'text',
				'settings'    => 'service-cpt-slug',
				'label'       => esc_html__( 'Service Section URL Slug', 'mednex' ),
				'description' => esc_html__( 'After changing this, go to Settings > Permalinks and save once to refresh the URLs.', 'mednex' ),
				'default'     => 'service',
			),
			array(
				'type'     => 'text',
				'settings' => 'service-cat-title',
				'label'    => esc_html__( 'Service Category Title', 'mednex' ),
				'default'  => esc_html__( 'Service Categories', 'mednex' ),
			),
			array(
				'type'     => 'text',
				'settings' => 'service-cat-singular-title',
				'label'    => esc_html__( 'Service Category Title (Singular)', 'mednex' ),
				'default'  => esc_html__( 'Service Category', 'mednex' ),
			),
			array(
				'type'        => 'text',
				'settings'    => 'service-cat-slug',
				'label'       => esc_html__( 'Service Category URL Slug', 'mednex' ),
				'description' => esc_html__( 'After changing this, go to Settings > Permalinks and save once to refresh the URLs.', 'mednex' ),
				'default'     => 'service-category',
			),
		),
	),

	// Read directly by pt_addons_register_post_types() in the PT Theme Core
	// plugin to relabel/re-slug the pt-team-member CPT and its group taxonomy.
	'mednex_section_team' => array(
		'section_settings' => array(
			'title'    => esc_html__( 'Team Options', 'mednex' ),
			'panel'    => 'mednex_theme_options_panel',
			'priority' => 60,
		),
		'section_fields'   => array(
			array(
				'type'     => 'text',
				'settings' => 'team-cpt-title',
				'label'    => esc_html__( 'Team Section Title', 'mednex' ),
				'default'  => esc_html__( 'Team Members', 'mednex' ),
			),
			array(
				'type'     => 'text',
				'settings' => 'team-cpt-singular-title',
				'label'    => esc_html__( 'Team Section Title (Singular)', 'mednex' ),
				'default'  => esc_html__( 'Team Member', 'mednex' ),
			),
			array(
				'type'        => 'text',
				'settings'    => 'team-cpt-slug',
				'label'       => esc_html__( 'Team Section URL Slug', 'mednex' ),
				'description' => esc_html__( 'After changing this, go to Settings > Permalinks and save once to refresh the URLs.', 'mednex' ),
				'default'     => 'team-member',
			),
			array(
				'type'     => 'text',
				'settings' => 'team-group-title',
				'label'    => esc_html__( 'Team Group Title', 'mednex' ),
				'default'  => esc_html__( 'Team Groups', 'mednex' ),
			),
			array(
				'type'     => 'text',
				'settings' => 'team-group-singular-title',
				'label'    => esc_html__( 'Team Group Title (Singular)', 'mednex' ),
				'default'  => esc_html__( 'Team Group', 'mednex' ),
			),
			array(
				'type'        => 'text',
				'settings'    => 'team-group-slug',
				'label'       => esc_html__( 'Team Group URL Slug', 'mednex' ),
				'description' => esc_html__( 'After changing this, go to Settings > Permalinks and save once to refresh the URLs.', 'mednex' ),
				'default'     => 'team-group',
			),
		),
	),

	// Read by mednex_get_sidebar_layout() in inc/template-functions.php to pick
	// the sidebar position (or hide it) per content type on the front end.
	'mednex_section_sidebar_layout' => array(
		'section_settings' => array(
			'title'    => esc_html__( 'Sidebar Option', 'mednex' ),
			'panel'    => 'mednex_theme_options_panel',
			'priority' => 65,
		),
		'section_fields'   => array(
			array(
				'type'        => 'select',
				'settings'    => 'mednex_sidebar_layout_blog',
				'label'       => esc_html__( 'Blog Sidebar Layout', 'mednex' ),
				'description' => esc_html__( 'Applies to the blog listing and single posts.', 'mednex' ),
				'default'     => 'right',
				'choices'     => array(
					'none'  => esc_html__( 'No Sidebar', 'mednex' ),
					'left'  => esc_html__( 'Left Sidebar', 'mednex' ),
					'right' => esc_html__( 'Right Sidebar', 'mednex' ),
				),
			),
			array(
				'type'        => 'select',
				'settings'    => 'mednex_sidebar_layout_portfolio',
				'label'       => esc_html__( 'Portfolio Sidebar Layout', 'mednex' ),
				'description' => esc_html__( 'Applies to the Portfolio archive and single pages.', 'mednex' ),
				'default'     => 'right',
				'choices'     => array(
					'none'  => esc_html__( 'No Sidebar', 'mednex' ),
					'left'  => esc_html__( 'Left Sidebar', 'mednex' ),
					'right' => esc_html__( 'Right Sidebar', 'mednex' ),
				),
			),
			array(
				'type'        => 'select',
				'settings'    => 'mednex_sidebar_layout_service',
				'label'       => esc_html__( 'Service Sidebar Layout', 'mednex' ),
				'description' => esc_html__( 'Applies to the Service archive and single pages.', 'mednex' ),
				'default'     => 'right',
				'choices'     => array(
					'none'  => esc_html__( 'No Sidebar', 'mednex' ),
					'left'  => esc_html__( 'Left Sidebar', 'mednex' ),
					'right' => esc_html__( 'Right Sidebar', 'mednex' ),
				),
			),
			array(
				'type'        => 'select',
				'settings'    => 'mednex_sidebar_layout_team',
				'label'       => esc_html__( 'Team Sidebar Layout', 'mednex' ),
				'description' => esc_html__( 'Applies to Team Member archive/single pages and the Team Group taxonomy archive.', 'mednex' ),
				'default'     => 'right',
				'choices'     => array(
					'none'  => esc_html__( 'No Sidebar', 'mednex' ),
					'left'  => esc_html__( 'Left Sidebar', 'mednex' ),
					'right' => esc_html__( 'Right Sidebar', 'mednex' ),
				),
			),
		),
	),

	// Read by mednex_login_page_styles() in inc/customizer.php (hooked on
	// login_enqueue_scripts), independent of the PT Theme Core plugin's own
	// login styling, which only runs for themes authored by "Prath Infotech".
	'mednex_section_login' => array(
		'section_settings' => array(
			'title'    => esc_html__( 'Login Page', 'mednex' ),
			'panel'    => 'mednex_theme_options_panel',
			'priority' => 70,
		),
		'section_fields'   => array(
			array(
				'type'        => 'image',
				'settings'    => 'mednex_login_logo',
				'label'       => esc_html__( 'Login Page Logo', 'mednex' ),
				'description' => esc_html__( 'Replaces the WordPress logo above the login form. Leave empty to use the site logo (Customize > Site Identity), or the default WordPress logo if that is empty too.', 'mednex' ),
				'default'     => '',
			),
			array(
				'type'        => 'color',
				'settings'    => 'mednex_login_bg_color',
				'label'       => esc_html__( 'Login Page Background Color', 'mednex' ),
				'description' => esc_html__( 'Shown on its own, or behind the Background Image if one is set below.', 'mednex' ),
				'default'     => '#f1f5f9',
			),
			array(
				'type'        => 'image',
				'settings'    => 'mednex_login_bg_image',
				'label'       => esc_html__( 'Login Page Background Image', 'mednex' ),
				'description' => esc_html__( 'Covers the full login page background. Leave empty to use just the background color above.', 'mednex' ),
				'default'     => '',
			),
		),
	),

	// Read directly by the theme's own 404.php.
	'mednex_section_404' => array(
		'section_settings' => array(
			'title'    => esc_html__( '404 Page', 'mednex' ),
			'panel'    => 'mednex_theme_options_panel',
			'priority' => 80,
		),
		'section_fields'   => array(
			array(
				'type'     => 'text',
				'settings' => 'mednex_404_heading',
				'label'    => esc_html__( '404 Heading', 'mednex' ),
				'default'  => esc_html__( 'Oops! That page can&rsquo;t be found.', 'mednex' ),
			),
			array(
				'type'     => 'textarea',
				'settings' => 'mednex_404_text',
				'label'    => esc_html__( '404 Text', 'mednex' ),
				'default'  => esc_html__( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'mednex' ),
			),
			array(
				'type'    => 'switch',
				'settings' => 'mednex_404_show_search',
				'label'   => esc_html__( 'Show Search Form', 'mednex' ),
				'default' => '1',
				'choices' => array(
					'on'  => esc_html__( 'Yes', 'mednex' ),
					'off' => esc_html__( 'No', 'mednex' ),
				),
			),
			array(
				'type'      => 'color',
				'settings'  => 'mednex_404_bg_color',
				'label'     => esc_html__( '404 Page Background Color', 'mednex' ),
				'default'   => '#ffffff',
				'transport' => 'postMessage',
				'output'    => array(
					array(
						'element'  => 'body.error404',
						'property' => 'background-color',
					),
				),
			),
			array(
				'type'        => 'image',
				'settings'    => 'mednex_404_bg_image',
				'label'       => esc_html__( '404 Page Background Image', 'mednex' ),
				'description' => esc_html__( 'Covers the full 404 page background. Leave empty to use just the background color above.', 'mednex' ),
				'default'     => '',
				'transport'   => 'postMessage',
				'output'      => array(
					array(
						'element'  => 'body.error404',
						'property' => 'background-image',
					),
				),
			),
		),
	),
);
