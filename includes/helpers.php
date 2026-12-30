<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get Lines From A Textarea Field
function jpt_get_lines( $field ) {
	return array_filter( array_map( 'trim', explode( "\n", (string) get_field( $field ) ) ) );
}

// Get project posts
function jpt_get_projects() {
	return new WP_Query(
		array(
			'post_type'      => 'jpt_project',
			'posts_per_page' => -1,
			'no_found_rows'  => true,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
}

// Print Link
function jpt_print_link( $url, $text ) {
	if ( ! $url ) {
		return;
	}
	?>
	<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">
		<?php echo esc_html( $text ); ?>
	</a>
	<?php
}
