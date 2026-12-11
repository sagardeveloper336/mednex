<?php
/**
 * Shared helper functions for Mednex Elementor widgets.
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve the absolute path to a widget template part.
 *
 * @param string $relative Path relative to template-parts/elementor/, e.g. 'testimonial/testimonial-style-1'.
 * @return string Absolute file path (without .php extension guaranteed appended).
 */
function mednex_get_elementor_template_path( $relative ) {
	return get_template_directory() . '/template-parts/elementor/' . ltrim( $relative, '/' ) . '.php';
}

/**
 * Include a widget template part, if it exists, exposing $data to it.
 *
 * @param string $relative Path relative to template-parts/elementor/, e.g. 'testimonial/testimonial-style-1'.
 * @param array  $data     Data made available to the template as $data.
 */
function mednex_render_elementor_template( $relative, array $data = array() ) {
	$path = mednex_get_elementor_template_path( $relative );

	if ( file_exists( $path ) ) {
		include $path;
	}
}

/**
 * Build the CSS class(es) for a widget's "Heading Animation" select control
 * (options '1'-'6', see any widget's `heading_animation` control). Shared by
 * every widget template so the option-value-to-class mapping — and the
 * matching CSS/JS in core.css / core.js — only needs to exist once.
 *
 * @param string $value Raw `heading_animation` setting value.
 * @return string Empty string for "No animation" (value '1' or unrecognized).
 */
function mednex_heading_animation_class( $value ) {
	$value = sanitize_key( $value );

	if ( ! in_array( $value, array( '2', '3', '4', '5', '6' ), true ) ) {
		return '';
	}

	return 'mednex-anim-heading mednex-anim-style-' . $value;
}

/**
 * Echo a 5-star rating as escaped markup. Shared by every testimonial
 * template/style so the star markup only needs to be written once.
 *
 * @param int $rating Rating from 0-5.
 */
function mednex_render_rating_stars( $rating ) {
	$rating = max( 0, min( 5, absint( $rating ) ) );

	echo '<span class="mednex-rating" role="img" aria-label="' . esc_attr(
		/* translators: %d: number of stars out of 5. */
		sprintf( __( '%d out of 5 stars', 'mednex' ), $rating )
	) . '">';

	for ( $i = 1; $i <= 5; $i++ ) {
		printf(
			'<span class="mednex-star%s" aria-hidden="true">&#9733;</span>',
			$i <= $rating ? ' is-filled' : ''
		);
	}

	echo '</span>';
}

/**
 * Sanitize a single Elementor repeater row for the testimonial widget into a
 * fully-escaped array safe to print in a template.
 *
 * @param array $item Raw repeater item from widget settings.
 * @return array{client_name:string,client_title:string,quote:string,rating:int,avatar_url:string,avatar_alt:string,source_url:string}
 */
function mednex_sanitize_testimonial_item( array $item ) {
	$avatar = isset( $item['avatar']['url'] ) ? $item['avatar']['url'] : '';
	$source = isset( $item['source_url']['url'] ) ? $item['source_url']['url'] : '';

	return array(
		'client_name'  => isset( $item['client_name'] ) ? sanitize_text_field( $item['client_name'] ) : '',
		'client_title' => isset( $item['client_title'] ) ? sanitize_text_field( $item['client_title'] ) : '',
		'quote'        => isset( $item['quote'] ) ? pt_esc_kses( $item['quote'] ) : '',
		'rating'       => isset( $item['rating'] ) ? max( 1, min( 5, absint( $item['rating'] ) ) ) : 5,
		'avatar_url'   => $avatar ? esc_url( $avatar ) : '',
		'avatar_alt'   => isset( $item['client_name'] ) ? sanitize_text_field( $item['client_name'] ) : '',
		'source_url'   => $source ? esc_url( $source ) : '',
	);
}

/**
 * Sanitize a single `pt-service` post into a fully-escaped array safe to
 * print in a template. Reads from a WP_Post (dynamic CPT content) rather
 * than an Elementor repeater row — see mednex_sanitize_portfolio_item() for
 * the same pattern.
 *
 * @param WP_Post $post Service post.
 * @return array{title:string,description:string,image_url:string,image_alt:string,icon_class:string,icon_library:string,link_url:string,link_text:string,link_target:string,link_rel:string,categories:array<int,array{name:string,link:string}>}
 */
