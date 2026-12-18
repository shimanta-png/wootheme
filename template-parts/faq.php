<?php
$faq_heading = get_field( 'faq_heading', 'option' );
$faq_items   = get_field( 'faq_items', 'option' );

if ( ! $faq_items ) return;
?>
<section class="py-5">
	<div class="container" style="max-width:860px">
		<h2 class="text-center mb-4"><?php echo esc_html( $faq_heading ); ?></h2>
		<div class="accordion" id="faq-accordion">
			<?php foreach ( $faq_items as $i => $faq ) : ?>
				<div class="accordion-item">
					<h3 class="accordion-header">
						<button class="accordion-button<?php echo $i ? ' collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?php echo (int) $i; ?>"><?php echo esc_html( $faq['question'] ); ?></button>
					</h3>
					<div id="faq-<?php echo (int) $i; ?>" class="accordion-collapse collapse<?php echo $i ? '' : ' show'; ?>" data-bs-parent="#faq-accordion">
						<div class="accordion-body"><?php echo wp_kses_post( $faq['answer'] ); ?></div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
