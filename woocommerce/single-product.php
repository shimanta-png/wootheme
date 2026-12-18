<?php
/** Product details page. The layout is in content-single-product.php. */
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>
<section class="py-5">
	<div class="container">
		<?php woocommerce_breadcrumb(); ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<?php wc_get_template_part( 'content', 'single-product' ); ?>
		<?php endwhile; ?>
	</div>
</section>
<?php get_footer( 'shop' ); ?>
