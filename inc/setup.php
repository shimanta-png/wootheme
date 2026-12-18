<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	if ( class_exists( 'WooCommerce' ) ) {
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}
	register_nav_menus( array(
		'primary_menu'   => __( 'Header Menu', 'wptheme' ),
		'footer_menu'    => __( 'Footer Menu', 'wptheme' ),
		'copyright_menu' => __( 'Footer Copyright Menu', 'wptheme' ),
	) );
} );

add_filter( 'nav_menu_link_attributes', function ( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && $args->theme_location ) {
		$atts['class'] = 'nav-link' . ( $item->current ? ' active' : '' );
	}
	return $atts;
}, 10, 3 );

add_filter( 'nav_menu_css_class', function ( $classes, $item, $args ) {
	if ( isset( $args->theme_location ) && $args->theme_location ) $classes[] = 'nav-item';
	return $classes;
}, 10, 3 );

/** Show the current template file in the admin bar. */
add_action( 'admin_bar_menu', function ( $bar ) {
	if ( is_admin() || ! current_user_can( 'manage_options' ) ) return;
	global $template;
	$bar->add_node( array( 'id' => 'current-template-file', 'title' => 'Template: ' . esc_html( basename( (string) $template ) ) ) );
}, 999 );
