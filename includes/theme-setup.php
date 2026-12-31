<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', 'jpt_setup_theme' );

// Remove Menu Item IDs, As The Menu Is Used Twice
add_filter( 'nav_menu_item_id', '__return_empty_string' );

function jpt_setup_theme() {
	// Add Theme Support
	add_theme_support( 'menus' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'               => 272,
			'width'                => 272,
			'flex-width'           => true,
			'unlink-homepage-logo' => true,
		)
	);

	// Register Menu
	register_nav_menus(
		array(
			'jpt-header-menu' => 'Header Menu Location',
		)
	);
}
