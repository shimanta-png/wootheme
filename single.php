<?php get_header(); ?>
<div class="container py-5" style="max-width:860px">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<?php if ( has_post_thumbnail() ) the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded-3 mb-4' ) ); ?>
			<?php the_title( '<h1 class="mb-4">', '</h1>' ); ?>
			<div class="entry-content"><?php the_content(); wp_link_pages(); ?></div>
		</article>
		<?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
	<?php endwhile; ?>
</div>
<?php get_footer(); ?>
