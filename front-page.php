<?php
get_header();

if ( is_home() ) {
	get_template_part( 'template-parts/content/loop' );
	get_footer();
	return;
}

$page_id = get_the_ID();
?>

<!-- Hero Slider Section -->
<?php $hero_slides = get_field( 'hero_slides', $page_id ); ?>
<?php if ( $hero_slides ) : ?>
<section id="heroSlider" class="carousel slide hero-slider" data-bs-ride="carousel">
	<div class="carousel-inner">
		<?php foreach ( $hero_slides as $i => $slide ) : ?>
			<?php $slide_url = $slide['image'] ? wp_get_attachment_image_url( $slide['image'], 'full' ) : ''; ?>
			<div class="carousel-item<?php echo $i ? '' : ' active'; ?>">
				<div class="hero-slide d-flex align-items-center text-white" style="background-image: url('<?php echo esc_url( $slide_url ); ?>');">
					<div class="container py-5">
						<div class="col-lg-6">
							<p class="text-uppercase fw-semibold mb-2"><?php echo esc_html( $slide['subtitle'] ); ?></p>
							<h1 class="display-4 fw-bold"><?php echo esc_html( $slide['title'] ); ?></h1>
							<p class="lead"><?php echo esc_html( $slide['text'] ); ?></p>
							<?php if ( $slide['button'] ) : ?>
								<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $slide['button']['url'] ); ?>"><?php echo esc_html( $slide['button']['title'] ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( count( $hero_slides ) > 1 ) : ?>
		<button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span></button>
		<button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span></button>
	<?php endif; ?>
</section>
<?php endif; ?>

<!-- Benefits Section -->
<?php $benefits = get_field( 'benefits', $page_id ); ?>
<?php if ( $benefits ) : ?>
<section class="py-4 border-bottom">
	<div class="container">
		<div class="row g-4 text-center text-md-start">
			<?php foreach ( $benefits as $benefit ) : ?>
				<div class="col-6 col-lg-3 d-flex align-items-center gap-3">
					<i class="<?php echo esc_attr( $benefit['icon'] ); ?> fs-2 text-primary"></i>
					<div>
						<div class="fw-semibold"><?php echo esc_html( $benefit['title'] ); ?></div>
						<small class="text-muted"><?php echo esc_html( $benefit['text'] ); ?></small>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- Shop By Category Section -->
<?php
$categories_heading = get_field( 'categories_heading', $page_id );
$home_categories    = get_field( 'home_categories', $page_id );
?>
<?php if ( $home_categories ) : ?>
<section class="py-5">
	<div class="container">
		<h2 class="text-center mb-4"><?php echo esc_html( $categories_heading ); ?></h2>
		<div class="row g-4">
			<?php foreach ( $home_categories as $category_id ) : ?>
				<?php
				$category     = get_term( $category_id, 'product_cat' );
				$category_img = get_term_meta( $category_id, 'thumbnail_id', true );
				if ( ! $category || is_wp_error( $category ) ) continue;
				?>
				<div class="col-6 col-lg-3">
					<a class="card h-100 border-0 shadow-sm text-center text-decoration-none" href="<?php echo esc_url( get_term_link( $category ) ); ?>">
						<?php if ( $category_img ) echo wp_get_attachment_image( $category_img, 'woocommerce_thumbnail', false, array( 'class' => 'card-img-top' ) ); ?>
						<div class="card-body">
							<h3 class="h6 text-body mb-1"><?php echo esc_html( $category->name ); ?></h3>
							<small class="text-muted"><?php echo esc_html( sprintf( _n( '%s product', '%s products', (int) $category->count, 'woocommerce' ), (int) $category->count ) ); ?></small>
						</div>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- Featured Products Section -->
<?php
$featured_heading  = get_field( 'featured_heading', $page_id );
$featured_products = get_field( 'featured_products', $page_id );
?>
<?php if ( $featured_products ) : ?>
<section class="py-5 bg-light">
	<div class="container">
		<h2 class="text-center mb-4"><?php echo esc_html( $featured_heading ); ?></h2>
		<?php
		$featured_query = new WP_Query( array(
			'post_type'      => 'product',
			'post__in'       => $featured_products,
			'orderby'        => 'post__in',
			'posts_per_page' => 8,
		) );
		woocommerce_product_loop_start();
		while ( $featured_query->have_posts() ) : $featured_query->the_post();
			wc_get_template_part( 'content', 'product' );
		endwhile;
		woocommerce_product_loop_end();
		wp_reset_postdata();
		?>
	</div>
</section>
<?php endif; ?>

<!-- Promo Banners Section -->
<?php $promo_banners = get_field( 'promo_banners', $page_id ); ?>
<?php if ( $promo_banners ) : ?>
<section class="py-5">
	<div class="container">
		<div class="row g-4">
			<?php foreach ( $promo_banners as $promo ) : ?>
				<?php $promo_url = $promo['image'] ? wp_get_attachment_image_url( $promo['image'], 'large' ) : ''; ?>
				<div class="col-md-6">
					<div class="promo-banner rounded-3 text-white d-flex align-items-center p-5" style="background-image: url('<?php echo esc_url( $promo_url ); ?>');">
						<div>
							<h3><?php echo esc_html( $promo['title'] ); ?></h3>
							<p><?php echo esc_html( $promo['text'] ); ?></p>
							<?php if ( $promo['button'] ) : ?>
								<a class="btn btn-light" href="<?php echo esc_url( $promo['button']['url'] ); ?>"><?php echo esc_html( $promo['button']['title'] ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- New Arrivals Section -->
<?php
$new_heading = get_field( 'new_heading', $page_id );
$new_count   = (int) get_field( 'new_count', $page_id );
$new_query   = new WP_Query( array(
	'post_type'      => 'product',
	'posts_per_page' => $new_count ? $new_count : 4,
	'orderby'        => 'date',
	'order'          => 'DESC',
) );
?>
<?php if ( $new_query->have_posts() ) : ?>
<section class="py-5">
	<div class="container">
		<h2 class="text-center mb-4"><?php echo esc_html( $new_heading ); ?></h2>
		<?php
		woocommerce_product_loop_start();
		while ( $new_query->have_posts() ) : $new_query->the_post();
			wc_get_template_part( 'content', 'product' );
		endwhile;
		woocommerce_product_loop_end();
		wp_reset_postdata();
		?>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/testimonials' ); ?>

<?php get_footer(); ?>
