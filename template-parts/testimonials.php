<?php
$testimonials_heading = get_field( 'testimonials_heading', 'option' );
$testimonials = get_posts( array(
	'post_type'   => 'testimonial',
	'numberposts' => 12,
	'orderby'     => 'menu_order',
	'order'       => 'ASC',
) );

if ( ! $testimonials ) return;
?>
<section class="py-5 bg-light">
	<div class="container" style="max-width:860px">
		<h2 class="text-center mb-4"><?php echo esc_html( $testimonials_heading ); ?></h2>
		<div class="owl-carousel testimonial-carousel">
			<?php foreach ( $testimonials as $testimonial ) : ?>
				<div class="text-center px-3">
					<?php echo get_the_post_thumbnail( $testimonial->ID, 'thumbnail', array( 'class' => 'rounded-circle testimonial-photo mx-auto mb-3' ) ); ?>
					<div class="lead"><?php echo wp_kses_post( wpautop( $testimonial->post_content ) ); ?></div>
					<h3 class="h6 mb-0"><?php echo esc_html( get_the_title( $testimonial->ID ) ); ?></h3>
					<small class="text-primary"><?php echo esc_html( get_field( 'testimonial_role', $testimonial->ID ) ); ?></small>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
