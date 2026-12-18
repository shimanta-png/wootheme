<?php
/**
 * Product card. Used by shop, category, search, related/upsell products and the home page.
 * Plugin buttons (add to cart, wishlist) come from do_action( 'woocommerce_after_shop_loop_item' ).
 */
defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$product_badge = get_field( 'product_badge', $product->get_id() );
?>
<li <?php wc_product_class( is_active_sidebar( 'shop-filters' ) ? 'col-6 col-md-4' : 'col-6 col-md-4 col-lg-3', $product ); ?>>
	<div class="card h-100 border-0 shadow-sm product-card">
		<div class="position-relative">
			<a href="<?php the_permalink(); ?>"><?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'card-img-top' ) ) ); ?></a>
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="badge bg-danger position-absolute top-0 start-0 m-2"><?php esc_html_e( 'Sale', 'woocommerce' ); ?></span>
			<?php endif; ?>
			<?php if ( $product_badge ) : ?>
				<span class="badge bg-dark position-absolute top-0 end-0 m-2"><?php echo esc_html( $product_badge ); ?></span>
			<?php endif; ?>
		</div>
		<div class="card-body text-center">
			<h2 class="woocommerce-loop-product__title h6"><a class="text-body text-decoration-none" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php echo wc_get_rating_html( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
		</div>
		<div class="card-footer bg-transparent border-0 pb-3 text-center">
			<?php do_action( 'woocommerce_after_shop_loop_item' ); ?>
		</div>
	</div>
</li>
