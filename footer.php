</main>

<footer class="bg-dark text-white-50 pt-5 pb-3 mt-5">
	<div class="container">
		<div class="row g-4">
			<div class="col-md-5">
				<?php $footer_logo = get_field( 'footer_logo', 'option' ); ?>
				<?php if ( $footer_logo ) : ?>
					<?php echo wp_get_attachment_image( $footer_logo, 'medium', false, array( 'class' => 'site-logo mb-3' ) ); ?>
				<?php else : ?>
					<h5 class="text-white text-uppercase"><?php bloginfo( 'name' ); ?></h5>
				<?php endif; ?>
				<p><?php echo nl2br( esc_html( get_field( 'footer_description', 'option' ) ) ); ?></p>
			</div>

			<div class="col-md-3">
				<h5 class="text-white"><?php echo esc_html( get_field( 'footer_menu_title', 'option' ) ); ?></h5>
				<?php wp_nav_menu( array( 'theme_location' => 'footer_menu', 'container' => false, 'menu_class' => 'nav flex-column footer-menu', 'fallback_cb' => false ) ); ?>
			</div>

			<div class="col-md-4">
				<h5 class="text-white">Contact</h5>
				<?php $address = get_field( 'contact_address', 'option' ); ?>
				<?php if ( $address ) : ?>
					<p><i class="bi bi-geo-alt me-2"></i><?php echo esc_html( $address ); ?></p>
				<?php endif; ?>

				<?php $phone = get_field( 'contact_phone', 'option' ); ?>
				<?php if ( $phone ) : ?>
					<p><i class="bi bi-telephone me-2"></i><?php echo esc_html( $phone ); ?></p>
				<?php endif; ?>

				<?php $email = get_field( 'contact_email', 'option' ); ?>
				<?php if ( $email ) : ?>
					<p><i class="bi bi-envelope me-2"></i><?php echo esc_html( $email ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="d-flex flex-column flex-md-row justify-content-between border-top border-secondary pt-3 mt-4">
			<p class="mb-0"><?php echo esc_html( str_replace( '{year}', wp_date( 'Y' ), (string) get_field( 'footer_copyright', 'option' ) ) ); ?></p>
			<?php wp_nav_menu( array( 'theme_location' => 'copyright_menu', 'container' => false, 'menu_class' => 'nav', 'fallback_cb' => false ) ); ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
