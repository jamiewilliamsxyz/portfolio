<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<header>
		<a class="jpt-header-brand" href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>">
			<?php
			echo wp_get_attachment_image(
				get_theme_mod( 'custom_logo' ),
				'thumbnail',
				false,
				array(
					'alt'   => '',
					'sizes' => '36px',
				)
			);
			?>
			<span class="jpt-header-name"><?php bloginfo( 'name' ); ?> <span class="jpt-heading-emoji" aria-hidden="true">💻</span></span>
		</a>

		<nav aria-label="Main"><?php jpt_print_menu( 'jpt-header-menu' ); ?></nav>
	</header>
