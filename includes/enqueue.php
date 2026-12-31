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

function jpt_enqueue_style( $handle, $path ) {
	wp_enqueue_style( $handle, get_template_directory_uri() . $path, array(), jpt_asset_version( $path ) );
}

function jpt_enqueue_script( $handle, $path ) {
	wp_enqueue_script(
		$handle,
		get_template_directory_uri() . $path,
		array(),
		jpt_asset_version( $path ),
		true // Remove if animations are delayed on page load
	);
}

function jpt_enqueue_scripts() {
	// Dequeue Gutenberg Styles
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );

	// CSS Styles
	jpt_enqueue_style( 'jpt-style-css', '/style.css' );
	jpt_enqueue_style( 'jpt-global-css', '/assets/css/base/global.css' );
	jpt_enqueue_style( 'jpt-variables-css', '/assets/css/base/variables.css' );
	jpt_enqueue_style( 'jpt-typography-css', '/assets/css/base/typography.css' );
	jpt_enqueue_style( 'jpt-animations-css', '/assets/css/base/animations.css' );
	jpt_enqueue_style( 'jpt-header-css', '/assets/css/layout/header.css' );
	jpt_enqueue_style( 'jpt-footer-css', '/assets/css/layout/footer.css' );

	// Page Styles
	if ( is_front_page() ) {
		jpt_enqueue_style( 'jpt-front-page-css', '/assets/css/pages/front-page.css' );
	} elseif ( is_singular() ) {
		jpt_enqueue_style( 'jpt-content-css', '/assets/css/base/content.css' );
	}

	if ( is_singular( 'jpt_project' ) ) {
		jpt_enqueue_style( 'jpt-single-css', '/assets/css/pages/single.css' );
	}

	if ( is_404() ) {
		jpt_enqueue_style( 'jpt-404-css', '/assets/css/pages/404.css' );
	}

	// JavaScript
	if ( is_front_page() ) {
		jpt_enqueue_script( 'jpt-animate-js', '/assets/js/animate.js' );
	} elseif ( is_singular( 'jpt_project' ) ) {
		jpt_enqueue_script( 'jpt-lightbox-js', '/assets/js/lightbox.js' );
	}
}
