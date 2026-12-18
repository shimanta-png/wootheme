<div class="col-md-6 col-lg-4">
	<article <?php post_class( 'card h-100 border-0 shadow-sm' ); ?>>
		<?php if ( has_post_thumbnail() ) the_post_thumbnail( 'medium_large', array( 'class' => 'card-img-top' ) ); ?>
		<div class="card-body">
			<h2 class="h5"><a class="text-body text-decoration-none" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php the_excerpt(); ?>
		</div>
	</article>
</div>
