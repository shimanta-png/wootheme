<?php
/**
 * Product details layout.
 * Gallery  = hooks on woocommerce_before_single_product_summary (sale flash, gallery).
 * Summary  = hooks on woocommerce_single_product_summary (title, rating, price, excerpt, add to cart, meta, sharing).
 * Below    = hooks on woocommerce_after_single_product_summary (tabs, upsells, related).
 * Plugins (YITH wishlist button...) attach to these hooks, so keep the do_action() calls.
 */
defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$product_id    = $product->get_id();
$product_badge = get_field( 'product_badge', $product_id );
$highlights    = get_field( 'product_highlights', $product_id );
$trust_badges  = get_field( 'product_trust_badges', 'option' );
$shipping_note = get_field( 'product_shipping_note', 'option' );
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>

	<div class="row g-5">

		<!-- Gallery Section -->
		<div class="col-lg-6 position-relative">
			<?php if ( $product_badge ) : ?>
				<span class="badge bg-dark position-absolute top-0 end-0 m-3 z-3"><?php echo esc_html( $product_badge ); ?></span>
			<?php endif; ?>
			<?php do_action( 'woocommerce_before_single_product_summary' ); ?>
		</div>

		<!-- Summary Section -->
		<div class="col-lg-6">
			<div class="summary entry-summary">
				<?php do_action( 'woocommerce_single_product_summary' ); ?>
			</div>

			<?php if ( $highlights ) : ?>
				<ul class="list-unstyled mt-4 product-highlights">
					<?php foreach ( $highlights as $highlight ) : ?>
						<li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i><?php echo esc_html( $highlight['text'] ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( $shipping_note ) : ?>
				<p class="small text-muted mb-3"><i class="bi bi-truck me-2"></i><?php echo esc_html( $shipping_note ); ?></p>
			<?php endif; ?>

			<?php if ( $trust_badges ) : ?>
				<div class="row g-3 text-center border-top pt-4 mt-3">
					<?php foreach ( $trust_badges as $badge ) : ?>
						<div class="col-4">
							<i class="<?php echo esc_attr( $badge['icon'] ); ?> fs-3 text-primary"></i>
							<div class="small fw-semibold mt-1"><?php echo esc_html( $badge['title'] ); ?></div>
							<div class="small text-muted"><?php echo esc_html( $badge['text'] ); ?></div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

	</div>

	<!-- Tabs, Upsells and Related Products -->
	<div class="mt-5">
		<?php do_action( 'woocommerce_after_single_product_summary' ); ?>
	</div>

</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
