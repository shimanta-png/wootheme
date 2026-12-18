<div class="container py-5">
	<?php if ( is_search() ) : ?>
		<h1 class="mb-4">Search results for: <?php echo esc_html( get_search_query( false ) ); ?></h1>
	<?php elseif ( is_archive() ) : ?>
		<?php the_archive_title( '<h1 class="mb-4">', '</h1>' ); the_archive_description( '<div class="mb-4">', '</div>' ); ?>
	<?php endif; ?>
	<?php if ( have_posts() ) : ?>
		<div class="row g-4">
			<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content/card' ); endwhile; ?>
		</div>
		<div class="mt-4"><?php the_posts_pagination(); ?></div>
	<?php else : ?>
		<p>Nothing found.</p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
