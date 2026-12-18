<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Field groups live in /acf-json. ACF loads and saves that folder automatically.
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) return;
	acf_add_options_page( array(
		'page_title' => 'Theme Options',
		'menu_title' => 'Theme Options',
		'menu_slug'  => 'theme-options',
		'capability' => 'manage_options',
		'icon_url'   => 'dashicons-palmtree',
		'position'   => 30,
		'redirect'   => false,
	) );
} );

add_action( 'admin_notices', function () {
	if ( function_exists( 'acf_add_options_page' ) || ! current_user_can( 'activate_plugins' ) ) return;
	echo '<div class="notice notice-error"><p><strong>WordPress Theme</strong> needs ACF Pro to be installed and active.</p></div>';
} );

// Templates call get_field() directly, so show a clear message instead of a fatal error.
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'get_field' ) ) wp_die( 'Please activate the ACF Pro plugin.' );
} );
