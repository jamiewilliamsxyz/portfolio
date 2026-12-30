<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'customize_register', 'jpt_register_customizer' );
add_action( 'wp_head', 'jpt_print_colours', 1 );

function jpt_get_colours() {
	return array(
		'bg'           => array( 'Background', '#fafafa' ),
		'secondary-bg' => array( 'Code background', '#e5e5e5' ),
		'heading'      => array( 'Headings', '#262626' ),
		'subheading'   => array( 'Subheadings and code', '#404040' ),
		'text'         => array( 'Text', '#525252' ),
		'subtext'      => array( 'Dates and small text', '#737373' ),
		'muted'        => array( 'Main dividers and borders', '#a3a3a3' ),
		'subdivider'   => array( 'Dividers between projects', '#d1d1d1' ),
		'link'         => array( 'Links', '#3b52a4' ),
	);
}

function jpt_register_customizer( $wp_customize ) {
	// Colours
	foreach ( jpt_get_colours() as $name => list( $label, $default ) ) {
		$setting = 'jpt_colour_' . $name;

		$wp_customize->add_setting(
			$setting,
			array(
				'default'           => $default,
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting,
				array(
					'label'   => $label,
					'section' => 'colors',
				)
			)
		);
	}

	// Footer
	$wp_customize->add_section( 'jpt_footer', array( 'title' => 'Footer' ) );

	$footer_fields = array(
		'jpt_footer_title' => 'Title',
		'jpt_footer_text'  => 'Text',
	);

	foreach ( $footer_fields as $setting => $label ) {
		$wp_customize->add_setting( $setting, array( 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control(
			$setting,
			array(
				'label'   => $label,
				'section' => 'jpt_footer',
			)
		);
	}
}

function jpt_print_colours() {
	?>
	<style>
		:root {
			<?php
			foreach ( jpt_get_colours() as $name => list( , $default ) ) :
				$colour = get_theme_mod( 'jpt_colour_' . $name );
				?>
				--jpt-colour-<?php echo esc_html( $name ); ?>: <?php echo esc_html( $colour ? $colour : $default ); ?>;
			<?php endforeach; ?>
		}
	</style>
	<?php
}
