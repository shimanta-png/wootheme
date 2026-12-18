<?php
/**
 * Shop page, product category, product tag and product search.
 * Shop banner: Theme Options > Shop. Category banner: fields on the category (Products > Categories > edit).
 */
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

// Banner
$banner_title = get_field( 'shop_banner_title', 'option' );
$banner_text  = get_field( 'shop_banner_text', 'option' );
$banner_image = get_field( 'shop_banner_image', 'option' );

if ( is_product_category() ) {
	$term         = get_queried_object();
	$banner_title = $term->name;
	$banner_text  = get_field( 'cat_subtitle', $term );
	$banner_image = get_field( 'cat_banner', $term );
}
if ( ! $banner_title ) {
	$banner_title = woocommerce_page_title( false );
}
$banner_url = $banner_image ? wp_get_attachment_image_url( $banner_image, 'full' ) : '';
?>

<!-- Banner Section -->
<section class="inner-banner text-white text-center py-5 bg-primary"<?php if ( $banner_url ) : ?> style="background-image: url('<?php echo esc_url( $banner_url ); ?>');"<?php endif; ?>>
	<div class="container py-4">
		<h1 class="display-5 fw-bold"><?php echo esc_html( $banner_title ); ?></h1>
		<?php if ( $banner_text ) : ?>
			<p class="lead mb-0"><?php echo esc_html( $banner_text ); ?></p>
		<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- Product Listing Section -->
<?php $has_filters = is_active_sidebar( 'shop-filters' ); ?>
<section class="py-5">
	<div class="container">
		<?php woocommerce_breadcrumb(); ?>
		<div class="row g-4">
			<?php if ( $has_filters ) : ?>
				<!-- Filters: Product Filter plugin widget (Appearance > Widgets > Shop Filters) -->
				<aside class="col-lg-3 shop-filters">
					<?php dynamic_sidebar( 'shop-filters' ); ?>
				</aside>
			<?php endif; ?>
			<div class="<?php echo $has_filters ? 'col-lg-9' : 'col-12'; ?>">
		<?php do_action( 'woocommerce_before_shop_loop' ); ?>

		<?php if ( woocommerce_product_loop() ) : ?>

			<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
				<?php woocommerce_result_count(); ?>
				<?php woocommerce_catalog_ordering(); ?>
			</div>

			<?php woocommerce_product_loop_start(); ?>
			<?php if ( wc_get_loop_prop( 'total' ) ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php wc_get_template_part( 'content', 'product' ); ?>
				<?php endwhile; ?>
			<?php endif; ?>
			<?php woocommerce_product_loop_end(); ?>

			<?php do_action( 'woocommerce_after_shop_loop' ); ?>

		<?php else : ?>
			<?php do_action( 'woocommerce_no_products_found' ); ?>
		<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php get_footer( 'shop' ); ?>
