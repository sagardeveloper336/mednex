<?php
/**
 * Warns editors when a Header/Footer-only widget (Logo, Navigation, Mobile
 * Menu) is used inside a regular page/post's own content instead of inside
 * a Header/Sticky-Header/Mobile-Header template. Those widgets already
 * render site-wide via header.php, so using them again in page content
 * duplicates the header on the front end.
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Widget types that only make sense inside a Header/Sticky-Header/
 * Mobile-Header template — never inside regular page/post content.
 *
 * @return string[]
 */
function mednex_hf_header_only_widget_types() {
	return array( 'mednex_hf_logo', 'mednex_hf_navigation', 'mednex_hf_mobile_menu' );
}

/**
 * Recursively search an Elementor elements tree for any of the given widget types.
 *
 * @param array $elements     Elementor elements tree.
 * @param array $widget_types Widget type slugs to look for.
 * @return bool
 */
function mednex_elements_contain_widget_type( $elements, $widget_types ) {
	if ( ! is_array( $elements ) ) {
		return false;
	}

	foreach ( $elements as $element ) {
		if ( isset( $element['widgetType'] ) && in_array( $element['widgetType'], $widget_types, true ) ) {
			return true;
		}

		if ( ! empty( $element['elements'] ) && mednex_elements_contain_widget_type( $element['elements'], $widget_types ) ) {
			return true;
		}
	}

	return false;
}

/**
 * After Elementor saves a document, flag the post when it contains a
 * header-only widget outside of an actual header/footer template.
 *
 * @param \Elementor\Core\Base\Document $document Saved document.
 * @param array                         $data     Raw save data.
 */
function mednex_flag_hf_widget_misuse( $document, $data ) {
	$post = $document->get_post();

	if ( ! $post || 'ptit-header-footer' === $post->post_type ) {
		return;
	}

	$elements = isset( $data['elements'] ) ? $data['elements'] : array();

	if ( mednex_elements_contain_widget_type( $elements, mednex_hf_header_only_widget_types() ) ) {
		update_post_meta( $post->ID, '_mednex_hf_widget_misuse', 1 );
	} else {
		delete_post_meta( $post->ID, '_mednex_hf_widget_misuse' );
	}
}
add_action( 'elementor/document/after_save', 'mednex_flag_hf_widget_misuse', 10, 2 );

/**
 * Shows a warning above the post editor when the current post is flagged.
 *
 * @param WP_Post $post Current post being edited.
 */
function mednex_hf_widget_misuse_notice( $post ) {
	if ( ! $post || ! get_post_meta( $post->ID, '_mednex_hf_widget_misuse', true ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post->ID ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		wp_kses_post(
			esc_html__( 'This page/post uses a Logo, Navigation, or Mobile Menu widget directly in its own content. The site header already renders these on every page via your assigned Header/Sticky-Header/Mobile-Header template, so this will duplicate the header on the front end. Remove it here and keep it only inside that template.', 'mednex' )
		)
	);
}
add_action( 'edit_form_top', 'mednex_hf_widget_misuse_notice' );
