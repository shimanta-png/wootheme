<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! class_exists( 'WooCommerce' ) ) return;

// WooCommerce's own stylesheets are replaced by assets/css/woocommerce.css (cart, checkout, account, forms, notices...).
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
add_action( 'wp_enqueue_scripts', function () {
	$file = get_template_directory() . '/assets/css/woocommerce.css';
	wp_enqueue_style( 'wptheme-woocommerce', get_template_directory_uri() . '/assets/css/woocommerce.css', array( 'wptheme-main' ), filemtime( $file ) );
}, 20 );

add_filter( 'loop_shop_columns', function () { return 4; } );
add_filter( 'loop_shop_per_page', function () { return 12; } );

// archive-product.php prints the result count and sorting itself, and content-product.php prints the whole card itself.
add_action( 'init', function () {
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
} );

// Sidebar for the product filter plugin (Product Filter by WBW, woo-product-filter).
// Add its widget (or a Shortcode block with [wpf-filters id=1]) under Appearance > Widgets > Shop Filters.
add_action( 'widgets_init', function () {
	register_sidebar( array(
		'name'          => 'Shop Filters',
		'id'            => 'shop-filters',
		'before_widget' => '<div id="%1$s" class="shop-filter-widget mb-4 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5 class="shop-filter-title mb-3">',
		'after_title'   => '</h5>',
	) );
} );

// Live cart count in the header (<span class="cart-count"> in header.php).
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$fragments['span.cart-count'] = '<span class="cart-count badge bg-primary rounded-pill">' . (int) WC()->cart->get_cart_contents_count() . '</span>';
	return $fragments;
} );
