<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_head', 'jpt_setup_fonts', 1 );

function jpt_get_fonts() {
	$fonts = array(
		array( 'Playfair Display', 'normal', '500 600', 'playfair-display/PlayfairDisplay.woff2' ),
		array( 'Playfair Display', 'italic', '500 600', 'playfair-display/PlayfairDisplay-Italic.woff2' ),
		array( 'Source Sans 3', 'normal', '400 600', 'source-sans-3/SourceSans3.woff2' ),
		array( 'Source Sans 3', 'italic', '400 600', 'source-sans-3/SourceSans3-Italic.woff2' ),
		array( 'Source Sans 3', 'normal', '400 600', 'source-sans-3/SourceSans3-Arrows.woff2', 'U+2190, U+2192, U+2197' ),
	);

	if ( is_singular() && ! is_front_page() ) {
		$fonts[] = array( 'Source Code Pro', 'normal', '400 600', 'source-code-pro/SourceCodePro.woff2' );
		$fonts[] = array( 'Source Code Pro', 'italic', '400 600', 'source-code-pro/SourceCodePro-Italic.woff2' );
	}

	return $fonts;
}

function jpt_setup_fonts() {
	$fonts_uri = get_template_directory_uri() . '/assets/fonts/';

	// Inline Fonts
	?>
	<style>
		<?php foreach ( jpt_get_fonts() as $font ) : ?>
			@font-face {
				font-family: "<?php echo esc_html( $font[0] ); ?>";
				font-style: <?php echo esc_html( $font[1] ); ?>;
				font-weight: <?php echo esc_html( $font[2] ); ?>;
				font-display: swap;
				src: url("<?php echo esc_url( $fonts_uri . $font[3] ); ?>") format("woff2");
				<?php if ( isset( $font[4] ) ) : ?>
					unicode-range: <?php echo esc_html( $font[4] ); ?>;
				<?php endif; ?>
			}
		<?php endforeach; ?>
	</style>
	<?php

	// Preload Important Fonts
	foreach ( array( 'source-sans-3/SourceSans3.woff2', 'playfair-display/PlayfairDisplay.woff2' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>', esc_url( $fonts_uri . $font ) );
	}
}
