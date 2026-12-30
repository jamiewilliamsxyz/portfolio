<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
add_action( 'wp_enqueue_scripts', 'jpt_enqueue_scripts' );

function jpt_asset_version( $path ) {
	return filemtime( get_template_directory() . $path );
}

function jpt_enqueue_scripts() {
	$template_uri = get_template_directory_uri();

	// Dequeue Gutenberg Styles
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );

	// CSS Styles
	wp_enqueue_style(
		'jpt-style-css',
		get_stylesheet_uri(),
		array(),
		jpt_asset_version( '/style.css' )
	);

	wp_enqueue_style(
		'jpt-global-css',
		$template_uri . '/assets/css/base/global.css',
		array(),
		jpt_asset_version( '/assets/css/base/global.css' )
	);

	wp_enqueue_style(
		'jpt-variables-css',
		$template_uri . '/assets/css/base/variables.css',
		array(),
		jpt_asset_version( '/assets/css/base/variables.css' )
	);

	wp_enqueue_style(
		'jpt-typography-css',
		$template_uri . '/assets/css/base/typography.css',
		array(),
		jpt_asset_version( '/assets/css/base/typography.css' )
	);

	wp_enqueue_style(
		'jpt-animations-css',
		$template_uri . '/assets/css/base/animations.css',
		array(),
		jpt_asset_version( '/assets/css/base/animations.css' )
	);

	wp_enqueue_style(
		'jpt-header-css',
		$template_uri . '/assets/css/layout/header.css',
		array(),
		jpt_asset_version( '/assets/css/layout/header.css' )
	);

	wp_enqueue_style(
		'jpt-footer-css',
		$template_uri . '/assets/css/layout/footer.css',
		array(),
		jpt_asset_version( '/assets/css/layout/footer.css' )
	);

	// Page Styles
	if ( is_front_page() ) {
		wp_enqueue_style(
			'jpt-front-page-css',
			$template_uri . '/assets/css/pages/front-page.css',
			array(),
			jpt_asset_version( '/assets/css/pages/front-page.css' )
		);
	}

	if ( is_singular( 'jpt_project' ) ) {
		wp_enqueue_style(
			'jpt-single-css',
			$template_uri . '/assets/css/pages/single.css',
			array(),
			jpt_asset_version( '/assets/css/pages/single.css' )
		);
	}

	if ( is_404() ) {
		wp_enqueue_style(
			'jpt-404-css',
			$template_uri . '/assets/css/pages/404.css',
			array(),
			jpt_asset_version( '/assets/css/pages/404.css' )
		);
	}

	// JavaScript
	wp_enqueue_script(
		'jpt-animate-js',
		$template_uri . '/assets/js/animate.js',
		array(),
		jpt_asset_version( '/assets/js/animate.js' ),
		true // Remove if animations are delayed on page load
	);
}
