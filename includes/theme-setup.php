<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', 'jpt_setup_theme' );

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

	// Register Menus
	register_nav_menus(
		array(
			'jpt-header-menu' => 'Header Menu Location',
			'jpt-footer-menu' => 'Footer Menu Location',
		)
	);
}
