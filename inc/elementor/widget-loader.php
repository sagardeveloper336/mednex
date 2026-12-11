<?php
/**
 * Registers every Mednex Elementor widget.
 *
 * To add a new widget: drop its class file in inc/elementor/widgets/,
 * then add one entry below. Nothing else in the addon needs to change.
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Require each widget class file and register it with Elementor.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 */
function mednex_register_elementor_widgets( $widgets_manager ) {
	$widgets = array(
		'button'               => array(
			'file'  => 'widgets/button.php',
			'class' => 'PT_Widget_Button',
		),
		'testimonial-carousel' => array(
			'file'  => 'widgets/testimonial.php',
			'class' => 'Mednex_Widget_Testimonial',
		),
		'services-carousel'    => array(
			'file'  => 'widgets/service.php',
			'class' => 'Mednex_Widget_Services',
		),
		'team-carousel'        => array(
			'file'  => 'widgets/team.php',
			'class' => 'Mednex_Widget_Team',
		),
		'client-logo-carousel' => array(
			'file'  => 'widgets/client-logo.php',
			'class' => 'Mednex_Widget_Client_Logo',
		),
		'portfolio-carousel'   => array(
			'file'  => 'widgets/portfolio.php',
			'class' => 'Mednex_Widget_Portfolio',
		),
		'post-carousel'        => array(
			'file'  => 'widgets/blog.php',
			'class' => 'Mednex_Widget_Post',
		),
		'info-box'             => array(
			'file'  => 'widgets/info-box.php',
			'class' => 'PT_Widget_Info_Box',
		),
		'counter'              => array(
			'file'  => 'widgets/counter.php',
			'class' => 'PT_Widget_Counter',
		),
		'pricing-table'        => array(
			'file'  => 'widgets/pricing-table.php',
			'class' => 'PT_Widget_Pricing_Table',
		),
		'marquee'              => array(
			'file'  => 'widgets/marquee.php',
			'class' => 'PT_Widget_Marquee',
		),
		'static-box'           => array(
			'file'  => 'widgets/static-box.php',
			'class' => 'PT_Widget_Static_Box',
		),
		'timeline'             => array(
			'file'  => 'widgets/timeline.php',
			'class' => 'PT_Widget_Timeline',
		),
		'heading-section'      => array(
			'file'  => 'widgets/heading-section.php',
			'class' => 'PT_Widget_Heading_Section',
		),
		'spinner'              => array(
			'file'  => 'widgets/spinner.php',
			'class' => 'PT_Widget_Spinner',
		),
		'bmi-calculator'       => array(
			'file'  => 'widgets/bmi-calculator.php',
			'class' => 'Mednex_Widget_Bmi_Calculator',
		),
		'scroll-text-animation' => array(
			'file'  => 'widgets/scroll-text-animation.php',
			'class' => 'Mednex_Widget_Scroll_Text_Animation',
		),
	);

	foreach ( $widgets as $widget ) {
		$file = get_template_directory() . '/inc/elementor/' . $widget['file'];

		if ( ! file_exists( $file ) ) {
			continue;
		}

		require_once $file;

		if ( class_exists( $widget['class'] ) ) {
			$widgets_manager->register( new $widget['class']() );
		}
	}
}
