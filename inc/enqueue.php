<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri() . '/assets';
	$dir = get_template_directory() . '/assets';
	$ver = function ( $path ) use ( $dir ) { return filemtime( $dir . $path ); };

	wp_enqueue_style( 'fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css', array(), null );
	wp_enqueue_style( 'bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css', array(), null );
	wp_enqueue_style( 'bootstrap', $uri . '/css/bootstrap.min.css', array(), $ver( '/css/bootstrap.min.css' ) );
	wp_enqueue_style( 'owl-carousel', $uri . '/lib/owlcarousel/assets/owl.carousel.min.css', array(), '2' );
	wp_enqueue_style( 'wptheme-main', $uri . '/css/main.css', array( 'bootstrap' ), $ver( '/css/main.css' ) );

	wp_enqueue_script( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), null, true );
	wp_enqueue_script( 'owl-carousel', $uri . '/lib/owlcarousel/owl.carousel.min.js', array( 'jquery' ), '2', true );
	wp_enqueue_script( 'wptheme-main', $uri . '/js/main.js', array( 'jquery', 'owl-carousel' ), $ver( '/js/main.js' ), true );
} );
