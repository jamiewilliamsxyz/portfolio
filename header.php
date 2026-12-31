<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<header id="top">
		<?php if ( has_custom_logo() ) : ?>
			<div class="jpt-header-img-container"><?php the_custom_logo(); ?></div>
		<?php endif; ?>

		<div class="jpt-header-col">
			<?php if ( is_front_page() ) : ?>
				<h1><?php bloginfo( 'name' ); ?> <span class="jpt-heading-emoji" aria-hidden="true">💻</span></h1>
				<p class="jpt-header-tagline"><?php bloginfo( 'description' ); ?></p>
				<?php if ( get_field( 'jpt_intro' ) ) : ?>
					<p class="jpt-header-intro"><?php echo esc_html( get_field( 'jpt_intro' ) ); ?></p>
				<?php endif; ?>
			<?php else : ?>
				<p class="jpt-header-title"><?php bloginfo( 'name' ); ?> <span class="jpt-heading-emoji" aria-hidden="true">💻</span></p>
				<p><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
		</div>

		<nav class="jpt-header-nav" aria-label="Main"><?php jpt_print_menu( 'jpt-header-menu' ); ?></nav>
	</header>
	<hr />
