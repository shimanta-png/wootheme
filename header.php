<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Topbar -->
<div class="border-bottom py-2 d-none d-lg-block">
	<div class="container d-flex justify-content-between small">
		<div>
			<?php $topbar_message = get_field( 'topbar_message', 'option' ); ?>
			<?php if ( $topbar_message ) : ?>
				<span class="me-3 fw-semibold"><?php echo esc_html( $topbar_message ); ?></span>
			<?php endif; ?>
			<?php $phone = get_field( 'contact_phone', 'option' ); ?>
			<?php if ( $phone ) : ?>
				<a class="text-body text-decoration-none me-3" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><i class="bi bi-telephone me-2"></i><?php echo esc_html( $phone ); ?></a>
			<?php endif; ?>

			<?php $email = get_field( 'contact_email', 'option' ); ?>
			<?php if ( $email ) : ?>
				<a class="text-body text-decoration-none" href="mailto:<?php echo esc_attr( $email ); ?>"><i class="bi bi-envelope me-2"></i><?php echo esc_html( $email ); ?></a>
			<?php endif; ?>
		</div>
		<div>
			<?php $social_links = get_field( 'social_links', 'option' ); ?>
			<?php if ( $social_links ) : foreach ( $social_links as $social ) : ?>
				<a class="text-body ms-3" href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener"><i class="<?php echo esc_attr( $social['icon'] ); ?>"></i></a>
			<?php endforeach; endif; ?>
		</div>
	</div>
</div>

<!-- Header -->
<header class="container-fluid sticky-top bg-white shadow-sm">
	<div class="container">
		<nav class="navbar navbar-expand-lg navbar-light py-3">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar-brand">
				<?php $header_logo = get_field( 'header_logo', 'option' ); ?>
				<?php if ( $header_logo ) : ?>
					<?php echo wp_get_attachment_image( $header_logo, 'medium', false, array( 'class' => 'site-logo' ) ); ?>
				<?php else : ?>
					<span class="h3 m-0 text-uppercase text-primary"><?php bloginfo( 'name' ); ?></span>
				<?php endif; ?>
			</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Menu">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarCollapse">
				<?php wp_nav_menu( array(
					'theme_location' => 'primary_menu',
					'container'      => false,
					'menu_class'     => 'navbar-nav ms-auto align-items-lg-center',
					'fallback_cb'    => false,
				) ); ?>
				<?php $header_cta = get_field( 'header_cta', 'option' ); ?>
				<?php if ( $header_cta ) : ?>
					<a class="btn btn-primary ms-lg-3" href="<?php echo esc_url( $header_cta['url'] ); ?>"><?php echo esc_html( $header_cta['title'] ); ?></a>
				<?php endif; ?>

				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<!-- Search, Account, Wishlist and Cart -->
					<form role="search" method="get" class="d-flex ms-lg-3" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<input type="hidden" name="post_type" value="product">
						<input type="search" name="s" class="form-control form-control-sm" placeholder="<?php esc_attr_e( 'Search products', 'woocommerce' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
					</form>
					<div class="d-flex align-items-center gap-3 ms-lg-3 header-icons">
						<a class="text-body" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php esc_attr_e( 'My account', 'woocommerce' ); ?>"><i class="bi bi-person fs-5"></i></a>
						<?php if ( function_exists( 'YITH_WCWL' ) ) : ?>
							<a class="text-body" href="<?php echo esc_url( YITH_WCWL()->get_wishlist_url() ); ?>" aria-label="<?php esc_attr_e( 'Wishlist', 'woocommerce' ); ?>"><i class="bi bi-heart fs-5"></i></a>
						<?php endif; ?>
						<a class="text-body position-relative" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'woocommerce' ); ?>">
							<i class="bi bi-bag fs-5"></i>
							<span class="cart-count badge bg-primary rounded-pill"><?php echo WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0; ?></span>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</nav>
	</div>
</header>

<main id="primary">