function mednex_sanitize_service_post_item( WP_Post $post ) {
	$image_url = get_the_post_thumbnail_url( $post, 'large' );

	$categories = array();
	$terms      = wp_get_post_terms( $post->ID, 'pt-service-category' );

	foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
		$categories[] = array(
			'name' => sanitize_text_field( $term->name ),
			'link' => esc_url( get_term_link( $term ) ),
		);
	}

	// Full icon CSS class (e.g. "fas fa-dumbbell" or "mednexicon mednexicon-dumbbell")
	// and the icon-library tab key it came from — see inc/meta-fields.php.
	$icon_class   = get_post_meta( $post->ID, 'mednex_service_icon', true );
	$icon_library = get_post_meta( $post->ID, 'mednex_service_icon_library', true );

	return array(
		'title'        => sanitize_text_field( get_the_title( $post ) ),
		'description'  => pt_esc_kses( get_the_excerpt( $post ) ),
		'image_url'    => $image_url ? esc_url( $image_url ) : esc_url( \Elementor\Utils::get_placeholder_image_src() ),
		'image_alt'    => sanitize_text_field( get_the_title( $post ) ),
		'icon_class'   => $icon_class ? sanitize_text_field( $icon_class ) : '',
		'icon_library' => $icon_library ? sanitize_key( $icon_library ) : '',
		'link_url'     => esc_url( get_permalink( $post ) ),
		'link_text'    => esc_html__( 'Read More', 'mednex' ),
		'link_target'  => '',
		'link_rel'     => '',
		'categories'   => $categories,
	);
}

/**
 * Sanitize a single `pt-team-member` post into a fully-escaped array safe to
 * print in a template. Reads from a WP_Post (dynamic CPT content) rather
 * than an Elementor repeater row — see mednex_sanitize_portfolio_item() for
 * the same pattern.
 *
 * `designation`, `phone`, `email`, `specialization`, `experience`, and
 * `socials` come from the "Team Member Details" meta box registered in
 * inc/meta-fields.php. `role` falls back to the `pt-team-group` taxonomy
 * when no designation has been set, so existing templates keep working.
 *
 * @param WP_Post $post Team member post.
 * @return array{name:string,role:string,designation:string,phone:string,email:string,specialization:string,experience:string,bio:string,image_url:string,image_alt:string,permalink:string,socials:array<string,string>}
 */
function mednex_sanitize_team_post_item( WP_Post $post ) {
	$image_url = get_the_post_thumbnail_url( $post, 'large' );

	$team_groups = wp_get_post_terms( $post->ID, 'pt-team-group' );
	$groups      = wp_list_pluck( is_wp_error( $team_groups ) ? array() : $team_groups, 'name' );
	$designation = get_post_meta( $post->ID, 'mednex_team_designation', true );

	$socials = array();

	foreach ( mednex_get_team_social_platforms() as $platform => $label ) {
		$url = get_post_meta( $post->ID, 'mednex_team_social_' . $platform, true );

		if ( $url ) {
			$socials[ $platform ] = esc_url( $url );
		}
	}

	return array(
		'name'           => sanitize_text_field( get_the_title( $post ) ),
		'role'           => sanitize_text_field( $designation ? $designation : implode( ', ', $groups ) ),
		'designation'    => sanitize_text_field( $designation ),
		'phone'          => sanitize_text_field( get_post_meta( $post->ID, 'mednex_team_phone', true ) ),
		'email'          => sanitize_email( get_post_meta( $post->ID, 'mednex_team_email', true ) ),
		'specialization' => sanitize_text_field( get_post_meta( $post->ID, 'mednex_team_specialization', true ) ),
		'experience'     => sanitize_text_field( get_post_meta( $post->ID, 'mednex_team_experience', true ) ),
		'bio'            => pt_esc_kses( get_the_excerpt( $post ) ),
		'image_url'      => $image_url ? esc_url( $image_url ) : esc_url( \Elementor\Utils::get_placeholder_image_src() ),
		'image_alt'      => sanitize_text_field( get_the_title( $post ) ),
		'permalink'      => esc_url( get_permalink( $post ) ),
		'socials'        => $socials,
	);
}

/**
 * Sanitize a single Elementor repeater row for the client logo widget into a
 * fully-escaped array safe to print in a template.
 *
 * @param array $item Raw repeater item from widget settings.
 * @return array{name:string,image_url:string,hover_image_url:string,image_alt:string,link_url:string}
 */
