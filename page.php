<?php get_header(); ?>

<main>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<h1><?php the_title(); ?></h1>
		<div class="jpt-rich-text"><?php the_content(); ?></div>
		<?php
	endwhile;
	?>
</main>

<?php get_footer(); ?>
