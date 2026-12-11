<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package mednex
 */

$mednex_sidebar_id = mednex_get_sidebar_id();

if ( ! mednex_check_sidebar() ) {
	return;
}
?>

<aside id="secondary" class="widget-area col-md-3 col-lg-3">
	<?php dynamic_sidebar( $mednex_sidebar_id ); ?>
</aside><!-- #secondary -->