function mednex_sanitize_client_logo_item( array $item ) {
	$image       = isset( $item['logo_image']['url'] ) ? $item['logo_image']['url'] : '';
	$hover_image = isset( $item['logo_hover_image']['url'] ) ? $item['logo_hover_image']['url'] : '';
	$link        = isset( $item['logo_link']['url'] ) ? $item['logo_link']['url'] : '';

	return array(
		'name'            => isset( $item['logo_name'] ) ? sanitize_text_field( $item['logo_name'] ) : '',
		'image_url'       => $image ? esc_url( $image ) : '',
		'hover_image_url' => $hover_image ? esc_url( $hover_image ) : '',
		'image_alt'       => isset( $item['logo_name'] ) ? sanitize_text_field( $item['logo_name'] ) : '',
		'link_url'        => $link ? esc_url( $link ) : '',
	);
}

/**
 * Sanitize a single Elementor repeater row for the pricing table widget's
 * "Features" nested repeater into a fully-escaped array safe to print in a
 * template.
 *
 * @param array $feature Raw nested repeater item from a plan's `features` field.
 * @return array{text:string,icon:array}
 */
function mednex_sanitize_pricing_feature_item( array $feature ) {
	return array(
		'text' => isset( $feature['text'] ) ? sanitize_text_field( $feature['text'] ) : '',
		'icon' => isset( $feature['icon'] ) && is_array( $feature['icon'] ) ? $feature['icon'] : array(),
	);
}

/**
 * Sanitize a single Elementor repeater row for the pricing table widget into
 * a fully-escaped array safe to print in a template.
 *
 * @param array $item Raw repeater item from widget settings.
 * @return array{heading:string,desc:string,price:string,currency_symbol:string,currency_position:string,price_frequency:string,features:array,btn_text:string,btn_link:string,btn_target:string,btn_rel:string,is_featured:bool,featured_text:string}
 */
function mednex_sanitize_pricing_plan_item( array $item ) {
	$btn_link = isset( $item['btn_link']['url'] ) ? $item['btn_link']['url'] : '';

	$features = array();
	foreach ( (array) ( $item['features'] ?? array() ) as $feature ) {
		$features[] = mednex_sanitize_pricing_feature_item( (array) $feature );
	}

	return array(
		'heading'           => isset( $item['heading'] ) ? sanitize_text_field( $item['heading'] ) : '',
		'desc'              => isset( $item['desc'] ) ? sanitize_text_field( $item['desc'] ) : '',
		'price'             => isset( $item['price'] ) ? sanitize_text_field( $item['price'] ) : '',
		'currency_symbol'   => isset( $item['currency_symbol'] ) ? sanitize_text_field( $item['currency_symbol'] ) : '',
		'currency_position' => isset( $item['currency_position'] ) && 'after' === $item['currency_position'] ? 'after' : 'before',
		'price_frequency'   => isset( $item['price_frequency'] ) ? sanitize_text_field( $item['price_frequency'] ) : '',
		'features'          => $features,
		'btn_text'          => isset( $item['btn_text'] ) ? sanitize_text_field( $item['btn_text'] ) : '',
		'btn_link'          => $btn_link ? esc_url( $btn_link ) : '',
		'btn_target'        => ( $btn_link && ! empty( $item['btn_link']['is_external'] ) ) ? '_blank' : '',
		'btn_rel'           => ( $btn_link && ! empty( $item['btn_link']['nofollow'] ) ) ? 'nofollow' : '',
		'is_featured'       => isset( $item['is_featured'] ) && 'yes' === $item['is_featured'],
		'featured_text'     => isset( $item['featured_text'] ) ? sanitize_text_field( $item['featured_text'] ) : '',
	);
}

/**
 * Sanitize a single `pt-portfolio` post into a fully-escaped array safe to
 * print in a template. Unlike the other mednex_sanitize_*_item() helpers this
 * one reads from a WP_Post (dynamic CPT content) rather than an Elementor
 * repeater row.
 *
 * `date`, `client`, and `address` come from the "Portfolio Details" meta box
 * registered in inc/meta-fields.php.
 *
 * @param WP_Post $post Portfolio post.
 * @return array{id:int,title:string,permalink:string,image_url:string,image_alt:string,date:string,client:string,address:string,categories:array<int,array{name:string,link:string}>}
 */
