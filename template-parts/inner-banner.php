<?php
$page_id      = get_the_ID();
$banner_title = get_field( 'banner_title', $page_id );
$banner_text  = get_field( 'banner_text', $page_id );
$banner_image = get_field( 'banner_image', $page_id );
$banner_url   = $banner_image ? wp_get_attachment_image_url( $banner_image, 'full' ) : '';
?>
<section class="inner-banner text-white text-center py-5 bg-primary"<?php if ( $banner_url ) : ?> style="background-image: url('<?php echo esc_url( $banner_url ); ?>');"<?php endif; ?>>
	<div class="container py-5">
		<h1 class="display-5 fw-bold"><?php echo esc_html( $banner_title ? $banner_title : get_the_title( $page_id ) ); ?></h1>
		<?php if ( $banner_text ) : ?>
			<p class="lead mb-0"><?php echo esc_html( $banner_text ); ?></p>
		<?php endif; ?>
	</div>
</section>
