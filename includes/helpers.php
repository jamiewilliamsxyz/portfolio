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

// Get Next Project
function jpt_get_next_project() {
	$projects = jpt_get_projects()->posts;
	$position = array_search( get_the_ID(), wp_list_pluck( $projects, 'ID' ), true );

	return $projects[ ( $position + 1 ) % count( $projects ) ];
}

// Get Project Content And Headings
function jpt_get_project_content() {
	$headings = array();
	$content  = preg_replace_callback(
		'/<h2([^>]*)>(.*?)<\/h2>/s',
		function ( $heading ) use ( &$headings ) {
			$text = html_entity_decode( wp_strip_all_tags( $heading[2] ) );
			$text = preg_replace( '/^[^\p{L}\p{N}]+/u', '', $text );
			$id   = sanitize_title( $text );

			$headings[ $id ] = $text;

			return '<h2' . $heading[1] . ' id="' . esc_attr( $id ) . '">' . $heading[2] . '</h2>';
		},
		(string) get_field( 'jpt_content' )
	);

	// Link Screenshots To Full Size Images
	$content = preg_replace(
		'/(<div[^>]*class="wp-caption[^>]*>\s*)(<img[^>]*src="([^"]+)"[^>]*>)/',
		'$1<a href="$3">$2</a>',
		$content
	);

	return array( $content, $headings );
}

// Print Menu
function jpt_print_menu() {
	wp_nav_menu(
		array(
			'theme_location' => 'jpt-header-menu',
			'menu_class'     => 'jpt-menu',
			'fallback_cb'    => false,
			'container'      => false,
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