function mednex_sanitize_portfolio_item( WP_Post $post ) {
	$image_url = get_the_post_thumbnail_url( $post, 'large' );

	$categories = array();
	$terms      = wp_get_post_terms( $post->ID, 'pt-portfolio-category' );

	foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
		$categories[] = array(
			'name' => sanitize_text_field( $term->name ),
			'link' => esc_url( get_term_link( $term ) ),
		);
	}

	$date = get_post_meta( $post->ID, 'mednex_portfolio_date', true );

	return array(
		'id'         => $post->ID,
		'title'      => sanitize_text_field( get_the_title( $post ) ),
		'permalink'  => esc_url( get_permalink( $post ) ),
		'image_url'  => $image_url ? esc_url( $image_url ) : esc_url( \Elementor\Utils::get_placeholder_image_src() ),
		'image_alt'  => sanitize_text_field( get_the_title( $post ) ),
		'date'       => $date ? esc_html( date_i18n( get_option( 'date_format' ), strtotime( $date ) ) ) : '',
		'client'     => sanitize_text_field( get_post_meta( $post->ID, 'mednex_portfolio_client', true ) ),
		'address'    => sanitize_text_field( get_post_meta( $post->ID, 'mednex_portfolio_address', true ) ),
		'categories' => $categories,
	);
}

/**
 * Sanitize a single blog `post` into a fully-escaped array safe to print in
 * a template. Same dynamic-CPT pattern as mednex_sanitize_portfolio_item(),
 * applied to WordPress's built-in Post type and its `category` taxonomy.
 *
 * @param WP_Post $post Blog post.
 * @return array{id:int,title:string,permalink:string,excerpt:string,date:string,image_url:string,image_alt:string,categories:array<int,array{name:string,link:string}>}
 */
function mednex_sanitize_post_item( WP_Post $post ) {
	$image_url = get_the_post_thumbnail_url( $post, 'large' );

	$categories = array();
	$terms      = wp_get_post_terms( $post->ID, 'category' );

	foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
		$categories[] = array(
			'name' => sanitize_text_field( $term->name ),
			'link' => esc_url( get_term_link( $term ) ),
		);
	}

	return array(
		'id'         => $post->ID,
		'title'      => sanitize_text_field( get_the_title( $post ) ),
		'permalink'  => esc_url( get_permalink( $post ) ),
		'excerpt'    => pt_esc_kses( get_the_excerpt( $post ) ),
		'date'       => esc_html( get_the_date( '', $post ) ),
		'image_url'  => $image_url ? esc_url( $image_url ) : esc_url( \Elementor\Utils::get_placeholder_image_src() ),
		'image_alt'  => sanitize_text_field( get_the_title( $post ) ),
		'categories' => $categories,
	);
}

/**
 * Sanitize a single Elementor repeater row for the static box widget into a
 * fully-escaped array safe to print in a template.
 *
 * @param array $item Raw repeater item from widget settings.
 * @return array{image_url:string,icon:array,box_number:string,heading:string,desc:string}
 */
function mednex_sanitize_static_box_item( array $item ) {
	$image = isset( $item['image']['url'] ) ? $item['image']['url'] : '';

	return array(
		'image_url'  => $image ? esc_url( $image ) : '',
		'icon'       => isset( $item['icon'] ) && is_array( $item['icon'] ) ? $item['icon'] : array(),
		'box_number' => isset( $item['box_number'] ) ? sanitize_text_field( $item['box_number'] ) : '',
		'heading'    => isset( $item['heading'] ) ? sanitize_text_field( $item['heading'] ) : '',
		'desc'       => isset( $item['desc'] ) ? pt_esc_kses( $item['desc'] ) : '',
	);
}

/**
 * Sanitize a single Elementor repeater row for the timeline widget into a
 * fully-escaped array safe to print in a template.
 *
 * @param array $item Raw repeater item from widget settings.
 * @return array{image_url:string,image_alt:string,year:string,label:string,desc:string}
 */
function mednex_sanitize_timeline_item( array $item ) {
	$image = isset( $item['image']['url'] ) ? $item['image']['url'] : '';
	$year  = isset( $item['year'] ) ? sanitize_text_field( $item['year'] ) : '';

	return array(
		'image_url' => $image ? esc_url( $image ) : '',
		'image_alt' => $year,
		'year'      => $year,
		'label'     => isset( $item['label'] ) ? sanitize_text_field( $item['label'] ) : '',
		'desc'      => isset( $item['desc'] ) ? pt_esc_kses( $item['desc'] ) : '',
	);
}
