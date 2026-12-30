<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'save_post', 'jpt_purge_cache_on_save', 99 );
add_action( 'customize_save_after', 'jpt_purge_cache' );
add_action( 'wp_update_nav_menu', 'jpt_purge_cache' );

foreach ( array( 'blogname', 'blogdescription' ) as $jpt_option ) {
	add_action( 'add_option_' . $jpt_option, 'jpt_purge_cache' );
	add_action( 'update_option_' . $jpt_option, 'jpt_purge_cache' );
}

function jpt_purge_cache_on_save( $post_id ) {
	if ( 'auto-draft' !== get_post_status( $post_id ) && in_array( get_post_type( $post_id ), array( 'jpt_project', 'page' ), true ) ) {
		jpt_purge_cache();
	}
}

// Clears LiteSpeed Cache, which also clears the Hostinger CDN
function jpt_purge_cache() {
	do_action( 'litespeed_purge_all' );
}
