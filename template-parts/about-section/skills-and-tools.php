<?php
$skills = jpt_get_lines( 'jpt_skills' );

if ( ! $skills ) {
	return;
}
?>

<div class="jpt-about-subsection">
	<h3>Skills &amp; Tools</h3>

	<ul class="jpt-inline-list">
		<?php foreach ( $skills as $skill ) : ?>
			<li><?php echo esc_html( $skill ); ?></li>
		<?php endforeach; ?>
	</ul>
</div>
